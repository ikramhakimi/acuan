// Shows or hides the text of a password field. Hides it again when the form is sent or reset, and when the page is left.
// Required hooks: .js-input-password around .js-input-group-control (password input), .js-input-password-toggle (button
// with an icon) and .js-input-password-icon (template with the icon for the other state).
const TOGGLE = ".js-input-password-toggle";

function set_visible(root, is_visible) {
  const control = root.querySelector(".js-input-group-control");
  const toggle = root.querySelector(TOGGLE);
  if ((control.type === "text") === is_visible) return;

  // Changing the type can move the cursor to the start.
  const { selectionStart, selectionEnd, selectionDirection } = control;
  control.type = is_visible ? "text" : "password";
  if (document.activeElement === control) control.setSelectionRange(selectionStart, selectionEnd, selectionDirection);

  // The icon in the button and the one in the template trade places.
  const { content } = root.querySelector(".js-input-password-icon");
  const icon = toggle.querySelector("svg");
  icon.replaceWith(content.firstElementChild);
  content.append(icon);
  toggle.setAttribute("aria-pressed", String(is_visible));
}

function hide_all(controls) {
  for (const control of controls) {
    const root = control.closest(".js-input-password");
    if (root) set_visible(root, false);
  }
}

export function init_input_passwords() {
  document.addEventListener("click", (event) => {
    const toggle = event.target.closest?.(TOGGLE);
    if (toggle) set_visible(toggle.closest(".js-input-password"), toggle.getAttribute("aria-pressed") !== "true");
  });

  // Keeps focus in the field while the button is clicked, so typing can go on.
  document.addEventListener("mousedown", (event) => {
    if (event.target.closest?.(TOGGLE)) event.preventDefault();
  });

  // A sent password must not be in a text field, because browsers remember those as suggestions.
  document.addEventListener("submit", (event) => hide_all(event.target.elements));
  document.addEventListener("reset", (event) => hide_all(event.target.elements));
  window.addEventListener("pagehide", () => hide_all(document.querySelectorAll(".js-input-password .js-input-group-control")));
}
