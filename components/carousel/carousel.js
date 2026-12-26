// Moves a carousel by the items in view, and shows the buttons only when there is something to scroll to.
// Required hooks: .js-carousel around .js-carousel-list (scrolls, one child per item) and .js-carousel-buttons (hidden
// in the HTML) with .js-carousel-previous and .js-carousel-next inside.
const TOLERANCE = 2; // Browsers can stop a fraction of a pixel before the end.

function init_carousel(carousel) {
  const list = carousel.querySelector(".js-carousel-list");
  const buttons = carousel.querySelector(".js-carousel-buttons");
  const previous = carousel.querySelector(".js-carousel-previous");
  const next = carousel.querySelector(".js-carousel-next");

  function refresh() {
    const end = list.scrollWidth - list.clientWidth;
    const has_focus = buttons.contains(document.activeElement);

    buttons.hidden = end <= TOLERANCE;
    previous.disabled = list.scrollLeft <= TOLERANCE;
    next.disabled = list.scrollLeft >= end - TOLERANCE;

    // A button that turns off would drop the focus, so the other one takes it.
    if (has_focus && previous.disabled) next.focus();
    else if (has_focus && next.disabled) previous.focus();
  }

  // Whole items only, and always at least one.
  function move(direction) {
    const width = list.firstElementChild.getBoundingClientRect().width;
    const count = Math.max(1, Math.floor((list.clientWidth + TOLERANCE) / width));
    list.scrollBy({ left: direction * count * width });
  }

  previous.addEventListener("click", () => move(-1));
  next.addEventListener("click", () => move(1));
  list.addEventListener("scroll", refresh, { passive: true });
  new ResizeObserver(refresh).observe(list);
}

export function init_carousels() {
  document.querySelectorAll(".js-carousel").forEach((carousel) => {
    if (carousel.querySelector(".js-carousel-list").firstElementChild) init_carousel(carousel);
  });
}
