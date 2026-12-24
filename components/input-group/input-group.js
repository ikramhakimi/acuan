// Clicking an icon, text or empty space in an input group focuses its control, as in a plain input.
// Required hooks: .js-input-group on the box, .js-input-group-control on the input or textarea inside it.
export function init_input_groups() {
  document.addEventListener("click", (event) => {
    if (!(event.target instanceof Element)) return;

    const group = event.target.closest(".js-input-group");
    // Popovers in the group, such as a menu, are inside it in the HTML but not on the screen.
    if (!group || event.target.closest("a, button, input, textarea, select, label, [popover]")) return;
    // Selecting text such as “https://” to copy it keeps the selection.
    if (window.getSelection()?.toString()) return;

    group.querySelector(".js-input-group-control")?.focus();
  });
}
