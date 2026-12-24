// Shows the current value beside a slider, also after the form is reset.
// Required hooks: .js-slider around .js-slider-control (range input) and .js-slider-value.
// Optional: data-unit on the control, added after the number and read by screen readers.
function show_value(control) {
  const unit = control.dataset.unit ?? "";
  const value = control.closest(".js-slider").querySelector(".js-slider-value");

  value.textContent = control.value + unit;
  value.classList.remove("invisible");
  if (unit) control.setAttribute("aria-valuetext", control.value + unit);
}

function show_values(root) {
  root.querySelectorAll(".js-slider-control").forEach(show_value);
}

export function init_sliders() {
  show_values(document);

  document.addEventListener("input", (event) => {
    if (event.target.matches?.(".js-slider-control")) show_value(event.target);
  });

  // The reset event comes before the controls change back.
  document.addEventListener("reset", (event) => {
    setTimeout(() => show_values(event.target));
  });
}
