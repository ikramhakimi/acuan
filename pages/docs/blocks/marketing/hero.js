// Runs the Hero block: the video view and the booking view. The other views need no JavaScript.
// Video: .js-hero-video around everything, with -media (video), -control around -toggle (button) and -icon (template with
// the other icon). The video plays once, unless people prefer reduced motion. Then it waits for the button.
// Booking: .js-hero-booking around everything, with -form, -done for the answer, -when for the chosen time and -change.
// The form is a .js-form, so form.js checks it first. Nothing is sent.
function init_video(root) {
  const find = (name) => root.querySelector(`.js-hero-video-${name}`);
  const video = find("media");
  const button = find("toggle");
  const { content } = find("icon");
  let shows_pause = false;

  // Follows the video itself, so the button is right when the browser blocks or ends the playback.
  const update = () => {
    const is_playing = !video.paused && !video.ended;
    if (is_playing === shows_pause) return;

    const icon = button.querySelector("svg");
    shows_pause = is_playing;
    button.setAttribute("aria-label", is_playing ? "Pause video" : "Play video");
    icon.replaceWith(content.firstElementChild);
    content.append(icon);
  };
  const play = () => video.play().catch(update);

  ["play", "pause", "ended"].forEach((name) => video.addEventListener(name, update));
  button.addEventListener("click", () => (video.paused || video.ended ? play() : video.pause()));
  find("control").hidden = false;

  if (!window.matchMedia("(prefers-reduced-motion: reduce)").matches) play();
}

function init_booking(root) {
  const find = (name) => root.querySelector(`.js-hero-booking-${name}`);
  const form = find("form");
  const done = find("done");

  document.addEventListener("submit", (event) => {
    if (event.target !== form) return;

    // form.js has stopped the event when a field needs work.
    const is_valid = !event.defaultPrevented;
    event.preventDefault();
    if (!is_valid) return;

    const data = new FormData(form);
    const day = new Date(`${data.get("hero_day")}T00:00`).toLocaleDateString("en", {
      weekday: "long",
      month: "long",
      day: "numeric",
    });
    find("when").textContent = `${data.get("hero_subject")}: ${day} at ${data.get("hero_time")}`;
    form.hidden = true;
    done.hidden = false;
    done.focus();
  });

  find("change").addEventListener("click", () => {
    done.hidden = true;
    form.hidden = false;
    form.querySelector("select").focus();
  });
}

export function init_heroes() {
  document.querySelectorAll(".js-hero-video").forEach(init_video);
  document.querySelectorAll(".js-hero-booking").forEach(init_booking);
}
