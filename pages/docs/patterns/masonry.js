// Packs the items of a grid without empty space under the short ones. Items may span several columns.
// Required hook: .js-masonry on a grid. Every row becomes 1px high, and each item spans as many rows as it is tall.
// Without JavaScript it stays a normal grid. The observer also catches new fonts, sizes and spacing from the studio.
function init_wall(wall) {
  const items = [...wall.children];
  const gap = () => parseFloat(getComputedStyle(wall).columnGap) || 0;

  // Every item carries the gap below it. The margin takes that gap back from the last row.
  function set_span(item) {
    item.style.gridRowEnd = `span ${Math.ceil(item.offsetHeight + gap())}`;
    wall.style.marginBottom = `-${gap()}px`;
  }

  items.forEach(set_span);
  wall.style.rowGap = "0px";
  wall.style.gridAutoRows = "1px";
  wall.style.gridAutoFlow = "dense";

  const observer = new ResizeObserver((entries) => entries.forEach(({ target }) => set_span(target)));
  items.forEach((item) => observer.observe(item));
}

export function init_masonry() {
  document.querySelectorAll(".js-masonry").forEach(init_wall);
}
