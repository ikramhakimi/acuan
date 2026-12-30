// Shows one step of a form at a time, and checks its fields before moving on. Answers stay in the page until the form is sent.
// Required hooks: .js-stepper inside a form, with one .js-stepper-item (holding .js-stepper-step) and one .js-stepper-panel
// per step, and the buttons .js-stepper-next, -submit and -back. A panel is a <fieldset>.
// Optional: .js-stepper-summary per step, with .js-stepper-summary-error inside.
// Event on the stepper: stepper-change after the step changes, with { current, total } in event.detail.
import { check_fields } from "../form/form.js";

function setup_stepper(stepper) {
  const form = stepper.closest("form");
  const [items, panels, summaries] = ["item", "panel", "summary"].map((name) => [
    ...stepper.querySelectorAll(`.js-stepper-${name}`),
  ]);
  const [next, submit, back] = ["next", "submit", "back"].map((name) => stepper.querySelector(`.js-stepper-${name}`));
  const last_index = panels.length - 1;
  let current = panels.findIndex((panel) => "active" in panel.dataset);

  function get_state(item, index) {
    if ("error" in item.dataset) return "error";
    if (index === current) return "current";
    return index < current ? "complete" : "upcoming";
  }

  function refresh() {
    items.forEach((item, index) => {
      item.dataset.state = get_state(item, index);
      item.toggleAttribute("data-done", index < current);
      item.querySelector(".js-stepper-step").disabled = index >= current;
      if (index === current) item.setAttribute("aria-current", "step");
      else item.removeAttribute("aria-current");
    });

    [panels, summaries].forEach((parts) => {
      parts.forEach((part, index) => part.toggleAttribute("data-active", index === current));
    });

    next.toggleAttribute("data-active", current < last_index);
    submit.toggleAttribute("data-active", current === last_index);
    back.toggleAttribute("data-active", current > 0);
  }

  function show(index) {
    if (index === current) return;
    current = index;
    refresh();
    stepper.dispatchEvent(new CustomEvent("stepper-change", {
      bubbles: true,
      detail: { current: current + 1, total: panels.length },
    }));
  }

  function move_to(index) {
    show(index);
    panels[index].focus();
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

    delete items[current].dataset.error;
    summaries[current]?.querySelector(".js-stepper-summary-error")?.remove();
    move_to(current + 1);
  }

  // Pressing Enter in a field also submits, so before the last step it means Next.
  // On the last step, the form component shows its errors. An error in an earlier step opens that step.
  function handle_submit(event) {
    if (current === last_index) {
      const invalid_index = panels.findIndex((panel) => [...panel.elements].some((control) => !control.validity.valid));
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

  next.addEventListener("click", go_next);
  back.addEventListener("click", () => move_to(current - 1));
  items.forEach((item, index) => {
    item.querySelector(".js-stepper-step").addEventListener("click", () => move_to(index));
  });

  if (!form) return;

  // Turned off here, not in the HTML, so the browser still validates when JavaScript is off.
  form.noValidate = true;
  form.addEventListener("submit", handle_submit);
  form.addEventListener("click", handle_error_link);
}

export function init_steppers() {
  document.querySelectorAll(".js-stepper").forEach(setup_stepper);
}
