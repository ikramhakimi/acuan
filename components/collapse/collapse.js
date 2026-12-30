// Opens and closes a panel from its button, and opens it when something inside must be in view: a field with an error,
// the target of a link, or a match from find in page. A click animates. The rest opens at once, so scrolling lands right.
// Required hooks: .js-collapse-panel with an ID and .js-collapse-content inside. .js-collapse-trigger with aria-controls
// set to that ID, anywhere on the page. Optional on the trigger: data-label and data-open-label.
// A panel with data-preview shows that many lines while closed. Its trigger hides when all of the text fits.
const BLOCK_DISPLAY = /^(block|flow-root|grid|flex|list-item)$/;
const CAN_FIND_HIDDEN = "onbeforematch" in window;

// Parts of a preview that are out of view, by panel, with the attribute that keeps each one out of reach.
const hidden_parts = new WeakMap();

function get_trigger(panel) {
  return document.querySelector(`.js-collapse-trigger[aria-controls="${CSS.escape(panel.id)}"]`);
}

function is_open(panel) {
  return "open" in panel.dataset;
}

function set_label(trigger, label) {
  if (trigger.hasAttribute("aria-label")) {
    trigger.setAttribute("aria-label", label);
    return;
  }

  const text = [...trigger.childNodes].find((node) => node.nodeType === Node.TEXT_NODE && node.data.trim() !== "");
  if (text) text.data = label;
}

function sync_trigger(panel) {
  const trigger = get_trigger(panel);
  if (!trigger) return;

  const { label, openLabel: open_label } = trigger.dataset;
  trigger.setAttribute("aria-expanded", String(is_open(panel)));
  if (open_label) set_label(trigger, is_open(panel) ? open_label : label);
}

function show_parts(panel) {
  hidden_parts.get(panel)?.forEach(([part, name]) => part.removeAttribute(name));
  hidden_parts.delete(panel);
}

// Height down to the end of a line of text, so the cut never falls in a gap between paragraphs. Infinite with fewer lines.
function get_preview_height(content, line_count, line_height) {
  const texts = document.createTreeWalker(content, NodeFilter.SHOW_TEXT);
  const range = document.createRange();
  let count = 0;
  let line_bottom = -Infinity;

  while (texts.nextNode()) {
    range.selectNodeContents(texts.currentNode);
    for (const { top, bottom } of range.getClientRects()) {
      if (top < line_bottom - 2) continue;
      count += 1;
      line_bottom = bottom;
      if (count === line_count) return (top + bottom + line_height) / 2 - content.getBoundingClientRect().top;
    }
  }

  return Infinity;
}

// Elements that start below the cut. One that crosses it stays, and its own children are checked.
function get_parts_below(parent, cut) {
  return [...parent.children].flatMap((element) => {
    const { top, bottom } = element.getBoundingClientRect();
    if (bottom <= cut) return [];
    return top < cut ? get_parts_below(element, cut) : [element];
  });
}

// Find in page skips inert elements, so a block gets hidden="until-found" instead. That covers only what is inside it,
// so a link or a field still needs inert.
function hide_part(part) {
  const is_block = BLOCK_DISPLAY.test(getComputedStyle(part).display);
  const [name, value] = CAN_FIND_HIDDEN && is_block && part.tabIndex < 0 ? ["hidden", "until-found"] : ["inert", ""];
  part.setAttribute(name, value);
  return [part, name];
}

// Runs again when the width or the content changes. The state stays, so a wide screen does not undo a choice.
function refresh_preview(panel) {
  const content = panel.querySelector(".js-collapse-content");
  // No size yet, for example in a closed dialog. It runs again when the dialog opens.
  if (content.offsetWidth === 0 || "moving" in panel.dataset) return;

  show_parts(panel);
  const height = get_preview_height(content, Number(panel.dataset.preview), parseFloat(getComputedStyle(panel).lineHeight));
  const is_long = content.offsetHeight > height + 1;
  const is_clipped = is_long && !is_open(panel);
  const trigger = get_trigger(panel);

  if (is_long) panel.style.setProperty("--collapse-height", `${height}px`);
  panel.toggleAttribute("data-clipped", is_clipped);
  if (trigger) trigger.hidden = !is_long;
  if (!is_clipped) return;

  const cut = panel.getBoundingClientRect().top + height - 1;
  const parts = get_parts_below(content, cut).filter((part) => !part.hidden && !part.inert);
  // Turning a phone can move the cut above the focused link. Focus stays, so the panel opens instead.
  if (parts.some((part) => part.contains(document.activeElement))) set_open(panel, true);
  else hidden_parts.set(panel, parts.map(hide_part));
}

function set_open(panel, should_open) {
  if (is_open(panel) === should_open) return;

  show_parts(panel);
  panel.toggleAttribute("data-open", should_open);

  if ("preview" in panel.dataset) {
    panel.scrollTop = 0;
    panel.toggleAttribute("data-clipped", !should_open);
  } else if (should_open) {
    panel.removeAttribute("hidden");
  } else {
    panel.setAttribute("hidden", "until-found");
  }

  sync_trigger(panel);
}

function finish_moving(panel) {
  // A second click started a new animation, which ends here later.
  if (panel.getAnimations().length > 0) return;

  panel.removeAttribute("data-moving");
  if ("preview" in panel.dataset) refresh_preview(panel);
}

async function toggle(trigger, panel) {
  // Focus must not stay in content that closes. Safari does not focus a button on click.
  if (document.activeElement !== trigger) trigger.focus({ preventScroll: true });

  panel.toggleAttribute("data-moving", true);
  set_open(panel, !is_open(panel));
  await Promise.allSettled(panel.getAnimations().map((animation) => animation.finished));
  finish_moving(panel);

  // Closing a long text can leave the button above the screen.
  if (!is_open(panel)) trigger.scrollIntoView({ block: "nearest" });
}

// Opens every closed panel around an element, or the panel itself. True when one was closed.
function reveal(element) {
  let has_opened = false;

  for (let panel = element.closest(".js-collapse-panel"); panel; panel = panel.parentElement.closest(".js-collapse-panel")) {
    panel.removeAttribute("data-moving");
    if (is_open(panel)) continue;
    set_open(panel, true);
    has_opened = true;
  }

  return has_opened;
}

function get_hash_target(hash) {
  try {
    return document.getElementById(decodeURIComponent(hash.slice(1)));
  } catch {
    return null; // Not a valid encoded ID.
  }
}

function reveal_location() {
  const target = get_hash_target(location.hash);
  if (target && reveal(target)) target.scrollIntoView();
}

// The browser scrolls the cut text to show a match or a selection in it. Keeps that place after opening.
function handle_scroll({ target: panel }) {
  if (!panel.matches?.(".js-collapse-panel[data-clipped]") || panel.scrollTop === 0) return;

  const offset = panel.scrollTop;
  reveal(panel);
  (panel.closest(".js-dialog-scroller") ?? window).scrollBy(0, offset);
}

function handle_click(event) {
  if (!(event.target instanceof Element)) return;

  const trigger = event.target.closest(".js-collapse-trigger");
  if (trigger) {
    const panel = document.getElementById(trigger.getAttribute("aria-controls"));
    if (panel) toggle(trigger, panel);
    return;
  }

  // Opens before the browser follows the link, so it can scroll to the target and focus it.
  const link = event.target.closest('a[href*="#"]');
  if (!link || event.defaultPrevented || link.href.split("#")[0] !== location.href.split("#")[0]) return;

  const target = get_hash_target(link.hash);
  if (target) reveal(target);
}

export function init_collapses() {
  // The next frame, because hiding parts of the text changes the size that is being observed.
  const observer = new ResizeObserver((entries) => {
    requestAnimationFrame(() => {
      new Set(entries.map(({ target }) => target.closest(".js-collapse-panel"))).forEach(refresh_preview);
    });
  });

  document.querySelectorAll(".js-collapse-panel").forEach((panel) => {
    const has_preview = "preview" in panel.dataset;
    // The browser may have opened it already, for a link to an ID inside.
    if (!has_preview && !panel.hidden) panel.toggleAttribute("data-open", true);
    sync_trigger(panel);
    if (!has_preview) return;

    refresh_preview(panel);
    observer.observe(panel.querySelector(".js-collapse-content"));
  });

  document.addEventListener("click", handle_click);
  document.addEventListener("beforematch", (event) => reveal(event.target));
  // Invalid and scroll events do not bubble, so listen in the capture phase.
  document.addEventListener("invalid", (event) => reveal(event.target), true);
  document.addEventListener("scroll", handle_scroll, { capture: true, passive: true });
  window.addEventListener("hashchange", reveal_location);
  reveal_location();
}
