// Design studio at /docs/studio. Reads the controls, applies the tokens to the preview frame and writes the exports.
// Required hooks: the .js-studio-* elements in pages/docs/studio.php, and the JSON in .js-studio-data.
import { show_toast } from "../../../components/toast/toast.js";
import { contrast, parse_hex, read_css_color } from "./color.js";
import { follow, get_overrides, to_display, write_css } from "./tokens.js";
import { write_design_md, write_prompt } from "./design-md.js";

const STORAGE_KEY = "acuan-studio";
const FONT_HOST = "https://fonts.googleapis.com/";
const SECTION_GAP = 24;
const FILES = { design: ["DESIGN.md", "text/markdown"], tokens: ["tokens.css", "text/css"] };

// Text, background, ratio it needs, name, and what to do when it fails.
const PAIRS = [
  ["--text-color-on-primary", "--color-primary", 4.5, "Button label", "pick a darker or lighter primary."],
  ["--text-color-on-primary", "--color-primary-hover", 4.5, "Button label on hover", "pick a darker or lighter primary."],
  ["--text-color-on-primary-muted", "--color-primary", 4.5, "Quiet text on primary", "use text-on-primary instead."],
  ["--color-primary", "--color-muted", 4.5, "Primary as text", "use text-strong for text, and primary only as a fill."],
  ["--color-primary", "--color-surface", 3, "Primary fill on a card", "give primary shapes a border."],
  ["--color-ring", "--color-background", 3, "Focus outline", "pick a darker ring."],
  ["--text-color-body", "--color-background", 4.5, "Body text", "use text-strong."],
  ["--text-color-muted", "--color-muted", 4.5, "Muted text", "use text-body."],
  ["--text-color-on-ink-muted", "--color-ink", 4.5, "Quiet text on ink", "use text-on-ink."],
];

function read_storage() {
  try {
    return JSON.parse(localStorage.getItem(STORAGE_KEY)) ?? {};
  } catch {
    return {};
  }
}

// Without storage the studio still works. The draft is gone after a reload.
function write_storage(state) {
  try {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
  } catch {
    // Nothing to do.
  }
}

function download(name, type, text) {
  const link = Object.assign(document.createElement("a"), {
    href: URL.createObjectURL(new Blob([text], { type })),
    download: name,
  });

  link.click();
  setTimeout(() => URL.revokeObjectURL(link.href), 1000);
}

export function init_studio() {
  const studio = document.querySelector(".js-studio");
  if (!studio) return;

  const find = (name) => studio.querySelector(`.js-studio-${name}`);
  const data = JSON.parse(find("data").textContent);
  const form = find("form");
  const frame = find("frame");
  const picker = find("picker");
  const screen = studio.querySelector('select[name="screen"]');
  const { primary } = form.elements;
  const primary_error = primary.closest(".js-field").querySelector(".js-field-error");

  // Holds every token on one element, so the browser can work out var() and color-mix() without the frame.
  const probe = document.createElement("span");
  probe.hidden = true;
  studio.append(probe);

  let overrides = {};
  let values = {};
  let checks = [];
  let is_new_screen = false;

  function resolve(color) {
    probe.style.color = color;
    return read_css_color(getComputedStyle(probe).color);
  }

  const get_hex = (name) => resolve(`var(${name})`).hex;
  const get_color = (name) => {
    const { hex, alpha } = resolve(`var(${name})`);
    return alpha > 0.995 ? hex : `${hex} at ${Math.round(alpha * 100)}%`;
  };

  // A formula, such as calc(var(--radius-control) * 2), is measured. Two decimals are enough.
  const is_formula = (value) => /^(calc|min|max)\(/.test(value);
  const get_size = (name) => {
    const value = follow(values, name);
    if (!is_formula(value)) return to_display(value);

    probe.style.borderRadius = value;
    return `${Number(parseFloat(getComputedStyle(probe).borderRadius).toFixed(2))}px`;
  };

  function set_probe() {
    for (const [name, value] of Object.entries(values)) probe.style.setProperty(name, value);
  }

  const ramp_values = (name) => (
    Object.fromEntries(Object.entries(data.neutrals[name]).map(([shade, color]) => [`--color-${name}-${shade}`, color]))
  );
  const token_values = Object.fromEntries(data.tokens.map(({ name, value }) => [name, value]));

  // The reset values of the form are the current tokens. PHP cannot turn oklch() into hex, so primary is set here.
  values = { ...token_values };
  set_probe();
  primary.defaultValue = get_hex("--color-primary");
  picker.defaultValue = primary.defaultValue;

  let last_primary = primary.defaultValue;

  function read_state() {
    const fields = Object.fromEntries(new FormData(form));

    last_primary = parse_hex(fields.primary) ?? last_primary;
    return {
      ...fields,
      name: fields.name.trim().replace(/\s+/g, " ") || "Acuan",
      direction: fields.direction.trim(),
      primary: last_primary,
      text_size: Number(fields.text_size),
      radius: Number(fields.radius),
    };
  }

  // A saved value that is no longer an option is skipped.
  function fill_form(state) {
    for (const [name, value] of Object.entries(state)) {
      const field = form.elements[name];
      if (!field) continue;

      if (field instanceof RadioNodeList) {
        const option = [...field].find((radio) => radio.value === String(value));
        if (option) option.checked = true;
      } else if (!(field instanceof HTMLSelectElement) || [...field.options].some((option) => option.value === value)) {
        field.value = value;
      }
    }
    form.elements.radius.dispatchEvent(new Event("input", { bubbles: true }));
  }

  form.reset();
  const defaults = read_state();

  const get_font = (state) => data.fonts[state.font]
    ?? { family: token_values["--font-sans"].split(",")[0].replaceAll('"', ""), href: "" };

  function apply_to_frame(state) {
    const page = frame.contentDocument;
    const root = page?.documentElement;
    if (!root || !page.head) return;

    const next = { "--font-sans": token_values["--font-sans"], ...ramp_values(state.neutral), ...overrides };
    for (const name of frame.applied ?? []) if (!(name in next)) root.style.removeProperty(name);
    for (const [name, value] of Object.entries(next)) root.style.setProperty(name, value);
    frame.applied = Object.keys(next);

    const { href } = get_font(state);
    const link = page.querySelector("link[data-studio-font]");
    if (link?.getAttribute("href") === href) return;
    link?.remove();
    if (!href.startsWith(FONT_HOST)) return;

    const font_link = Object.assign(page.createElement("link"), { rel: "stylesheet", href });
    font_link.dataset.studioFont = "";
    page.head.append(font_link);
  }

  function show_checks() {
    const row = find("contrast-row").content;
    const failed = checks.filter(({ is_pass }) => !is_pass).length;
    const message = failed === 0
      ? `All ${checks.length} pairs pass.`
      : `${failed} of ${checks.length} pairs ${failed === 1 ? "fails" : "fail"}. DESIGN.md tells the agent to avoid ${failed === 1 ? "it" : "them"}.`;

    find("contrast").replaceChildren(...checks.map(({ label, ratio, is_pass }) => {
      const item = row.cloneNode(true);

      item.querySelector(".js-studio-contrast-label").textContent = label;
      item.querySelector(".js-studio-contrast-ratio").textContent = `${ratio}:1`;
      item.querySelector(is_pass ? ".js-studio-fail" : ".js-studio-pass").remove();
      return item;
    }));
    // Only a new result is announced, not every step of a drag.
    if (find("contrast-status").textContent !== message) find("contrast-status").textContent = message;
  }

  function show_primary(state) {
    const is_valid = parse_hex(primary.value) !== null;

    picker.value = state.primary;
    primary.setAttribute("aria-invalid", String(!is_valid));
    primary_error.hidden = is_valid;
    primary_error.textContent = is_valid ? "" : "Enter a hex color, such as #1d4ed8.";
    if (is_valid) primary.removeAttribute("aria-describedby");
    else primary.setAttribute("aria-describedby", primary_error.id);
    studio.querySelectorAll(".js-studio-swatch").forEach((swatch) => {
      swatch.setAttribute("aria-pressed", String(swatch.dataset.color === state.primary));
    });
  }

  function update() {
    const state = read_state();
    const ramp = Object.fromEntries(
      Object.entries(data.neutrals[state.neutral]).map(([shade, color]) => [shade, read_css_color(color).hex]),
    );

    overrides = get_overrides(data, state, defaults, ramp);
    values = { ...token_values, ...overrides };
    set_probe();
    for (const [name, value] of Object.entries(ramp_values(state.neutral))) probe.style.setProperty(name, value);

    // Rounded down, so 4.49 never shows as a 4.5 that fails.
    checks = PAIRS.map(([text, background, needs, label, advice]) => {
      const ratio = Math.floor(contrast(get_hex(text), get_hex(background)) * 10) / 10;
      return { label, ratio, needs, advice, is_pass: ratio >= needs };
    });

    apply_to_frame(state);
    show_primary(state);
    show_checks();
    write_storage(state);
    return state;
  }

  function write_exports() {
    const state = update();
    const source = { data, state, overrides, values, checks, get_color, get_size, font: get_font(state) };
    const formulas = data.tokens.filter(({ value }) => is_formula(value));
    const sizes = Object.fromEntries(formulas.map(({ name }) => [name, get_size(name)]));

    return {
      design: write_design_md(source),
      tokens: write_css(data.css, overrides, sizes, data.neutral, state.neutral),
      prompt: write_prompt(source),
    };
  }

  function set_primary(color) {
    primary.value = color;
    update();
  }

  fill_form(read_storage());
  update();

  form.addEventListener("submit", (event) => event.preventDefault());
  form.addEventListener("input", (event) => {
    if (event.target === picker) set_primary(picker.value);
    else update();
  });
  form.addEventListener("click", (event) => {
    const swatch = event.target.closest(".js-studio-swatch");
    if (swatch) set_primary(swatch.dataset.color);
  });

  // Scrolls inside the frame only. A #section in its address would also scroll the studio to the frame.
  function show_section() {
    const section = frame.contentDocument.getElementById(new URL(screen.value, location.href).hash.slice(1));
    const top = section ? section.getBoundingClientRect().top + frame.contentWindow.scrollY - SECTION_GAP : 0;

    frame.contentWindow.scrollTo({ top, behavior: "instant" });
  }

  // A page that loads in the frame shows once it has the tokens. This includes links followed inside it.
  frame.addEventListener("load", () => {
    frame.applied = [];
    apply_to_frame(read_state());
    if (is_new_screen) show_section();
    is_new_screen = false;
    frame.classList.remove("invisible");
  });
  if (frame.contentDocument?.readyState !== "complete") frame.classList.add("invisible");

  screen.addEventListener("change", () => {
    const next = new URL(screen.value, location.href);
    const { pathname, search } = frame.contentWindow.location;

    if (next.pathname === pathname && next.search === search) {
      show_section();
      return;
    }
    is_new_screen = true;
    frame.classList.add("invisible");
    frame.contentWindow.location.replace(next.pathname + next.search);
  });

  find("width").addEventListener("change", (event) => {
    frame.style.maxWidth = event.target.value === "full" ? "" : `${event.target.value}px`;
  });

  find("reset").addEventListener("click", () => {
    const draft = read_state();

    form.reset();
    last_primary = defaults.primary;
    fill_form(defaults);
    update();
    show_toast({
      message: "Back to the current tokens",
      action: {
        label: "Undo",
        on_click: () => {
          fill_form(draft);
          update();
        },
      },
    });
  });

  find("open-export").addEventListener("click", () => {
    for (const [id, text] of Object.entries(write_exports())) {
      studio.querySelector(`.js-studio-export[data-export="${id}"] .js-code-block-source`).textContent = text;
    }
  });
  studio.addEventListener("click", (event) => {
    const button = event.target.closest(".js-studio-download");
    if (button) download(...FILES[button.dataset.export], write_exports()[button.dataset.export]);
  });
}
