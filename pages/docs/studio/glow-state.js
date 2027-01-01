// The glow that the editor holds: safe values, its markup, and the code to copy. The look is in components/glow/glow.css.
import { parse_hex } from "./color.js";
import presets from "../../../components/glow/presets.json";

export { presets };

export const MAX_LIGHTS = 6;

// [smallest, largest]. Positions and sizes are percentages of the panel. Width and height reach from the center out.
export const LIGHT_LIMITS = {
  x: [-20, 120],
  y: [-20, 140],
  width: [10, 120],
  height: [10, 150],
  angle: [-90, 90],
  opacity: [10, 100],
  fade: [40, 100],
};
const GLOW_LIMITS = { seconds: [4, 40], distance: [2, 40], hardness: [0, 100], strength: [5, 100], size: [1, 10] };
const MOTIONS = ["still", "drift", "sway", "rise", "breathe", "orbit", "candle"];

const clamp = (value, [min, max], fallback) => {
  const number = Number.parseFloat(value);
  return Number.isFinite(number) ? Math.min(max, Math.max(min, Math.round(number))) : fallback;
};
const round = (value) => Number(value.toFixed(2));

function clean_group(source, fallback, limits) {
  return Object.fromEntries(Object.entries(limits).map(([name, limit]) => [name, clamp(source[name], limit, fallback[name])]));
}

/** A glow with safe values only. Shared links come from other people, and the values end up in styles and code. */
export function clean_glow(source) {
  const given = source && typeof source === "object" ? source : {};
  const preset = Object.hasOwn(presets, given.preset ?? "") ? given.preset : "lamp";
  const fallback = presets[preset];
  const lights = (Array.isArray(given.lights) ? given.lights : []).filter((light) => light && typeof light === "object");

  return {
    preset,
    tone: ["light", "dark"].includes(given.tone) ? given.tone : fallback.tone,
    base: parse_hex(String(given.base)) ?? fallback.base,
    motion: MOTIONS.includes(given.motion) ? given.motion : fallback.motion,
    grain: typeof given.grain === "boolean" ? given.grain : fallback.grain,
    ...clean_group(given, fallback, GLOW_LIMITS),
    lights: (lights.length > 0 ? lights : fallback.lights).slice(0, MAX_LIGHTS).map((light) => ({
      color: parse_hex(String(light.color)) ?? fallback.lights[0].color,
      ...clean_group(light, fallback.lights[0], LIGHT_LIMITS),
    })),
  };
}

// The same picture as in components/glow/backdrop.php. Change both together.
function grain_url({ hardness, size }) {
  const slope = round(1 + hardness * 0.08);
  const offset = round(0.4 - slope / 2);
  const svg = "<svg xmlns='http://www.w3.org/2000/svg' width='240' height='240'>"
    + "<filter id='n' color-interpolation-filters='sRGB'>"
    + `<feTurbulence type='fractalNoise' baseFrequency='${round(1.3 - size * 0.1)}' numOctaves='2' stitchTiles='stitch'/>`
    + `<feColorMatrix values='0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 ${slope} 0 0 0 ${offset}'/></filter>`
    + "<rect width='100%' height='100%' filter='url(#n)'/></svg>";

  return `url("data:image/svg+xml,${svg.replace(/[%#<>]/g, encodeURIComponent)}")`;
}

const join_styles = (styles) => Object.entries(styles).map(([name, value]) => `${name}: ${value}`).join("; ");

// Every part as [class, style].
function get_parts(glow) {
  const parts = glow.lights.map((light) => ["glow-light", join_styles({
    "--glow-left": light.x,
    "--glow-top": light.y,
    "--glow-width": light.width,
    "--glow-height": light.height,
    "--glow-angle": light.angle,
    "--glow-color": light.color,
    "--glow-opacity": light.opacity,
    "--glow-fade": light.fade,
  })]);

  if (glow.grain) {
    parts.push(["glow-grain", join_styles({ "--glow-strength": glow.strength, "background-image": grain_url(glow) })]);
  }
  return parts;
}

const get_backdrop = (glow) => [
  `glow-backdrop glow-${glow.motion}`,
  join_styles({ "--glow-base": glow.base, "--glow-seconds": glow.seconds, "--glow-distance": glow.distance }),
];

/** Shows a glow in a backdrop. Its parts stay when their number is the same, so the movement does not restart. */
export function fill_glow(backdrop, glow) {
  const parts = get_parts(glow);

  while (backdrop.children.length > parts.length) backdrop.lastElementChild.remove();
  while (backdrop.children.length < parts.length) backdrop.append(document.createElement("span"));
  [[backdrop, get_backdrop(glow)], ...parts.map((part, index) => [backdrop.children[index], part])].forEach(
    ([element, [name, style]]) => {
      if (element.className !== name) element.className = name;
      element.setAttribute("style", style);
    },
  );
}

/** HTML for a page without PHP. It needs glow.css. */
export function write_html(glow) {
  const escape = (style) => style.replaceAll("&", "&amp;").replaceAll('"', "&quot;");
  const [name, style] = get_backdrop(glow);
  const parts = get_parts(glow).map((part) => `    <span class="${part[0]}" style="${escape(part[1])}"></span>`);

  return `<div class="glow" data-tone="${glow.tone}">\n  <span class="${name}" style="${style}" aria-hidden="true">\n`
    + `${parts.join("\n")}\n  </span>\n  <!-- Your content -->\n</div>`;
}

/** The component call. Only the settings that differ from the preset are in it. */
export function write_php(glow) {
  const preset = clean_glow({ preset: glow.preset });
  const quote = (value) => (typeof value === "string" ? `'${value}'` : String(value));
  const lines = [["preset", quote(glow.preset)]];

  for (const name of ["tone", "base", "motion", "seconds", "distance", "grain", "hardness", "strength", "size"]) {
    if (glow[name] !== preset[name]) lines.push([name, quote(glow[name])]);
  }
  if (JSON.stringify(glow.lights) !== JSON.stringify(preset.lights)) {
    const lights = glow.lights.map((light) => (
      `    [${Object.entries(light).map(([name, value]) => `'${name}' => ${quote(value)}`).join(", ")}],`
    ));
    lines.push(["lights", `[\n${lights.join("\n")}\n  ]`]);
  }
  lines.push(["class", "'rounded-container-lg p-section'"], ["content", "$content"]);

  const width = Math.max(...lines.map(([name]) => name.length)) + 2;
  return `<?php component('glow', [\n${lines.map(([name, value]) => `  ${`'${name}'`.padEnd(width)} => ${value},`).join("\n")}\n]); ?>`;
}

/**
 * Where a light can be: at rest, then at the far points of its movement, as [across, down, scale]. Across and down are
 * percentages of the panel. Ratio is the width of the panel divided by its height.
 */
export function get_poses(glow, light, index, ratio) {
  const side = index % 2 === 0 ? 1 : -1;
  const across = (glow.distance * light.width * 2) / 100;
  const down = (glow.distance * light.height * 2) / 100;
  const grown = 1 + glow.distance / 100;
  const poses = {
    drift: [[across * side, -down / 2, 1]],
    sway: [[across, 0, 1], [-across, 0, 1]],
    rise: [[0, down, 1], [0, -down, 1]],
    breathe: [[0, 0, grown]],
    orbit: [[across, 0, 1], [-across, 0, 1], [0, across * ratio, 1], [0, -across * ratio, 1]],
    candle: [[0, 0, grown]],
  };

  return [[0, 0, 1], ...(poses[glow.motion] ?? [])];
}
