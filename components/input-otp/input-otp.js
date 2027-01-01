// Shows each digit of a code in its own box. The native input keeps the value, the focus and the validation.
// Required hooks: .js-input-otp around .js-input-otp-control (input with maxlength) and one .js-input-otp-slot per digit.
// Only digits stay, so a code pasted as "123 456" works. The box that the next digit goes to gets data-active.
function init_otp(root) {
  const input = root.querySelector(".js-input-otp-control");
  const slots = [...root.querySelectorAll(".js-input-otp-slot")];

  // The browser cuts a pasted code to maxlength before the spaces are removed, so the length is kept here instead.
  input.removeAttribute("maxlength");

  function render() {
    const position = Math.min(input.selectionStart ?? input.value.length, slots.length - 1);
    const has_focus = document.activeElement === input;

    slots.forEach((slot, index) => {
      slot.textContent = input.value[index] ?? "";
      slot.toggleAttribute("data-active", has_focus && index === position);
    });
  }

  // Runs in the capture phase, so form.js checks the cleaned value.
  root.addEventListener("input", () => {
    const clean = input.value.replace(/\D/g, "").slice(0, slots.length);
    if (clean !== input.value) input.value = clean;
    render();
  }, true);

  input.addEventListener("focus", () => {
    input.setSelectionRange(input.value.length, input.value.length);
    render();
  });
  input.addEventListener("blur", render);
  input.form?.addEventListener("reset", () => setTimeout(render));
  document.addEventListener("selectionchange", () => {
    if (document.activeElement === input) render();
  });
  // A click lands between characters that cannot be seen, so the cursor goes back to the end.
  input.addEventListener("click", () => input.setSelectionRange(input.value.length, input.value.length));

  render();
}

export function init_input_otps() {
  document.querySelectorAll(".js-input-otp").forEach(init_otp);
}
