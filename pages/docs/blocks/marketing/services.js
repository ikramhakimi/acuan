// Runs the Services block. Each part runs only when its hooks exist:
// Panels: .js-services-panels around .js-services-panel, each with one .js-services-panel-button. The open panel has
//         data-open. Without JavaScript the first panel stays open.
// Slider: .js-services-slider around a carousel and .js-services-progress (hidden in the HTML) with -progress-bar inside.
// Index:  .js-services-index around .js-services-index-item, each with one link, and .js-services-index-picture in the
//         same order. The chosen ones have data-active. Without JavaScript the first picture stays.
function init_panels(root) {
  const panels = [...root.querySelectorAll(".js-services-panel")];

  function open(active_panel) {
    panels.forEach((panel) => {
      const is_open = panel === active_panel;

      panel.toggleAttribute("data-open", is_open);
      panel.querySelector(".js-services-panel-button").setAttribute("aria-expanded", String(is_open));
    });
  }

  panels.forEach((panel) => {
    panel.querySelector(".js-services-panel-button").addEventListener("click", () => open(panel));
  });
}

function init_slider(root) {
  const progress = root.querySelector(".js-services-progress");
  const list = root.querySelector(".js-carousel-list");
  if (!progress || !list) return;

  const bar = progress.querySelector(".js-services-progress-bar");

  function refresh() {
    progress.hidden = list.scrollWidth <= list.clientWidth + 2;
    bar.style.width = `${(list.clientWidth / list.scrollWidth) * 100}%`;
    bar.style.translate = `${(list.scrollLeft / list.clientWidth) * 100}%`;
  }

  refresh();
  list.addEventListener("scroll", refresh, { passive: true });
  new ResizeObserver(refresh).observe(list);
}

function init_index(root) {
  const items = [...root.querySelectorAll(".js-services-index-item")];
  const pictures = [...root.querySelectorAll(".js-services-index-picture")];

  function show(active_index) {
    [items, pictures].forEach((group) => {
      group.forEach((element, index) => element.toggleAttribute("data-active", index === active_index));
    });
  }

  items.forEach((item, index) => {
    item.addEventListener("pointerenter", () => show(index));
    item.addEventListener("focusin", () => show(index));
  });
}

export function init_services() {
  document.querySelectorAll(".js-services-panels").forEach(init_panels);
  document.querySelectorAll(".js-services-slider").forEach(init_slider);
  document.querySelectorAll(".js-services-index").forEach(init_index);
}
