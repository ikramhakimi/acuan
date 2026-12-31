// Color math for the studio. Shades are made in OKLCH, where equal steps look equal. A color is a "#rrggbb" string.

const canvas = Object.assign(document.createElement("canvas"), { width: 1, height: 1 });

const clamp = (value, min, max) => Math.min(max, Math.max(min, value));
const to_linear = (channel) => (channel <= 0.04045 ? channel / 12.92 : ((channel + 0.055) / 1.055) ** 2.4);
const to_gamma = (channel) => (channel <= 0.0031308 ? channel * 12.92 : 1.055 * channel ** (1 / 2.4) - 0.055);

function to_channels(hex) {
  return [1, 3, 5].map((start) => parseInt(hex.slice(start, start + 2), 16) / 255);
}

function to_hex(channels) {
  return `#${channels.map((channel) => Math.round(clamp(channel, 0, 1) * 255).toString(16).padStart(2, "0")).join("")}`;
}

// Accepts "#abc", "abc" and "#aabbcc". Returns null for anything else.
export function parse_hex(text) {
  const digits = text.trim().replace(/^#/, "").toLowerCase();

  if (/^[0-9a-f]{3}$/.test(digits)) return `#${[...digits].map((digit) => digit + digit).join("")}`;
  return /^[0-9a-f]{6}$/.test(digits) ? `#${digits}` : null;
}

export function hex_to_oklch(hex) {
  const [r, g, b] = to_channels(hex).map(to_linear);
  const l = Math.cbrt(0.4122214708 * r + 0.5363325363 * g + 0.0514459929 * b);
  const m = Math.cbrt(0.2119034982 * r + 0.6806995451 * g + 0.1073969566 * b);
  const s = Math.cbrt(0.0883024619 * r + 0.2817188376 * g + 0.6299787005 * b);
  const a = 1.9779984951 * l - 2.428592205 * m + 0.4505937099 * s;
  const blue = 0.0259040371 * l + 0.7827717662 * m - 0.808675766 * s;

  return {
    l: 0.2104542553 * l + 0.793617785 * m - 0.0040720468 * s,
    c: Math.hypot(a, blue),
    h: Math.atan2(blue, a),
  };
}

function oklch_to_channels({ l, c, h }) {
  const a = c * Math.cos(h);
  const b = c * Math.sin(h);
  const x = (l + 0.3963377774 * a + 0.2158037573 * b) ** 3;
  const y = (l - 0.1055613458 * a - 0.0638541728 * b) ** 3;
  const z = (l - 0.0894841775 * a - 1.291485548 * b) ** 3;

  return [
    4.0767416621 * x - 3.3077115913 * y + 0.2309699292 * z,
    -1.2684380046 * x + 2.6097574011 * y - 0.3413193965 * z,
    -0.0041960863 * x - 0.7034186147 * y + 1.707614701 * z,
  ];
}

// A color that a screen cannot show loses chroma, not its lightness or hue.
export function oklch_to_hex({ l, c, h }) {
  const lightness = clamp(l, 0, 1);
  let chroma = c;
  let channels = oklch_to_channels({ l: lightness, c: chroma, h });

  while (chroma > 0 && channels.some((channel) => channel < -0.001 || channel > 1.001)) {
    chroma = Math.max(0, chroma - 0.004);
    channels = oklch_to_channels({ l: lightness, c: chroma, h });
  }
  return to_hex(channels.map((channel) => to_gamma(clamp(channel, 0, 1))));
}

export function mix(from, to, amount) {
  const target = to_channels(to);
  return to_hex(to_channels(from).map((channel, index) => channel + (target[index] - channel) * amount));
}

function luminance(hex) {
  const [r, g, b] = to_channels(hex).map(to_linear);
  return 0.2126 * r + 0.7152 * g + 0.0722 * b;
}

/** WCAG contrast ratio, from 1 to 21. */
export function contrast(one, other) {
  const [light, dark] = [luminance(one), luminance(other)].sort((a, b) => b - a);
  return (light + 0.05) / (dark + 0.05);
}

/** Any CSS color as { hex, alpha }. The browser does the parsing, so oklch() and color-mix() results work too. */
export function read_css_color(value) {
  const context = canvas.getContext("2d", { willReadFrequently: true });

  context.clearRect(0, 0, 1, 1);
  context.fillStyle = value;
  context.fillRect(0, 0, 1, 1);
  const [r, g, b, alpha] = context.getImageData(0, 0, 1, 1).data;
  return { hex: to_hex([r / 255, g / 255, b / 255]), alpha: alpha / 255 };
}
