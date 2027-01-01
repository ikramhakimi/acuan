// Runs the Testimonial block: counts the quotes in view, and shows the wall in steps.
// Required hooks: .js-testimonial around everything. Count: .js-testimonial-count (hidden in the HTML), and a list with
// .js-carousel-list, which carousel.js moves. Wall: .js-testimonial-wall with one child per quote, and
// .js-testimonial-more (hidden in the HTML) with -more-button and -more-status inside.
const SETTLE_TIME = 120;
const PHONE_STEP = 5;
const WIDE_STEP = 8;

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

export function init_testimonials() {
  document.querySelectorAll(".js-testimonial").forEach((root) => {
    init_count(root);
    init_wall(root);
  });
}
