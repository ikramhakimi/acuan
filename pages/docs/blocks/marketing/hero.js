// Runs the Hero block: the product, cover, before and after, shop the room, and booking views. The other views need no JavaScript.
// Product: .js-hero-show around everything, with -pick on each input, -stage for swipes, and -color, -props, -word, -picture
// and -text on the parts of each product, in the order of the inputs. CSS shows the chosen product. This only adds the movement.
// Cover: .js-hero-dimmer around everything, with -control around a Slider. Its value sets --hero-light, from 0 to 1. The lamp
// brightens once as the page opens, until people touch the slider.
// Before and after: .js-hero-change around a Comparison. The divider moves once as the page opens, so people see that it can.
// Shop the room: .js-hero-room around everything, with -form, -submit (its button), -status and a -choose button in each
// popover, in the order of the checkboxes. The checkboxes hold the choice. Nothing is sent: it ends with a toast.
// Booking: .js-hero-booking around everything, with -form, -done for the answer, -when for the chosen time and -change.
// The form is a .js-form, so form.js checks it first. Nothing is sent.
const SHOW_MS = 600;
const EASE_MOVE = "cubic-bezier(0.22, 1, 0.36, 1)";
const SWIPE_DISTANCE = 48;
const OPEN_MS = 1400;
const DIM_LEVEL = 10;
const HINT_MS = 1600;
const HINT_DELAY = 500;
const HINT_DISTANCE = 14;

function init_show(root) {
  const find = (name) => [...root.querySelectorAll(`.js-hero-show-${name}`)];
  const picks = find("pick");
  const [stage] = find("stage");
  const colors = find("color");
  const props = find("props");
  const words = find("word");
  const pictures = find("picture");
  const texts = find("text").map((element, index) => ({ element, product: index % picks.length }));
  const reduced = window.matchMedia("(prefers-reduced-motion: reduce)");
  let current = picks.findIndex((pick) => pick.checked);
  let animations = [];

  const animate = (element, frames, options = {}) => {
    animations.push(element.animate(frames, { duration: SHOW_MS, easing: EASE_MOVE, fill: "backwards", ...options }));
  };

  // The one that leaves is hidden by CSS already, so its frames keep it visible until it is gone.
  const move = (from, to) => {
    const side = to > from ? 1 : -1;
    const leave = { duration: SHOW_MS / 2, easing: "ease-in" };
    const start = side > 0 ? "inset(0 0 0 100%)" : "inset(0 100% 0 0)";

    animations.forEach((animation) => animation.cancel());
    animations = [];

    animate(colors[from], [{ visibility: "visible" }, { visibility: "visible" }]);
    animate(colors[to], [{ clipPath: start, zIndex: -9 }, { clipPath: "inset(0)", zIndex: -9 }]);

    animate(pictures[from], [
      { visibility: "visible", translate: "0", rotate: "0deg", opacity: 1 },
      { visibility: "visible", translate: `${side * -60}% 0`, rotate: `${side * -10}deg`, opacity: 0 },
    ], leave);
    animate(pictures[to], [{ translate: `${side * 70}% 0`, rotate: `${side * 14}deg`, opacity: 0 }, {}], { delay: 80 });

    // The props travel further than the product, so they seem closer.
    animate(props[from], [
      { visibility: "visible", translate: "0", opacity: 1 },
      { visibility: "visible", translate: `${side * -30}% 0`, opacity: 0 },
    ], leave);
    animate(props[to], [{ translate: `${side * 45}% 0`, opacity: 0 }, {}], { duration: SHOW_MS * 1.4, delay: 60 });

    animate(words[from], [
      { visibility: "visible", translate: "0", opacity: 1 },
      { visibility: "visible", translate: `${side * -12}% 0`, opacity: 0 },
    ], leave);
    const letters = [...words[to].children];
    (side > 0 ? letters : letters.reverse()).forEach((letter, index) => {
      animate(letter, [{ translate: `${side * 40}% 0`, opacity: 0 }, {}], { delay: 100 + index * 45 });
    });

    texts.filter(({ product }) => product === to).forEach(({ element }) => {
      animate(element, [{ translate: "0 8px", opacity: 0 }, {}], { duration: SHOW_MS / 2, delay: 150 });
    });
  };

  root.addEventListener("change", (event) => {
    const next = picks.indexOf(event.target);
    if (next < 0 || next === current) return;
    if (!reduced.matches) move(current, next);
    current = next;
  });

  // A swipe over the product chooses the one beside it. The picker does the same for everyone else.
  let start_x = null;
  stage.addEventListener("pointerdown", (event) => { start_x = event.isPrimary ? event.clientX : null; });
  stage.addEventListener("pointercancel", () => { start_x = null; });
  stage.addEventListener("pointerup", (event) => {
    if (start_x === null) return;
    const distance = event.clientX - start_x;
    start_x = null;
    if (Math.abs(distance) < SWIPE_DISTANCE) return;
    picks[(current + (distance < 0 ? 1 : -1) + picks.length) % picks.length].click();
  });
}

function init_dimmer(root) {
  const control = root.querySelector(".js-hero-dimmer-control");
  const slider = control.querySelector("input");
  const level = Number(slider.value);

  // The event also tells Slider to show the new value.
  const set = (value) => {
    slider.value = value;
    slider.dispatchEvent(new Event("input", { bubbles: true }));
  };
  slider.addEventListener("input", () => root.style.setProperty("--hero-light", slider.value / 100));
  control.hidden = false;

  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

  let started = null;
  let is_opening = true;
  const stop = () => { is_opening = false; };
  const open = (time) => {
    if (!is_opening) return;
    started ??= time;
    const progress = Math.min(1, (time - started) / OPEN_MS);
    set(DIM_LEVEL + (level - DIM_LEVEL) * (1 - (1 - progress) ** 3));
    if (progress < 1) requestAnimationFrame(open);
  };

  ["pointerdown", "keydown"].forEach((name) => slider.addEventListener(name, stop));
  set(DIM_LEVEL);
  requestAnimationFrame(open);
}

function init_change(root) {
  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

  const control = root.querySelector(".js-comparison-control");
  const rest = Number(control.value);
  let started = null;
  let is_hinting = true;
  const stop = () => { is_hinting = false; };
  const hint = (time) => {
    if (!is_hinting) return;
    started ??= time;
    const progress = Math.min(1, (time - started) / HINT_MS);
    // One wave to the left and back. The event tells Comparison to follow.
    control.value = rest - HINT_DISTANCE * Math.sin(Math.PI * progress) ** 2;
    control.dispatchEvent(new Event("input", { bubbles: true }));
    if (progress < 1) requestAnimationFrame(hint);
  };

  ["pointerdown", "keydown"].forEach((name) => root.addEventListener(name, stop, { capture: true }));
  setTimeout(() => requestAnimationFrame(hint), HINT_DELAY);
}

function init_room(root) {
  const find = (name) => root.querySelector(`.js-hero-room-${name}`);
  const form = find("form");
  const status = find("status");
  const label = find("submit").querySelector(".button-label") ?? find("submit");
  const boxes = [...form.querySelectorAll('[type="checkbox"]')];
  const buttons = [...root.querySelectorAll(".js-hero-room-choose")];
  const get_pieces = () => {
    const chosen = boxes.filter((box) => box.checked);
    return chosen.length > 0 ? chosen : boxes;
  };
  const get_total = (pieces) => `$${pieces.reduce((sum, box) => sum + Number(box.dataset.price), 0).toLocaleString("en")}`;

  const update = () => {
    const pieces = get_pieces();
    const text = `Add ${pieces.length === boxes.length ? "All " : ""}${pieces.length}, ${get_total(pieces)}`;
    label.textContent = text;
    buttons.forEach((button, index) => {
      const verb = boxes[index].checked ? "Remove" : "Choose";
      (button.querySelector(".button-label") ?? button).textContent = verb;
      button.setAttribute("aria-label", `${verb} ${boxes[index].value}`);
    });
  };

  buttons.forEach((button, index) => button.addEventListener("click", () => {
    boxes[index].checked = !boxes[index].checked;
    update();
    button.closest("[popover]").hidePopover();
    status.textContent = `${boxes[index].value} ${boxes[index].checked ? "chosen" : "removed"}. ${label.textContent}`;
  }));
  form.addEventListener("change", update);
  form.addEventListener("submit", (event) => {
    event.preventDefault();
    const pieces = get_pieces();
    const names = pieces.length === 1 ? pieces[0].value : `${pieces.length} products`;
    document.dispatchEvent(new CustomEvent("toast-show", {
      detail: { variant: "success", message: `${names} added to your cart, ${get_total(pieces)}.` },
    }));
    form.reset();
    update();
  });
  // The browser may have kept the choice after a reload.
  update();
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
  document.querySelectorAll(".js-hero-show").forEach(init_show);
  document.querySelectorAll(".js-hero-dimmer").forEach(init_dimmer);
  document.querySelectorAll(".js-hero-change").forEach(init_change);
  document.querySelectorAll(".js-hero-room").forEach(init_room);
  document.querySelectorAll(".js-hero-booking").forEach(init_booking);
}
