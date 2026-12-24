// Steps a number field with its buttons and extra keys, and corrects a typed value that is out of range or off the step.
// Required hooks: .js-input-number around .js-input-group-control (number input).
// Optional: .js-input-number-decrease and .js-input-number-increase on the buttons.
// Every step sends an input event. A change event follows when the button or key is done.
const LARGE_STEP = 10;
const HOLD_DELAY = 400;
const HOLD_INTERVAL = 75;

const BUTTONS = ".js-input-number-decrease, .js-input-number-increase";

let hold_timer = 0;
let held_control = null;
let ignore_click = false;

function get_control(root) {
  return root.querySelector(".js-input-group-control");
}

function get_direction(button) {
  return button.matches(".js-input-number-increase") ? 1 : -1;
}

function is_editable(control) {
  return !control.readOnly && !control.matches(":disabled");
}

// The browser does the math, so decimals stay exact and the value stays between min and max.
function step_value(control, steps) {
  if (steps > 0) {
    control.stepUp(steps);
  } else {
    control.stepDown(-steps);
  }
}

// Tries the step on a copy of the control.
function can_step(control, direction) {
  const copy = control.cloneNode();
  copy.value = control.value;
  step_value(copy, direction);
  return copy.value !== control.value;
}

function update_buttons(root) {
  const control = get_control(root);

  root.querySelectorAll(BUTTONS).forEach((button) => {
    button.disabled = !is_editable(control) || !can_step(control, get_direction(button));
  });
}

function update_all(parent) {
  parent.querySelectorAll(".js-input-number").forEach(update_buttons);
}

function send_event(control, type) {
  control.dispatchEvent(new Event(type, { bubbles: true }));
}

// Runs a change to the value. Returns false when the value stayed the same.
function edit_value(control, edit) {
  const previous = control.value;
  edit();
  if (control.value === previous) return false;

  send_event(control, "input");
  return true;
}

function round_to_step(control) {
  const typed = Number(control.value);
  control.stepDown();
  const lower = control.value;
  control.stepUp();
  if (typed - Number(lower) < Number(control.value) - typed) control.value = lower;
}

function correct_value(control) {
  if (control.validity.rangeUnderflow) control.value = control.min;
  if (control.validity.rangeOverflow) control.value = control.max;
  if (control.validity.stepMismatch) round_to_step(control);
}

function start_hold(control, direction) {
  const repeat = () => {
    if (!is_editable(control) || !edit_value(control, () => step_value(control, direction))) {
      stop_hold();
      return;
    }

    held_control = control;
    ignore_click = true;
    hold_timer = setTimeout(repeat, HOLD_INTERVAL);
  };

  hold_timer = setTimeout(repeat, HOLD_DELAY);
}

function stop_hold() {
  clearTimeout(hold_timer);
  if (!held_control) return;

  const control = held_control;
  held_control = null;
  send_event(control, "change");
}

function handle_key(event) {
  const control = event.target;
  if (!control.matches?.(".js-input-number .js-input-group-control") || !is_editable(control)) return;
  if (event.ctrlKey || event.metaKey || event.altKey) return;

  const edits = {
    PageUp: () => step_value(control, LARGE_STEP),
    PageDown: () => step_value(control, -LARGE_STEP),
  };

  if (event.shiftKey) {
    edits.ArrowUp = edits.PageUp;
    edits.ArrowDown = edits.PageDown;
  } else {
    // Without a limit, Home and End move the cursor as in any field.
    if (control.min !== "") edits.Home = () => { control.value = control.min; };
    if (control.max !== "") {
      edits.End = () => {
        control.value = control.max;
        if (control.validity.stepMismatch) control.stepDown();
      };
    }
  }

  const edit = edits[event.key];
  if (!edit) return;

  event.preventDefault();
  if (edit_value(control, edit)) send_event(control, "change");
}

export function init_input_numbers() {
  update_all(document);

  document.addEventListener("click", (event) => {
    const button = event.target.closest?.(BUTTONS);
    if (!button) return;

    // The click at the end of a hold. A click without a pointer, such as from a screen reader, has detail 0.
    if (ignore_click && event.detail > 0) {
      ignore_click = false;
      return;
    }

    const control = get_control(button.closest(".js-input-number"));
    if (edit_value(control, () => step_value(control, get_direction(button)))) send_event(control, "change");
  });

  document.addEventListener("pointerdown", (event) => {
    const button = event.target.closest?.(BUTTONS);
    if (!button || button.disabled || event.button !== 0) return;

    stop_hold();
    ignore_click = false;
    start_hold(get_control(button.closest(".js-input-number")), get_direction(button));
  });

  // Keeps focus where it was. A button that turns off at the limit would lose it.
  document.addEventListener("mousedown", (event) => {
    if (event.target.closest?.(BUTTONS)) event.preventDefault();
  });

  document.addEventListener("pointerup", stop_hold);
  document.addEventListener("pointercancel", stop_hold);
  window.addEventListener("blur", stop_hold);
  document.addEventListener("pointerout", (event) => {
    const button = event.target.closest?.(BUTTONS);
    if (button && !button.contains(event.relatedTarget)) stop_hold();
  });

  document.addEventListener("keydown", handle_key);

  document.addEventListener("input", (event) => {
    const root = event.target.closest?.(".js-input-number");
    if (root) update_buttons(root);
  });

  // Capture phase, so other change handlers, such as the one in form.js, get the corrected value.
  document.addEventListener("change", (event) => {
    const control = event.target;
    if (!control.matches?.(".js-input-number .js-input-group-control")) return;
    edit_value(control, () => correct_value(control));
  }, true);

  // The reset event comes before the controls change back.
  document.addEventListener("reset", (event) => {
    setTimeout(() => update_all(event.target));
  });
}
