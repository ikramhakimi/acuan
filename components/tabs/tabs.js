// Shows one panel at a time. Arrow keys, Home and End move between tabs and select the one they reach.
// Required hooks: .js-tabs-list around the tabs, .js-tabs-tab with aria-controls="<panel ID>" on each tab.
const FOCUSABLE = 'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), summary, [tabindex="0"]';

function get_tabs(tab) {
  return [...tab.closest(".js-tabs-list").querySelectorAll(".js-tabs-tab")];
}

function get_panel(tab) {
  return document.getElementById(tab.getAttribute("aria-controls"));
}

function select_tab(selected) {
  get_tabs(selected).forEach((tab) => {
    const is_selected = tab === selected;
    const panel = get_panel(tab);

    tab.setAttribute("aria-selected", String(is_selected));
    tab.tabIndex = is_selected ? 0 : -1;
    if (panel) panel.hidden = !is_selected;
  });
}

export function init_tabs() {
  // A panel with only text needs focus of its own, so the Tab key does not skip it.
  document.querySelectorAll(".js-tabs-tab").forEach((tab) => {
    const panel = get_panel(tab);
    if (panel && !panel.querySelector(FOCUSABLE)) panel.tabIndex = 0;
  });

  document.addEventListener("click", (event) => {
    if (!(event.target instanceof Element)) return;

    const tab = event.target.closest(".js-tabs-tab");
    if (tab) select_tab(tab);
  });

  document.addEventListener("keydown", (event) => {
    if (!(event.target instanceof Element) || !event.target.matches(".js-tabs-tab")) return;
    if (event.ctrlKey || event.metaKey || event.altKey) return;

    const tabs = get_tabs(event.target);
    const index = tabs.indexOf(event.target);
    const targets = {
      ArrowRight: tabs[(index + 1) % tabs.length],
      ArrowLeft: tabs[(index - 1 + tabs.length) % tabs.length],
      Home: tabs[0],
      End: tabs[tabs.length - 1],
    };

    const target = targets[event.key];
    if (!target) return;

    event.preventDefault();
    select_tab(target);
    target.focus();
  });
}
