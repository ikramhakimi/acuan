// Shows a checkbox as partly checked, which HTML cannot do. The first click on it checks the box.
// Optional: data-indeterminate on the control. Later, set control.indeterminate in your own script.
export function init_checkboxes() {
  document.querySelectorAll(".checkbox-control[data-indeterminate]").forEach((control) => {
    control.indeterminate = true;
  });
}
