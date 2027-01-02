// Runs the Overview block. In the place, visit and process views the choices are native radios and CSS shows what belongs
// to them, so there this file only speaks. Nothing is sent. In a real project, remove the submit part and give the form
// an action of your own.
// Forms: .js-overview-form, with .js-overview-status, which tells screen readers what a choice changed (data-status on
// the control), and .js-overview-done, which answers the form (data-done on the control).
// Story: .js-overview-story around a video, .js-overview-status and each .js-overview-chapter (data-start in seconds and
// data-status), with -control (hidden until this file runs), -play, -label and -bar.
// Launch: .js-overview-launch on the form (data-levels), with .js-overview-dimmer around a Slider, .js-overview-levels,
// which the slider replaces, and -hours, -evening, -evenings, -reach, -use and -object for the answers.
function init_overview(form) {
  const status = form.querySelector(".js-overview-status");
  const done = form.querySelector(".js-overview-done");

  form.addEventListener("change", (event) => {
    status.textContent = event.target.dataset.status;
    done.textContent = "";
  });

  form.addEventListener("submit", (event) => {
    event.preventDefault();
    done.textContent = form.querySelector(":checked, [type=range]").dataset.done;
  });
}

function init_story(root) {
  const video = root.querySelector("video");
  const status = root.querySelector(".js-overview-status");
  const reduced_motion = window.matchMedia("(prefers-reduced-motion: reduce)");
  const chapters = [...root.querySelectorAll(".js-overview-chapter")].map((element) => ({
    element,
    start: Number(element.dataset.start),
    label: element.querySelector(".js-overview-chapter-label"),
    bar: element.querySelector(".js-overview-chapter-bar"),
  }));
  let frame = 0;

  // A bar fills while its moment plays. With reduced motion it is full from the start of the moment.
  function show_progress() {
    const time = video.currentTime;
    const has_started = time > 0 || !video.paused;

    chapters.forEach(({ element, start, label, bar }, index) => {
      const end = chapters[index + 1]?.start ?? (video.duration || Infinity);
      const is_current = has_started && !video.ended && time >= start && time < end;
      const progress = Math.min(Math.max((time - start) / (end - start), 0), 1);
      const text = is_current && !video.paused ? "Now playing" : "Play";

      element.toggleAttribute("data-current", is_current);
      if (label.textContent !== text) label.textContent = text;
      bar.style.setProperty("--overview-progress", is_current && reduced_motion.matches ? 1 : progress);
    });
  }

  function follow() {
    cancelAnimationFrame(frame);
    show_progress();
    if (!video.paused && !video.ended) frame = requestAnimationFrame(follow);
  }

  // On a phone the video can be above the screen. Bring it back, so people see what they chose.
  function show_video() {
    const { top, bottom } = video.getBoundingClientRect();
    if (top >= 0 && bottom <= window.innerHeight) return;
    video.parentElement.parentElement.scrollIntoView({
      behavior: reduced_motion.matches ? "auto" : "smooth",
      block: "nearest",
    });
  }

  chapters.forEach(({ element, start }) => {
    element.querySelector(".js-overview-chapter-control").hidden = false;
    element.querySelector(".js-overview-chapter-play").addEventListener("click", () => {
      video.currentTime = start;
      show_video();
      // The player shows its own message when the video cannot play.
      video.play().then(() => (status.textContent = element.dataset.status), () => {});
    });
  });

  ["play", "pause", "seeked", "ended"].forEach((name) => video.addEventListener(name, follow));
}

function init_launch(form) {
  const levels = JSON.parse(form.dataset.levels);
  const dimmer = form.querySelector(".js-overview-dimmer");
  const slider = dimmer.querySelector("input");
  const mark = (name, is_current) => {
    form.querySelectorAll(name).forEach((element, index) => element.toggleAttribute("data-current", is_current(index)));
  };

  function show_level() {
    const level = levels[slider.value];

    form.style.setProperty("--overview-light", slider.value / 100);
    form.style.setProperty("--overview-reach", level.reach);
    form.querySelector(".js-overview-hours").textContent = level.hours;
    form.querySelector(".js-overview-evenings").textContent = level.evenings;
    form.querySelector(".js-overview-reach").textContent = level.reach;
    mark(".js-overview-evening", (index) => index < level.evenings);
    mark(".js-overview-use", (index) => index === level.use);
    mark(".js-overview-object", (index) => index === level.object);
    slider.dataset.status = level.status;
  }

  // The browser can restore an earlier position when people come back to the page.
  show_level();
  slider.addEventListener("input", show_level);
  form.querySelector(".js-overview-levels").hidden = true;
  dimmer.hidden = false;
}

export function init_overviews() {
  document.querySelectorAll(".js-overview-form").forEach(init_overview);
  document.querySelectorAll(".js-overview-story").forEach(init_story);
  document.querySelectorAll(".js-overview-launch").forEach(init_launch);
}
