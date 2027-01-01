// Keeps the Product detail block in step with the chosen color, option and quantity, and shows the bar with the cart
// button on small screens while the main one is out of view.
// Required hooks: .js-product-detail around everything, with data-name. .js-product-detail-option on each option radio,
// with data-option, data-price, and data-stock and data-max when it has them. .js-product-detail-offer with the same
// data-option around its price and stock. .js-product-detail-add on the cart buttons, which toast.js opens toasts for.
// Optional: -color, -color-name, -quantity, -total, -choice, -status, -actions, -bar, -save, -rating, -menu and
// -review-form. data-color-pictures holds the pictures of each color, by the address of the first color's picture.
import { show_toast } from "../../../../components/toast/toast.js";

const STATUS_DELAY = 500;
const money = new Intl.NumberFormat("en-US", { style: "currency", currency: "USD" });

function init_choices(root) {
  const find = (name) => root.querySelector(`.js-product-detail-${name}`);
  const find_all = (name) => [...root.querySelectorAll(`.js-product-detail-${name}`)];
  const quantity = find("quantity")?.querySelector("input");
  const get_option = () => root.querySelector(".js-product-detail-option:checked");
  const get_color = () => root.querySelector(".js-product-detail-color:checked")?.value ?? "";
  let status_timer = 0;

  // While people type, the field can be empty or too high. It is corrected when they leave it.
  function get_quantity() {
    if (!quantity) return 1;
    const highest = Number(quantity.max) || Infinity;
    return Math.min(highest, Math.max(1, Math.floor(Number(quantity.value)) || 1));
  }

  // Waits for a pause, so holding a button does not read out every step.
  function announce(text) {
    clearTimeout(status_timer);
    status_timer = setTimeout(() => { find("status").textContent = text; }, STATUS_DELAY);
  }

  function update() {
    const option = get_option();
    const amount = get_quantity();
    const total = money.format(Number(option.dataset.price) * amount);
    const choice = [get_color(), option.value].filter(Boolean).join(", ");
    const product = `${amount > 1 ? `${amount} × ` : ""}${root.dataset.name}, ${choice}`;

    find_all("offer").forEach((offer) => { offer.hidden = offer.dataset.option !== option.dataset.option; });
    find_all("total").forEach((element) => { element.textContent = total; });
    find_all("choice").forEach((element) => { element.textContent = `${amount > 1 ? `${amount} × ` : ""}${choice}`; });
    find_all("add").forEach((button) => {
      const toast = JSON.parse(button.dataset.toast);
      button.dataset.toast = JSON.stringify({ ...toast, message: `${product} added to cart` });
    });
    announce([choice, total, option.dataset.stock].filter(Boolean).join(", "));
  }

  // The input event also updates the plus and minus buttons, which depend on max.
  function update_limit() {
    if (!quantity) return;
    quantity.max = get_option().dataset.max ?? "";
    quantity.value = get_quantity();
    quantity.dispatchEvent(new Event("input", { bubbles: true }));
  }

  root.addEventListener("input", (event) => {
    if (event.target.matches(".js-product-detail-option")) update_limit();
    if (event.target.matches(".js-product-detail-color")) show_color(root, event.target.value);
    if (event.target === quantity || event.target.matches(".js-product-detail-option, .js-product-detail-color")) update();
  });
  quantity?.addEventListener("change", () => setTimeout(update));
}

// Changes the pictures in the gallery, its thumbnails and its lightbox. A picture without this color stays.
function show_color(root, color) {
  const pictures = JSON.parse(root.dataset.colorPictures ?? "{}");
  const gallery = root.querySelector(".js-gallery");

  root.querySelector(".js-product-detail-color-name").textContent = color;
  gallery.querySelectorAll("img").forEach((image) => {
    image.dataset.first ??= image.getAttribute("src");
    image.src = pictures[color]?.[image.dataset.first] ?? image.dataset.first;
  });

  // In a picture of a room the color does not change, so the gallery goes back to one where it does.
  const list = gallery.querySelector(".js-gallery-list");
  const slide = list.children[Math.round(list.scrollLeft / list.clientWidth)];
  const has_color = Object.values(pictures).some((by_color) => slide?.querySelector("img").dataset.first in by_color);
  if (!has_color) list.scrollTo({ left: 0 });
}

function init_bar(root) {
  const actions = root.querySelector(".js-product-detail-actions");
  const bar = root.querySelector(".js-product-detail-bar");
  if (!actions || !bar) return;

  new IntersectionObserver((entries) => {
    bar.toggleAttribute("data-shown", !entries[entries.length - 1].isIntersecting);
  }).observe(actions);
}

// Marks the last section that reached the top part of the screen, and keeps its link in view when the menu scrolls
// sideways. Above the first section, the first link is marked.
function init_menu(root) {
  const menu = root.querySelector(".js-product-detail-menu");
  if (!menu) return;

  const links = [...menu.querySelectorAll(".js-product-detail-menu-link")];
  const sections = links.map((link) => document.querySelector(link.hash));
  let current = 0;

  function update() {
    const line = window.innerHeight / 4;
    const reached = sections.filter((section) => section.getBoundingClientRect().top <= line).length;
    const next = Math.max(0, reached - 1);
    if (next === current) return;

    links[current].removeAttribute("aria-current");
    links[next].setAttribute("aria-current", "true");
    menu.scrollTo({ left: links[next].offsetLeft - (menu.clientWidth - links[next].offsetWidth) / 2 });
    current = next;
  }

  update();
  window.addEventListener("scroll", update, { passive: true });
}

function init_detail(root) {
  if (root.querySelector(".js-product-detail-option:checked")) init_choices(root);
  init_bar(root);
  init_menu(root);

  root.addEventListener("click", (event) => {
    const save = event.target.closest(".js-product-detail-save");
    if (save) save.setAttribute("aria-pressed", String(save.getAttribute("aria-pressed") !== "true"));

    // The reviews are in the first tab, which can be closed.
    if (event.target.closest(".js-product-detail-rating")) root.querySelector(".js-tabs-tab")?.click();
  });
}

export function init_product_details() {
  document.querySelectorAll(".js-product-detail").forEach(init_detail);

  // On document, so form.js has checked the fields first. The form closes its dialog by itself.
  document.addEventListener("submit", (event) => {
    const form = event.target;
    if (event.defaultPrevented || !form.matches(".js-product-detail-review-form")) return;

    form.closest("dialog").addEventListener("close", () => {
      form.reset();
      show_toast({ message: "Thank you. We will read your review first", variant: "success" });
    }, { once: true });
  });
}
