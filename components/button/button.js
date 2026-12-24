// Loading state: the button keeps focus but ignores clicks, so a form cannot be sent twice.
// Required hook: .js-button on the button. A submit button starts loading when its form is sent.
export function set_button_loading(button, is_loading) {
  if (is_loading) {
    button.setAttribute("aria-disabled", "true");
    button.setAttribute("aria-busy", "true");
    return;
  }

  button.removeAttribute("aria-disabled");
  button.removeAttribute("aria-busy");
}

export function init_buttons() {
  // Capture phase, so this runs before other click handlers. Pressing Enter in a field also clicks the button.
  document.addEventListener("click", (event) => {
    if (!(event.target instanceof Element)) return;
    if (!event.target.closest('.js-button[aria-busy="true"]')) return;

    event.preventDefault();
    event.stopImmediatePropagation();
  }, true);

  document.addEventListener("submit", (event) => {
    const button = event.submitter;
    const stays_on_page = event.target.getAttribute("method") === "dialog" || event.target.target === "_blank";

    if (event.defaultPrevented || stays_on_page || !button?.matches(".js-button")) return;
    set_button_loading(button, true);
  });

  // The Back button can restore the page exactly as it was left, still loading.
  window.addEventListener("pageshow", (event) => {
    if (!event.persisted) return;
    document.querySelectorAll('.js-button[aria-busy="true"]').forEach((button) => set_button_loading(button, false));
  });
}
