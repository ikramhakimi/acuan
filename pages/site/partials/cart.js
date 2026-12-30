// Sends cart forms in the background, then updates the cart drawer and the count in the navbar.
// Without JavaScript the same forms open the cart page.
// Required hooks: .js-cart-form on each form that posts to the cart, .js-cart-contents, .js-cart-status and
// .js-cart-error once per page, and .js-cart-open (link to the cart) with .js-cart-count beside it in .js-cart-button.
// Optional: .js-cart-quantity on a form that is sent when its quantity changes, and .js-cart-form-error inside a form,
// to show its error there instead of in the cart. .js-product-set with data-product, on the product page, holds the
// Complete the Set section, which changes with the cart. There, each data-cart-part is replaced too, and
// .js-product-cart-button is the main button of a part.
import { set_button_loading } from "../../../components/button/button.js";
import { refresh_assessment_links } from "./assessment.js";
import { close_rx_dialog, refresh_rx_others } from "./rx-dialog.js";

const OFFLINE = "Could not update your cart. Check your connection and try again.";

let last_request = 0;
// The part of the product page that the drawer was opened from. Its button may be replaced while the drawer is open.
let opened_from = null;

async function send(form) {
  const fields = new FormData(form);
  const product_set = document.querySelector(".js-product-set");
  if (product_set) fields.set("product", product_set.dataset.product);

  // Not form.action: these forms have a field with that name, which takes its place.
  const response = await fetch(form.getAttribute("action"), {
    method: "POST",
    headers: { Accept: "application/json" },
    body: fields,
  });

  return response.json();
}

function show_count({ count, label }) {
  document.querySelectorAll(".js-cart-button").forEach((button) => {
    const badge = button.querySelector(".js-cart-count");
    badge.textContent = count;
    badge.hidden = count === 0;
    button.querySelector(".js-cart-open").setAttribute("aria-label", label);
  });
}

// The new HTML replaces the element with focus. A field gets it back; after Remove it goes to the drawer or the page.
function show_contents(html) {
  const contents = document.querySelector(".js-cart-contents");
  const had_focus = contents.contains(document.activeElement);
  const focused_id = document.activeElement.id;

  contents.innerHTML = html;
  refresh_assessment_links();
  // Lets input-number.js turn off the buttons that are at a limit.
  contents.querySelectorAll('input[type="number"]').forEach((input) => {
    input.dispatchEvent(new Event("input", { bubbles: true }));
  });

  if (!had_focus) return;
  const target = (focused_id && document.getElementById(focused_id)) || contents.querySelector("a, button");
  (target ?? contents.closest("dialog, main"))?.focus();
}

function show_product_set(html) {
  const product_set = document.querySelector(".js-product-set");
  if (!product_set || typeof html !== "string") return;

  product_set.innerHTML = html;
  product_set.hidden = html === "";
}

function focus_product_button(part) {
  const target = part.dataset.cartPart === "status" ? document.querySelector('[data-cart-part="actions"]') : part;
  target.querySelector(".js-product-cart-button")?.focus({ preventScroll: true });
}

function show_product_parts(parts) {
  document.querySelectorAll("[data-cart-part]").forEach((part) => {
    const html = parts?.[part.dataset.cartPart];
    if (typeof html !== "string") return;

    const had_focus = part.contains(document.activeElement);
    part.innerHTML = html;
    part.hidden = html === "";
    // Lets input-number.js turn off the buttons that are at a limit.
    part.querySelector('input[type="number"]')?.dispatchEvent(new Event("input", { bubbles: true }));

    if (!had_focus) return;
    opened_from = part;
    focus_product_button(part);
  });
}

function show_error(form, message) {
  const own_error = form.querySelector(".js-cart-form-error");
  const error = own_error ?? document.querySelector(".js-cart-error");

  error.textContent = message;
  error.hidden = message === "";
}

function open_cart() {
  close_rx_dialog();
  const drawer = document.querySelector("#cart-drawer");
  if (drawer?.open) return;
  // The button that shows at this screen width. dialog.js opens the drawer.
  [...document.querySelectorAll(".js-cart-open")].find((button) => button.offsetParent)?.click();
}

async function handle_submit(event) {
  const form = event.target;
  if (!form.matches(".js-cart-form")) return;

  event.preventDefault();
  const request = ++last_request;
  const is_in_cart = Boolean(form.closest(".js-cart-contents"));
  const status = document.querySelector(".js-cart-status");

  try {
    const result = await send(form);
    // A newer change is on its way, and its answer has the latest cart.
    if (is_in_cart && request !== last_request) return;

    show_count(result);
    show_contents(result.html);
    show_product_set(result.set_html);
    show_product_parts(result.product_parts);
    refresh_rx_others(result.rx_alternatives);
    show_error(form, result.ok ? "" : result.message);

    if (!result.ok) {
      // A card has no room for its own error, so the cart shows it.
      if (!is_in_cart && !form.querySelector(".js-cart-form-error")) open_cart();
      return;
    }

    if (!is_in_cart) {
      document.querySelector(".js-cart-error").hidden = true;
      open_cart();
    }
    status.textContent = result.message;
  } catch {
    show_error(form, OFFLINE);
  } finally {
    // button.js turned the loading state on when the form was sent. The button can be outside its form.
    [...form.elements].filter((element) => element.matches(".js-button")).forEach((button) => {
      set_button_loading(button, false);
    });
  }
}

export function init_cart() {
  document.addEventListener("submit", handle_submit);

  document.addEventListener("change", (event) => {
    event.target.closest?.(".js-cart-quantity")?.requestSubmit();
  });

  // The link opens the drawer instead. The cart page has no drawer, so there it stays a link.
  document.addEventListener("click", (event) => {
    const opener = event.target.closest?.(".js-cart-open");
    if (!opener || !document.querySelector("#cart-drawer")) return;

    event.preventDefault();
    opened_from = opener.closest("[data-cart-part]") ?? opened_from;
  });

  // The browser returns focus to the opener, unless a change in the cart replaced it.
  // Then it stays on a hidden button of the drawer, or on nothing.
  document.querySelector("#cart-drawer")?.addEventListener("close", ({ target }) => {
    const is_lost = document.activeElement === document.body || target.contains(document.activeElement);
    if (opened_from && is_lost) focus_product_button(opened_from);
    opened_from = null;
  });
}
