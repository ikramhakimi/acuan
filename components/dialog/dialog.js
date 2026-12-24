// Opens and closes native modal dialogs. The browser traps focus, handles Escape and returns focus to the opener.
// Required hooks: .js-dialog-open with data-dialog="<dialog ID>" on the opener, .js-dialog-close inside the dialog.
// Clicking outside does not close it, so a half-filled form is not lost by accident.
// Optional: data-close-on-backdrop on the dialog closes it on an outside click. Empty areas inside a dialog that
// fills the screen count as outside with .js-dialog-outside.
// .js-dialog-scroller around the content: the dialog gets data-scrollable while the content overflows.
function is_outside(event, dialog) {
  if (event.target.matches(".js-dialog-outside")) return true;
  if (event.target !== dialog) return false;

  const { top, right, bottom, left } = dialog.getBoundingClientRect();
  return event.clientX < left || event.clientX > right || event.clientY < top || event.clientY > bottom;
}

// A scrolling area needs focus of its own, so the arrow keys can scroll it, and a name to go with it.
function sync_scrollable(scroller) {
  const dialog = scroller.closest(".js-dialog");
  if (!dialog?.open) return;

  const is_scrollable = scroller.scrollHeight > scroller.clientHeight;
  dialog.toggleAttribute("data-scrollable", is_scrollable);

  if (is_scrollable) {
    scroller.tabIndex = 0;
    scroller.setAttribute("role", "region");
    scroller.setAttribute("aria-labelledby", dialog.getAttribute("aria-labelledby"));
  } else {
    ["tabindex", "role", "aria-labelledby"].forEach((name) => scroller.removeAttribute(name));
  }
}

// Also runs when a dialog opens, because its content goes from no size to its real size.
function watch_scrollers() {
  const observer = new ResizeObserver((entries) => {
    new Set(entries.map(({ target }) => target.closest(".js-dialog-scroller"))).forEach(sync_scrollable);
  });

  document.querySelectorAll(".js-dialog .js-dialog-scroller").forEach((scroller) => {
    observer.observe(scroller);
    if (scroller.firstElementChild) observer.observe(scroller.firstElementChild);
  });
}

// The layouts hide the page's scrollbar while a modal is open, and use this width as padding so the page does not shift.
// With a modal already open the scrollbar is gone, so the first measurement stays.
function save_scrollbar_width() {
  if (document.querySelector("dialog:modal")) return;

  const root = document.documentElement;
  root.style.setProperty("--scrollbar-width", `${window.innerWidth - root.clientWidth}px`);
}

export function init_dialogs() {
  let pressed_outside = null;

  // An outside click must start and end outside, so selecting text past the edge does not close the dialog.
  // When a menu is open, the click only closes the menu.
  document.addEventListener("pointerdown", (event) => {
    const dialog = event.target instanceof Element ? event.target.closest("dialog[data-close-on-backdrop]") : null;
    const closes = dialog && is_outside(event, dialog) && !dialog.querySelector(":popover-open");
    pressed_outside = closes ? dialog : null;
  }, true);

  document.addEventListener("click", (event) => {
    if (!(event.target instanceof Element)) return;

    const opener = event.target.closest(".js-dialog-open");
    if (opener) {
      const dialog = document.getElementById(opener.dataset.dialog);
      if (dialog && !dialog.open) {
        save_scrollbar_width();
        dialog.showModal();
      }
      return;
    }

    if (pressed_outside && event.target.closest("dialog") === pressed_outside && is_outside(event, pressed_outside)) {
      pressed_outside.close();
      return;
    }

    event.target.closest(".js-dialog-close")?.closest("dialog")?.close();
  });

  // Close events do not bubble, so listen in the capture phase.
  document.addEventListener("close", (event) => {
    if (!(event.target instanceof HTMLDialogElement)) return;
    event.target.querySelectorAll("video, audio").forEach((media) => media.pause());
  }, true);

  watch_scrollers();
}
