// Runs the Testimonial block. Required hook: .js-testimonial around everything. Each part runs only when its hooks exist:
// Count:  .js-testimonial-count (hidden in the HTML), and a list with .js-carousel-list or tabs with .js-testimonial-tabs.
// Bar:    .js-testimonial-progress (hidden in the HTML) around -progress-bar, and a list with .js-carousel-list.
// Tabs:   .js-testimonial-tabs around the tabs, which tabs.js selects, and .js-testimonial-buttons (hidden in the HTML)
//         with -previous and -next inside. They go around from the last to the first.
// Wall:   .js-testimonial-wall with one child per quote, and .js-testimonial-more (hidden in the HTML) with -more-button
//         and -more-status inside.
// Reveal: .js-testimonial-reveal around .js-testimonial-reveal-item, each with one -reveal-button. The open item has
//         data-open, and data-distance on each says how far it is from the open one.
// Video:  .js-testimonial-video around -video-cover, -video-play and -video-player (hidden in the HTML) with a <video>.
// Posts:  .js-testimonial-posts around .js-testimonial-posts-column with one list each, and .js-testimonial-pause (hidden
//         in the HTML). With reduced motion the posts stand still, and the button stays hidden.
const SETTLE_TIME = 120;
const PHONE_STEP = 5;
const WIDE_STEP = 8;
const MAX_DISTANCE = 3;
const POSTS_DURATION = 48000;

function init_count(root) {
  const count = root.querySelector(".js-testimonial-count");
  const list = root.querySelector(".js-carousel-list");
  if (!count || !list) return;

  const items = [...list.children];
  let timer = 0;

  // An item counts when its middle is in view.
  function refresh() {
    const { left, right } = list.getBoundingClientRect();
    const shown = items.flatMap((item, index) => {
      const box = item.getBoundingClientRect();
      const middle = (box.left + box.right) / 2;
      return middle > left && middle < right ? [index + 1] : [];
    });
    if (shown.length === 0) return;

    const range = shown.length === 1 ? shown[0] : `${shown[0]}–${shown[shown.length - 1]}`;
    const text = `${range} of ${items.length}`;
    count.hidden = shown.length === items.length;
    if (count.textContent !== text) count.textContent = text;
  }

  // Waits until the list stops, so screen readers hear only the last number.
  function schedule() {
    clearTimeout(timer);
    timer = setTimeout(refresh, SETTLE_TIME);
  }

  refresh();
  list.addEventListener("scroll", schedule, { passive: true });
  new ResizeObserver(schedule).observe(list);
}

function init_wall(root) {
  const wall = root.querySelector(".js-testimonial-wall");
  const more = root.querySelector(".js-testimonial-more");
  if (!wall || !more) return;

  const items = [...wall.children];
  const button = more.querySelector(".js-testimonial-more-button");
  const status = more.querySelector(".js-testimonial-more-status");
  const step = window.matchMedia("(min-width: 40rem)").matches ? WIDE_STEP : PHONE_STEP;
  let shown = step;

  function refresh() {
    items.forEach((item, index) => { item.hidden = index >= shown; });
    button.hidden = shown >= items.length;
    status.textContent = `Showing ${Math.min(shown, items.length)} of ${items.length}`;
  }

  button.addEventListener("click", () => {
    const first_new = items[shown];
    shown += step;
    refresh();
    // The button moves down or goes away, so the focus moves to the first new quote.
    first_new.tabIndex = -1;
    first_new.focus({ preventScroll: true });
  });

  refresh();
  more.hidden = items.length <= step;
}

function init_progress(root) {
  const progress = root.querySelector(".js-testimonial-progress");
  const list = root.querySelector(".js-carousel-list");
  if (!progress || !list) return;

  const bar = progress.querySelector(".js-testimonial-progress-bar");

  function refresh() {
    progress.hidden = list.scrollWidth <= list.clientWidth + 2;
    bar.style.width = `${(list.clientWidth / list.scrollWidth) * 100}%`;
    bar.style.translate = `${(list.scrollLeft / list.clientWidth) * 100}%`;
  }

  refresh();
  list.addEventListener("scroll", refresh, { passive: true });
  new ResizeObserver(refresh).observe(list);
}

function init_tab_buttons(root) {
  const list = root.querySelector(".js-testimonial-tabs");
  const buttons = root.querySelector(".js-testimonial-buttons");
  if (!list || !buttons) return;

  const tabs = [...list.querySelectorAll('[role="tab"]')];
  const count = root.querySelector(".js-testimonial-count");
  const get_selected = () => tabs.findIndex((tab) => tab.getAttribute("aria-selected") === "true");

  function refresh() {
    if (count) count.textContent = `${get_selected() + 1} of ${tabs.length}`;
  }

  function move(direction) {
    tabs[(get_selected() + direction + tabs.length) % tabs.length].click();
  }

  buttons.querySelector(".js-testimonial-previous").addEventListener("click", () => move(-1));
  buttons.querySelector(".js-testimonial-next").addEventListener("click", () => move(1));
  new MutationObserver(refresh).observe(list, { attributes: true, attributeFilter: ["aria-selected"], subtree: true });

  refresh();
  if (count) count.hidden = false;
  buttons.hidden = false;
}

function init_reveal(root) {
  const items = [...root.querySelectorAll(".js-testimonial-reveal-item")];

  function open(active_index) {
    items.forEach((item, index) => {
      const is_open = index === active_index;
      item.toggleAttribute("data-open", is_open);
      item.dataset.distance = Math.min(MAX_DISTANCE, Math.abs(index - active_index));
      item.querySelector(".js-testimonial-reveal-button").setAttribute("aria-expanded", String(is_open));
    });
  }

  items.forEach((item, index) => {
    item.querySelector(".js-testimonial-reveal-button").addEventListener("click", () => open(index));
  });
}

function init_videos(root) {
  const cards = [...root.querySelectorAll(".js-testimonial-video")].map((card) => ({
    cover: card.querySelector(".js-testimonial-video-cover"),
    button: card.querySelector(".js-testimonial-video-play"),
    player: card.querySelector(".js-testimonial-video-player"),
    video: card.querySelector("video"),
  }));

  // The cover stays in the page while it is hidden, so the card keeps its size.
  function show_cover(card) {
    const had_focus = card.player.contains(document.activeElement);
    card.video.pause();
    card.video.currentTime = 0;
    card.player.hidden = true;
    card.cover.hidden = false;
    if (had_focus) card.button.focus({ preventScroll: true });
  }

  cards.forEach((card) => {
    card.button.addEventListener("click", () => {
      cards.filter((other) => other !== card && !other.player.hidden).forEach(show_cover);
      card.cover.hidden = true;
      card.player.hidden = false;
      card.video.focus({ preventScroll: true });
      // The browser can refuse to play. The controls are there then.
      card.video.play().catch(() => {});
    });
    card.video.addEventListener("ended", () => {
      if (!document.fullscreenElement) show_cover(card);
    });
  });
}

function init_posts(root) {
  const posts = root.querySelector(".js-testimonial-posts");
  const button = root.querySelector(".js-testimonial-pause");
  if (!posts || !button || window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

  // A copy of each list follows the first one, so the end runs into the start. Only the first one is read out.
  const animations = [...posts.querySelectorAll(".js-testimonial-posts-column")].map((column, index) => {
    const copy = column.firstElementChild.cloneNode(true);
    copy.setAttribute("aria-hidden", "true");
    copy.inert = true;
    column.append(copy);

    return column.animate({ transform: ["translateY(0)", "translateY(-50%)"] }, {
      duration: POSTS_DURATION,
      iterations: Infinity,
      direction: index % 2 === 0 ? "normal" : "reverse",
    });
  });

  let is_paused = false;
  let is_hovered = false;

  function refresh() {
    animations.forEach((animation) => (is_paused || is_hovered ? animation.pause() : animation.play()));
  }

  button.addEventListener("click", () => {
    is_paused = !is_paused;
    button.setAttribute("aria-pressed", String(is_paused));
    refresh();
  });
  posts.addEventListener("pointerenter", (event) => {
    is_hovered = event.pointerType === "mouse";
    refresh();
  });
  posts.addEventListener("pointerleave", () => {
    is_hovered = false;
    refresh();
  });

  posts.toggleAttribute("data-moving", true);
  button.hidden = false;
}

export function init_testimonials() {
  document.querySelectorAll(".js-testimonial").forEach((root) => {
    init_count(root);
    init_progress(root);
    init_tab_buttons(root);
    init_wall(root);
    init_reveal(root);
    init_videos(root);
    init_posts(root);
  });
}
