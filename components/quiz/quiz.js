// Shows one question at a time, checks it before moving on, and sends the form from the last question.
// Required hooks: .js-quiz on the form, .js-quiz-question on each fieldset with data-name and .js-quiz-error inside,
// .js-quiz-progress with -progress-text inside, and the buttons .js-quiz-next, -submit, -skip and -previous.
// Optional: data-required and data-show-when on a question, .js-quiz-other for the text of a person's own answer,
// .js-quiz-step in a progress bar, data-start and data-lock-next on the form.
// Events on the form:
//   quiz-check  before leaving a question. Call event.detail.set_error("message") to stop.
//   quiz-change after the question or its status changes: { name, status, current, total }.
function get_controls(question) {
  return [...question.querySelectorAll("input:not(.js-quiz-other)")];
}

function get_values(question) {
  return get_controls(question)
    .filter((control) => (control.type === "text" ? control.value.trim() !== "" : control.checked))
    .map((control) => control.value);
}

// The text of a person's own answer, or null when that answer is not chosen.
function get_other_text(question) {
  return question.querySelector("[data-other]")?.checked ? question.querySelector(".js-quiz-other") : null;
}

function has_empty_other(question) {
  return get_other_text(question)?.value.trim() === "";
}

function is_answered(question) {
  return get_values(question).length > 0 && !has_empty_other(question);
}

function get_missing_message(question) {
  const [control] = get_controls(question);
  let message = "Choose an answer";

  if (has_empty_other(question) || control.type === "text") message = "Enter your answer";
  else if (control.type === "checkbox") message = "Choose at least one answer";

  return "required" in question.dataset ? `${message}.` : `${message}, or skip this question.`;
}

// Radio buttons are marked as a group. Other controls are marked one by one.
function set_error(question, message) {
  const error = question.querySelector(".js-quiz-error");
  const marked = question.getAttribute("role") === "radiogroup" ? [question] : get_controls(question);
  const other = question.querySelector(".js-quiz-other");

  error.textContent = message;
  error.hidden = message === "";
  marked.forEach((element) => element.removeAttribute("aria-invalid"));
  other?.removeAttribute("aria-invalid");
  if (message === "") return;

  marked.forEach((element) => element.setAttribute("aria-invalid", "true"));
  if (has_empty_other(question)) other.setAttribute("aria-invalid", "true");
}

function focus_answer(question) {
  const controls = get_controls(question).filter((control) => !control.disabled);
  const target = has_empty_other(question)
    ? get_other_text(question)
    : controls.find((control) => control.checked) ?? controls[0];

  target?.focus();
}

function clear_answers(question) {
  question.querySelectorAll("input").forEach((control) => {
    if (control.type === "text") control.value = "";
    else control.checked = false;
  });
}

function setup_quiz(quiz) {
  const questions = [...quiz.querySelectorAll(".js-quiz-question")];
  const progress = quiz.querySelector(".js-quiz-progress");
  const buttons = Object.fromEntries(
    ["next", "submit", "skip", "previous"].map((name) => [name, quiz.querySelector(`.js-quiz-${name}`)]),
  );
  const skipped = new Set();
  let active = questions.find((question) => "active" in question.dataset);
  let last_change = "";

  if (!active) return;

  function get_status(question) {
    if (skipped.has(question)) return "skipped";
    return is_answered(question) ? "answered" : "unanswered";
  }

  // A disabled fieldset is not sent. A condition can depend on a question that has a condition itself.
  function get_shown() {
    const shown = new Map();

    questions.forEach((question) => {
      const condition = question.dataset.showWhen ? JSON.parse(question.dataset.showWhen) : null;
      const source = condition && shown.get(condition.question);
      const is_shown = !condition || Boolean(source && get_values(source).some((value) => condition.values.includes(value)));

      question.disabled = !is_shown;
      if (is_shown) shown.set(question.dataset.name, question);
    });

    return [...shown.values()];
  }

  function refresh() {
    const shown = get_shown();
    if (!shown.includes(active)) active = shown[0];

    const total = shown.length;
    const current = shown.indexOf(active) + 1;
    const is_last = current === total;
    const status = get_status(active);
    const is_locked = "lockNext" in quiz.dataset && status === "unanswered";
    const text = `Question ${current} of ${total}`;

    questions.forEach((question) => question.toggleAttribute("data-active", question === active));
    quiz.querySelectorAll(".js-quiz-other").forEach((input) => {
      input.disabled = !get_other_text(input.closest(".js-quiz-question"));
    });

    progress.setAttribute("aria-valuemax", total);
    progress.setAttribute("aria-valuenow", current);
    progress.setAttribute("aria-valuetext", text);
    progress.querySelector(".js-quiz-progress-text").textContent = text;
    progress.querySelectorAll(".js-quiz-step").forEach((step, index) => {
      step.hidden = index >= total;
      step.toggleAttribute("data-done", index < current);
    });

    buttons.next.toggleAttribute("data-active", !is_last);
    buttons.submit.toggleAttribute("data-active", is_last);
    buttons.skip.toggleAttribute("data-active", !("required" in active.dataset));
    buttons.previous.toggleAttribute("data-active", current > 1);
    buttons.next.disabled = is_locked;
    buttons.submit.disabled = is_locked;

    const detail = { name: active.dataset.name, status, current, total };
    const change = JSON.stringify(detail);
    if (change === last_change) return;
    last_change = change;
    quiz.dispatchEvent(new CustomEvent("quiz-change", { bubbles: true, detail }));
  }

  function show(question) {
    active = question;
    refresh();
  }

  function move(offset) {
    const shown = get_shown();
    const target = shown[shown.indexOf(active) + offset];
    if (!target) return;

    show(target);
    target.focus();
  }

  function check(question) {
    let message = get_status(question) === "unanswered" ? get_missing_message(question) : "";

    if (message === "") {
      const detail = {
        name: question.dataset.name,
        values: get_values(question),
        data: new FormData(quiz),
        set_error: (text) => { message = text; },
      };
      quiz.dispatchEvent(new CustomEvent("quiz-check", { bubbles: true, detail }));
    }

    set_error(question, message);
    return message === "";
  }

  function go_next() {
    if (check(active)) move(1);
    else focus_answer(active);
  }

  function skip() {
    clear_answers(active);
    set_error(active, "");
    skipped.add(active);
    refresh();

    if (get_shown().at(-1) === active) quiz.requestSubmit(buttons.submit);
    else move(1);
  }

  function handle_answer(event) {
    const question = event.target.closest(".js-quiz-question");
    if (!question) return;

    skipped.delete(question);
    set_error(question, "");
    refresh();

    // After a click, typing can start at once. Arrow keys must stay on the radio buttons.
    const chose_other = event.type === "change" && "other" in event.target.dataset && event.target.checked;
    if (chose_other && !event.target.matches(":focus-visible")) get_other_text(question).focus();
  }

  // Pressing Enter in an answer also submits, so before the last question it means Next.
  function handle_submit(event) {
    const shown = get_shown();

    if (active !== shown.at(-1)) {
      event.preventDefault();
      if (!buttons.next.disabled) go_next();
      return;
    }

    const invalid_question = shown.find((question) => !check(question));
    if (!invalid_question) return;

    event.preventDefault();
    show(invalid_question);
    focus_answer(invalid_question);
  }

  // Turned off here, not in the HTML, so the browser still validates when JavaScript is off.
  quiz.noValidate = true;
  questions.forEach((question) => set_error(question, question.querySelector(".js-quiz-error").textContent));

  buttons.next.addEventListener("click", go_next);
  buttons.previous.addEventListener("click", () => move(-1));
  buttons.skip.addEventListener("click", skip);
  quiz.addEventListener("input", handle_answer);
  quiz.addEventListener("change", handle_answer);
  quiz.addEventListener("submit", handle_submit);

  // The browser puts the first answers back after this event.
  quiz.addEventListener("reset", () => setTimeout(() => {
    skipped.clear();
    questions.forEach((question) => set_error(question, ""));
    show(questions.find((question) => question.dataset.name === quiz.dataset.start));
  }));

  // The browser can restore answers when people come back to the page.
  window.addEventListener("pageshow", refresh);
  refresh();
}

export function init_quizzes() {
  document.querySelectorAll(".js-quiz").forEach(setup_quiz);
}
