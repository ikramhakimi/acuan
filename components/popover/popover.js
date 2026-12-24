// Positions a popover beside its trigger and moves focus into it.
// The native popover handles the toggle, Escape, outside clicks and returning focus to the trigger.
// Required hooks: .js-popover with popover, data-side and data-align, and a trigger with the ID "<popover ID>-trigger".
const GAP = 4;
const EDGE = 8;

const OPPOSITE = { top: "bottom", bottom: "top", left: "right", right: "left" };

function get_trigger(popover) {
  return document.getElementById(`${popover.id}-trigger`);
}

function clamp(value, max) {
  return Math.max(EDGE, Math.min(value, max));
}

// The other side is used only when the preferred one has no room and the other one does.
function pick_side(preferred, room) {
  const side = preferred in OPPOSITE ? preferred : "bottom";
  return room[side] < 0 && room[OPPOSITE[side]] >= 0 ? OPPOSITE[side] : side;
}

function get_aligned_start(align, trigger_start, trigger_size, size) {
  if (align === "end") return trigger_start + trigger_size - size;
  if (align === "center") return trigger_start + (trigger_size - size) / 2;
  return trigger_start;
}

function position_popover(popover) {
  const trigger = get_trigger(popover)?.getBoundingClientRect();
  if (!trigger) return;

  const { clientWidth, clientHeight } = document.documentElement;
  const { offsetWidth: width, offsetHeight: height } = popover;
  const { align } = popover.dataset;
  const side = pick_side(popover.dataset.side, {
    top: trigger.top - GAP - height - EDGE,
    bottom: clientHeight - EDGE - trigger.bottom - GAP - height,
    left: trigger.left - GAP - width - EDGE,
    right: clientWidth - EDGE - trigger.right - GAP - width,
  });
  const aligned_left = get_aligned_start(align, trigger.left, trigger.width, width);
  const aligned_top = get_aligned_start(align, trigger.top, trigger.height, height);
  const [top, left] = {
    top: [trigger.top - GAP - height, aligned_left],
    bottom: [trigger.bottom + GAP, aligned_left],
    left: [aligned_top, trigger.left - GAP - width],
    right: [aligned_top, trigger.right + GAP],
  }[side];

  popover.style.top = `${clamp(top, clientHeight - EDGE - height)}px`;
  popover.style.left = `${clamp(left, clientWidth - EDGE - width)}px`;
}

function get_open_popovers() {
  return document.querySelectorAll(".js-popover:popover-open");
}

export function init_popovers() {
  // The size changes when the popover opens, and when an error message appears inside it.
  const observer = new ResizeObserver((entries) => entries.forEach(({ target }) => position_popover(target)));

  // Popover events do not bubble, so listen in the capture phase. The popover has no size before it opens,
  // so its position is set in the next frame, before it is painted.
  document.addEventListener("beforetoggle", (event) => {
    if (!event.target.matches?.(".js-popover") || event.newState !== "open") return;
    requestAnimationFrame(() => position_popover(event.target));
  }, true);

  document.addEventListener("toggle", (event) => {
    const popover = event.target;
    if (!popover.matches?.(".js-popover")) return;

    const is_open = event.newState === "open";
    get_trigger(popover)?.setAttribute("aria-expanded", String(is_open));
    if (!is_open) {
      observer.unobserve(popover);
      return;
    }

    observer.observe(popover);
    // An element with autofocus already has focus.
    if (!popover.contains(document.activeElement)) popover.focus({ preventScroll: true });
  }, true);

  // The page is not blocked, so tabbing past the end closes the popover. The trigger closes it with its own click.
  document.addEventListener("focusin", (event) => {
    get_open_popovers().forEach((popover) => {
      if (popover.contains(event.target) || get_trigger(popover)?.contains(event.target)) return;
      popover.hidePopover();
    });
  });

  // Follows the trigger instead of closing, because the keyboard of a phone also scrolls and resizes the page.
  const reposition = () => get_open_popovers().forEach(position_popover);
  document.addEventListener("scroll", reposition, { capture: true, passive: true });
  window.addEventListener("resize", reposition);
}
