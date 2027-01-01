// Keeps the totals of the Cart summary block in step with the quantities, the selection and the promo code.
// Required hooks: .js-cart-summary around everything, with data-delivery-fee, data-free-delivery, data-tax-rate and
// data-promo-codes. .js-cart-summary-item on each line, with data-name, and data-price unless it is sold out.
// In a line: -quantity, -line-price, -remove, and -select for a choice of what to buy.
// Optional: -select-all, -count, -units, -subtotal, -delivery, -tax, -total, -saving, -promo, -discount-row with
// -discount-code, -discount and -discount-remove, -free-delivery, -status, and -checkout with -checkout-off for
// when nothing is selected. -filled shows while there are lines, and -empty after that. -undo-row with -undo-name moves
// to the place of a removed line, and -undo brings it back.
import { check_fields } from "../../../../components/form/form.js";

const STATUS_DELAY = 500;
const currency = new Intl.NumberFormat("en-US", { style: "currency", currency: "USD" });

// All math is in cents, so the totals add up.
const to_cents = (dollars) => Math.round(Number(dollars) * 100);
const format = (cents) => currency.format(cents / 100);

function init_cart(root) {
  const find = (name, parent = root) => parent.querySelector(`.js-cart-summary-${name}`);
  const find_all = (name) => [...root.querySelectorAll(`.js-cart-summary-${name}`)];
  const set_text = (name, text) => find_all(name).forEach((element) => { element.textContent = text; });

  const items = find_all("item");
  const undo_row = find("undo-row");
  const promo_form = find("promo");
  const select_all = find("select-all")?.querySelector("input");
  const codes = JSON.parse(root.dataset.promoCodes);
  const fee = to_cents(root.dataset.deliveryFee);
  const free_from = to_cents(root.dataset.freeDelivery);
  let promo = null;
  let removed = null;
  let status_timer = 0;

  const get_box = (item) => find("select", item)?.querySelector("input");
  const get_lines = () => items.filter((item) => !item.hidden);
  const get_buyable = () => get_lines().filter((item) => "price" in item.dataset);
  const get_chosen = () => get_buyable().filter((item) => get_box(item)?.checked ?? true);

  // While people type, the field can be empty or too high. input-number.js corrects it when they leave it.
  function get_quantity(item) {
    const input = find("quantity", item).querySelector("input");
    return Math.min(Number(input.max) || Infinity, Math.max(1, Math.floor(Number(input.value)) || 1));
  }

  const sum = (lines, key) => lines.reduce((total, item) => (
    total + to_cents(item.dataset[key] ?? item.dataset.price) * get_quantity(item)
  ), 0);

  // Waits for a pause, so holding a button does not read out every step.
  function announce(text) {
    clearTimeout(status_timer);
    status_timer = setTimeout(() => { find("status").textContent = text; }, STATUS_DELAY);
  }

  function get_missing(subtotal) {
    return Math.max(0, to_cents(promo?.minimum ?? 0) - subtotal);
  }

  function get_discount(subtotal) {
    if (!promo || get_missing(subtotal) > 0) return 0;
    const discount = promo.percent ? Math.round(subtotal * promo.percent / 100) : to_cents(promo.amount);
    return Math.min(subtotal, discount);
  }

  function update_line(item) {
    const quantity = get_quantity(item);
    const price = find("line-price", item);
    const old = price.querySelector(".price-old");
    const note = price.querySelector(".price-note");

    price.querySelector(".price-current").textContent = format(to_cents(item.dataset.price) * quantity);
    if (old) old.lastChild.textContent = format(to_cents(item.dataset.oldPrice) * quantity);
    if (note) note.hidden = quantity === 1;
  }

  function update_select_all(buyable, chosen) {
    if (!select_all) return;
    select_all.disabled = buyable.length === 0;
    select_all.checked = buyable.length > 0 && chosen.length === buyable.length;
    select_all.indeterminate = chosen.length > 0 && chosen.length < buyable.length;
  }

  function update_discount(subtotal, discount) {
    const row = find("discount-row");
    if (!row) return;

    const missing = get_missing(subtotal);
    row.hidden = !promo;
    set_text("discount-code", promo?.code ?? "");
    set_text("discount", missing > 0 ? `Spend ${format(missing)} more` : `−${format(discount)}`);
  }

  function update_free_delivery(amount) {
    const is_free = amount >= free_from;
    const text = is_free ? "You have free delivery" : `${format(free_from - amount)} more for free delivery`;

    find("free-delivery")?.querySelector(".js-progress").dispatchEvent(new CustomEvent("progress-set", {
      bubbles: true,
      detail: {
        value: Math.min(amount, free_from) / 100,
        max: free_from / 100,
        value_text: text,
        hint: text,
        variant: is_free ? "success" : "primary",
      },
    }));
  }

  // Returns the line that says what the cart costs now.
  function update() {
    const lines = get_lines();
    const buyable = get_buyable();
    const chosen = get_chosen();
    const units = chosen.reduce((count, item) => count + get_quantity(item), 0);
    const subtotal = sum(chosen, "price");
    const discount = get_discount(subtotal);
    const amount = subtotal - discount;
    const delivery = chosen.length === 0 || amount >= free_from ? 0 : fee;
    const tax = Math.round(amount * Number(root.dataset.taxRate) / 100);
    const saving = sum(chosen, "oldPrice") - subtotal + discount;
    const total = format(amount + delivery + tax);

    buyable.forEach(update_line);
    update_select_all(buyable, chosen);
    update_discount(subtotal, discount);
    update_free_delivery(amount);

    set_text("count", `${lines.length} ${lines.length === 1 ? "product" : "products"}`);
    set_text("units", `${units} ${units === 1 ? "item" : "items"}`);
    set_text("subtotal", format(subtotal));
    set_text("delivery", chosen.length > 0 && delivery === 0 ? "Free" : format(delivery));
    set_text("tax", format(tax));
    set_text("total", total);
    set_text("saving", `You save ${format(saving)}`);

    find_all("saving").forEach((element) => { element.hidden = saving === 0; });
    find_all("checkout").forEach((link) => { link.hidden = chosen.length === 0; });
    find_all("checkout-off").forEach((button) => { button.hidden = chosen.length > 0; });
    find_all("filled").forEach((element) => { element.hidden = lines.length === 0; });
    find("empty").hidden = lines.length > 0;

    return find("total") ? `Total ${total}` : `Subtotal ${format(subtotal)}`;
  }

  function remove(item) {
    removed = item;
    item.hidden = true;
    item.after(undo_row);
    undo_row.hidden = false;
    set_text("undo-name", item.dataset.name);
    announce(`${item.dataset.name} removed. ${update()}`);
    // The pressed button is gone, so focus goes to the way back.
    find("undo", get_lines().length > 0 ? undo_row : find("empty")).focus();
  }

  function undo() {
    removed.hidden = false;
    undo_row.hidden = true;
    announce(`${removed.dataset.name} is back. ${update()}`);
    find("remove", removed).focus();
  }

  function get_promo_error(code) {
    if (code === "") return "Enter a promo code.";
    if (!Object.hasOwn(codes, code)) return "This code is not valid. Check it and try again.";

    const missing = to_cents(codes[code].minimum ?? 0) - sum(get_chosen(), "price");
    return missing > 0 ? `Spend ${format(missing)} more to use this code.` : "";
  }

  function init_promo() {
    const input = promo_form.elements.promo;
    promo_form.noValidate = true;

    promo_form.addEventListener("submit", (event) => {
      event.preventDefault();
      const code = input.value.trim().toUpperCase();

      input.setCustomValidity(get_promo_error(code));
      if (check_fields(promo_form).length > 0) {
        input.focus();
        return;
      }
      promo = { code, ...codes[code] };
      input.value = "";
      announce(`${code} applied. ${update()}`);
    });

    input.addEventListener("input", () => {
      input.setCustomValidity("");
      if (input.getAttribute("aria-invalid") === "true") check_fields(promo_form);
    });

    find("discount-remove").addEventListener("click", () => {
      const { code } = promo;
      promo = null;
      announce(`${code} removed. ${update()}`);
      input.focus();
    });
  }

  root.addEventListener("input", (event) => {
    if (event.target === select_all) {
      get_buyable().forEach((item) => { get_box(item).checked = select_all.checked; });
    }
    if (!promo_form?.contains(event.target)) announce(update());
  });

  root.addEventListener("click", (event) => {
    if (event.target.closest(".js-cart-summary-undo")) undo();
    else if (event.target.closest(".js-cart-summary-remove")) remove(event.target.closest(".js-cart-summary-item"));
  });

  if (promo_form) init_promo();
  update();
}

export function init_cart_summaries() {
  document.querySelectorAll(".js-cart-summary").forEach(init_cart);
}
