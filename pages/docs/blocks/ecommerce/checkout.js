// Updates the total of the Checkout block, checks the card, and acts out the payment. Nothing is sent or charged.
// Required hooks: .js-checkout around everything, with data-amount (products and tax, in dollars) and data-fees (the fee
// of each delivery). A form with radios named delivery. -filled around what hides once the order is placed, -done for
// what shows then, -declined for a payment that failed, and -status.
// -card around the card fields, with -number, -expiry, -code, and a -logo with data-brand per kind of card.
// -same around the checkbox for the billing address, and -billing around its fields.
// Optional: radios named payment, -total, -fee, -pay on the submit button, and -wallet on a button that pays at once.
// With a stepper: -review-address, -review-delivery, and -change with data-step, which opens that step.
import { set_button_loading } from "../../../../components/button/button.js";

const PAYMENT_TIME = 1200;
const DECLINED_CARD = "4000000000000002";
const currency = new Intl.NumberFormat("en-US", { style: "currency", currency: "USD" });

// All math is in cents, so the total adds up.
const to_cents = (dollars) => Math.round(Number(dollars) * 100);
const format = (cents) => currency.format(cents / 100);
const get_digits = (text) => text.replace(/\D/g, "");

function get_brand(digits) {
  if (/^4/.test(digits)) return "visa";
  if (/^3[47]/.test(digits)) return "american-express";
  if (/^(5[1-5]|222[1-9]|22[3-9]|2[3-6]|27[01]|2720)/.test(digits)) return "mastercard";
  return "";
}

const get_number_length = (digits) => (get_brand(digits) === "american-express" ? 15 : 16);

function format_number(text) {
  const digits = get_digits(text);
  const groups = get_brand(digits) === "american-express" ? /^(\d{1,4})(\d{1,6})?(\d{1,5})?/ : /^(\d{1,4})(\d{1,4})?(\d{1,4})?(\d{1,4})?/;
  return (digits.match(groups) ?? []).slice(1).filter(Boolean).join(" ");
}

// Takes 4/28, 0428 and 04/2028, which some browsers fill in.
function format_expiry(text) {
  const padded = /^\s*\d\s*\//.test(text) ? `0${text.trim()}` : text;
  const digits = get_digits(padded).replace(/^(\d\d)20(\d\d)$/, "$1$2").slice(0, 6);
  return digits.length > 2 ? `${digits.slice(0, 2)}/${digits.slice(2)}` : digits;
}

// The last digit of a card number follows from the others, so a typo shows at once (Luhn).
function has_valid_check_digit(digits) {
  const sum = [...digits].reverse().reduce((total, digit, index) => {
    const value = Number(digit) * (index % 2 === 1 ? 2 : 1);
    return total + (value > 9 ? value - 9 : value);
  }, 0);
  return sum % 10 === 0;
}

// An empty field keeps its own message, from data-error.
function get_number_error(text) {
  const digits = get_digits(text);
  if (digits === "") return "";
  if (get_brand(digits) === "") return "Use a Visa, Mastercard or American Express card.";

  const length = get_number_length(digits);
  if (digits.length !== length) return `Enter all ${length} digits of the card number.`;
  return has_valid_check_digit(digits) ? "" : "Check the card number. One of the digits is wrong.";
}

function get_expiry_error(text) {
  if (text === "") return "";
  const [, month, year] = text.match(/^(0[1-9]|1[0-2])\/(\d\d)$/) ?? [];
  if (!month) return "Enter the month and year, such as 04/28.";

  // A card works until the last day of its month.
  return new Date(2000 + Number(year), Number(month), 1) <= new Date() ? "This card has expired. Use another card." : "";
}

function get_code_error(text, brand) {
  const length = brand === "american-express" ? 4 : 3;
  return text === "" || text.length === length ? "" : `Enter the ${length} digits of the CVC.`;
}

// Writes the value in its format, and keeps the cursor after the same digit.
function set_formatted(input, value) {
  if (input.value === value) return;
  const digits_before = get_digits(input.value.slice(0, input.selectionStart)).length;
  const is_at_end = input.selectionStart === input.value.length;
  input.value = value;
  if (document.activeElement !== input) return;

  let position = is_at_end ? value.length : 0;
  while (!is_at_end && position < value.length && get_digits(value.slice(0, position)).length < digits_before) position += 1;
  input.setSelectionRange(position, position);
}

function init_checkout(root) {
  const find = (name) => root.querySelector(`.js-checkout-${name}`);
  const find_all = (name) => [...root.querySelectorAll(`.js-checkout-${name}`)];
  const set_text = (name, text) => find_all(name).forEach((element) => { element.textContent = text; });

  const form = root.querySelector("form");
  const card = find("card");
  const billing = find("billing");
  const same_address = find("same").querySelector("input");
  const [number, expiry, code] = ["number", "expiry", "code"].map((name) => find(name).querySelector("input"));
  const code_hint = find("code").querySelector(".field-hint");
  const amount = to_cents(root.dataset.amount);
  const fees = JSON.parse(root.dataset.fees);
  // The stepper has its own submit button.
  const pay_button = find("pay") ?? root.querySelector(".js-stepper-submit");
  let is_paying = false;

  const is_card = () => (form.elements.payment?.value ?? "card") === "card";

  function set_pay_label(label) {
    const text = [...pay_button.childNodes].find((node) => node.nodeType === Node.TEXT_NODE && node.data.trim() !== "");
    text.data = label;
  }

  function update_total() {
    const fee = to_cents(fees[form.elements.delivery.value]);
    const total = format(amount + fee);
    set_text("total", total);
    set_text("fee", fee === 0 ? "Free" : format(fee));
    set_pay_label(is_card() ? `Pay ${total}` : "Continue to PayPal");
    return total;
  }

  function update_card() {
    const brand = get_brand(get_digits(number.value));
    number.setCustomValidity(get_number_error(number.value));
    expiry.setCustomValidity(get_expiry_error(expiry.value));
    code.setCustomValidity(get_code_error(code.value, brand));
    code_hint.textContent = brand === "american-express" ? "4 digits on the front of the card." : "3 digits on the back of the card.";
    find_all("logo").forEach((logo) => logo.toggleAttribute("data-off", brand !== "" && logo.dataset.brand !== brand));
  }

  // A group that is off is neither checked nor sent.
  function update_groups() {
    [[card, is_card()], [billing, !same_address.checked]].forEach(([group, is_on]) => {
      group.hidden = !is_on;
      group.disabled = !is_on;
    });
  }

  function update_review() {
    const get_value = (name) => form.elements[name].value.trim();
    const country = form.elements.country.selectedOptions[0].text;
    const place = `${get_value("postcode")} ${get_value("city")}`;
    const choice = form.querySelector('[name="delivery"]:checked').closest("label");

    set_text("review-address", [get_value("name"), get_value("street"), place, country].join(", "));
    set_text("review-delivery", [".radio-title", ".radio-description"]
      .map((part) => choice.querySelector(part).textContent.trim()).join(". "));
  }

  function place_order() {
    find_all("filled").forEach((element) => { element.hidden = true; });
    find("done").hidden = false;
    find("done").focus({ preventScroll: true });
    root.scrollIntoView();
  }

  function decline() {
    find("declined").hidden = false;
    find("declined").focus();
  }

  // Stands for the payment provider.
  function pay(button, is_declined) {
    if (is_paying) return;
    is_paying = true;
    set_button_loading(button, true);
    find("declined").hidden = true;
    find("status").textContent = "Paying";

    setTimeout(() => {
      is_paying = false;
      set_button_loading(button, false);
      find("status").textContent = "";
      if (is_declined) decline();
      else place_order();
    }, PAYMENT_TIME);
  }

  form.addEventListener("input", (event) => {
    if (event.target === number) set_formatted(number, format_number(number.value));
    if (event.target === expiry) set_formatted(expiry, format_expiry(expiry.value));
    if (event.target === code) set_formatted(code, get_digits(code.value));
    if (card.contains(event.target)) update_card();
    if (event.target === same_address || event.target.name === "payment") update_groups();
    if (event.target.name === "payment") {
      find("declined").hidden = true;
      update_total();
    }
    if (event.target.name === "delivery") find("status").textContent = `Total ${update_total()}`;
  });

  // On the document, so it runs after the form and the stepper have checked the fields. Only a complete form gets here.
  document.addEventListener("submit", (event) => {
    if (event.target !== form || event.defaultPrevented) return;
    event.preventDefault();
    pay(pay_button, is_card() && get_digits(number.value) === DECLINED_CARD);
  });

  root.addEventListener("click", (event) => {
    const wallet = event.target.closest(".js-checkout-wallet");
    const change = event.target.closest(".js-checkout-change");
    if (wallet) pay(wallet, false);
    if (change) root.querySelectorAll(".js-stepper-step")[Number(change.dataset.step) - 1].click();
  });

  if (find("review-address")) root.addEventListener("stepper-change", update_review);

  // The browser can bring back answers after a reload.
  update_groups();
  update_card();
  update_total();
}

export function init_checkouts() {
  document.querySelectorAll(".js-checkout").forEach(init_checkout);
}
