// Shows one assessment question at a time and keeps the answers in this browser until Exit.
// Required hooks: .js-assessment on the form, .js-assessment-step on each fieldset with data-name, and
// .js-assessment-title inside. In the header: .js-assessment-back, -progress, -step-label, -percent and -ring.
// Optional: .js-assessment-next on buttons, data-optional on a step, data-exclusive on a checkbox that clears the
// others, .js-assessment-exit on links that clear the answers, and .js-assessment-complete on the page after sending,
// which also clears them so the next assessment starts at the first question. On other pages: .js-assessment-answers on
// a hidden field that sends the answers, .js-assessment-start on a button that says Continue when there are any, and
// .js-assessment-prefill with data-name and data-value on a link that ticks one answer before the visitor gets there.
// In a preview, data-preview-quiz supplies the question, earlier answers and next URL. Progress stays on the page.
const STORAGE_KEY = "rr-assessment";
const ADVANCE_DELAY = 180; // Long enough to see the chosen answer before the next question.

function is_preview() {
  return document.querySelector(".js-preview-switcher[data-preview]") !== null;
}

// Storage can be off, for example in private windows. The questions still work without it.
function read_saved() {
  try {
    const saved = JSON.parse(localStorage.getItem(STORAGE_KEY));
    return { index: Number(saved?.index) || 0, answers: saved?.answers ?? {} };
  } catch {
    return { index: 0, answers: {} };
  }
}

function save(state) {
  try {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
  } catch {
    // Nothing to do: the answers stay on the page.
  }
}

function clear_saved() {
  try {
    localStorage.removeItem(STORAGE_KEY);
  } catch {
    // Nothing was saved.
  }
}

// The cart calls this too, after it replaces its contents.
export function refresh_assessment_links() {
  if (is_preview() || read_saved().index === 0) return;
  document.querySelectorAll(".js-assessment-start").forEach((link) => {
    link.textContent = "Continue Assessment";
    // A longer name, such as "Start Assessment for ...", must match the text.
    const name = link.getAttribute("aria-label");
    if (name) link.setAttribute("aria-label", name.replace(/^Start/, "Continue"));
  });
}

// The visitor's progress and other answers stay.
function prefill_answer(link) {
  const { index, answers } = read_saved();
  const { name, value } = link.dataset;
  const values = new Set([...(answers[name] ?? []), value]);
  save({ index, answers: { ...answers, [name]: [...values] } });
}

function get_inputs(step) {
  return [...step.querySelectorAll("input")];
}

function get_values(step) {
  return get_inputs(step).filter((input) => input.checked).map((input) => input.value);
}

function can_leave(step) {
  return "optional" in step.dataset || get_values(step).length > 0;
}

function clear_conflicts(input) {
  if (input.type !== "checkbox" || !input.checked) return;

  get_inputs(input.closest(".js-assessment-step")).forEach((other) => {
    const is_conflict = "exclusive" in input.dataset || "exclusive" in other.dataset;
    if (other !== input && is_conflict) other.checked = false;
  });
}

function init_assessment(form, preview) {
  const steps = [...form.querySelectorAll(".js-assessment-step")];
  const back = document.querySelector(".js-assessment-back");
  const progress = document.querySelector(".js-assessment-progress");
  const saved = preview ? JSON.parse(form.dataset.previewQuiz) : read_saved();
  let index = preview ? saved.question - 1 : Math.min(Math.max(Math.trunc(saved.index), 0), steps.length - 1);
  let is_arrow_down = false;

  function save_answers() {
    if (preview) return;
    save({ index, answers: Object.fromEntries(steps.map((step) => [step.dataset.name, get_values(step)])) });
  }

  function refresh_buttons(step) {
    step.querySelectorAll(".js-assessment-next").forEach((button) => {
      button.disabled = !can_leave(step);
    });
  }

  function show_step() {
    const label = `Step ${index + 1} of ${steps.length}`;
    const percent = Math.round((index / steps.length) * 100);

    steps.forEach((step, position) => step.toggleAttribute("data-active", position === index));
    progress.setAttribute("aria-valuenow", percent);
    progress.setAttribute("aria-valuetext", label);
    progress.querySelector(".js-assessment-step-label").textContent = label;
    progress.querySelector(".js-assessment-percent").textContent = percent;
    progress.querySelector(".js-assessment-ring").setAttribute("stroke-dashoffset", 100 - percent);
  }

  // Focus on the title tells screen readers about the new question.
  function go_to(position) {
    index = position;
    save_answers();
    show_step();
    window.scrollTo({ top: 0, behavior: "instant" });
    steps[index].querySelector(".js-assessment-title").focus({ preventScroll: true });
  }

  function advance_from(step) {
    if (step !== steps[index] || !can_leave(step)) return;

    if (index < steps.length - 1) {
      go_to(index + 1);
      return;
    }

    save_answers();
    window.location.href = preview ? saved.next : form.action;
  }

  form.addEventListener("change", (event) => {
    clear_conflicts(event.target);
    refresh_buttons(event.target.closest(".js-assessment-step"));
    save_answers();
  });

  // Arrow keys also click radio buttons, but only to look through the answers.
  form.addEventListener("keydown", (event) => { is_arrow_down = event.key.startsWith("Arrow"); });
  form.addEventListener("keyup", () => { is_arrow_down = false; });

  form.addEventListener("click", (event) => {
    const step = event.target.closest(".js-assessment-step");

    if (event.target.closest(".js-assessment-next")) {
      advance_from(step);
    } else if (event.target.type === "radio" && !is_arrow_down) {
      setTimeout(() => advance_from(step), ADVANCE_DELAY);
    }
  });

  // Enter in an answer submits the form, so it means Continue.
  form.addEventListener("submit", (event) => {
    event.preventDefault();
    advance_from(steps[index]);
  });

  // On the first question, Back is a normal link.
  back.addEventListener("click", (event) => {
    if (index === 0) return;
    event.preventDefault();
    go_to(index - 1);
  });

  // The browser must not check questions that are not on screen.
  form.noValidate = true;
  steps.forEach((step) => {
    const values = saved.answers[step.dataset.name] ?? [];
    get_inputs(step).forEach((input) => { input.checked = values.includes(input.value); });
    refresh_buttons(step);
  });
  show_step();
}

export function init_assessments() {
  const preview = is_preview();
  document.querySelectorAll(".js-assessment").forEach((form) => init_assessment(form, preview));
  if (preview) return;

  document.querySelectorAll(".js-assessment-exit").forEach((link) => link.addEventListener("click", clear_saved));
  if (document.querySelector(".js-assessment-complete")) clear_saved();
  document.querySelectorAll(".js-assessment-answers").forEach((input) => {
    const { answers } = read_saved();
    if (Object.keys(answers).length > 0) input.value = JSON.stringify(answers);
  });
  document.querySelectorAll(".js-assessment-prefill").forEach((link) => {
    link.addEventListener("click", () => prefill_answer(link));
  });
  refresh_assessment_links();
}
