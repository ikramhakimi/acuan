// Positions a menu beside its trigger and adds arrow keys, Home, End and type-to-find.
// The native popover handles Escape, outside clicks and stacking, so a menu also works inside a dialog.
// A preview is a .js-menu without popover: it has the same keys, and never closes.
// Required hooks: .js-menu-trigger with popovertarget, .js-menu with popover, .js-menu-item on each item.
const GAP = 4;
const EDGE = 8;

let search_text = "";
let search_timer = 0;
let trigger_position = { top: 0, left: 0 };

function get_trigger(menu) {
  return document.querySelector(`.js-menu-trigger[popovertarget="${CSS.escape(menu.id)}"]`);
}

function get_items(menu) {
  return [...menu.querySelectorAll(".js-menu-item")];
}

function clamp(value, max) {
  return Math.max(EDGE, Math.min(value, max));
}

// Runs once before the menu shows, when its size is still 0, and again with the real size.
function position_menu(menu) {
  const trigger = get_trigger(menu)?.getBoundingClientRect();
  if (!trigger) return;

  trigger_position = { top: trigger.top, left: trigger.left };

  const { clientWidth, clientHeight } = document.documentElement;
  const { offsetWidth: width, offsetHeight: height } = menu;
  const below = trigger.bottom + GAP;
  const above = trigger.top - GAP - height;
  const top = below + height > clientHeight - EDGE && above >= EDGE ? above : below;
  const left = menu.dataset.align === "end" ? trigger.right - width : trigger.left;

  menu.style.top = `${clamp(top, clientHeight - EDGE - height)}px`;
  menu.style.left = `${clamp(left, clientWidth - EDGE - width)}px`;
}

function has_trigger_moved(menu) {
  const trigger = get_trigger(menu)?.getBoundingClientRect();
  if (!trigger) return true;

  return Math.abs(trigger.top - trigger_position.top) > 1 || Math.abs(trigger.left - trigger_position.left) > 1;
}

function find_by_text(items, key) {
  clearTimeout(search_timer);
  search_timer = setTimeout(() => { search_text = ""; }, 500);
  search_text += key.toLowerCase();

  return items.find((item) => item.textContent.trim().toLowerCase().startsWith(search_text));
}

function close_menu(menu) {
  if (!menu.popover) return;

  menu.hidePopover();
  get_trigger(menu)?.focus();
}

function handle_menu_key(event, menu) {
  const items = get_items(menu);
  const index = items.indexOf(document.activeElement);
  const is_character = event.key.length === 1 && event.key !== " " && !event.ctrlKey && !event.metaKey && !event.altKey;
  const targets = {
    ArrowDown: items[(index + 1) % items.length],
    ArrowUp: items[(Math.max(index, 0) - 1 + items.length) % items.length],
    Home: items[0],
    End: items[items.length - 1],
  };

  // Focus returns to the trigger, then the browser moves on from there.
  if (event.key === "Tab") {
    close_menu(menu);
    return;
  }

  const target = targets[event.key] ?? (is_character ? find_by_text(items, event.key) : null);
  if (!target) return;

  event.preventDefault();
  target.focus();
}

function select_item(item, menu) {
  if (item.getAttribute("role") === "menuitemradio") {
    get_items(menu).forEach((option) => {
      if (option.hasAttribute("aria-checked")) option.setAttribute("aria-checked", String(option === item));
    });
  }

  close_menu(menu);
}

// Call before init_dialogs(): an item can open a dialog, and the trigger needs focus first to get it back later.
export function init_menus() {
  // Popover events do not bubble, so listen in the capture phase.
  document.addEventListener("beforetoggle", (event) => {
    if (event.target.matches?.(".js-menu") && event.newState === "open") position_menu(event.target);
  }, true);

  document.addEventListener("toggle", (event) => {
    const menu = event.target;
    if (!menu.matches?.(".js-menu")) return;

    const is_open = event.newState === "open";
    get_trigger(menu)?.setAttribute("aria-expanded", String(is_open));
    if (!is_open) return;

    position_menu(menu);
    const items = get_items(menu);
    (items.find((item) => item.getAttribute("aria-checked") === "true") ?? items[0])?.focus({ preventScroll: true });
  }, true);

  document.addEventListener("keydown", (event) => {
    if (!(event.target instanceof Element)) return;

    const menu = event.target.closest(".js-menu");
    if (menu) {
      handle_menu_key(event, menu);
      return;
    }

    const trigger = event.target.closest(".js-menu-trigger");
    if (trigger && event.key === "ArrowDown") {
      event.preventDefault();
      document.getElementById(trigger.getAttribute("popovertarget"))?.showPopover();
    }
  });

  document.addEventListener("click", (event) => {
    if (!(event.target instanceof Element)) return;

    const item = event.target.closest(".js-menu-item");
    if (item) select_item(item, item.closest(".js-menu"));
  });

  // The menu has a fixed position, so close it when its trigger moves away. A scroll event can also arrive late,
  // from before the menu opened. The trigger has not moved then, so the menu stays open.
  const close_drifted_menu = () => {
    const menu = document.querySelector(".js-menu:popover-open");
    if (menu && has_trigger_moved(menu)) menu.hidePopover();
  };
  document.addEventListener("scroll", close_drifted_menu, true);
  window.addEventListener("resize", close_drifted_menu);
}
