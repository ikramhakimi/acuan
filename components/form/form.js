// Checks a form when it is sent, then rechecks a field with an error as the person corrects it.
// Required hooks: .js-form, .js-form-summary (with -title, -list and -template inside), .js-field around each control
// and .js-field-error inside it. Rules come from HTML attributes such as required and type.
// Optional: data-error on a control, with the message to show instead of the browser's own. A message that a script set with
// setCustomValidity comes first.
function get_error_message(control) {
  if (control.validity.customError) return control.validationMessage;
  return control.dataset.error || control.validationMessage;
}

// Radio buttons share one field, so the group is marked instead of each button.
function get_marked_element(field, control) {
  return field.getAttribute("role") === "radiogroup" ? field : control;
}

function show_error(field, control) {
  const error = field.querySelector(".js-field-error");
  const marked = get_marked_element(field, control);
  const description_ids = new Set((marked.getAttribute("aria-describedby") ?? "").split(" ").filter(Boolean));

  error.textContent = get_error_message(control);
  error.hidden = false;
  description_ids.add(error.id);
  marked.setAttribute("aria-describedby", [...description_ids].join(" "));
  marked.setAttribute("aria-invalid", "true");
}

function clear_error(field, control) {
  const error = field.querySelector(".js-field-error");
  const marked = get_marked_element(field, control);
  const description_ids = (marked.getAttribute("aria-describedby") ?? "").split(" ").filter((id) => id && id !== error.id);

  error.textContent = "";
  error.hidden = true;
  marked.removeAttribute("aria-invalid");
  if (description_ids.length > 0) {
    marked.setAttribute("aria-describedby", description_ids.join(" "));
  } else {
    marked.removeAttribute("aria-describedby");
  }
}

// One invalid control per field, in page order. Takes a form, or a fieldset to check only a part of it.
export function check_fields(form) {
  const invalid_controls = new Map();

  for (const control of form.elements) {
    if (!control.willValidate) continue;

    const field = control.closest(".js-field");
    if (!field || invalid_controls.has(field)) continue;

    // Sends the browser's invalid event, so a closed collapse around the field opens.
    if (control.checkValidity()) {
      clear_error(field, control);
    } else {
      show_error(field, control);
      invalid_controls.set(field, control);
    }
  }

  return [...invalid_controls.values()];
}

function update_summary(form, invalid_controls) {
  const summary = form.querySelector(".js-form-summary");
  const template = summary.querySelector(".js-form-summary-template");
  const count = invalid_controls.length;

  const items = invalid_controls.map((control) => {
    const item = template.content.cloneNode(true);
    const link = item.querySelector("a");
    link.href = `#${control.id}`;
    link.textContent = get_error_message(control);
    return item;
  });

  summary.querySelector(".js-form-summary-title").textContent =
    count === 1 ? "Fix 1 field to continue" : `Fix ${count} fields to continue`;
  summary.querySelector(".js-form-summary-list").replaceChildren(...items);
  summary.hidden = count === 0;
  if (count > 0) summary.focus();
}

function recheck_field(event) {
  const control = event.target;
  const field = control.closest?.(".js-form .js-field");
  if (!field || !control.willValidate) return;
  if (get_marked_element(field, control).getAttribute("aria-invalid") !== "true") return;

  if (control.validity.valid) {
    clear_error(field, control);
  } else {
    show_error(field, control);
  }
}

export function init_forms() {
  // Turned off here, not in the HTML, so the browser still validates when JavaScript fails to load.
  document.querySelectorAll(".js-form").forEach((form) => {
    form.noValidate = true;
  });

  document.addEventListener("submit", (event) => {
    const form = event.target;
    if (!form.matches(".js-form") || event.submitter?.formNoValidate) return;

    const invalid_controls = check_fields(form);
    update_summary(form, invalid_controls);
    if (invalid_controls.length > 0) event.preventDefault();
  });

  document.addEventListener("input", recheck_field);
  document.addEventListener("change", recheck_field);
}
