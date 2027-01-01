// Turns the choices in the studio into token values. Only tokens that change get an override: { "--name": "value" }.
import { contrast, hex_to_oklch, mix, oklch_to_hex } from "./color.js";

const WHITE = "#ffffff";
const TEXT_CONTRAST = 4.5;
const SHAPE_CONTRAST = 3;
const GRID = 4;
const NO_SHADOW = "0 0 #0000";

// Control sizes, indents and gutters are left out: they line up with icons, touch areas and the page edge.
const DENSITY_TOKENS = [
  "row-y-md", "row-y-lg", "inset", "container", "container-md", "container-lg", "container-xl", "page-y", "item", "group", "section",
].map((name) => `--spacing-${name}`);
const DENSITIES = { tight: 0.75, roomy: 1.25 };

const TEXT_SIZE = /^--text-(xs|sm|base|lg|xl|\dxl)$/;
// text-xs stays readable, and fields use text-lg on touch screens: iOS zooms in on text below 16px.
const MIN_TEXT_SIZES = { "--text-xs": 10, "--text-lg": 16 };

const to_px = (rem) => parseFloat(rem) * 16;
const to_rem = (px) => (px === 0 ? "0rem" : `${px / 16}rem`);
const to_grid = (px) => Math.max(GRID, Math.round(px / GRID) * GRID);
// Halfway goes down: 30px becomes 28px, so larger text does not get loose.
const to_line_grid = (px) => Math.ceil(px / GRID - 0.501) * GRID;

// Moves the color away from its label, so hover and pressed never lose contrast. Near-black has no room to darken.
function shift_fill(primary, label, amount) {
  const color = hex_to_oklch(primary);
  const direction = label === WHITE ? (color.l < 0.3 ? 1 : -1) : (color.l < 0.9 ? 1 : -1);

  // Steps close to pure black cannot be seen, so black starts from a slightly lighter shade.
  color.l = Math.max(color.l, 0.17);
  let step = amount;
  let shifted = oklch_to_hex({ ...color, l: color.l + direction * step });

  while (step > 0 && contrast(shifted, label) < TEXT_CONTRAST) {
    step -= 0.01;
    shifted = oklch_to_hex({ ...color, l: color.l + direction * step });
  }
  return shifted;
}

// A quieter label: closer to the fill, as far as contrast allows.
function soften(label, fill, amount) {
  let share = amount;

  while (share > 0 && contrast(mix(label, fill, share), fill) < TEXT_CONTRAST) share -= 0.01;
  return mix(label, fill, Math.max(0, share));
}

function darken_until(color, background, ratio) {
  const shade = hex_to_oklch(color);

  while (shade.l > 0 && contrast(oklch_to_hex(shade), background) < ratio) shade.l -= 0.01;
  return oklch_to_hex(shade);
}

// The primary palette: 600 is the chosen color, 700 and 800 its hover and pressed shade. The roles point to it.
// The light shades have a fixed lightness, so checked fills and text on ink stay readable with any color.
function get_primary_ramp(primary, label) {
  const { l, c, h } = hex_to_oklch(primary);
  const shade = (lightness, max_chroma) => oklch_to_hex({ l: lightness, c: Math.min(c, max_chroma), h });
  const between = (share) => shade(0.785 + (l - 0.785) * share, 0.115 + Math.max(0, c - 0.115) * share);

  return {
    "--color-primary-50": shade(0.962, 0.018),
    "--color-primary-100": shade(0.93, 0.034),
    "--color-primary-200": shade(0.87, 0.065),
    "--color-primary-300": shade(0.785, 0.115),
    "--color-primary-400": between(1 / 3),
    "--color-primary-500": between(2 / 3),
    "--color-primary-600": primary,
    "--color-primary-700": shift_fill(primary, label, 0.055),
    "--color-primary-800": shift_fill(primary, label, 0.11),
    "--color-primary-900": shade(Math.min(0.359, l * 0.7), 0.144),
    "--color-primary-950": shade(Math.min(0.257, l * 0.5), 0.09),
  };
}

function get_primary_tokens(primary, dark_label, page) {
  const is_white_better = contrast(primary, WHITE) >= Math.min(TEXT_CONTRAST, contrast(primary, dark_label));
  const label = is_white_better ? WHITE : dark_label;
  const is_ring_visible = contrast(primary, page) >= SHAPE_CONTRAST;

  return {
    ...get_primary_ramp(primary, label),
    ...(is_ring_visible ? {} : { "--color-ring": darken_until(primary, page, SHAPE_CONTRAST) }),
    "--text-color-on-primary": label,
    "--text-color-on-primary-body": soften(label, primary, 0.08),
    "--text-color-on-primary-muted": soften(label, primary, 0.16),
  };
}

function get_neutral_tokens(tokens, current, next) {
  const pattern = new RegExp(`--color-${current}-(\\d+)`, "g");

  return Object.fromEntries(tokens
    .filter(({ value }) => value.search(pattern) !== -1)
    .map(({ name, value }) => [name, value.replace(pattern, `--color-${next}-$1`)]));
}

function get_text_tokens(tokens, factor) {
  const overrides = {};
  const values = Object.fromEntries(tokens.map(({ name, value }) => [name, value]));

  for (const name of Object.keys(values).filter((name) => TEXT_SIZE.test(name))) {
    const size = Math.max(MIN_TEXT_SIZES[name] ?? 0, Math.round(to_px(values[name]) * factor));
    const line = `${name}--line-height`;

    overrides[name] = to_rem(size);
    overrides[line] = to_rem(Math.max(to_line_grid(to_px(values[line]) * factor), to_grid(size + GRID / 2)));
  }

  // Content keeps one grid step more than the interface.
  overrides["--leading-content"] = to_rem(to_px(overrides["--text-base--line-height"]) + GRID);
  return overrides;
}

function get_shadow_tokens(tokens, shadow) {
  const shadows = tokens.filter(({ name }) => name.startsWith("--shadow-"));

  // Popovers and dialogs keep theirs: without it, they run into the page behind them.
  if (shadow === "flat") {
    return Object.fromEntries(shadows
      .filter(({ name }) => /-(raised|lifted)$/.test(name))
      .map(({ name }) => [name, NO_SHADOW]));
  }

  return Object.fromEntries(shadows.map(({ name, value }) => [name, value
    .replace(/\/ ([\d.]+)\)/g, (_, alpha) => `/ ${Math.min(1, Number((alpha * 2).toFixed(2)))})`)
    .replace(/(\d+)%, transparent/g, (_, share) => `${Math.min(100, Math.round(share * 1.6))}%, transparent`)]));
}

/** The changed tokens. `defaults` holds the choices that match tokens.css, `ramp` the chosen neutrals as hex. */
export function get_overrides({ tokens, fonts, neutral }, state, defaults, ramp) {
  const overrides = {};

  if (fonts[state.font]) overrides["--font-sans"] = fonts[state.font].stack;
  if (state.neutral !== neutral) Object.assign(overrides, get_neutral_tokens(tokens, neutral, state.neutral));
  if (state.primary !== defaults.primary) {
    Object.assign(overrides, get_primary_tokens(state.primary, ramp[950], ramp[50]));
  }
  if (state.text_size !== defaults.text_size) {
    Object.assign(overrides, get_text_tokens(tokens, state.text_size / defaults.text_size));
  }
  // The other corners are worked out from this one in tokens.css.
  if (state.radius !== defaults.radius) overrides["--radius-control"] = to_rem(state.radius);
  if (DENSITIES[state.density]) {
    for (const { name, value } of tokens.filter(({ name }) => DENSITY_TOKENS.includes(name))) {
      overrides[name] = to_rem(to_grid(to_px(value) * DENSITIES[state.density]));
    }
  }
  if (state.shadow !== defaults.shadow) Object.assign(overrides, get_shadow_tokens(tokens, state.shadow));

  // A value that comes out the same is not a change. A theme can also lack one of the names above.
  const current = new Map(tokens.map(({ name, value }) => [name, value]));
  return Object.fromEntries(Object.entries(overrides)
    .filter(([name, value]) => current.has(name) && current.get(name) !== value));
}

/** The value of a token. One that points to another token, such as a text role, gives the value of that token. */
export function follow(values, name) {
  const target = values[name]?.match(/^var\((--[a-z0-9-]+)\)$/)?.[1];
  return target in values ? follow(values, target) : values[name];
}

/** "0.5rem" => "8px". Other values stay the same. */
export function to_display(value) {
  return /^[\d.]+rem$/.test(value) ? `${Number(to_px(value).toFixed(2))}px` : value;
}

/**
 * tokens.css with the new values. The docs read the comments beside them, so px values and neutral names change too.
 * `sizes` holds the px value of tokens that are a formula, such as the radii: { "--radius-item": "4px" }.
 */
export function write_css(css, overrides, sizes, current_neutral, neutral) {
  const neutral_notes = new RegExp(`(--[a-z0-9-]+)(:[^;\\n]+;[ \\t]*\\/\\*\\s*)${current_neutral}-(\\d+)`, "g");

  return css.replace(neutral_notes, (line, name, middle, shade) => (
    name in overrides ? `${name}${middle}${neutral}-${shade}` : line
  )).replace(
    /(--[a-z0-9-]+)(:\s*)([^;]+);([ \t]*\/\*\s*[\d.]+px(?: \/ [\d.]+px)?\s*\*\/)?/g,
    (line, name, colon, value, comment) => {
      if (comment && name in sizes) return `${name}${colon}${value}; /* ${sizes[name]} */`;

      const line_height = overrides[`${name}--line-height`];
      if (!(name in overrides) && !line_height) return line;

      const next = overrides[name] ?? value;
      const has_line_height = comment?.includes(" / ");
      const old_line_height = comment?.match(/\/ ([\d.]+px)/)?.[1];
      const note = has_line_height
        ? `${to_display(next)} / ${line_height ? to_display(line_height) : old_line_height}`
        : to_display(next);

      return `${name}${colon}${next};${comment ? ` /* ${note} */` : ""}`;
    },
  );
}
