// Filters, sorts and shortens the reviews of the Product reviews block, shows them in steps, and counts helpful votes.
// There is one filter form: it sits beside the average from lg, and in the drawer below it. Clear buttons are native
// reset buttons. All reviews are on the page, so nothing is loaded.
// Required hooks: .js-product-reviews around everything, with data-step for how many reviews show at a time.
// .js-product-reviews-form with fields named stars, verified and photos. .js-product-reviews-item with data-date,
// data-rating and data-votes, and data-verified, data-photos or the value of a sort option when it has them.
// .js-product-reviews-sidebar and .js-product-reviews-drawer are the two places for the form.
// Results: -list, -empty, -count, -next with -shown and -load, -status and -form-status. Active filters: -active with an
// -active-item and -remove for each field, by data-field. Drawer: -open, with .button-count inside, and -show.
// On a review: -words around -text and -more, and -helpful with data-review. Optional: -pair, with -votes.
// .js-product-reviews-write-form is the form in the dialog, with the message of the toast in data-sent.
import { show_toast } from "../../../../components/toast/toast.js";

const WIDE_SCREEN = "(min-width: 64rem)"; // lg
const STATUS_DELAY = 500;

// Value of a sort option => [data attribute, direction]. Other options are data attributes, with the highest first.
const ORDERS = { newest: ["date", -1], highest: ["rating", -1], lowest: ["rating", 1] };

const plural = (count, word) => `${count} ${word}${count === 1 ? "" : "s"}`;

function is_match({ dataset }, { stars, verified, photos }) {
  return (stars.length === 0 || stars.includes(dataset.rating))
    && (!verified || "verified" in dataset)
    && (!photos || "photos" in dataset);
}

function init_results(root) {
  const find = (name) => root.querySelector(`.js-product-reviews-${name}`);
  const form = find("form");
  const items = [...root.querySelectorAll(".js-product-reviews-item")];
  if (!form || items.length === 0) return;

  const [sidebar, drawer, list, empty, count, next, shown, load, active, pair, open, show, status, form_status] = [
    "sidebar", "drawer", "list", "empty", "count", "next", "shown", "load", "active", "pair", "open", "show", "status",
    "form-status",
  ].map(find);
  const sort = root.querySelector("#product-reviews-sort");
  const chips = [...root.querySelectorAll(".js-product-reviews-active-item")];
  const dialog = drawer.closest("dialog");
  const wide_screen = window.matchMedia(WIDE_SCREEN);
  const step = Number(root.dataset.step);
  let sorted = items;
  let limit = step;
  let status_timer = 0;

  // Only one of the two speaks: behind an open drawer the page is silent.
  function announce(text) {
    clearTimeout(status_timer);
    status_timer = setTimeout(() => {
      (dialog.open ? form_status : status).textContent = text;
    }, STATUS_DELAY);
  }

  function get_matches() {
    const { verified, photos } = form.elements;
    const stars = [...form.querySelectorAll('[name="stars"]:checked')].map((box) => box.value);
    return sorted.filter((item) => is_match(item, { stars, verified: verified.checked, photos: photos.checked }));
  }

  // Returns the text that says how many reviews match.
  function update() {
    const matches = get_matches();
    const visible = new Set(matches.slice(0, limit));
    const filters = form.querySelectorAll(":checked").length;
    const total = plural(items.length, "review");
    const text = filters > 0 ? `${matches.length} of ${total}` : total;
    const rest = matches.length - visible.size;

    items.forEach((item) => { item.hidden = !visible.has(item); });
    chips.forEach((chip) => { chip.hidden = !document.getElementById(chip.dataset.field).checked; });

    count.textContent = text;
    shown.textContent = `Showing ${visible.size} of ${matches.length}`;
    load.textContent = `Show ${Math.min(step, rest)} More ${Math.min(step, rest) === 1 ? "Review" : "Reviews"}`;
    show.textContent = `Show ${matches.length} ${matches.length === 1 ? "Review" : "Reviews"}`;
    open.querySelector(".button-count").textContent = filters;
    open.toggleAttribute("data-filtered", filters > 0);
    active.hidden = filters === 0;
    next.hidden = rest === 0;
    list.hidden = matches.length === 0;
    empty.hidden = matches.length > 0;
    // The two reviews are the best of all, so they say nothing about a filtered list.
    if (pair) pair.hidden = filters > 0;
    return matches.length === 0 ? "No reviews match" : text;
  }

  // Filters and sorting start again at the first step. When the pressed button is gone, focus goes to the next filter to
  // remove, or to the count.
  function restart() {
    const focused = document.activeElement;
    const chip = focused.closest(".js-product-reviews-active-item");

    limit = step;
    announce(update());
    if (!root.contains(focused) || !focused.closest("[hidden]")) return;

    const others = chips.filter((other) => !other.hidden);
    const next_chip = chip && (others.find((other) => chips.indexOf(other) > chips.indexOf(chip)) ?? others[others.length - 1]);
    (next_chip?.querySelector("button") ?? count).focus();
  }

  // Uses the votes from the server, so a vote never moves a review. Equal reviews keep the newest first.
  function sort_items() {
    const [key, direction] = ORDERS[sort.value] ?? [sort.value, -1];
    const compare = (name, way) => (one, other) => way * (Number(one.dataset[name]) - Number(other.dataset[name]));
    sorted = [...items].sort((one, other) => compare(key, direction)(one, other) || compare("date", -1)(one, other));
    list.append(...sorted);
  }

  function place_form() {
    const place = wide_screen.matches ? sidebar : drawer;
    if (form.parentElement === place) return;

    const focused = form.contains(document.activeElement) ? document.activeElement : null;
    if (wide_screen.matches) dialog.close();
    place.append(form);
    focused?.focus();
  }

  place_form();
  // Browsers can bring back an earlier choice after a reload.
  if (sort.value !== "newest") sort_items();
  update();

  wide_screen.addEventListener("change", place_form);
  form.addEventListener("input", restart);
  // The reset event comes before the fields change back.
  form.addEventListener("reset", () => setTimeout(restart));
  // Enter in a field would reload the page.
  form.addEventListener("submit", (event) => event.preventDefault());

  sort.addEventListener("change", () => {
    sort_items();
    restart();
  });

  load.addEventListener("click", () => {
    const first_new = get_matches()[limit];
    limit += step;
    update();
    first_new.tabIndex = -1;
    first_new.focus();
    announce(shown.textContent);
  });

  active.addEventListener("click", (event) => {
    const chip = event.target.closest(".js-product-reviews-remove")?.closest(".js-product-reviews-active-item");
    if (!chip) return;

    document.getElementById(chip.dataset.field).checked = false;
    restart();
  });
}

// Counts the vote of this person on top of the others. Send it to your server here.
function toggle_vote(root, button) {
  const is_voted = button.getAttribute("aria-pressed") !== "true";
  const number = button.querySelector(".button-count");

  button.setAttribute("aria-pressed", String(is_voted));
  number.textContent = Number(number.textContent) + (is_voted ? 1 : -1);
  root.querySelectorAll(`.js-product-reviews-votes[data-review="${button.dataset.review}"]`).forEach((votes) => {
    votes.textContent = number.textContent;
  });
}

// Shortens a text, and shows its button only when something is cut off. A hidden review has no size, so it is measured
// once it shows, and again when its width changes.
function init_texts(root) {
  const observer = new ResizeObserver((entries) => entries.forEach(({ target }) => {
    if (target.clientHeight === 0 || !target.hasAttribute("data-short")) return;

    const more = target.closest(".js-product-reviews-words").querySelector(".js-product-reviews-more");
    more.hidden = target.scrollHeight <= target.clientHeight;
  }));

  root.querySelectorAll(".js-product-reviews-text").forEach((text) => {
    text.toggleAttribute("data-short", true);
    observer.observe(text);
  });
}

function toggle_text(button) {
  const text = button.closest(".js-product-reviews-words").querySelector(".js-product-reviews-text");
  const is_short = text.toggleAttribute("data-short");

  button.textContent = is_short ? "Read More" : "Read Less";
  button.setAttribute("aria-expanded", String(!is_short));
  // A long text that closes can leave the screen at the top.
  if (is_short) text.scrollIntoView({ block: "nearest" });
}

function init_reviews(root) {
  init_results(root);
  init_texts(root);

  root.addEventListener("click", (event) => {
    const helpful = event.target.closest(".js-product-reviews-helpful");
    const more = event.target.closest(".js-product-reviews-more");

    if (helpful) toggle_vote(root, helpful);
    if (more) toggle_text(more);
  });
}

export function init_product_reviews() {
  document.querySelectorAll(".js-product-reviews").forEach(init_reviews);

  // On document, so form.js has checked the fields first. The form closes its dialog by itself.
  document.addEventListener("submit", (event) => {
    const form = event.target;
    if (event.defaultPrevented || !form.matches(".js-product-reviews-write-form")) return;

    form.closest("dialog").addEventListener("close", () => {
      form.reset();
      show_toast({ message: form.dataset.sent, variant: "success" });
    }, { once: true });
  });
}
