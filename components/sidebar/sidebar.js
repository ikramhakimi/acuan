// Collapses the sidebar column. Below lg the browser opens the panel as a popover, without this file.
// Required hooks: .js-sidebar around the layout, .js-sidebar-toggle with aria-controls="<panel ID>" on the button for
// the column, .js-sidebar-open on the button for the popover, .js-sidebar-item with data-label on each row and
// .js-sidebar-parent on rows with a nested list.
// The layout has data-collapsed while collapsed. Optional: data-cookie saves the state, data-shortcut adds Ctrl/Cmd+B.
const COOKIE_DAYS = 365;

function get_panel(sidebar) {
  return sidebar.querySelector("[popover]");
}

function is_visible(element) {
  return Boolean(element?.getClientRects().length);
}

// Only the icon state keeps its rows in view while collapsed, so only there a row needs its name on hover.
function sync_titles(sidebar) {
  const is_collapsed = sidebar.hasAttribute("data-collapsed");

  sidebar.querySelectorAll(".js-sidebar-item").forEach((item) => {
    if (is_collapsed) item.title = item.dataset.label;
    else item.removeAttribute("title");
  });
}

function set_collapsed(sidebar, is_collapsed) {
  const toggle = sidebar.querySelector(".js-sidebar-toggle");
  const { cookie } = sidebar.dataset;

  sidebar.toggleAttribute("data-collapsed", is_collapsed);
  toggle?.setAttribute("aria-expanded", String(!is_collapsed));
  sync_titles(sidebar);

  if (cookie) {
    const state = is_collapsed ? "collapsed" : "expanded";
    document.cookie = `${encodeURIComponent(cookie)}=${state}; path=/; max-age=${COOKIE_DAYS * 86400}; samesite=lax`;
  }
}

function toggle_sidebar(sidebar) {
  const panel = get_panel(sidebar);
  const toggle = sidebar.querySelector(".js-sidebar-toggle");

  if (is_visible(sidebar.querySelector(".js-sidebar-open"))) {
    panel.togglePopover();
    return;
  }
  if (!is_visible(toggle)) return;

  // The shortcut can hide the element that has focus.
  if (panel.contains(document.activeElement)) toggle.focus();
  set_collapsed(sidebar, !sidebar.hasAttribute("data-collapsed"));
}

export function init_sidebars() {
  document.querySelectorAll(".js-sidebar[data-collapsed]").forEach(sync_titles);

  document.addEventListener("click", (event) => {
    if (!(event.target instanceof Element)) return;

    const sidebar = event.target.closest(".js-sidebar");
    if (!sidebar) return;

    if (event.target.closest(".js-sidebar-toggle")) {
      toggle_sidebar(sidebar);
      return;
    }

    const item = event.target.closest(".js-sidebar-item");
    if (!item) return;

    // A link to the same page does not reload it, so the open panel would stay in the way.
    const panel = get_panel(sidebar);
    if (panel.matches(":popover-open")) {
      if (item.matches("a")) panel.hidePopover();
      return;
    }

    // As icons there is no room for a nested list, so its parent opens the sidebar first.
    if (item.matches(".js-sidebar-parent") && sidebar.hasAttribute("data-collapsed")) {
      event.preventDefault();
      item.closest("details").open = true;
      set_collapsed(sidebar, false);
    }
  });

  document.addEventListener("keydown", (event) => {
    if (event.key.toLowerCase() !== "b" || !(event.ctrlKey || event.metaKey) || event.shiftKey || event.altKey) return;
    // In an editor this shortcut means bold. A modal dialog blocks the sidebar behind it.
    if (event.target instanceof HTMLElement && event.target.isContentEditable) return;
    if (document.querySelector("dialog:modal")) return;

    const sidebar = document.querySelector(".js-sidebar[data-shortcut]");
    if (!sidebar) return;

    event.preventDefault();
    if (!event.repeat) toggle_sidebar(sidebar);
  });

  // The browser returns focus for the first open popover only, so a menu inside the open panel needs help.
  document.addEventListener("toggle", (event) => {
    const menu = event.target;
    if (event.newState !== "closed" || !menu.matches?.(".js-sidebar .js-menu")) return;
    // While the menu fades out, focus is still inside it.
    if (document.activeElement !== document.body && !menu.contains(document.activeElement)) return;

    const trigger = document.querySelector(`[popovertarget="${CSS.escape(menu.id)}"]`);
    if (is_visible(trigger)) trigger.focus({ preventScroll: true });
  }, true);

  // An open popover stays above the page when the screen grows and the panel becomes a column.
  window.addEventListener("resize", () => {
    const panel = document.querySelector(".js-sidebar > [popover]:popover-open");
    if (panel && !is_visible(panel.closest(".js-sidebar").querySelector(".js-sidebar-open"))) panel.hidePopover();
  });
}
