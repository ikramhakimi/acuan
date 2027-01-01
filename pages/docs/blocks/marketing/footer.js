// Runs the forms and choices of the Footer block. Nothing is sent or saved. Each part works on its own.
// Newsletter: .js-footer-newsletter around everything, with -form, -submit on its button, -done for what shows after
// the sign-up, -address for the email address in it, and -again on a button that brings the form back.
// Delivery: .js-footer-delivery on a form with a field named postcode, and -result. data-zones has an answer per first
// digit, and one named other.
// Currency: .js-footer-currency around a select, with data-prices per currency, and -price.
// Cookies: .js-footer-cookies around a dialog with -form, and -status.
// Location: .js-footer-location around radios named travel, and -part with data-travel on what belongs to one of them.
import { set_button_loading } from "../../../../components/button/button.js";
import { check_fields } from "../../../../components/form/form.js";

const SIGN_UP_TIME = 800;

// A field with an error is checked again on every change.
function recheck_on_input(form, input) {
  input.addEventListener("input", () => {
    if (input.getAttribute("aria-invalid") === "true") check_fields(form);
  });
}

function init_newsletter(root) {
  const find = (name) => root.querySelector(`.js-footer-newsletter-${name}`);
  const form = find("form");
  const submit = find("submit");
  const done = find("done");
  const input = form.elements.email;
  let is_sending = false;

  function set_done(is_done) {
    form.hidden = is_done;
    done.hidden = !is_done;
  }

  function finish() {
    is_sending = false;
    set_button_loading(submit, false);
    find("address").textContent = input.value.trim();
    set_done(true);
    done.focus();
  }

  // Turned off here, not in the HTML, so the browser still validates when JavaScript fails to load.
  form.noValidate = true;

  form.addEventListener("submit", (event) => {
    event.preventDefault();
    if (is_sending) return;

    const [invalid_control] = check_fields(form);
    if (invalid_control) {
      invalid_control.focus();
      return;
    }

    is_sending = true;
    set_button_loading(submit, true);
    setTimeout(finish, SIGN_UP_TIME);
  });

  recheck_on_input(form, input);

  find("again").addEventListener("click", () => {
    form.reset();
    set_done(false);
    input.focus();
  });
}

function init_delivery(form) {
  const input = form.elements.postcode;
  const result = form.querySelector(".js-footer-delivery-result");
  const zones = JSON.parse(form.dataset.zones);

  form.noValidate = true;
  recheck_on_input(form, input);

  // An old answer does not belong to a new postcode.
  input.addEventListener("input", () => { result.textContent = ""; });

  form.addEventListener("submit", (event) => {
    event.preventDefault();

    const [invalid_control] = check_fields(form);
    if (invalid_control) {
      invalid_control.focus();
      return;
    }

    result.textContent = zones[input.value[0]] ?? zones.other;
  });
}

function init_currency(root) {
  const select = root.querySelector("select");
  const price = root.querySelector(".js-footer-currency-price");
  const prices = JSON.parse(root.dataset.prices);

  function update() {
    const format = new Intl.NumberFormat("en-US", { style: "currency", currency: select.value, maximumFractionDigits: 0 });
    price.textContent = format.format(prices[select.value]);
  }

  // The browser can restore an earlier choice when people come back to the page.
  update();
  select.addEventListener("change", update);
}

function init_cookies(root) {
  const form = root.querySelector(".js-footer-cookies-form");
  const status = root.querySelector(".js-footer-cookies-status");
  const { statistics, marketing } = form.elements;
  const boxes = [statistics, marketing];
  let saved = boxes.map((box) => box.checked);

  form.addEventListener("submit", () => {
    saved = boxes.map((box) => box.checked);
    const names = boxes.filter((box) => box.checked).map((box) => box.name);
    status.textContent = names.length === 0
      ? "Only necessary cookies are on."
      : `${names.join(" and ")} cookies are on.`.replace(/^./, (letter) => letter.toUpperCase());
  });

  // Closing without saving brings back the saved choice. Saving runs first, so it is not undone.
  form.closest("dialog").addEventListener("close", () => {
    boxes.forEach((box, index) => { box.checked = saved[index]; });
  });
}

function init_location(root) {
  const radios = [...root.querySelectorAll('input[name="travel"]')];
  const parts = root.querySelectorAll(".js-footer-location-part");

  // toggleAttribute, because an SVG path has no hidden property.
  function update() {
    const chosen = radios.find((radio) => radio.checked)?.value;
    parts.forEach((part) => part.toggleAttribute("hidden", part.dataset.travel !== chosen));
  }

  update();
  radios.forEach((radio) => radio.addEventListener("change", update));
}

export function init_footers() {
  document.querySelectorAll(".js-footer-newsletter").forEach(init_newsletter);
  document.querySelectorAll(".js-footer-delivery").forEach(init_delivery);
  document.querySelectorAll(".js-footer-currency").forEach(init_currency);
  document.querySelectorAll(".js-footer-cookies").forEach(init_cookies);
  document.querySelectorAll(".js-footer-location").forEach(init_location);
}
