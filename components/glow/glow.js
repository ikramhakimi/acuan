// Pauses and plays the lights of a glow.
// Required hooks: .js-glow on the wrapper, and inside it .js-glow-control around .js-glow-toggle (button) and
// .js-glow-icon (template with the other icon). Without JavaScript the control stays hidden.
function toggle_glow(button) {
  const glow = button.closest(".js-glow");
  const { content } = glow.querySelector(".js-glow-icon");
  const icon = button.querySelector("svg");

  button.setAttribute("aria-label", glow.toggleAttribute("data-paused") ? "Play background" : "Pause background");
  icon.replaceWith(content.firstElementChild);
  content.append(icon);
}

export function init_glows() {
  document.querySelectorAll(".js-glow-control").forEach((control) => { control.hidden = false; });

  document.addEventListener("click", (event) => {
    const button = event.target instanceof Element ? event.target.closest(".js-glow-toggle") : null;
    if (button) toggle_glow(button);
  });
}
