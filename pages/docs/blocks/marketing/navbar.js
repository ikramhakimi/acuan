// Runs the Navbar block. Nothing is sent or saved. Each part works on its own.
// Account: .js-navbar-guest and -member around what each of them sees, with -sign-in and -sign-out on the buttons.
// Lists: .js-navbar-product with data-product, data-list (cart or wishlist) and data-price, one per list, with -move on
// a button that has data-to (the new list, or none). -filled and -empty show by the list in data-list, -count is a
// button with a count, and -subtotal the price of the cart.
// Floating: data-top on .js-navbar while the page is at its top. Its value names what is behind the bar.
import { show_toast } from "../../../../components/toast/toast.js";

const TOP_EDGE = 16;

function set_signed_in(is_signed_in) {
  document.querySelectorAll(".js-navbar-guest").forEach((element) => { element.hidden = is_signed_in; });
  document.querySelectorAll(".js-navbar-member").forEach((element) => { element.hidden = !is_signed_in; });
}

// The pressed button is gone, so focus moves to what took its place. A drawer closes and returns focus by itself.
function move_focus(header, drawer, is_signed_in) {
  if (drawer) {
    drawer.close();
    return;
  }

  header.querySelector(is_signed_in ? ".js-navbar-member button" : ".js-navbar-guest button")?.focus();
}

function init_account(header) {
  document.addEventListener("click", (event) => {
    const button = event.target instanceof Element ? event.target.closest(".js-navbar-sign-in, .js-navbar-sign-out") : null;
    if (!button) return;

    const is_signed_in = button.matches(".js-navbar-sign-in");
    const drawer = button.closest("dialog");

    // Waits for the menu, which closes and returns focus on the same click.
    setTimeout(() => {
      set_signed_in(is_signed_in);
      move_focus(header, drawer, is_signed_in);
      show_toast({ message: is_signed_in ? "You are signed in" : "You are signed out", variant: "success" });
    });
  });

  // A link to a section of this page loads nothing, so the drawer would stay open over it.
  document.querySelector(".js-navbar-drawer")?.addEventListener("click", (event) => {
    if (event.target.closest("a")) event.currentTarget.close();
  });
}

function init_lists() {
  const rows = [...document.querySelectorAll(".js-navbar-product")];
  const money = new Intl.NumberFormat("en-US", { style: "currency", currency: "USD", maximumFractionDigits: 0 });
  if (rows.length === 0) return;

  const get_rows = (list) => rows.filter((row) => row.dataset.list === list && !row.hidden);

  function update() {
    document.querySelectorAll(".js-navbar-filled").forEach((part) => { part.hidden = get_rows(part.dataset.list).length === 0; });
    document.querySelectorAll(".js-navbar-empty").forEach((part) => { part.hidden = get_rows(part.dataset.list).length > 0; });

    document.querySelectorAll(".js-navbar-count").forEach((button) => {
      const count = get_rows(button.dataset.list).length;
      const badge = button.querySelector(".button-count");
      badge.textContent = count;
      // On an icon, zero is no news. The label says the number, because it replaces the badge for screen readers.
      if (!button.dataset.name) return;
      badge.hidden = count === 0;
      button.setAttribute("aria-label", `${button.dataset.name}, ${count} ${count === 1 ? "item" : "items"}`);
    });

    const subtotal = get_rows("cart").reduce((sum, row) => sum + Number(row.dataset.price), 0);
    document.querySelector(".js-navbar-subtotal").textContent = money.format(subtotal);
  }

  function move(button) {
    const row = button.closest(".js-navbar-product");
    const { product, list } = row.dataset;
    const to = button.dataset.to;
    const index = get_rows(list).indexOf(row);

    rows.filter((other) => other.dataset.product === product).forEach((other) => { other.hidden = other.dataset.list !== to; });
    update();

    // The row is gone, so focus goes to the one in its place, or to Close.
    const left = get_rows(list);
    const next = left[Math.min(index, left.length - 1)]?.querySelector(".js-navbar-move");
    (next ?? row.closest("dialog").querySelector(".js-dialog-close")).focus();
    // On the left, away from the checkout button. A removal shows in the open cart already.
    if (to === "cart") show_toast({ message: "Added to your cart", variant: "success", position: "bottom-left" });
  }

  document.addEventListener("click", (event) => {
    const button = event.target instanceof Element ? event.target.closest(".js-navbar-move") : null;
    if (button) move(button);
  });
}

function init_floating(header) {
  const { top } = header.dataset;
  if (!top) return;

  function update() {
    if (window.scrollY > TOP_EDGE) delete header.dataset.top;
    else header.dataset.top = top;
  }

  update();
  window.addEventListener("scroll", update, { passive: true });
}

export function init_navbars() {
  const header = document.querySelector(".js-navbar");
  if (!header) return;

  init_account(header);
  init_lists();
  init_floating(header);
}
