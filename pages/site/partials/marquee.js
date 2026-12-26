// Moves a row of items sideways in an endless loop. It pauses under the mouse, on keyboard focus and out of view.
// On small screens, on touch screens, with reduced motion and without JavaScript, the row scrolls by hand instead.
// Required hooks: .js-marquee (scrolls, and can take focus) > .js-marquee-track > one list of items.
// The list needs the same space after its last item as between the items.
const PIXELS_PER_SECOND = 18;

function init_marquee(marquee) {
  const track = marquee.querySelector(".js-marquee-track");
  const list = track.firstElementChild;
  const can_move = matchMedia("(min-width: 40rem) and (pointer: fine) and (prefers-reduced-motion: no-preference)");
  let animation = null;
  let is_hovered = false;
  let is_visible = false;

  function update_playback() {
    if (!animation) return;
    if (is_hovered || !is_visible || marquee.matches(":focus-visible")) animation.pause();
    else animation.play();
  }

  // Copies of the list fill the screen while the first one moves out. They are hidden from screen readers.
  function add_copies(count) {
    for (let index = 0; index < count; index += 1) {
      const copy = list.cloneNode(true);
      copy.setAttribute("aria-hidden", "true");
      copy.inert = true;
      track.append(copy);
    }
  }

  function refresh() {
    const elapsed = animation?.currentTime ?? 0;

    animation?.cancel();
    animation = null;
    [...track.children].slice(1).forEach((copy) => copy.remove());
    marquee.toggleAttribute("data-animated", can_move.matches);
    if (!can_move.matches) return;

    const width = list.getBoundingClientRect().width;
    add_copies(Math.ceil(marquee.clientWidth / width));
    marquee.scrollLeft = 0;
    animation = track.animate(
      { transform: ["translateX(0)", `translateX(${-width}px)`] },
      { duration: (width / PIXELS_PER_SECOND) * 1000, iterations: Infinity }
    );
    animation.currentTime = elapsed;
    update_playback();
  }

  // The moving row cannot scroll, so the arrow keys move it by the width of its first item.
  function move_with_keys(event) {
    if (!animation || !["ArrowLeft", "ArrowRight"].includes(event.key)) return;

    const { duration } = animation.effect.getTiming();
    const step = (list.firstElementChild.offsetWidth / PIXELS_PER_SECOND) * 1000;
    const direction = event.key === "ArrowRight" ? 1 : -1;

    event.preventDefault();
    animation.currentTime = (animation.currentTime + direction * step + duration) % duration;
  }

  marquee.addEventListener("pointerenter", () => {
    is_hovered = true;
    update_playback();
  });
  marquee.addEventListener("pointerleave", () => {
    is_hovered = false;
    update_playback();
  });
  marquee.addEventListener("focus", update_playback);
  marquee.addEventListener("blur", update_playback);
  marquee.addEventListener("keydown", move_with_keys);
  can_move.addEventListener("change", refresh);
  new ResizeObserver(refresh).observe(marquee);
  new IntersectionObserver(([entry]) => {
    is_visible = entry.isIntersecting;
    update_playback();
  }).observe(marquee);
}

export function init_marquees() {
  document.querySelectorAll(".js-marquee").forEach(init_marquee);
}
