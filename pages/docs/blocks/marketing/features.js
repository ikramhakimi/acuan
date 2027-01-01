// Shows the picture of the open feature in the explorer view of the Features block.
// Required hooks: .js-features-explorer around an accordion and the pictures, and .js-features-picture on each picture,
// in the order of the accordion items.
// Without JavaScript the first picture stays. When every feature is closed, the last picture stays.
function show_picture(pictures, active_index) {
  pictures.forEach((picture, index) => {
    const is_active = index === active_index;

    picture.toggleAttribute("data-active", is_active);
    if (is_active) {
      picture.removeAttribute("aria-hidden");
    } else {
      picture.setAttribute("aria-hidden", "true");
    }
  });
}

export function init_features() {
  document.querySelectorAll(".js-features-explorer").forEach((root) => {
    const items = [...root.querySelectorAll("details")];
    const pictures = [...root.querySelectorAll(".js-features-picture")];

    items.forEach((item, index) => {
      item.addEventListener("toggle", () => {
        if (item.open) show_picture(pictures, index);
      });
    });
  });
}
