// Moves between the items of a lightbox. Opening, closing and pausing on close are in dialog.js.
// Required hooks: .js-lightbox on the dialog, or on a preview in the page, and .js-lightbox-item on each item. With two or more items also
// .js-lightbox-previous, -next, -thumb (one per item, in the same order), -current and -status.
// Optional: data-lightbox-index on an opener, counted from 0, picks the first item to show.
function get_items(lightbox) {
  return [...lightbox.querySelectorAll(".js-lightbox-item")];
}

function get_active_index(lightbox) {
  return get_items(lightbox).findIndex((item) => !item.hidden);
}

// Goes round: after the last item comes the first.
function show_item(lightbox, index) {
  const items = get_items(lightbox);
  if (items.length < 2) return;

  const active = (index + items.length) % items.length;

  items.forEach((item, position) => {
    item.hidden = position !== active;
    if (item.hidden) item.querySelector("video")?.pause();
  });

  lightbox.querySelectorAll(".js-lightbox-thumb").forEach((thumb, position) => {
    thumb.setAttribute("aria-current", String(position === active));
    if (position === active) thumb.scrollIntoView({ block: "nearest", inline: "nearest" });
  });

  lightbox.querySelector(".js-lightbox-current").textContent = String(active + 1);
  lightbox.querySelector(".js-lightbox-status").textContent = items[active].dataset.label;
}

export function init_lightboxes() {
  document.addEventListener("click", (event) => {
    if (!(event.target instanceof Element)) return;

    const opener = event.target.closest(".js-dialog-open");
    if (opener) {
      const target = document.getElementById(opener.dataset.dialog);
      if (target?.matches(".js-lightbox")) show_item(target, Number(opener.dataset.lightboxIndex) || 0);
      return;
    }

    const lightbox = event.target.closest(".js-lightbox");
    if (!lightbox) return;

    const thumb = event.target.closest(".js-lightbox-thumb");
    if (thumb) {
      show_item(lightbox, [...lightbox.querySelectorAll(".js-lightbox-thumb")].indexOf(thumb));
    } else if (event.target.closest(".js-lightbox-previous")) {
      show_item(lightbox, get_active_index(lightbox) - 1);
    } else if (event.target.closest(".js-lightbox-next")) {
      show_item(lightbox, get_active_index(lightbox) + 1);
    }
  });

  // In a video the arrow keys move through the video instead.
  document.addEventListener("keydown", (event) => {
    if (event.key !== "ArrowLeft" && event.key !== "ArrowRight") return;
    if (event.ctrlKey || event.metaKey || event.altKey || event.shiftKey) return;
    if (!(event.target instanceof Element) || event.target.closest("video")) return;

    const lightbox = event.target.closest(".js-lightbox");
    if (!lightbox) return;

    event.preventDefault();
    show_item(lightbox, get_active_index(lightbox) + (event.key === "ArrowLeft" ? -1 : 1));
  });
}
