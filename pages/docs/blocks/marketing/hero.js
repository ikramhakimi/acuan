// Runs the Hero block: the product, cover, before and after, shop the room, interface, booking, lead form and finder views.
// The other views need no JavaScript.
// Product: .js-hero-show around everything, with -pick on each input, -stage for swipes, and -color, -props, -word, -picture
// and -text on the parts of each product, in the order of the inputs. CSS shows the chosen product. This only adds the movement.
// Cover: .js-hero-dimmer around everything, with -control around a Slider. Its value sets --hero-light, from 0 to 1. The lamp
// brightens once as the page opens, until people touch the slider.
// Before and after: .js-hero-change around a Comparison. The divider moves once as the page opens, so people see that it can.
// Shop the room: .js-hero-room around everything, with -form, -submit (its button), -status and a -choose button in each
// popover, in the order of the checkboxes. The checkboxes hold the choice. Nothing is sent: it ends with a toast.
// Interface: .js-hero-packing around everything, with data-low. An -order per order, with data-state, data-items and
// data-packed, and a -parcel in the same order, with -box, -item, -flap and -lid inside. Then -stock with data-key and
// data-count, -count inside it, -pack, -status, -end with a -small box per order and its -end-text, and -reset.
// Booking: .js-hero-booking around everything, with -form, -day on each day, -slots around the times of each day, in the order
// of the days, -slot on each time, -submit, -status, -done for the answer, -when for the chosen time and -change.
// CSS shows the times of the chosen day. This keeps a free time chosen and names it on the button. Nothing is sent.
// Lead form: .js-hero-lead around everything, with the prices in data-prices, -piece, -price, -status, -blade (the tape
// measure), -form around a Stepper, -done for the answer, -name, -email and -change. Nothing is sent.
// Finder: .js-hero-finder around everything, with -form, -input, -suggestion, -count, -status (for screen readers), -products
// and a -product per result, with data-search, data-keywords and data-wall. It searches only the products in the page.
import { normalize } from "../../../../components/combobox/combobox.js";

const SHOW_MS = 600;
const EASE_MOVE = "cubic-bezier(0.22, 1, 0.36, 1)";
const SWIPE_DISTANCE = 48;
const OPEN_MS = 1400;
const DIM_LEVEL = 10;
const HINT_MS = 1600;
const HINT_DELAY = 500;
const HINT_DISTANCE = 14;
const SINK_DISTANCE = "5rem";
const SHELF_SIZE = 3;
const STATUS_DELAY = 500;
const SMALL_WORDS = new Set(["a", "an", "and", "for", "i", "in", "me", "my", "need", "of", "some", "the", "to", "want", "with"]);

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

function init_packing(root) {
  const find = (name) => root.querySelector(`.js-hero-packing-${name}`);
  const find_all = (name, parent = root) => [...parent.querySelectorAll(`.js-hero-packing-${name}`)];
  const orders = find_all("order");
  const parcels = find_all("parcel");
  const stock = find_all("stock").map((element) => ({
    element,
    key: element.dataset.key,
    start: Number(element.dataset.count),
    count: element.querySelector(".js-hero-packing-count"),
  }));
  const reduced = window.matchMedia("(prefers-reduced-motion: reduce)");
  let current = 0;
  let is_busy = false;

  // Ends at once when people prefer less motion.
  const play = (elements, frames, duration, step = 0) => Promise.all(elements.map((element, index) => (
    element.animate(frames, {
      duration: reduced.matches ? 0 : duration,
      delay: reduced.matches ? 0 : index * step,
      easing: EASE_MOVE,
      fill: "both",
    }).finished
  )));

  const set_count = (item, value) => {
    item.element.dataset.count = value;
    item.count.textContent = value;
    item.element.toggleAttribute("data-low", value <= Number(root.dataset.low));
  };

  const take_from_stock = (keys) => {
    stock.filter(({ key }) => keys.includes(key)).forEach((item) => {
      set_count(item, Number(item.element.dataset.count) - keys.filter((key) => key === item.key).length);
      if (!reduced.matches) item.count.animate([{ backgroundColor: "#f5b83d" }, {}], { duration: 1200, easing: "ease-out" });
    });
  };

  const show_progress = () => {
    root.querySelector(".js-progress").dispatchEvent(new CustomEvent("progress-set", {
      bubbles: true,
      detail: { value: current, value_text: `${current} of ${orders.length} packed` },
    }));
  };

  const show = () => {
    const is_end = current === orders.length;
    orders.forEach((order, index) => {
      order.dataset.state = index < current ? "done" : index === current ? "current" : "waiting";
    });
    parcels.forEach((parcel, index) => { parcel.hidden = index !== current; });
    find("end").hidden = !is_end;
    find("pack").hidden = is_end;
    find("reset").hidden = !is_end;
    show_progress();
  };

  const pack = async () => {
    if (is_busy || current === orders.length) return;
    is_busy = true;
    const { name, items } = orders[current].dataset;
    const parcel = parcels[current];
    const box = find_all("box", parcel);

    await play(find_all("item", parcel), [{}, { transform: `translateY(${SINK_DISTANCE})` }], 320, 70);
    take_from_stock(items.split(" "));
    play(find_all("flap", parcel), [{}, { transform: "scaleX(0)" }], 160);
    await play(find_all("lid", parcel), [{}, { transform: "scaleY(1)", scale: "1" }], 200);
    await play(box, [{}, { transform: "translateX(60%)", opacity: 0 }], 260);

    current += 1;
    show();
    const next = orders[current]?.dataset.name;
    if (next) {
      find("status").textContent = `${name} is packed. Next: ${next}.`;
      play(find_all("box", parcels[current]), [{ transform: "translateX(-40%)", opacity: 0 }, {}], 320);
    } else {
      find("status").textContent = find("end-text").innerText.replace(/\s+/g, " ");
      play(find_all("small"), [{ transform: "translateY(-1.5rem)", opacity: 0 }, {}], 320, 70);
      find("reset").focus({ preventScroll: true });
    }
    is_busy = false;
  };

  const reset = () => {
    parcels.forEach((parcel) => parcel.getAnimations({ subtree: true }).forEach((animation) => animation.cancel()));
    stock.forEach((item) => set_count(item, item.start));
    current = 0;
    show();
    find("status").textContent = `${orders.length} orders to pack. First: ${orders[0].dataset.name}.`;
    find("pack").focus({ preventScroll: true });
  };

  find("pack").addEventListener("click", pack);
  find("reset").addEventListener("click", reset);
}

function init_booking(root) {
  const find = (name) => root.querySelector(`.js-hero-booking-${name}`);
  const find_all = (name) => [...root.querySelectorAll(`.js-hero-booking-${name}`)];
  const form = find("form");
  const done = find("done");
  const days = find_all("day");
  const sets = find_all("slots").map((set) => [...set.querySelectorAll(".js-hero-booking-slot")]);

  const chosen = () => find_all("slot").find((slot) => slot.checked);

  const show_choice = () => {
    const slot = chosen();
    if (slot) find("submit").textContent = `Book ${slot.dataset.short}`;
  };

  // Another day keeps the same time when it is free, and takes the first free time when it is not.
  const choose_day = (index) => {
    const time = chosen()?.dataset.time;
    const free = sets[index].filter((slot) => !slot.disabled);
    const slot = free.find((item) => item.dataset.time === time) ?? free[0];
    if (slot) slot.checked = true;
  };

  form.addEventListener("change", (event) => {
    const day = days.indexOf(event.target);
    if (day >= 0) choose_day(day);
    show_choice();
    if (day >= 0) find("status").textContent = `${chosen()?.dataset.long} is chosen.`;
  });

  document.addEventListener("submit", (event) => {
    if (event.target !== form) return;

    event.preventDefault();
    const slot = chosen();
    if (!slot) return;

    // Invisible instead of hidden, so the bar keeps its height.
    find("when").textContent = slot.dataset.long;
    form.classList.add("invisible");
    done.hidden = false;
    done.focus();
  });

  find("change").addEventListener("click", () => {
    done.hidden = true;
    form.classList.remove("invisible");
    days.find((day) => day.checked)?.focus();
  });

  // The browser can restore an earlier choice when people come back to the page.
  show_choice();
}

function init_lead(root) {
  const find = (name) => root.querySelector(`.js-hero-lead-${name}`);
  const { pieces, woods } = JSON.parse(root.dataset.prices);
  const form = find("form");
  const done = find("done");

  const show_price = () => {
    const data = new FormData(form);
    const piece = pieces[data.get("hero_piece")];
    const wood = woods[data.get("hero_wood")];
    const width = Number(data.get("hero_width"));
    const price = Math.round(((piece.base + (piece.metre * width) / 100) * wood.rate) / 10) * 10;

    find("price").textContent = `$${price.toLocaleString("en-US")}`;
    find("piece").textContent = `${piece.label}, ${wood.label.toLowerCase()}, ${width} cm`;
    find("blade").parentElement.style.setProperty("--hero-width", width);
  };

  // The price moves with the slider. Screen readers hear it once, when the choice is made.
  form.addEventListener("input", show_price);
  form.addEventListener("change", (event) => {
    if (!["hero_piece", "hero_width", "hero_wood"].includes(event.target.name)) return;
    find("status").textContent = `${find("piece").textContent}, about ${find("price").textContent}`;
  });

  // The Stepper stops the event before the last step, and form.js when a field needs work.
  document.addEventListener("submit", (event) => {
    if (event.target !== form) return;

    const is_valid = !event.defaultPrevented;
    event.preventDefault();
    if (!is_valid) return;

    const data = new FormData(form);
    find("name").textContent = data.get("hero_name");
    find("email").textContent = data.get("hero_email");
    form.classList.add("invisible");
    done.hidden = false;
    done.focus();
  });

  find("change").addEventListener("click", () => {
    done.hidden = true;
    form.classList.remove("invisible");
    form.querySelector(".js-stepper-step").click();
  });

  // The browser can restore earlier answers when people come back to the page.
  show_price();
}

function init_finder(root) {
  const find = (name) => root.querySelector(`.js-hero-finder-${name}`);
  const input = find("input");
  const list = find("products");
  const suggestions = [...root.querySelectorAll(".js-hero-finder-suggestion")];
  const reduced = window.matchMedia("(prefers-reduced-motion: reduce)");
  const get_words = (text) => normalize(text).split(/[^\p{L}\p{N}]+/u).filter(Boolean);
  const products = [...root.querySelectorAll(".js-hero-finder-product")].map((element) => ({
    element,
    names: get_words(element.dataset.search),
    keywords: get_words(element.dataset.keywords),
  }));
  let shown = products.slice(0, SHELF_SIZE);
  let status_timer = 0;

  // "lamps" also finds "lamp".
  const has = (words, word) => {
    const single = word.length > 3 ? word.replace(/s$/, "") : word;
    return words.some((item) => item.startsWith(single));
  };

  // Keeps the products that match the most words. A word in the name counts more than one in the keywords.
  const search = (words) => {
    const scored = products.map((product) => {
      const in_name = words.filter((word) => has(product.names, word)).length;
      const in_all = words.filter((word) => has(product.names, word) || has(product.keywords, word)).length;
      return { product, in_name, in_all };
    });
    const best = Math.max(...scored.map(({ in_all }) => in_all));
    if (best === 0) return [];

    return scored
      .filter(({ in_all }) => in_all === best)
      .sort((first, second) => second.in_name - first.in_name)
      .map(({ product }) => product);
  };

  // A product that stays slides to its new place. A new one is put down on the shelf.
  const fill_shelf = (next) => {
    const is_same = next.length === shown.length && next.every((product, index) => product === shown[index]);
    if (is_same) return;

    const places = new Map(shown.map(({ element }) => [element, element.getBoundingClientRect().left]));
    products.forEach(({ element }) => {
      element.getAnimations().forEach((animation) => animation.cancel());
      element.hidden = true;
    });
    next.forEach(({ element }) => {
      element.hidden = false;
      list.append(element);
    });
    shown = next;
    root.style.setProperty("--hero-wall", next[0].element.dataset.wall);
    if (reduced.matches) return;

    next.forEach(({ element }, index) => {
      const from = places.get(element);
      const start = from === undefined
        ? { translate: "0 -2rem", opacity: 0 }
        : { translate: `${from - element.getBoundingClientRect().left}px 0` };
      element.animate([start, { translate: "0 0" }], {
        duration: SHOW_MS / 1.5,
        delay: from === undefined ? index * 60 : 0,
        easing: EASE_MOVE,
        fill: "backwards",
      });
    });
  };

  const update = () => {
    const query = input.value.trim();
    const words = get_words(query).filter((word) => !SMALL_WORDS.has(word));
    const matches = words.length > 0 ? search(words) : [];
    const more = matches.length > SHELF_SIZE ? `, showing ${SHELF_SIZE}` : "";
    let text = root.dataset.loved;
    if (matches.length > 0) text = `${matches.length} for “${query}”${more}`;
    else if (words.length > 0) text = `Nothing for “${query}” yet. ${root.dataset.loved}:`;

    fill_shelf(matches.length > 0 ? matches.slice(0, SHELF_SIZE) : products.slice(0, SHELF_SIZE));
    find("count").textContent = text;
    suggestions.forEach((button) => {
      button.setAttribute("aria-pressed", String(normalize(button.textContent) === normalize(query)));
    });

    // Waits for a pause, so screen readers do not interrupt each letter.
    clearTimeout(status_timer);
    status_timer = setTimeout(() => { find("status").textContent = query === "" ? "" : text; }, STATUS_DELAY);
  };

  input.addEventListener("input", update);
  suggestions.forEach((button) => button.addEventListener("click", () => {
    // A second click clears the search.
    input.value = button.getAttribute("aria-pressed") === "true" ? "" : button.textContent.trim();
    update();
  }));

  // The results are there already, so sending the form moves to the first one.
  find("form").addEventListener("submit", (event) => {
    event.preventDefault();
    shown[0].element.querySelector("a").focus();
  });

  // The browser can restore an earlier search when people come back to the page.
  if (input.value !== "") update();
}

export function init_heroes() {
  document.querySelectorAll(".js-hero-show").forEach(init_show);
  document.querySelectorAll(".js-hero-dimmer").forEach(init_dimmer);
  document.querySelectorAll(".js-hero-change").forEach(init_change);
  document.querySelectorAll(".js-hero-room").forEach(init_room);
  document.querySelectorAll(".js-hero-packing").forEach(init_packing);
  document.querySelectorAll(".js-hero-booking").forEach(init_booking);
  document.querySelectorAll(".js-hero-lead").forEach(init_lead);
  document.querySelectorAll(".js-hero-finder").forEach(init_finder);
}
