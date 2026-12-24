// Positions a tooltip beside its trigger, and opens the hover kind on hover and keyboard focus.
// The click kind is a native popover, so the browser handles the toggle, Escape and outside clicks.
// Required hooks: .js-tooltip with popover and data-side, .js-tooltip-arrow inside it, and .js-tooltip-trigger
// with the ID "<tooltip ID>-trigger". The trigger has data-tooltip="<tooltip ID>" for hover, or popovertarget for click.
const GAP = 8;
const EDGE = 8;
const ARROW_SIZE = 8;
const ARROW_INSET = 8;
const OPEN_DELAY = 300;
// Long enough to move the pointer across the gap and onto the tooltip.
const CLOSE_DELAY = 150;

const OPPOSITE = { top: "bottom", bottom: "top", left: "right", right: "left" };

const trigger_positions = new WeakMap();
let hover_tooltip = null;
let hover_timer = 0;

function get_trigger(tooltip) {
  return document.getElementById(`${tooltip.id}-trigger`);
}

function clamp(value, min, max) {
  return Math.max(min, Math.min(value, max));
}

function pick_side(preferred, room) {
  const side = preferred in OPPOSITE ? preferred : "top";
  return room[side] < 0 && room[OPPOSITE[side]] >= 0 ? OPPOSITE[side] : side;
}

// The arrow keeps pointing at the trigger when the tooltip is pushed in from the edge of the screen.
function get_arrow_offset(trigger_center, tooltip_start, tooltip_size) {
  const max = tooltip_size - ARROW_SIZE - ARROW_INSET;
  return `${clamp(trigger_center - tooltip_start - ARROW_SIZE / 2, ARROW_INSET, max)}px`;
}

function position_tooltip(tooltip) {
  const trigger = get_trigger(tooltip)?.getBoundingClientRect();
  if (!trigger) return;

  trigger_positions.set(tooltip, { top: trigger.top, left: trigger.left });

  const { clientWidth, clientHeight } = document.documentElement;
  const { offsetWidth: width, offsetHeight: height } = tooltip;
  const center_x = trigger.left + trigger.width / 2;
  const center_y = trigger.top + trigger.height / 2;
  const side = pick_side(tooltip.dataset.side, {
    top: trigger.top - GAP - height - EDGE,
    bottom: clientHeight - EDGE - trigger.bottom - GAP - height,
    left: trigger.left - GAP - width - EDGE,
    right: clientWidth - EDGE - trigger.right - GAP - width,
  });
  const positions = {
    top: [trigger.top - GAP - height, center_x - width / 2],
    bottom: [trigger.bottom + GAP, center_x - width / 2],
    left: [center_y - height / 2, trigger.left - GAP - width],
    right: [center_y - height / 2, trigger.right + GAP],
  };
  const top = clamp(positions[side][0], EDGE, Math.max(EDGE, clientHeight - EDGE - height));
  const left = clamp(positions[side][1], EDGE, Math.max(EDGE, clientWidth - EDGE - width));

  tooltip.dataset.placement = side;
  tooltip.style.top = `${top}px`;
  tooltip.style.left = `${left}px`;

  const arrow = tooltip.querySelector(".js-tooltip-arrow");
  if (!arrow) return;

  const is_vertical = side === "top" || side === "bottom";
  arrow.style.left = is_vertical ? get_arrow_offset(center_x, left, width) : "";
  arrow.style.top = is_vertical ? "" : get_arrow_offset(center_y, top, height);
}

function has_trigger_moved(tooltip) {
  const trigger = get_trigger(tooltip)?.getBoundingClientRect();
  const position = trigger_positions.get(tooltip);
  if (!trigger || !position) return true;

  return Math.abs(trigger.top - position.top) > 1 || Math.abs(trigger.left - position.left) > 1;
}

function hide_hover_tooltip() {
  clearTimeout(hover_timer);
  if (hover_tooltip?.matches(":popover-open")) hover_tooltip.hidePopover();
  hover_tooltip = null;
}

function show_hover_tooltip(tooltip) {
  clearTimeout(hover_timer);
  if (hover_tooltip === tooltip) return;

  hide_hover_tooltip();
  if (!tooltip.isConnected || tooltip.matches(":popover-open")) return;

  tooltip.showPopover();
  position_tooltip(tooltip);
  hover_tooltip = tooltip;
}

// The hover tooltip that an element belongs to, as its trigger or as part of the tooltip itself.
function find_hover_tooltip(element) {
  if (!(element instanceof Element)) return null;

  const trigger = element.closest(".js-tooltip-trigger[data-tooltip]");
  return trigger ? document.getElementById(trigger.dataset.tooltip) : element.closest('.js-tooltip[popover="manual"]');
}

function init_hover_tooltips() {
  // A tap also sends pointer events. Touch screens have no hover, so those are skipped.
  document.addEventListener("pointerover", (event) => {
    const tooltip = find_hover_tooltip(event.target);
    if (!tooltip || event.pointerType === "touch" || find_hover_tooltip(event.relatedTarget) === tooltip) return;

    clearTimeout(hover_timer);
    if (hover_tooltip === tooltip) return;

    hide_hover_tooltip();
    hover_timer = setTimeout(() => show_hover_tooltip(tooltip), OPEN_DELAY);
  });

  document.addEventListener("pointerout", (event) => {
    const tooltip = find_hover_tooltip(event.target);
    if (!tooltip || find_hover_tooltip(event.relatedTarget) === tooltip) return;

    clearTimeout(hover_timer);
    if (hover_tooltip !== tooltip || get_trigger(tooltip)?.matches(":focus-visible")) return;
    hover_timer = setTimeout(hide_hover_tooltip, CLOSE_DELAY);
  });

  document.addEventListener("focusin", (event) => {
    const tooltip = find_hover_tooltip(event.target);
    if (tooltip && event.target.matches(":focus-visible")) show_hover_tooltip(tooltip);
  });

  document.addEventListener("focusout", (event) => {
    if (find_hover_tooltip(event.target)) hide_hover_tooltip();
  });

  // The button has done its job, so the hint is no longer needed. Capture phase, so it is gone before a dialog opens.
  document.addEventListener("click", (event) => {
    if (find_hover_tooltip(event.target)) hide_hover_tooltip();
  }, true);

  // Inside a dialog, the first Escape closes the tooltip and the second the dialog.
  document.addEventListener("keydown", (event) => {
    if (event.key !== "Escape" || !hover_tooltip) return;

    event.preventDefault();
    hide_hover_tooltip();
  }, true);
}

function init_click_tooltips() {
  const is_click_tooltip = (element) => element.matches?.('.js-tooltip[popover="auto"]');

  // Popover events do not bubble, so listen in the capture phase. The tooltip has no size before it opens,
  // so its position is set in the next frame, before it is painted.
  document.addEventListener("beforetoggle", (event) => {
    if (!is_click_tooltip(event.target) || event.newState !== "open") return;
    requestAnimationFrame(() => position_tooltip(event.target));
  }, true);

  // Focus moves to the tooltip, so screen readers read it and Tab goes on to a link inside.
  document.addEventListener("toggle", (event) => {
    if (!is_click_tooltip(event.target)) return;

    const is_open = event.newState === "open";
    get_trigger(event.target)?.setAttribute("aria-expanded", String(is_open));
    if (is_open) event.target.focus({ preventScroll: true });
  }, true);

  // The trigger is left out, because its own click closes the tooltip.
  document.addEventListener("focusin", (event) => {
    const tooltip = document.querySelector('.js-tooltip[popover="auto"]:popover-open');
    if (!tooltip || tooltip.contains(event.target) || get_trigger(tooltip)?.contains(event.target)) return;
    tooltip.hidePopover();
  });
}

export function init_tooltips() {
  init_hover_tooltips();
  init_click_tooltips();

  // A tooltip has a fixed position, so close it when its trigger moves away.
  const close_drifted_tooltips = () => {
    document.querySelectorAll(".js-tooltip:popover-open").forEach((tooltip) => {
      if (!has_trigger_moved(tooltip)) return;
      if (tooltip === hover_tooltip) hide_hover_tooltip();
      else tooltip.hidePopover();
    });
  };
  document.addEventListener("scroll", close_drifted_tooltips, true);
  window.addEventListener("resize", close_drifted_tooltips);
}
