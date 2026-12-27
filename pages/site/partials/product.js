// Product page: the bar with Add to Cart at the bottom of the screen, and Share.
// Required hooks: .js-product-buy around the main button and .js-product-bar (inert in the HTML), or neither.
// .js-product-share on the share button, and .js-product-share-status for the result.
// Optional: .js-product-column on a buy column that is sticky from the lg breakpoint.

// The bar shows whenever less than half of the main button is in view, above or below the screen.
function init_bar(buy, bar) {
  new IntersectionObserver(([entry]) => {
    const is_in_view = entry.intersectionRatio >= 0.5;
    bar.toggleAttribute("data-visible", !is_in_view);
    bar.inert = is_in_view;
  }, { threshold: 0.5 }).observe(buy);
}

// Keeps all of a sticky column within reach. One that fits the screen stays at the top. A taller one scrolls with the
// page until its end is in view and stays there, and scrolling up brings its start back.
function init_column(column, bar) {
  const desktop = window.matchMedia("(min-width: 64rem)");
  const gap = 24;
  let top = gap;
  let last_scroll = window.scrollY;
  let frame = 0;

  function update() {
    const scroll = window.scrollY;
    const bar_height = bar?.hasAttribute("data-visible") ? bar.offsetHeight : 0;
    const min_top = Math.min(gap, window.innerHeight - column.offsetHeight - gap - bar_height);

    top = Math.max(min_top, Math.min(gap, top - (scroll - last_scroll)));
    last_scroll = scroll;
    frame = 0;
    column.style.top = desktop.matches ? `${top}px` : "";
  }

  function schedule() {
    if (!frame) frame = requestAnimationFrame(update);
  }

  window.addEventListener("scroll", schedule, { passive: true });
  window.addEventListener("resize", schedule);
  new ResizeObserver(schedule).observe(column);
}

async function share(status) {
  const data = { title: document.title, url: window.location.href };
  status.textContent = "";

  try {
    if (navigator.share) {
      await navigator.share(data);
    } else {
      await navigator.clipboard.writeText(data.url);
      status.textContent = "Link copied.";
    }
  } catch (error) {
    // Closing the share sheet is not a problem to report.
    if (error.name !== "AbortError") status.textContent = "Could not share. Copy the address from your browser.";
  }
}

export function init_products() {
  const buy = document.querySelector(".js-product-buy");
  const bar = document.querySelector(".js-product-bar");
  const column = document.querySelector(".js-product-column");
  const share_button = document.querySelector(".js-product-share");

  if (buy && bar) init_bar(buy, bar);
  if (column) init_column(column, bar);
  share_button?.addEventListener("click", () => share(document.querySelector(".js-product-share-status")));
}
