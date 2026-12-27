// Moves the divider in hero 3. The range input holds the share of the doctor's view, so the arrow keys work too.
// Hooks: .js-reveal > .js-reveal-divider > .js-reveal-range, .js-reveal-handle. The hero gets is-gliding while the
// divider moves by itself, and is-explored after the first use.
(() => {
  const hero = document.querySelector(".js-reveal");
  const range = hero.querySelector(".js-reveal-range");
  const handle = hero.querySelector(".js-reveal-handle");
  const is_wide = matchMedia("(min-width: 64rem)");
  const is_phone = matchMedia("(max-width: 39.99rem)");
  let start_x = null;
  let has_moved = false;

  // On a wide screen the divider stops before it reaches the words.
  const get_limit = () => (is_wide.matches ? 52 : 96);

  // The start is the middle of the face, which stands more to the left on a phone.
  const get_start = () => (is_phone.matches ? 50 : 26);

  function show(share, { is_gliding = false } = {}) {
    const value = Math.round(Math.min(get_limit(), Math.max(3, share)));
    hero.classList.toggle("is-gliding", is_gliding);
    hero.style.setProperty("--hero-3-at", `${100 - value}%`);
    range.value = value;
    range.setAttribute("aria-valuetext", `${value}% doctor's view`);
  }

  function use(share, options) {
    hero.classList.add("is-explored");
    show(share, options);
  }

  handle.addEventListener("pointerdown", (event) => {
    start_x = event.clientX;
    has_moved = false;
    handle.setPointerCapture(event.pointerId);
  });

  handle.addEventListener("pointermove", (event) => {
    if (start_x === null) return;
    if (Math.abs(event.clientX - start_x) > 4) has_moved = true;
    if (!has_moved) return;
    const { left, width } = hero.getBoundingClientRect();
    use(100 - ((event.clientX - left) / width) * 100);
  });

  // A tap opens the whole view, and the next one closes it.
  handle.addEventListener("pointerup", () => {
    if (start_x !== null && !has_moved) {
      use(Number(range.value) > get_start() + 5 ? get_start() : get_limit(), { is_gliding: true });
    }
    start_x = null;
  });

  handle.addEventListener("pointercancel", () => { start_x = null; });
  range.addEventListener("input", () => use(Number(range.value)));
  [is_wide, is_phone].forEach((query) => query.addEventListener("change", () => show(get_start())));
  show(get_start());
})();
