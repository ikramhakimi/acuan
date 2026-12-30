// Steps with content: shows one step at a time, and checks its fields before moving on. Answers stay in the page until
// the form is sent. Without a form, the last button marks every step as done.
// Required hooks: .js-stepper, with one .js-stepper-item and one .js-stepper-panel per step, and the buttons
// .js-stepper-next, -submit and -back. A panel is a <fieldset>.
// Optional: .js-stepper-step in an item, .js-stepper-skip, .js-stepper-done, and .js-stepper-summary per step, with
// .js-stepper-summary-error inside.
// Event on the stepper: stepper-change after the step changes, with { current, total } in event.detail. Current is one
// more than total when every step is done.
//
// Steps without content: send a bubbling stepper-set event to .js-stepper. Its detail takes current, loading and error.
// loading and error belong to the current step, and end when they are left out. Changes are announced in .js-stepper-status.
import { check_fields } from "../form/form.js";

const get_all = (stepper, name) => [...stepper.querySelectorAll(`.js-stepper-${name}`)];

function get_state(item, index, current) {
  if ("error" in item.dataset) return "error";
  if (index === current) return "current";
  if (index > current) return "upcoming";
  return "skipped" in item.dataset ? "skipped" : "complete";
}

function set_items(items, current) {
  items.forEach((item, index) => {
    item.dataset.state = get_state(item, index, current);
    item.toggleAttribute("data-done", index < current);
    if (index === current) item.setAttribute("aria-current", "step");
    else item.removeAttribute("aria-current");
  });
}

function set_active(parts, current) {
  parts.forEach((part, index) => part.toggleAttribute("data-active", index === current));
}

function set_error(item, summary, message) {
  const texts = [item.querySelector(".js-stepper-error"), summary?.querySelector(".js-stepper-summary-error")];

  item.toggleAttribute("data-error", message !== "");
  texts.forEach((text) => {
    if (text) text.textContent = message;
  });
}

function setup_stepper(stepper) {
  const form = stepper.closest("form");
  const [items, panels, summaries] = ["item", "panel", "summary"].map((name) => get_all(stepper, name));
  if (panels.length === 0) return;

  // The guide has its own buttons in every step.
  const [next, submit, skip, back] = ["next", "submit", "skip", "back"].map((name) => get_all(stepper, name));
  const done = stepper.querySelector(".js-stepper-done");
  const last_index = panels.length - 1;
  let current = panels.findIndex((panel) => "active" in panel.dataset);

  function refresh() {
    set_items(items, current);
    items.forEach((item, index) => {
      const step = item.querySelector(".js-stepper-step");
      if (step) step.disabled = index >= current;
    });

    // Fields of a skipped step are not checked or sent.
    panels.forEach((panel, index) => {
      panel.disabled = items[index].dataset.state === "skipped";
    });

    set_active(panels, current);
    set_active(summaries, current);

    const is_active = [
      [next, current < last_index],
      [submit, current === last_index],
      [skip, "optional" in (items[current]?.dataset ?? {})],
      [back, current > 0 && current <= last_index],
      [[done], current > last_index],
    ];
    is_active.forEach(([parts, is_shown]) => {
      parts.forEach((part) => part?.toggleAttribute("data-active", is_shown));
    });
  }

  function show(index) {
    if (index === current) return;
    stepper.dataset.direction = index > current ? "next" : "back";
    current = index;
    refresh();
    stepper.dispatchEvent(new CustomEvent("stepper-change", {
      bubbles: true,
      detail: { current: current + 1, total: panels.length },
    }));
  }

  function move_to(index) {
    show(index);
    (panels[index] ?? done)?.focus();
  }

  // Shows the errors of one step and moves focus to the first. True when there are none.
  function check(index) {
    const [invalid_control] = check_fields(panels[index]);
    if (!invalid_control) return true;

    show(index);
    invalid_control.focus();
    return false;
  }

  function go_next() {
    if (!check(current)) return;

    set_error(items[current], summaries[current], "");
    delete items[current].dataset.skipped;
    move_to(current + 1);
  }

  function go_skip() {
    // The form data is read during requestSubmit(), so the fields only have to be off until it returns.
    if (form && current === last_index) {
      panels[current].disabled = true;
      form.requestSubmit();
      refresh();
      return;
    }

    set_error(items[current], summaries[current], "");
    items[current].dataset.skipped = "";
    move_to(current + 1);
  }

  // Pressing Enter in a field also submits, so before the last step it means Next.
  // On the last step, the form component shows its errors. An error in an earlier step opens that step.
  function handle_submit(event) {
    if (current === last_index) {
      const is_invalid = (control) => control.willValidate && !control.validity.valid;
      const invalid_index = panels.findIndex((panel) => [...panel.elements].some(is_invalid));
      if (invalid_index === -1 || (invalid_index === current && form.matches(".js-form"))) return;
      check(invalid_index);
    } else {
      go_next();
    }

    event.preventDefault();
    event.stopPropagation();
  }

  // A link in the error summary can point to a field in a step that is hidden.
  function handle_error_link(event) {
    const id = event.target.closest('.js-form-summary a[href^="#"]')?.hash.slice(1);
    const index = id ? panels.findIndex((panel) => panel.contains(document.getElementById(id))) : -1;
    if (index !== -1) show(index);
  }

  next.forEach((button) => button.addEventListener("click", go_next));
  skip.forEach((button) => button.addEventListener("click", go_skip));
  back.forEach((button) => button.addEventListener("click", () => move_to(current - 1)));
  items.forEach((item, index) => {
    item.querySelector(".js-stepper-step")?.addEventListener("click", () => move_to(index));
  });
  refresh();

  if (!form) {
    submit.forEach((button) => button.addEventListener("click", go_next));
    return;
  }

  // Turned off here, not in the HTML, so the browser still validates when JavaScript is off.
  form.noValidate = true;
  form.addEventListener("submit", handle_submit);
  form.addEventListener("click", handle_error_link);
}

function get_announcement(item, detail) {
  if (!item) return "All steps completed";

  const label = item.dataset.label;
  if (detail.error) return `Needs attention: ${label}. ${detail.error}`;
  return `${detail.loading ? "In progress" : "Current step"}: ${label}`;
}

function handle_set(event) {
  const stepper = event.target.closest?.(".js-stepper");
  if (!stepper || stepper.querySelector(".js-stepper-panel")) return;

  const detail = event.detail ?? {};
  const [items, summaries] = ["item", "summary"].map((name) => get_all(stepper, name));
  const active_index = items.findIndex((item) => item.hasAttribute("aria-current"));
  const old_index = active_index === -1 ? items.length : active_index;
  const current = Math.min(items.length, Math.max(0, (detail.current ?? old_index + 1) - 1));
  const focused_item = document.activeElement.closest(".js-stepper-item");

  items.forEach((item, index) => {
    const is_current = index === current;
    set_error(item, summaries[index], is_current ? detail.error ?? "" : "");
    item.toggleAttribute("data-loading", is_current && Boolean(detail.loading) && !detail.error);
  });
  set_items(items, current);
  set_active(summaries, current);
  stepper.querySelector(".js-stepper-status").textContent = get_announcement(items[current], detail);

  // The button under an error leaves with it, so focus moves to its step.
  if (stepper.contains(focused_item) && !document.activeElement.checkVisibility()) {
    focused_item.tabIndex = -1;
    focused_item.focus();
  }
}

export function init_steppers() {
  document.querySelectorAll(".js-stepper").forEach(setup_stepper);
  document.addEventListener("stepper-set", handle_set);
}
