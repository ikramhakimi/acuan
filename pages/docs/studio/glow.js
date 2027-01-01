// Glow editor at /docs/studio/glow. Keeps one glow in `glow`, shows it with fill_glow() and saves it in the address.
// Required hooks: the .js-glow-* elements in pages/docs/studio/glow.php. Controls are found by their name.
import { show_toast } from "../../../components/toast/toast.js";
import { contrast, hex_to_oklch, oklch_to_hex, parse_hex, read_css_color } from "./color.js";
import {
  LIGHT_LIMITS, MAX_LIGHTS, clean_glow, fill_glow, get_poses, presets, write_html, write_php,
} from "./glow-state.js";

const LIGHT_FIELDS = ["x", "y", "width", "height", "angle", "opacity", "fade"];
const GLOW_FIELDS = ["seconds", "distance", "hardness", "strength", "size"];
const STEPS = { ArrowLeft: [-1, 0], ArrowRight: [1, 0], ArrowUp: [0, -1], ArrowDown: [0, 1] };
const SAVE_DELAY = 300;
const NEEDS = 4.5;
const POSE_STEPS = [0, 1, 2, 3, 4];

const copy = (value) => JSON.parse(JSON.stringify(value));
const limit = (value, [min, max]) => Math.min(max, Math.max(min, Math.round(value)));
const between = (min, max) => min + Math.random() * (max - min);

function read_address() {
  const saved = new URLSearchParams(location.hash.slice(1)).get("glow");
  const preset = new URLSearchParams(location.search).get("preset");

  try {
    if (saved) return clean_glow(JSON.parse(saved));
  } catch {
    // A broken link opens the preset.
  }
  return clean_glow({ preset });
}

// Lightness and chroma of the base and of the lights. Near hues never mix to gray.
const PALETTES = {
  pale: { base: [0.993, 0.004], lightness: [0.84, 0.93], chroma: [0.05, 0.1] },
  solid: { base: [0.84, 0.09], lightness: [0.74, 0.92], chroma: [0.07, 0.13] },
  dark: { base: [0.19, 0.035], lightness: [0.34, 0.48], chroma: [0.09, 0.16] },
};

// Keeps the tone, so light text stays on dark colors. In the light tone, half of the results are solid.
function random_glow(current) {
  const hue = between(0, Math.PI * 2);
  const from_above = Math.random() < 0.3;
  const count = Math.round(between(2, 4));
  const palette = PALETTES[current.tone === "dark" ? "dark" : ["pale", "solid"][Math.round(Math.random())]];

  return clean_glow({
    ...current,
    base: oklch_to_hex({ l: palette.base[0], c: palette.base[1], h: hue }),
    lights: Array.from({ length: count }, (_, index) => ({
      x: ((index + between(0.2, 0.8)) / count) * 110 - 5,
      y: from_above ? between(-10, 20) : between(92, 118),
      width: between(40, 75),
      height: between(50, 95),
      angle: 0,
      color: oklch_to_hex({ l: between(...palette.lightness), c: between(...palette.chroma), h: hue + between(-0.9, 0.9) }),
      opacity: between(85, 100),
      fade: between(75, 100),
    })),
  });
}

export function init_glow_editor() {
  const editor = document.querySelector(".js-glow-editor");
  if (!editor) return;

  const find = (name) => editor.querySelector(`.js-glow-${name}`);
  const form = find("form");
  const area = find("area");
  const panel = find("panel");
  const output = panel.querySelector(".glow-backdrop");
  const handles = find("handles");
  const list = find("lights");
  const fields = form.elements;
  const reduced_motion = window.matchMedia("(prefers-reduced-motion: reduce)");
  const surface = Object.assign(document.createElement("canvas"), { width: 120, height: 60 });

  let glow = read_address();
  let selected = glow.lights.length - 1;
  let save_timer = 0;
  let is_filling = false;

  // A big step gets its own place in the history, so Back undoes it.
  function save(is_step) {
    clearTimeout(save_timer);
    const write = () => {
      const address = `#${new URLSearchParams({ glow: JSON.stringify(glow) })}`;
      history[is_step ? "pushState" : "replaceState"](null, "", address);
    };

    if (is_step) write();
    else save_timer = setTimeout(write, SAVE_DELAY);
  }

  // Writes the values that wait for the timer, before a big step adds its own place.
  function flush() {
    clearTimeout(save_timer);
    history.replaceState(null, "", `#${new URLSearchParams({ glow: JSON.stringify(glow) })}`);
  }

  function set_field(name, value) {
    const field = fields[name];
    if (field === document.activeElement && field.type === "text") return;
    if (field.type === "checkbox") field.checked = value;
    else field.value = value;
    // Updates the number beside a slider.
    if (field.type === "range") field.dispatchEvent(new Event("input", { bubbles: true }));
  }

  function show_color(name, color) {
    set_field(name, color);
    find(`${name}-picker`).value = color;
    if (parse_hex(fields[name].value) === color) show_color_error(name, false);
  }

  function show_color_error(name, is_wrong) {
    const error = fields[name].closest(".js-field").querySelector(".js-field-error");

    fields[name].setAttribute("aria-invalid", String(is_wrong));
    error.hidden = !is_wrong;
    error.textContent = is_wrong ? "Enter a hex color, such as #f2c46d." : "";
    if (is_wrong) fields[name].setAttribute("aria-describedby", error.id);
    else fields[name].removeAttribute("aria-describedby");
  }

  function show_controls() {
    const light = glow.lights[selected];

    is_filling = true;
    LIGHT_FIELDS.forEach((name) => set_field(name, light[name]));
    GLOW_FIELDS.forEach((name) => set_field(name, glow[name]));
    set_field("motion", glow.motion);
    set_field("grain", glow.grain);
    set_field("tone", glow.tone);
    show_color("color", light.color);
    show_color("base", glow.base);
    is_filling = false;

    find("light-title").textContent = `Light ${selected + 1}`;
    find("add").disabled = glow.lights.length >= MAX_LIGHTS;
    find("delete").disabled = glow.lights.length === 1;
    find("front").disabled = selected === glow.lights.length - 1;
    find("motion-fields").hidden = glow.motion === "still";
    find("grain-fields").hidden = !glow.grain;
    find("pause").hidden = glow.motion === "still" || reduced_motion.matches;
    find("reduced").hidden = glow.motion === "still" || !reduced_motion.matches;
  }

  // Keeps the buttons that are there, so a drag or the focus is not lost.
  function match_count(parent, template) {
    while (parent.children.length > glow.lights.length) parent.lastElementChild.remove();
    while (parent.children.length < glow.lights.length) parent.append(find(template).content.cloneNode(true));
  }

  function show_lights() {
    match_count(list, "light-template");
    match_count(handles, "handle-template");

    const area_box = area.getBoundingClientRect();
    const panel_box = panel.getBoundingClientRect();
    glow.lights.forEach((light, index) => {
      const choice = list.children[index].querySelector("button");
      const handle = handles.children[index];
      const room = handle.offsetWidth / 2 + 4;
      const left = panel_box.left - area_box.left + (light.x / 100) * panel_box.width;
      const top = panel_box.top - area_box.top + (light.y / 100) * panel_box.height;

      choice.setAttribute("aria-pressed", String(index === selected));
      choice.querySelector(".js-glow-light-color").style.backgroundColor = light.color;
      choice.querySelector(".js-glow-light-name").textContent = index + 1;
      choice.setAttribute("aria-label", `Light ${index + 1}`);

      // A light far outside the panel keeps its handle at the edge of the preview.
      handle.style.left = `${Math.min(area_box.width - room, Math.max(room, left))}px`;
      handle.style.top = `${Math.min(area_box.height - room, Math.max(room, top))}px`;
      handle.style.borderColor = light.color;
      handle.textContent = index + 1;
      handle.setAttribute("aria-pressed", String(index === selected));
      handle.setAttribute("aria-label", `Light ${index + 1}, ${light.x}% across, ${light.y}% down`);
    });
  }

  // Draws the lights small and reads the worst pixel behind the text. Step is a place in the list of get_poses().
  function worst_contrast(text_color, step) {
    const context = surface.getContext("2d", { willReadFrequently: true });
    const { width, height } = surface;
    const box = panel.getBoundingClientRect();

    context.resetTransform();
    context.globalAlpha = 1;
    context.fillStyle = glow.base;
    context.fillRect(0, 0, width, height);
    glow.lights.forEach((light, index) => {
      const poses = get_poses(glow, light, index, box.width / box.height);
      const [across, down, scale] = poses[step % poses.length];
      const gradient = context.createRadialGradient(0, 0, 0, 0, 0, 1);

      gradient.addColorStop(0, light.color);
      gradient.addColorStop(light.fade / 100, `${light.color}00`);
      context.resetTransform();
      // The angle turns in real pixels, so the panel's shape comes first.
      context.scale(width / box.width, height / box.height);
      context.translate(((light.x + across) / 100) * box.width, ((light.y + down) / 100) * box.height);
      context.rotate((light.angle * Math.PI) / 180);
      context.scale((light.width / 100) * box.width * scale, (light.height / 100) * box.height * scale);
      context.globalAlpha = light.opacity / 100;
      context.fillStyle = gradient;
      context.beginPath();
      context.arc(0, 0, 1, 0, Math.PI * 2);
      context.fill();
    });

    const grain = glow.grain ? glow.strength / 100 : 0;
    let worst = 21;
    for (const part of editor.querySelectorAll(".js-glow-text")) {
      const text = part.getBoundingClientRect();
      const left = Math.min(width - 1, Math.max(0, Math.floor(((text.left - box.left) / box.width) * width)));
      const top = Math.min(height - 1, Math.max(0, Math.floor(((text.top - box.top) / box.height) * height)));
      const across = Math.max(1, Math.min(width - left, Math.ceil((text.width / box.width) * width)));
      const down = Math.max(1, Math.min(height - top, Math.ceil((text.height / box.height) * height)));
      const { data } = context.getImageData(left, top, across, down);

      for (let index = 0; index < data.length; index += 4) {
        // Soft light with black squares a channel. Dark dots help light text, so they count only for dark text.
        const color = [0, 1, 2].map((channel) => {
          const value = data[index + channel] / 255;
          const dark = glow.tone === "light" ? value + (value * value - value) * grain : value;
          return Math.round(dark * 255).toString(16).padStart(2, "0");
        });
        worst = Math.min(worst, contrast(`#${color.join("")}`, text_color));
      }
    }
    return worst;
  }

  function show_contrast() {
    // Without a size there is nothing to read yet. The observer below calls this again.
    if (panel.offsetWidth === 0 || panel.offsetHeight === 0) return;

    const text_color = read_css_color(getComputedStyle(find("text")).color).hex;
    const ratio = Math.floor(Math.min(...POSE_STEPS.map((step) => worst_contrast(text_color, step))) * 10) / 10;
    const is_pass = ratio >= NEEDS;
    const advice = glow.tone === "light" ? "Use lighter colors, or light text." : "Use darker colors, or dark text.";
    const message = is_pass ? "Easy to read, at rest and at the ends of the movement." : `Text needs ${NEEDS}:1. ${advice}`;

    find("ratio").textContent = `${ratio.toFixed(1)}:1`;
    find("pass").hidden = !is_pass;
    find("fail").hidden = is_pass;
    // Only a new result is announced, not every step of a drag.
    if (find("contrast").textContent !== message) find("contrast").textContent = message;
  }

  function show_code() {
    for (const [name, code] of [["php", write_php(glow)], ["html", write_html(glow)]]) {
      find(name).querySelector(".js-code-block-source").textContent = code;
    }
  }

  function show_glow() {
    fill_glow(output, glow);
    panel.dataset.tone = glow.tone;
    show_lights();
    show_contrast();
    show_code();
  }

  function update(is_step = false) {
    show_controls();
    show_glow();
    save(is_step);
  }

  function replace_glow(next) {
    flush();
    glow = next;
    selected = glow.lights.length - 1;
    update(true);
  }

  function select(index) {
    if (index === selected) return;
    selected = index;
    show_controls();
    show_lights();
  }

  form.addEventListener("submit", (event) => event.preventDefault());
  form.addEventListener("input", ({ target }) => {
    if (is_filling) return;

    const { name, value } = target;
    const light = glow.lights[selected];
    if (target.type === "color") {
      const key = target.dataset.color;
      (key === "base" ? glow : light)[key] = value;
      fields[key].value = value;
    } else if (name === "color" || name === "base") {
      const color = parse_hex(value);
      show_color_error(name, !color);
      if (!color) return;
      (name === "base" ? glow : light)[name] = color;
    } else if (LIGHT_FIELDS.includes(name)) {
      light[name] = Number(value);
    } else if (GLOW_FIELDS.includes(name)) {
      glow[name] = Number(value);
    } else if (name === "motion") {
      glow.motion = value;
    } else if (name === "grain") {
      glow.grain = target.checked;
    } else if (name === "tone") {
      glow.tone = value;
    }
    update();
  });
  // A wrong color goes back to the last good one.
  form.addEventListener("focusout", ({ target }) => {
    if (target.name === "color") target.value = glow.lights[selected].color;
    else if (target.name === "base") target.value = glow.base;
    else return;
    show_color_error(target.name, false);
  });

  editor.querySelectorAll(".js-glow-preset").forEach((button) => {
    button.addEventListener("click", () => replace_glow(clean_glow({ preset: button.dataset.preset })));
  });
  find("random").addEventListener("click", () => replace_glow(random_glow(glow)));

  list.addEventListener("click", ({ target }) => {
    const item = target.closest("li");
    if (item) select([...list.children].indexOf(item));
  });
  find("add").addEventListener("click", () => {
    const next = copy(glow);
    next.lights.push({ ...next.lights[selected], x: 50, y: 50, width: 35, height: 50, angle: 0 });
    replace_glow(next);
  });
  find("front").addEventListener("click", () => {
    const next = copy(glow);
    next.lights.push(...next.lights.splice(selected, 1));
    replace_glow(next);
    list.lastElementChild.querySelector("button").focus();
  });
  find("delete").addEventListener("click", () => {
    const next = copy(glow);
    next.lights.splice(selected, 1);
    replace_glow(next);
    list.lastElementChild.querySelector("button").focus();
  });

  // Dragging and the arrow keys do the same as the two position sliders.
  function move(light, x, y) {
    light.x = limit(x, LIGHT_LIMITS.x);
    light.y = limit(y, LIGHT_LIMITS.y);
    update();
  }

  handles.addEventListener("pointerdown", (event) => {
    const handle = event.target.closest("button");
    if (!handle || event.button !== 0) return;

    const index = [...handles.children].indexOf(handle);
    const light = glow.lights[index];
    const start = { x: light.x, y: light.y, left: event.clientX, top: event.clientY };
    const box = panel.getBoundingClientRect();
    select(index);
    handle.setPointerCapture(event.pointerId);

    const drag = ({ clientX, clientY }) => {
      move(
        light,
        start.x + ((clientX - start.left) / box.width) * 100,
        start.y + ((clientY - start.top) / box.height) * 100,
      );
    };
    handle.addEventListener("pointermove", drag);
    handle.addEventListener("lostpointercapture", () => handle.removeEventListener("pointermove", drag), { once: true });
  });
  handles.addEventListener("click", ({ target }) => {
    const index = [...handles.children].indexOf(target.closest("button"));
    if (index >= 0) select(index);
  });
  handles.addEventListener("keydown", (event) => {
    const step = STEPS[event.key];
    const index = [...handles.children].indexOf(event.target);
    if (!step || index < 0) return;

    event.preventDefault();
    select(index);
    const light = glow.lights[index];
    const size = event.shiftKey ? 5 : 1;
    move(light, light.x + step[0] * size, light.y + step[1] * size);
  });

  find("pause").addEventListener("click", () => {
    const is_paused = panel.toggleAttribute("data-paused");
    find("pause-label").textContent = is_paused ? "Play" : "Pause";
  });
  find("show-handles").addEventListener("change", ({ target }) => { handles.hidden = !target.checked; });
  find("width").addEventListener("change", ({ target }) => {
    panel.style.maxWidth = target.value === "full" ? "" : `${target.value}px`;
  });
  find("link").addEventListener("click", async () => {
    flush();
    try {
      await navigator.clipboard.writeText(location.href);
      show_toast({ message: "Link copied", variant: "success" });
    } catch {
      show_toast({ message: "Could not copy. Copy the address of this page instead.", variant: "danger" });
    }
  });

  window.addEventListener("popstate", () => {
    clearTimeout(save_timer);
    glow = read_address();
    selected = glow.lights.length - 1;
    show_controls();
    show_glow();
  });
  reduced_motion.addEventListener("change", show_controls);
  new ResizeObserver(() => {
    show_lights();
    show_contrast();
  }).observe(panel);
  new ResizeObserver(show_lights).observe(area);

  show_controls();
  show_glow();
}
