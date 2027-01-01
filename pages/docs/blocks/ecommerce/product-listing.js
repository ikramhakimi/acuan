// Filters the products of the Product listing block, and shows how many match. There is one form: it sits beside the
// products from lg, and in the drawer below it. Clear buttons are native reset buttons.
// Required hooks: .js-product-listing around everything, .js-product-listing-form with fields named material, price,
// sale and in_stock, and .js-product-listing-item with data-price, data-materials, data-sale and data-in-stock.
// .js-product-listing-sidebar and .js-product-listing-drawer are the two places for the form.
// Results: -list, -empty, -count and -status. Drawer: -open, with .button-count inside, and -show.
const WIDE_SCREEN = "(min-width: 64rem)"; // lg
const STATUS_DELAY = 500;

function read_filters(form) {
  const { price, sale, in_stock } = form.elements;
  const materials = [...form.querySelectorAll('[name="material"]:checked')].map((box) => box.value);
  const has_price = Number(price.value) < Number(price.max);

  return {
    materials,
    price: has_price ? Number(price.value) : Infinity,
    sale: sale.checked,
    in_stock: in_stock.checked,
    active: materials.length + [has_price, sale.checked, in_stock.checked].filter(Boolean).length,
  };
}

function is_match({ dataset }, filters) {
  const materials = dataset.materials.split(" ");

  return (filters.materials.length === 0 || filters.materials.some((material) => materials.includes(material)))
    && Number(dataset.price) <= filters.price
    && (!filters.sale || "sale" in dataset)
    && (!filters.in_stock || "inStock" in dataset);
}

function init_listing(listing) {
  const find = (name) => listing.querySelector(`.js-product-listing-${name}`);
  const form = find("form");
  const items = [...listing.querySelectorAll(".js-product-listing-item")];
  if (!form || items.length === 0) return;

  const [sidebar, drawer, list, empty, count, status, open, show] = [
    "sidebar", "drawer", "list", "empty", "count", "status", "open", "show",
  ].map(find);
  const wide_screen = window.matchMedia(WIDE_SCREEN);
  let status_timer = 0;

  // Waits for a pause, so a moving slider does not read out every step.
  function announce(text) {
    clearTimeout(status_timer);
    status_timer = setTimeout(() => {
      status.textContent = text;
    }, STATUS_DELAY);
  }

  function update() {
    const filters = read_filters(form);
    items.forEach((item) => {
      item.hidden = !is_match(item, filters);
    });

    const matches = items.filter((item) => !item.hidden).length;
    const total = `${items.length} ${items.length === 1 ? "product" : "products"}`;
    const text = filters.active > 0 ? `${matches} of ${total}` : total;
    const clears_empty = matches > 0 && empty.contains(document.activeElement);

    count.textContent = text;
    show.textContent = `Show ${matches} ${matches === 1 ? "Product" : "Products"}`;
    open.querySelector(".button-count").textContent = filters.active;
    open.toggleAttribute("data-filtered", filters.active > 0);
    list.hidden = matches === 0;
    empty.hidden = matches > 0;

    // The button that was pressed is gone, so focus goes to the result.
    if (clears_empty) count.focus();
    announce(matches === 0 ? "No products match" : text);
  }

  function place_form() {
    const place = wide_screen.matches ? sidebar : drawer;
    if (form.parentElement === place) return;

    const focused = form.contains(document.activeElement) ? document.activeElement : null;
    if (wide_screen.matches) drawer.closest("dialog").close();
    place.append(form);
    focused?.focus();
  }

  place_form();
  wide_screen.addEventListener("change", place_form);
  form.addEventListener("input", update);
  // The reset event comes before the fields change back.
  form.addEventListener("reset", () => setTimeout(update));
  // Enter in a field would reload the page.
  form.addEventListener("submit", (event) => event.preventDefault());
}

export function init_product_listings() {
  document.querySelectorAll(".js-product-listing").forEach(init_listing);
}
