// Closes a dropdown after one of its links is used. A link to a section on the same page does not load a new page,
// so the dropdown would stay open over it.
// Required hooks: .js-nav-menu-panel on a popover that holds links.
// Pictures: .js-nav-menu-preview around links with data-picture and .js-nav-menu-picture images with the same value.
// The picture follows the link under the pointer or with focus, and stays on the last one. Also works outside a panel.
function show_picture(event) {
  const link = event.target instanceof Element ? event.target.closest("a[data-picture]") : null;
  const preview = link?.closest(".js-nav-menu-preview");
  if (!preview || link.hasAttribute("data-active")) return;

  preview.querySelectorAll("a[data-picture]").forEach((other) => other.toggleAttribute("data-active", other === link));
  preview.querySelectorAll(".js-nav-menu-picture").forEach((picture) => {
    picture.toggleAttribute("data-active", picture.dataset.picture === link.dataset.picture);
  });
}

export function init_nav_menus() {
  document.addEventListener("click", (event) => {
    if (!(event.target instanceof Element)) return;

    event.target.closest("a")?.closest(".js-nav-menu-panel")?.hidePopover();
  });

  document.addEventListener("pointerover", show_picture);
  document.addEventListener("focusin", show_picture);
}
