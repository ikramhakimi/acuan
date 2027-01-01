// Stops and continues the sample AI text in the writing pattern. No text is written.
// Required hooks: .js-writing around .js-writing-status (a shimmer), .js-writing-caret and .js-writing-toggle.
function init_writing_sample(sample) {
  const status = sample.querySelector(".js-writing-status");
  const caret = sample.querySelector(".js-writing-caret");
  const toggle = sample.querySelector(".js-writing-toggle");

  toggle.addEventListener("click", () => {
    const is_active = status.dataset.active !== "true";

    status.dataset.active = String(is_active);
    status.textContent = is_active ? "Writing from your photos…" : "Stopped after 2 sentences";
    caret.hidden = !is_active;
    toggle.textContent = is_active ? "Stop Writing" : "Continue Writing";
  });
}

export function init_writing() {
  document.querySelectorAll(".js-writing").forEach(init_writing_sample);
}
