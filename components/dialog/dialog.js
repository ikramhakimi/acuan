// Opens and closes native modal dialogs. The browser traps focus, handles Escape and returns focus to the opener.
// Required hooks: .js-dialog-open with data-dialog="<dialog ID>" on the opener, .js-dialog-close inside the dialog.
// Clicking outside does not close it, so a half-filled form is not lost by accident.
export function init_dialogs() {
  document.addEventListener("click", (event) => {
    if (!(event.target instanceof Element)) return;

    const opener = event.target.closest(".js-dialog-open");
    if (opener) {
      const dialog = document.getElementById(opener.dataset.dialog);
      if (dialog && !dialog.open) dialog.showModal();
      return;
    }

    event.target.closest(".js-dialog-close")?.closest("dialog")?.close();
  });
}
