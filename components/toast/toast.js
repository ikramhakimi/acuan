// Opens toasts, closes them after a while, and announces them. Focus stays where it is.
// Required hooks: .js-toaster and .js-toast-announcer from toast.php, once per page.
// Open one with show_toast(options), with a toast-show event on document that has the options as its detail, or with
// .js-toast-open and data-toast="<options as JSON>" on a button.
// Options: message, title, variant, tone, position, duration, dismissible, and action with
// label, href, name and on_click.
//
// A modal dialog makes everything outside it inert, even in the top layer. So the toaster moves into the dialog that is
// open on top, and back to <body> when it closes. As a popover it stays above the dialog and is not cut off by it.
const READING_TIME = 5000;
const WARNING_READING_TIME = 15000;
const TIME_PER_CHARACTER = 60;
// After a pause, a toast stays at least this long.
const MIN_REMAINING = 1500;
const MOVE_TIME = 200;
// A live region has to be on the page for a moment before its text changes, or it is not announced.
const ANNOUNCE_DELAY = 150;
const PAGE_LOAD_ANNOUNCE_DELAY = 1000;
const ANNOUNCEMENT_LIFETIME = 5000;

const timers = new Map();
const click_handlers = new WeakMap();
const hovered = new Set();
let open_modals = [];
let toaster = null;
let announcer = null;
let focus_origin = null;

function get_toasts(scope = toaster) {
  return [...scope.querySelectorAll('.js-toast:not([data-state="leaving"])')];
}

function has_focus(element) {
  return element.contains(document.activeElement);
}

/* Place: which element holds the toaster, and its spot in the top layer. */

function get_host() {
  const modals = [...document.querySelectorAll("dialog:modal")];

  open_modals = open_modals.filter((modal) => modals.includes(modal));
  open_modals.push(...modals.filter((modal) => !open_modals.includes(modal)));
  return open_modals[open_modals.length - 1] ?? document.body;
}

// The top layer keeps the order of opening, so opening again puts the toasts above a newer menu or dialog.
function raise_toaster() {
  if (toaster.matches(":popover-open")) {
    if (has_focus(toaster)) return;
    toaster.hidePopover();
  }
  toaster.showPopover();
}

function place_toaster() {
  const host = get_host();
  if (toaster.parentElement === host && announcer.parentElement === host) return;

  // Text that was already announced must not be announced again in its new place.
  announcer.querySelectorAll("[role]").forEach((region) => region.replaceChildren());
  host.append(toaster, announcer);
  hovered.clear();
  if (get_toasts().length > 0) raise_toaster();
  sync_timers();
}

/* Timers: all of them wait while someone is reading, using or not seeing the toasts. */

function get_duration(toast) {
  if (toast.dataset.duration) return Math.max(0, Number(toast.dataset.duration) || 0);
  // Something failed, or there is something to press. Neither leaves before someone has seen it. item.php repeats this.
  if (toast.dataset.variant === "danger" || toast.querySelector(".js-toast-action")) return 0;

  const length = toast.querySelector(".toast-text").textContent.trim().length;
  const reading_time = toast.dataset.variant === "warning" ? WARNING_READING_TIME : READING_TIME;
  return Math.max(reading_time, 2000 + length * TIME_PER_CHARACTER);
}

function sync_timers() {
  const is_paused = document.hidden || hovered.size > 0 || has_focus(toaster);

  timers.forEach((timer, toast) => {
    // This toast stays until someone closes it.
    if (timer.remaining === Infinity) return;

    if (is_paused && timer.id) {
      clearTimeout(timer.id);
      timer.id = 0;
      timer.remaining = Math.max(MIN_REMAINING, timer.remaining - (performance.now() - timer.started));
    } else if (!is_paused && !timer.id) {
      timer.started = performance.now();
      timer.id = setTimeout(() => close_toast(toast), timer.remaining);
    }
  });
}

/* Movement: the other toasts slide to their new place when one is added or removed. */

function move_toasts(list, change) {
  const tops = new Map([...list.children].map((toast) => [toast, toast.getBoundingClientRect().top]));

  change();
  if (matchMedia("(prefers-reduced-motion: reduce)").matches) return;

  tops.forEach((top, toast) => {
    const distance = top - toast.getBoundingClientRect().top;
    if (!toast.isConnected || distance === 0) return;

    toast.animate([{ transform: `translateY(${distance}px)` }, { transform: "none" }], {
      duration: MOVE_TIME,
      easing: "cubic-bezier(0.4, 0, 0.2, 1)",
    });
  });
}

/* Focus */

function try_focus(element) {
  if (!element?.isConnected || element.closest("[inert]")) return false;

  element.focus({ preventScroll: true });
  return document.activeElement === element;
}

// Back to where focus was before it went to the toasts. If that is gone, to the dialog or the main content.
function restore_focus() {
  const origin = focus_origin;
  const host = toaster.parentElement;

  focus_origin = null;
  if (origin !== document.body && host.contains(origin) && try_focus(origin)) return;

  const fallback = host === document.body ? document.querySelector("main, h1") : host;
  if (fallback && !fallback.hasAttribute("tabindex")) fallback.setAttribute("tabindex", "-1");
  try_focus(fallback);
}

function toggle_focus() {
  if (has_focus(toaster)) {
    restore_focus();
    return;
  }

  const newest_first = [...timers.keys()].reverse();
  const control = newest_first.map((toast) => toast.querySelector("a[href], button")).find(Boolean);
  if (!control) return;

  focus_origin = document.activeElement;
  control.focus();
}

/* Open and close */

async function close_toast(toast) {
  if (!timers.has(toast)) return;

  clearTimeout(timers.get(toast).id);
  timers.delete(toast);
  hovered.delete(toast);
  if (has_focus(toast)) restore_focus();
  toast.dataset.state = "leaving";
  toast.inert = true;
  sync_timers();

  await Promise.allSettled(toast.getAnimations().map((animation) => animation.finished));
  move_toasts(toast.parentElement, () => toast.remove());
  if (!toaster.querySelector(".js-toast")) toaster.hidePopover();
}

// The newest toast always shows. The oldest one that closes by itself makes room, then the oldest one that stays.
function apply_limit(list, newest) {
  const toasts = get_toasts(list);
  const oldest_first = list.dataset.edge === "top" ? toasts.reverse() : toasts;
  const extra = oldest_first.length - Number(toaster.dataset.limit);
  const candidates = oldest_first.filter((toast) => toast !== newest && !has_focus(toast));
  const closes_itself = (toast) => Number.isFinite(timers.get(toast).remaining);

  [...candidates.filter(closes_itself), ...candidates.filter((toast) => !closes_itself(toast))]
    .slice(0, Math.max(0, extra))
    .forEach(close_toast);
}

function track_toast(toast) {
  timers.set(toast, { id: 0, remaining: get_duration(toast) || Infinity, started: 0 });

  toast.addEventListener("pointerenter", () => {
    hovered.add(toast);
    sync_timers();
  });
  ["pointerleave", "pointercancel"].forEach((type) => toast.addEventListener(type, () => {
    hovered.delete(toast);
    sync_timers();
  }));
}

function announce(toast, delay) {
  const is_urgent = toast.dataset.variant === "danger";
  const action = toast.querySelector(".js-toast-action")?.textContent.trim();
  const sentences = [
    toast.querySelector(".js-toast-title")?.textContent,
    toast.querySelector(".js-toast-message").textContent,
    action ? `Press F8 for ${action}` : "",
  ].map((text) => text?.trim()).filter(Boolean).map((text) => (/[.!?…]$/.test(text) ? text : `${text}.`));

  const type = toast.querySelector(".js-toast-icon [aria-label]").getAttribute("aria-label");
  const line = document.createElement("p");
  line.textContent = `${type}: ${sentences.join(" ")}`;

  setTimeout(() => {
    announcer.querySelector(is_urgent ? ".js-toast-alert" : ".js-toast-status").append(line);
    setTimeout(() => line.remove(), ANNOUNCEMENT_LIFETIME);
  }, delay);
}

function pick(value, allowed, fallback, name) {
  if (allowed.includes(value)) return value;
  if (value !== undefined) console.warn(`Unknown toast ${name} "${value}". Use: ${allowed.join(", ")}.`);
  return fallback;
}

// Text goes in as text, never as HTML.
function build_toast(options) {
  const { message = "", title = "", variant, tone, duration, dismissible = true, action } = options;
  const toast = toaster.querySelector(".js-toast-template").content.querySelector(".js-toast").cloneNode(true);
  const icons = [...toast.querySelectorAll(".js-toast-icon")];
  const dismiss = toast.querySelector(".js-toast-dismiss");
  const title_element = toast.querySelector(".js-toast-title");

  toast.dataset.variant = pick(variant, icons.map((icon) => icon.dataset.variant), "info", "variant");
  toast.dataset.tone = pick(tone, ["dark", "color"], toaster.dataset.tone, "tone");
  if (duration !== undefined && duration !== null) toast.dataset.duration = duration;
  icons.filter((icon) => icon.dataset.variant !== toast.dataset.variant).forEach((icon) => icon.remove());

  toast.querySelector(".js-toast-message").textContent = message;
  title_element.textContent = title;
  if (!title) title_element.remove();

  toast.querySelectorAll(".js-toast-action").forEach((control) => {
    if (!action || control.matches("a") !== Boolean(action.href)) {
      control.remove();
      return;
    }
    control.textContent = action.label;
    if (action.href) control.href = action.href;
    else control.dataset.name = action.name ?? "";
    if (action.on_click) click_handlers.set(control, action.on_click);
  });

  // A toast that stays needs a way to close it.
  dismiss.setAttribute("aria-label", `Dismiss: ${title || message}`);
  if (!dismissible && get_duration(toast) > 0) dismiss.remove();
  return toast;
}

export function show_toast(options) {
  if (!toaster) {
    console.warn("No toaster on this page. Add component('toast') at the end of <body>.");
    return null;
  }

  const lists = [...toaster.querySelectorAll(".js-toaster-list")];
  const positions = lists.map((list) => list.dataset.position);
  const position = pick(options.position, positions, toaster.dataset.position, "position");
  const list = lists[positions.indexOf(position)];
  const toast = build_toast(options);

  place_toaster();
  raise_toaster();
  toast.dataset.state = "entering";
  move_toasts(list, () => list[list.dataset.edge === "top" ? "prepend" : "append"](toast));
  // When the toasts are taller than the screen, the newest one is still in view.
  toaster.scrollTop = list.dataset.edge === "top" ? 0 : toaster.scrollHeight;
  // Reading the size draws the first frame, so the toast moves in from there.
  toast.getBoundingClientRect();
  delete toast.dataset.state;

  track_toast(toast);
  apply_limit(list, toast);
  sync_timers();
  announce(toast, ANNOUNCE_DELAY);
  return { close: () => close_toast(toast) };
}

function run_action(control, event) {
  const toast = control.closest(".js-toast");

  click_handlers.get(control)?.(event);
  if (control.dataset.name) {
    toast.dispatchEvent(new CustomEvent("toast-action", { bubbles: true, detail: { name: control.dataset.name } }));
  }
  close_toast(toast);
}

function handle_click(event) {
  if (!(event.target instanceof Element)) return;

  const opener = event.target.closest(".js-toast-open");
  const action = event.target.closest(".js-toast-action");
  const dismiss = event.target.closest(".js-toast-dismiss");

  if (opener) show_toast(JSON.parse(opener.dataset.toast));
  if (action) run_action(action, event);
  if (dismiss) close_toast(dismiss.closest(".js-toast"));
}

function handle_key(event) {
  if (event.key === "F8" && get_toasts().length > 0) {
    event.preventDefault();
    toggle_focus();
    return;
  }

  // Closes only the toast. A second Escape closes the dialog around it.
  const toast = event.key === "Escape" ? document.activeElement?.closest(".js-toast") : null;
  if (!toast) return;

  event.preventDefault();
  close_toast(toast);
}

// Messages from the server are already on the page. A toaster inside the content hands its toasts to the main one.
function adopt_server_toasts(toasters) {
  const waiting = toasters.flatMap((element) => [...element.querySelectorAll(".js-toast")]
    .map((toast) => ({ toast, position: toast.parentElement.dataset.position })));

  toaster.querySelectorAll(".js-toaster-list").forEach((list) => list.replaceChildren());
  toasters.filter((element) => element !== toaster).forEach((element) => element.remove());
  document.querySelectorAll(".js-toast-announcer").forEach((element) => {
    if (element !== announcer) element.remove();
  });

  waiting.forEach(({ toast, position }) => {
    toaster.querySelector(`.js-toaster-list[data-position="${position}"]`).append(toast);
    track_toast(toast);
    announce(toast, PAGE_LOAD_ANNOUNCE_DELAY);
  });
  toaster.querySelectorAll(".js-toaster-list").forEach((list) => apply_limit(list, null));
}

export function init_toasts() {
  const toasters = [...document.querySelectorAll(".js-toaster")];

  toaster = document.querySelector("body > .js-toaster") ?? toasters[0] ?? null;
  document.addEventListener("toast-show", (event) => show_toast(event.detail));
  document.addEventListener("click", handle_click);
  if (!toaster) return;

  announcer = document.querySelector("body > .js-toast-announcer") ?? document.querySelector(".js-toast-announcer");
  toaster.popover = "manual";
  adopt_server_toasts(toasters);
  place_toaster();
  if (get_toasts().length > 0) raise_toaster();
  sync_timers();

  document.addEventListener("keydown", handle_key, true);
  document.addEventListener("visibilitychange", sync_timers);
  toaster.addEventListener("focusin", (event) => {
    if (event.relatedTarget && !toaster.contains(event.relatedTarget)) focus_origin = event.relatedTarget;
    sync_timers();
  });
  // During focusout nothing has focus yet, so wait until it has moved.
  toaster.addEventListener("focusout", () => setTimeout(sync_timers));

  // Follows any native modal as it opens and closes, whichever component it belongs to.
  new MutationObserver(place_toaster).observe(document.body, { attributeFilter: ["open"], subtree: true });
}
