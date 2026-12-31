// Opens the dialog of the prescription products in place of the link that was clicked, and fills in the product.
// Without JavaScript, or on a page without the dialog, the links work as normal.
// Required hooks: #rx-dialog with its trigger, .js-rx-photo, .js-rx-name, .js-rx-price and .js-rx-details inside, and
// .js-rx-open on each link, inside an element with data-rx-name, data-rx-title, data-rx-price, data-rx-photo,
// data-rx-state and data-rx-description. #rx-dialog-title and #rx-dialog-description receive the server copy.
// .js-rx-start and .js-rx-assessment (with data-rx-assessment on the product) show only for start.
// .js-rx-question, only in the page while the doctor waits for a reply, shows only for question.
// .js-rx-decision is the optional action for an assessment already sent.
// Optional: data-rx-href, the product page. Without it the details button is hidden. .js-rx-main on the link that gets
// focus back when the clicked one is hidden from screen readers.
// .js-rx-others around the products without a prescription, and .js-rx-other with data-id on each.
function fill_dialog(dialog, product) {
  const { rxName, rxTitle, rxDescription, rxPrice, rxPhoto, rxHref, rxAssessment, rxState } = product;
  const is_start   = rxState === "start";
  const assessment = dialog.querySelector(".js-rx-assessment");
  const decision   = dialog.querySelector(".js-rx-decision");
  const question   = dialog.querySelector(".js-rx-question");
  const details    = dialog.querySelector(".js-rx-details");

  dialog.querySelector("#rx-dialog-title").textContent = rxTitle;
  dialog.querySelector("#rx-dialog-description").textContent = rxDescription;
  dialog.querySelector(".js-rx-photo").src = rxPhoto;
  dialog.querySelector(".js-rx-name").textContent = rxName;
  dialog.querySelector(".js-rx-price").textContent = rxPrice;
  dialog.querySelectorAll(".js-rx-start").forEach((section) => {
    section.hidden = !is_start;
  });
  assessment.hidden = !is_start;
  if (is_start) assessment.href = rxAssessment;
  if (question) question.hidden = rxState !== "question";
  if (decision) decision.hidden = is_start;
  details.hidden = !rxHref;
  if (rxHref) details.href = rxHref;
}

function opens_new_tab(event) {
  return event.metaKey || event.ctrlKey || event.shiftKey || event.altKey;
}

function handle_click(event) {
  const link = event.target.closest?.(".js-rx-open");
  const dialog = document.getElementById("rx-dialog");
  if (!link || !dialog || opens_new_tab(event)) return;

  event.preventDefault();
  const product = link.closest("[data-rx-name]");
  fill_dialog(dialog, product.dataset);

  // The dialog gives focus back to the element that has it now.
  const focus_target = link.closest('[aria-hidden="true"]') ? product.querySelector(".js-rx-main") : link;
  focus_target?.focus({ preventScroll: true });
  document.querySelector('[data-dialog="rx-dialog"]').click();
  dialog.querySelector(".js-dialog-scroller").scrollTop = 0;
}

// The cart calls this before it opens, so two dialogs are never open together.
export function close_rx_dialog() {
  document.querySelector("#rx-dialog[open]")?.close();
}

// The cart calls this after a change, with the IDs of the products it does not cover yet.
export function refresh_rx_others(ids) {
  const others = document.querySelector(".js-rx-others");
  if (!others || !ids) return;

  others.hidden = ids.length === 0;
  others.querySelectorAll(".js-rx-other").forEach((item) => {
    item.hidden = !ids.includes(item.dataset.id);
  });
}

export function init_rx_dialog() {
  document.addEventListener("click", handle_click);
}
