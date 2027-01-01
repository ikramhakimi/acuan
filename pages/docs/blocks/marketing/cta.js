// Runs the CTA block: moves its parts in once, when people first reach it, and keeps the selected portrait in view.
// Required hooks: .js-cta around everything, and .js-cta-enter on each part that moves, in the order they arrive.
// Portraits: .js-cta-row around the tabs, which scrolls on a phone.
// Without JavaScript, and with reduced motion, every part is simply there. The portraits are tabs, run by tabs.js.
const DURATION = 300;
const STAGGER = 40;
const EASE_ENTER = "cubic-bezier(0, 0, 0.2, 1)";
const HIDDEN_FRAME = { opacity: 0, translate: "0 24px" };

// Each animation waits on its first frame, so a part never shows, goes away and comes back.
function prepare(part, index) {
  const animation = part.animate([HIDDEN_FRAME, {}], {
    duration: DURATION,
    delay: index * STAGGER,
    easing: EASE_ENTER,
    fill: "backwards",
  });
  animation.pause();

  return animation;
}

// Scrolls only the row, never the page.
function center_selected(row, behavior) {
  const tab = row.querySelector('[aria-selected="true"]');
  if (!tab) return;

  const row_box = row.getBoundingClientRect();
  const tab_box = tab.getBoundingClientRect();
  const offset = tab_box.left + tab_box.width / 2 - row_box.left - row_box.width / 2;
  row.scrollBy({ left: offset, behavior });
}

function init_row(row) {
  const reduced_motion = window.matchMedia("(prefers-reduced-motion: reduce)");

  center_selected(row, "instant");
  new MutationObserver(() => {
    center_selected(row, reduced_motion.matches ? "instant" : "smooth");
  }).observe(row, { attributes: true, attributeFilter: ["aria-selected"], subtree: true });
}

export function init_ctas() {
  document.querySelectorAll(".js-cta-row").forEach(init_row);

  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

  document.querySelectorAll(".js-cta").forEach((root) => {
    const animations = [...root.querySelectorAll(".js-cta-enter")].map(prepare);
    if (animations.length === 0) return;

    const play = () => {
      observer.disconnect();
      root.removeEventListener("focusin", play);
      animations.forEach((animation) => animation.play());
    };

    // Starts once the block is a fifth of the screen up, so people see it happen.
    const observer = new IntersectionObserver((entries) => {
      if (entries.some((entry) => entry.isIntersecting)) play();
    }, { rootMargin: "0px 0px -20% 0px" });

    observer.observe(root);
    root.addEventListener("focusin", play);
  });
}
