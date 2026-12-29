// Only .js-preview-switcher[data-preview] blocks POST forms. The popover handles navigation and focus.
// Keep a .js-preview-status live region inside each modal too, since the rest of the page becomes inert.
const MESSAGE = "Preview only. Choose Live to use this page.";
// The quiz handles Enter as Continue and prevents the POST itself.
const POST_FORM = 'form[method="post" i]:not(.js-assessment)';

function keep_drawer_state(account_url) {
  const account = new URL(account_url, location.href);
  document.querySelectorAll(".js-cart-contents a[href]").forEach((link) => {
    if (link.origin !== account.origin) return;
    if (link.pathname !== account.pathname && !link.pathname.startsWith(account.pathname + "/")) return;

    const url = new URL(link.href);
    url.searchParams.set("state", account.searchParams.get("state"));
    link.href = url.href;
  });
}

export function init_preview_switcher() {
  const preview = document.querySelector(".js-preview-switcher[data-preview]");
  if (!preview) return;

  const status = preview.querySelector(".js-preview-status");
  const invalid = document.querySelectorAll('.js-form [aria-invalid="true"]');
  let previous = status;
  let timer;

  // Let even an incomplete form reach the preview notice.
  document.querySelectorAll(POST_FORM).forEach((form) => { form.noValidate = true; });

  // Capture at the window before the cart, validation and loading handlers on document.
  window.addEventListener("submit", (event) => {
    const form = event.target;
    if (!form.matches(POST_FORM)) return;

    event.preventDefault();
    event.stopImmediatePropagation();
    form.reset();

    // form.js clears corrected errors while typing. Ask it to recheck the original fields after reset.
    invalid.forEach((control) => {
      if (control.form !== form) return;
      control.setAttribute("aria-invalid", "true");
      control.dispatchEvent(new Event("input", { bubbles: true }));
    });

    const dialog = form.closest("dialog[open]");
    const notice = dialog?.querySelector(".js-preview-status") ?? status;
    clearTimeout(timer);
    previous.textContent = "";
    notice.textContent = MESSAGE;
    previous = notice;
    timer = setTimeout(() => { notice.textContent = ""; }, 5000);
  }, true);

  document.querySelectorAll("dialog").forEach((dialog) => {
    if (dialog.querySelector(POST_FORM)) dialog.append(status.cloneNode());
  });
  keep_drawer_state(preview.dataset.accountUrl);
}
