// Removes a dismissible alert and moves focus to a useful place, so keyboard users do not start again at the top.
// Required hooks: .js-alert on the alert, .js-alert-dismiss on the button inside it.
// Optional: data-return-focus on the alert, with the ID of the element that should get focus.
const FOCUSABLE = 'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), summary, [tabindex="0"]';

function is_visible(element) {
  return element.getClientRects().length > 0;
}

function find_focus_target(alert) {
  const trigger = document.getElementById(alert.dataset.returnFocus ?? "");
  if (trigger && is_visible(trigger)) return trigger;

  const scope = alert.closest("dialog, main") ?? document.body;
  const is_after_alert = (element) =>
    !alert.contains(element) && alert.compareDocumentPosition(element) & Node.DOCUMENT_POSITION_FOLLOWING;
  const next = [...scope.querySelectorAll(FOCUSABLE)].find((element) => is_after_alert(element) && is_visible(element));
  if (next) return next;

  const heading = scope.querySelector("h1, h2");
  heading?.setAttribute("tabindex", "-1");
  return heading;
}

export function init_alerts() {
  document.addEventListener("click", (event) => {
    if (!(event.target instanceof Element)) return;

    const alert = event.target.closest(".js-alert-dismiss")?.closest(".js-alert");
    if (!alert) return;

    const focus_target = find_focus_target(alert);
    alert.remove();
    focus_target?.focus();
  });
}
