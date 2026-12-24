// Moves the divider of a comparison by drag, hover or keyboard. The range input holds the position.
// Required hooks: .js-comparison (frame) around .js-comparison-control (range input from 0 to 100).
// Optional: data-mode="hover" on the frame, to follow the mouse without a press. Touch always drags.
// Tabs (optional): .js-comparison-tab radios in one <fieldset>, each with the ID of its layer as value.
// The frame sets --comparison-position, which the markup uses to place the divider and clip both layers.
function show_position(frame, control) {
  frame.style.setProperty("--comparison-position", `${control.value}%`);
  control.setAttribute("aria-valuetext", `${control.value}%`);
}

function move_to_pointer(frame, control, event) {
  const { left, width } = frame.getBoundingClientRect();

  // The browser keeps the value between 0 and 100 and rounds it to the step.
  control.value = ((event.clientX - left) / width) * 100;
  show_position(frame, control);
}

function init_comparison(frame) {
  const control = frame.querySelector(".js-comparison-control");
  const follows_mouse = frame.dataset.mode === "hover";
  const move = (event) => move_to_pointer(frame, control, event);
  let is_dragging = false;
  let start_value = control.value;

  control.addEventListener("input", () => show_position(frame, control));

  frame.addEventListener("pointerdown", (event) => {
    if (!event.isPrimary || event.button !== 0) return;

    is_dragging = true;
    start_value = control.value;
    frame.setPointerCapture(event.pointerId);
    // A touch may be the start of a page scroll, so it waits for a sideways move or a tap.
    if (event.pointerType !== "touch") move(event);
  });

  frame.addEventListener("pointermove", (event) => {
    if (is_dragging || (follows_mouse && event.pointerType === "mouse")) move(event);
  });

  frame.addEventListener("pointerup", (event) => {
    if (is_dragging) move(event);
  });

  // The browser took over the touch to scroll the page, so the divider goes back.
  frame.addEventListener("pointercancel", () => {
    if (!is_dragging) return;

    control.value = start_value;
    show_position(frame, control);
  });

  // Comes after both pointerup and pointercancel.
  frame.addEventListener("lostpointercapture", () => {
    is_dragging = false;
  });

  // After a click, the arrow keys fine-tune the position.
  frame.addEventListener("click", () => control.focus({ preventScroll: true, focusVisible: false }));
}

function show_chosen_layer(tab) {
  tab.closest("fieldset").querySelectorAll(".js-comparison-tab").forEach((item) => {
    document.getElementById(item.value).hidden = !item.checked;
  });
}

export function init_comparisons() {
  document.querySelectorAll(".js-comparison").forEach(init_comparison);

  document.addEventListener("change", (event) => {
    if (event.target instanceof Element && event.target.matches(".js-comparison-tab")) show_chosen_layer(event.target);
  });
}
