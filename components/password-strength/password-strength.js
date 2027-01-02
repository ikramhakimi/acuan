// Local estimate only. Reward length, discount repetition and common sequences. Never store or emit the value.
function estimate(value) {
  if (!value) return 0;
  const text = value.trim().toLowerCase();
  const length = Array.from(text).length;
  const distinct = new Set(text).size;
  if (length < 8 || distinct < 5 || /^(.{1,64})\1+$/u.test(text)) return 1;
  if (/password|123456|qwerty|abcdef|letmein/.test(text)) return 1;
  if (length < 12) return 2;
  return length < 16 || distinct < 8 ? 3 : 4;
}

const levels = ["", "Weak", "Fair", "Good", "Strong"];
const colors = ["bg-border", "bg-danger", "bg-warning-bright", "bg-info", "bg-success-bright"];

function connect(root) {
  const input = root.querySelector("input");
  const feedback = root.querySelector(".js-password-strength-feedback");
  const rating = root.querySelector(".js-password-strength-rating");
  const count = root.querySelector(".js-password-strength-count");
  const summary = root.querySelector(".js-password-strength-summary");
  const segments = root.querySelectorAll(".password-strength-segment");
  const list = root.querySelector(".password-strength-requirements");
  const checks = Array.from(list.children, (item) => [item, new RegExp(item.dataset.check, "u")]);
  input.setAttribute("aria-describedby", [input.getAttribute("aria-describedby"), list.id].filter(Boolean).join(" "));

  function update() {
    const score = estimate(input.value);
    const missing = [];
    for (const [item, test] of checks) {
      const met = test.test(input.value);
      item.toggleAttribute("data-met", met);
      if (!met) missing.push(item.querySelector(".password-strength-label").textContent);
    }
    segments.forEach((segment, index) => {
      segment.classList.remove(...colors);
      segment.classList.add(index < score ? colors[score] : colors[0]);
    });
    const message = score ? "Strength: " + levels[score] : "Password strength";
    const progress = missing.length ? (checks.length - missing.length) + " of " + checks.length + " met" : "All met";
    const remaining = missing.length ? "Still needed: " + missing.join(", ") : "";
    if (rating.textContent !== message) rating.textContent = message;
    if (count.textContent !== progress) count.textContent = progress;
    if (summary.textContent !== remaining) summary.textContent = remaining;
  }

  feedback.hidden = false;
  update();
  input.addEventListener("input", update);
  input.addEventListener("change", update);
  input.form?.addEventListener("reset", () => requestAnimationFrame(update));
  window.addEventListener("pageshow", update);
}

export function init_password_strength() {
  document.querySelectorAll(".js-password-strength").forEach(connect);
}
