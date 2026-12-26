// Keeps the thumbnails and the count of a gallery in step with the picture in view, also after a swipe.
// Opening a picture at full size is in dialog.js and lightbox.js.
// Required hooks: .js-gallery around .js-gallery-list (scrolls, one child per picture) with .js-gallery-slide in each.
// With two or more pictures also .js-gallery-thumb (one per picture, in the same order) and .js-gallery-current.
function init_gallery(gallery) {
  const list = gallery.querySelector(".js-gallery-list");
  const slides = [...gallery.querySelectorAll(".js-gallery-slide")];
  const thumbs = [...gallery.querySelectorAll(".js-gallery-thumb")];
  const current = gallery.querySelector(".js-gallery-current");
  let active = 0;

  // Only the picture in view takes the Tab key. The thumbnails lead to the others.
  function refresh() {
    current.textContent = String(active + 1);
    thumbs.forEach((thumb, index) => thumb.setAttribute("aria-current", String(index === active)));
    slides.forEach((slide, index) => { slide.tabIndex = index === active ? 0 : -1; });
  }

  list.addEventListener("scroll", () => {
    if (list.clientWidth === 0) return;
    active = Math.min(slides.length - 1, Math.max(0, Math.round(list.scrollLeft / list.clientWidth)));
    refresh();
  }, { passive: true });

  thumbs.forEach((thumb, index) => {
    thumb.addEventListener("click", () => list.scrollTo({ left: index * list.clientWidth }));
  });

  refresh();
}

export function init_galleries() {
  document.querySelectorAll(".js-gallery").forEach((gallery) => {
    if (gallery.querySelector(".js-gallery-thumb")) init_gallery(gallery);
  });
}
