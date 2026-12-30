// Updates a progress bar while the page is open.
// Required hooks: .js-progress around .js-progress-track (the progressbar) and .js-progress-hint.
// Optional: .js-progress-value for the visible value, data-steps on the track.
// Send a bubbling progress-set event to .js-progress. Its detail takes value, max, value_text, hint and variant.
// Keys that are left out stay the same, except value_text: a new value or max brings back the default text.
function get_value(track) {
  return track.hasAttribute("aria-valuenow") ? Number(track.getAttribute("aria-valuenow")) : null;
}

function get_default_text(value, max, has_steps) {
  if (value === null) return "";
  if (has_steps) return `${value} of ${max}`;

  // Rounded down, so 100% shows only when the task is done.
  return `${max > 0 ? Math.floor((value / max) * 100 + 0.000001) : 0}%`;
}

function set_value(root, track, detail) {
  const max = Math.max(0, Number(detail.max ?? track.getAttribute("aria-valuemax")) || 0);
  const next = detail.value === undefined ? get_value(track) : detail.value;
  const value = next === null ? null : Math.min(max, Math.max(0, Number(next) || 0));
  const has_steps = "steps" in track.dataset;
  const percent = max > 0 ? (value / max) * 100 : 0;

  root.toggleAttribute("data-indeterminate", value === null);
  root.style.setProperty("--progress", `${value === null ? 100 : percent}%`);
  track.setAttribute("aria-valuemax", max);
  if (value === null) track.removeAttribute("aria-valuenow");
  else track.setAttribute("aria-valuenow", value);
  if (has_steps) track.style.setProperty("--progress-steps", Math.max(1, Math.floor(max)));

  set_text(root, track, get_default_text(value, max, has_steps));
}

function set_text(root, track, text) {
  const visible_value = root.querySelector(".js-progress-value");

  if (visible_value) visible_value.textContent = text;
  if (text) track.setAttribute("aria-valuetext", text);
  else track.removeAttribute("aria-valuetext");
}

function set_hint(root, text) {
  const hint = root.querySelector(".js-progress-hint");

  hint.textContent = text;
  hint.hidden = text === "";
}

function handle_set(event) {
  const root = event.target.closest?.(".js-progress");
  if (!root) return;

  const detail = event.detail ?? {};
  const track = root.querySelector(".js-progress-track");

  if (detail.value !== undefined || detail.max !== undefined) set_value(root, track, detail);
  if (detail.value_text !== undefined) set_text(root, track, detail.value_text);
  if (detail.hint !== undefined) set_hint(root, detail.hint);
  if (detail.variant !== undefined) root.dataset.variant = detail.variant;
}

export function init_progress_bars() {
  document.addEventListener("progress-set", handle_set);
}
