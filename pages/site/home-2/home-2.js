// Moves the hero photo like a camera, and opens one treatment at a time. Isolated to the home-2 prototype.
// Hooks: .js-exam > .js-view > .js-photo > .js-zone (data-zone, data-x, data-y), .js-panel (data-panel, "whole" is the
// start), .js-zoom-out and .js-proof. Treatments: .js-strips > .js-strip > .js-strip-button.
(() => {
  const ZOOM = 1.9;
  const exam = document.querySelector(".js-exam");
  const view = exam.querySelector(".js-view");
  const photo = exam.querySelector(".js-photo");
  const zones = [...exam.querySelectorAll(".js-zone")];
  const panels = [...exam.querySelectorAll(".js-panel")];
  const zoom_out = exam.querySelector(".js-zoom-out");
  const proof = exam.querySelector(".js-proof");
  const is_wide = matchMedia("(min-width: 64rem)");
  const clamp = (value, min, max) => Math.min(max, Math.max(min, value));
  let active = null;

  // Brings the zone to the middle of the free space, without showing an edge of the photo.
  function move_camera() {
    if (!active) {
      photo.style.transform = "";
      return;
    }

    const width = photo.offsetWidth * ZOOM;
    const height = photo.offsetHeight * ZOOM;
    const target_x = view.clientWidth * (is_wide.matches ? 0.7 : 0.5);
    const target_y = view.clientHeight * (is_wide.matches ? 0.44 : 0.46);
    const left = clamp(target_x - (width * active.dataset.x) / 100, view.clientWidth - width, 0);
    const top = clamp(target_y - (height * active.dataset.y) / 100, view.clientHeight - height, 0);

    photo.style.transform = `translate(${left - photo.offsetLeft}px, ${top - photo.offsetTop}px) scale(${ZOOM})`;
    view.style.setProperty("--spot-x", `${left + (width * active.dataset.x) / 100}px`);
    view.style.setProperty("--spot-y", `${top + (height * active.dataset.y) / 100}px`);
  }

  function look_at(zone) {
    active = zone;
    exam.classList.toggle("is-close", Boolean(zone));
    zones.forEach((item) => item.setAttribute("aria-pressed", String(item === zone)));
    panels.forEach((panel) => {
      panel.hidden = panel.dataset.panel !== (zone?.dataset.zone ?? "whole");
    });
    zoom_out.hidden = !zone;
    proof.hidden = Boolean(zone);
    move_camera();
  }

  // The button hides itself, so focus returns to the zone it came from.
  function step_back() {
    const zone = active;
    look_at(null);
    zone?.focus({ preventScroll: true });
  }

  zones.forEach((zone) => {
    zone.addEventListener("click", () => look_at(zone === active ? null : zone));
  });
  zoom_out.addEventListener("click", step_back);
  exam.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && active) step_back();
  });
  addEventListener("resize", move_camera);

  const strips = [...document.querySelectorAll(".js-strip")];
  strips.forEach((strip) => {
    strip.querySelector(".js-strip-button").addEventListener("click", () => {
      strips.forEach((item) => {
        item.classList.toggle("is-open", item === strip);
        item.querySelector(".js-strip-button").setAttribute("aria-expanded", String(item === strip));
      });
    });
  });
})();
