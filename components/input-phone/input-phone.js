// Keep the native select interactive. Only replace its closed caption with the short country and dial code.
export function init_input_phone() {
  document.querySelectorAll(".js-input-phone").forEach((root) => {
    const select = root.querySelector("select");
    const caption = root.querySelector(".js-input-phone-caption");
    function update() {
      const option = select.selectedOptions[0];
      caption.textContent = option ? option.value + " " + option.dataset.dial : "";
    }

    update();
    caption.hidden = false;
    select.classList.add("opacity-0");
    select.addEventListener("change", update);
    select.addEventListener("input", update);
    select.form?.addEventListener("reset", () => requestAnimationFrame(update));
    window.addEventListener("pageshow", update);
  });
}
