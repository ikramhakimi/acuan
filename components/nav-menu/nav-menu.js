// Closes a dropdown after one of its links is used. A link to a section on the same page does not load a new page,
// so the dropdown would stay open over it.
// Required hooks: .js-nav-menu-panel on a popover that holds links.
export function init_nav_menus() {
  document.addEventListener("click", (event) => {
    if (!(event.target instanceof Element)) return;

    event.target.closest("a")?.closest(".js-nav-menu-panel")?.hidePopover();
  });
}
