// Opens one panel at a time in the panels view of the Services block.
// Required hooks: .js-services-panels around .js-services-panel, each with one .js-services-panel-button.
// The open panel has data-open. Without JavaScript the first panel stays open.
function open_panel(panels, active_panel) {
  panels.forEach((panel) => {
    const is_open = panel === active_panel;

    panel.toggleAttribute("data-open", is_open);
    panel.querySelector(".js-services-panel-button").setAttribute("aria-expanded", String(is_open));
  });
}

export function init_services() {
  document.querySelectorAll(".js-services-panels").forEach((root) => {
    const panels = [...root.querySelectorAll(".js-services-panel")];

    panels.forEach((panel) => {
      panel.querySelector(".js-services-panel-button").addEventListener("click", () => open_panel(panels, panel));
    });
  });
}
