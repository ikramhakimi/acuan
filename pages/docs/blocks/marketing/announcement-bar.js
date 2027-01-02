// Keep the exact date available without announcing every second. The offer ends even in date mode.
function init_offer(offer) {
  const date = offer.querySelector("time");
  const end = Date.parse(date.dateTime);
  if (!Number.isFinite(end)) return;

  const timer = offer.querySelector('[role="timer"]');
  const values = timer.querySelectorAll(".announcement-bar-value");
  const toggle = offer.querySelector("button");
  function tick() {
    if (!offer.isConnected) return;
    const seconds = Math.ceil((end - Date.now()) / 1000);
    if (seconds <= 0) {
      const dismiss = offer.closest(".announcement-bar").querySelector(".js-alert-dismiss");
      if (offer.contains(document.activeElement)) dismiss.focus();
      offer.setAttribute("role", "status");
      offer.textContent = "This week’s offer has ended.";
      return;
    }

    const clock = [
      Math.floor(seconds / 86400),
      Math.floor(seconds / 3600) % 24,
      Math.floor(seconds / 60) % 60,
      seconds % 60,
    ];
    values.forEach((value, index) => {
      const digits = String(clock[index]).padStart(2, "0");
      if (value.textContent !== digits) value.textContent = digits;
    });
    setTimeout(tick, 1000);
  }

  function switch_display() {
    const show_date = !date.classList.toggle("hidden");
    timer.classList.toggle("hidden", show_date);
    timer.classList.toggle("flex", !show_date);
    toggle.textContent = show_date ? "Show Timer" : "Show Date";
  }

  toggle.classList.remove("hidden");
  toggle.addEventListener("click", switch_display);
  switch_display();
  tick();
}

// A second, decorative copy follows the list by exactly one list width. Pausing restores the wrapped list.
function init_benefits(root) {
  const reduced = window.matchMedia("(prefers-reduced-motion: reduce)");
  const list = root.querySelector("ul");
  const track = list.parentElement;
  const frame = track.parentElement;
  const toggle = root.querySelector("button");
  const [pause, play] = toggle.querySelectorAll("svg");
  const copy = list.cloneNode(true);
  copy.setAttribute("aria-hidden", "true");
  let paused = false;
  let animation;

  function render() {
    const moving = !paused && !reduced.matches;
    if (reduced.matches && document.activeElement === toggle) {
      root.closest(".announcement-bar").querySelector(".js-alert-dismiss").focus();
    }
    toggle.classList.toggle("hidden", reduced.matches);
    toggle.classList.toggle("flex", !reduced.matches);
    toggle.setAttribute("aria-label", paused ? "Resume announcements" : "Pause announcements");
    pause.classList.toggle("hidden", paused);
    play.classList.toggle("hidden", !paused);
    animation?.cancel();
    copy.remove();
    list.classList.toggle("flex-wrap", !moving);
    track.classList.toggle("w-max", moving);
    track.classList.toggle("min-w-full", moving);
    frame.classList.toggle("mask-x-from-90%", moving);
    if (!moving) return;

    copy.className = list.className + " absolute left-full top-0 w-full";
    track.classList.add("relative");
    track.append(copy);
    animation = track.animate(
      [{ transform: "translateX(0)" }, { transform: "translateX(-100%)" }],
      { duration: list.offsetWidth * 25, iterations: Infinity }
    );
  }

  toggle.addEventListener("click", () => {
    paused = !paused;
    render();
  });
  reduced.addEventListener("change", render);
  render();
}

export function init_announcement_bars() {
  document.querySelectorAll(".js-announcement-bar-offer").forEach(init_offer);
  document.querySelectorAll(".js-announcement-bar-benefits").forEach(init_benefits);
}
