// Runs the three steps of the form in hero 2. Nothing is sent: the last step shows a thank-you message.
// Hooks: .js-lead > .js-lead-step (in order), .js-lead-error, .js-lead-progress, .js-lead-count, .js-lead-back,
// .js-lead-next, .js-lead-note, .js-lead-foot, .js-lead-done, .js-lead-name.
(() => {
  const form = document.querySelector(".js-lead");
  const get = (name) => form.querySelector(`.js-lead-${name}`);
  const steps = [...form.querySelectorAll(".js-lead-step")];
  const progress = [...form.querySelectorAll(".js-lead-progress")];
  let current = 0;

  const is_phone = (value) => /^(\+?60|0)1\d{8,9}$/.test(value.replace(/[\s-]/g, ""));

  const rules = {
    name: (value) => (value.trim() ? "" : "Enter your name."),
    phone: (value) => (is_phone(value) ? "" : "Enter a Malaysian mobile number, such as 012-345 6789."),
  };

  function show(index) {
    current = index;
    steps.forEach((step, position) => { step.hidden = position !== index; });
    progress.forEach((item, position) => item.classList.toggle("is-done", position <= index));
    get("count").textContent = index + 1;
    get("back").hidden = index === 0;
    get("note").hidden = index !== 0;
    get("next").textContent = index === steps.length - 1 ? "Send to Doctor" : "Continue";
  }

  function check_choice(step) {
    const is_valid = Boolean(step.querySelector(":checked"));
    step.querySelector(".js-lead-error").textContent = is_valid ? "" : "Pick at least one answer to continue.";
    if (!is_valid) step.querySelector("input").focus();
    return is_valid;
  }

  function check_field(input) {
    const message = rules[input.name](input.value);
    input.setAttribute("aria-invalid", String(message !== ""));
    form.querySelector(`#${input.id}-error`).textContent = message;
    return message === "";
  }

  function check_fields(step) {
    const wrong = [...step.querySelectorAll("input")].filter((input) => !check_field(input));
    wrong[0]?.focus();
    return wrong.length === 0;
  }

  function finish() {
    steps.forEach((step) => { step.hidden = true; });
    get("foot").hidden = true;
    get("name").textContent = form.elements.name.value.trim();
    get("done").hidden = false;
    get("done").focus({ preventScroll: true });
  }

  form.addEventListener("submit", (event) => {
    event.preventDefault();
    const step = steps[current];
    const is_last = current === steps.length - 1;
    if (!(is_last ? check_fields(step) : check_choice(step))) return;
    if (is_last) {
      finish();
      return;
    }
    show(current + 1);
    steps[current].focus({ preventScroll: true });
  });

  get("back").addEventListener("click", () => {
    show(current - 1);
    steps[current].focus({ preventScroll: true });
  });

  // An error goes away as soon as the answer is right, not before the first try.
  form.addEventListener("input", ({ target }) => {
    if (target.getAttribute("aria-invalid") === "true") check_field(target);
    const error = target.closest(".js-lead-step").querySelector(".js-lead-error");
    if (error?.textContent && target.checked) error.textContent = "";
  });
})();
