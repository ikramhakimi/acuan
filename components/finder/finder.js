// Filters the results of a finder while someone types, and lets the arrow keys move between them.
// Focus stays in the input. aria-activedescendant tells screen readers which result is active.
// dialog.js opens and closes the dialog, and the browser returns focus to what opened it.
// Required hooks: .js-finder (a .js-dialog, or any element for a preview) around .js-finder-form, -input, -list,
// -results (the part that scrolls), -group, -option, -recent, -popular, -empty, -status, and the templates
// -term and -clear. A result is a link. An option with data-term fills the input instead.
// Optional: -all for the link to a results page, data-limit, data-recent, data-shortcut and data-search-only.
import { get_rank, normalize } from "../combobox/combobox.js";

const STATUS_DELAY = 500;
const MAX_RECENT = 5;
const is_mac = /mac|iphone|ipad/i.test(navigator.platform);

// Storage can be blocked. Then there are no recent searches, and the rest works.
function read_recent(key) {
  try {
    const terms = JSON.parse(localStorage.getItem(key) ?? "[]");
    return Array.isArray(terms) ? terms.filter((term) => typeof term === "string") : [];
  } catch {
    return [];
  }
}

function write_recent(key, terms) {
  try {
    localStorage.setItem(key, JSON.stringify(terms));
  } catch {
    // Nothing to do.
  }
}

function setup_finder(root) {
  const [form, input, results, list, recent, popular, empty, status, term_template, clear_template, all] = [
    "form", "input", "results", "list", "recent", "popular", "empty", "status", "term", "clear", "all",
  ].map((name) => root.querySelector(`.js-finder-${name}`));

  const limit = Number(root.dataset.limit) || Infinity;
  const recent_key = `finder-${root.id}`;
  const has_popular = popular.querySelector(".js-finder-option") !== null;
  const groups = [...root.querySelectorAll(".js-finder-group")].map((element) => ({
    element,
    is_search_only: element.hasAttribute("data-search-only"),
    items: [...element.querySelectorAll(".js-finder-option")].map((option) => {
      const label = normalize(option.querySelector(".js-finder-label").textContent);
      const detail = option.querySelector(".js-finder-detail")?.textContent ?? "";
      return { option, label, text: normalize(`${label} ${detail} ${option.dataset.keywords ?? ""}`) };
    }),
  }));

  let active = null;
  let status_timer = 0;

  function get_options() {
    return [...list.querySelectorAll(".js-finder-option")].filter((option) => !option.closest("[hidden]"));
  }

  // Scrolls the list only. The title of a group shows with its first result.
  function scroll_to(option) {
    const title = option.previousElementSibling?.matches("p") ? option.previousElementSibling : option;
    const box = results.getBoundingClientRect();
    const top = title.getBoundingClientRect().top - box.top;
    const bottom = option.getBoundingClientRect().bottom - box.bottom;

    if (top < 0) results.scrollTop += top - 8;
    else if (bottom > 0) results.scrollTop += bottom + 8;
  }

  function set_active(option, source = "keyboard") {
    active?.removeAttribute("data-active");
    active?.setAttribute("aria-selected", "false");
    active = option ?? null;

    if (!active) {
      input.removeAttribute("aria-activedescendant");
      return;
    }

    active.dataset.active = source;
    active.setAttribute("aria-selected", "true");
    input.setAttribute("aria-activedescendant", active.id);
    if (source === "keyboard") scroll_to(active);
  }

  function build_recent() {
    const terms = "recent" in root.dataset ? read_recent(recent_key) : [];
    const options = terms.map((term, index) => {
      const option = term_template.content.firstElementChild.cloneNode(true);
      option.id = `${root.id}-recent-${index}`;
      option.dataset.term = term;
      option.querySelector(".js-finder-label").textContent = term;
      return option;
    });

    if (options.length > 0) {
      const clear = clear_template.content.firstElementChild.cloneNode(true);
      clear.id = `${root.id}-recent-clear`;
      options.push(clear);
    }

    recent.querySelectorAll(".js-finder-option").forEach((option) => option.remove());
    recent.append(...options);
    return options.length > 0;
  }

  function save_term() {
    const term = input.value.trim();
    if (!("recent" in root.dataset) || term === "") return;

    const others = read_recent(recent_key).filter((other) => normalize(other) !== normalize(term));
    write_recent(recent_key, [term, ...others].slice(0, MAX_RECENT));
  }

  // A match in the name comes before one in the detail or keywords.
  function get_item_rank({ label, text }, query) {
    const rank = get_rank(label, query);
    if (rank !== -1) return rank;
    return get_rank(text, query) === -1 ? -1 : 3;
  }

  function filter_group(group, query) {
    const ranked = group.items.map((item) => ({ item, rank: query === "" ? 0 : get_item_rank(item, query) }));
    const matches = ranked
      .filter(({ rank }) => rank !== -1)
      .sort((first, second) => first.rank - second.rank)
      .slice(0, query === "" ? Infinity : limit);

    group.items.forEach(({ option }) => { option.hidden = true; });
    matches.forEach(({ item }) => {
      item.option.hidden = false;
      group.element.append(item.option);
    });
    group.element.hidden = matches.length === 0 || (query === "" && group.is_search_only);
    return group.element.hidden ? 0 : matches.length;
  }

  function update_all_link() {
    if (!all) return;

    const address = new URL(form.action, document.baseURI);
    const term = input.value.trim();
    address.searchParams.set(input.name, term);
    all.href = address.href;
    all.hidden = term === "";
    all.querySelector(".js-finder-query").textContent = term;
  }

  // Waits for a pause, so screen readers do not interrupt each letter.
  function announce(count, query) {
    clearTimeout(status_timer);
    status_timer = setTimeout(() => {
      if (query === "") status.textContent = "";
      else status.textContent = count === 0 ? empty.textContent : `${count} ${count === 1 ? "result" : "results"}`;
    }, STATUS_DELAY);
  }

  function update() {
    const query = normalize(input.value);
    const is_start = query === "";

    set_active(null);
    recent.hidden = !is_start || !build_recent();
    popular.hidden = !is_start || !has_popular;
    const count = groups.reduce((sum, group) => sum + filter_group(group, query), 0);
    update_all_link();
    empty.hidden = is_start || count > 0;

    // Shown first, because get_options skips everything in a hidden list.
    list.hidden = false;
    const options = get_options();
    list.hidden = options.length === 0;
    input.setAttribute("aria-expanded", String(options.length > 0));
    results.scrollTop = 0;
    // The first result is ready for Enter. Before typing, nothing is, so Enter does not surprise anyone.
    if (!is_start) set_active(options[0], "suggestion");
    announce(count, query);
  }

  function move(step) {
    const options = get_options();
    if (options.length === 0) return;

    const index = options.indexOf(active);
    const start = step > 0 ? -1 : options.length;
    set_active(options[((index === -1 ? start : index) + step + options.length) % options.length]);
  }

  function reset() {
    clearTimeout(status_timer);
    input.value = "";
    update();
  }

  input.addEventListener("input", update);

  input.addEventListener("keydown", (event) => {
    if (event.isComposing) return;

    if (event.key === "ArrowDown" || event.key === "ArrowUp") {
      event.preventDefault();
      move(event.key === "ArrowDown" ? 1 : -1);
    } else if (event.key === "Enter" && active) {
      event.preventDefault();
      // Keeps Cmd and Ctrl, so a result can open in a new tab.
      const { ctrlKey, metaKey, shiftKey } = event;
      active.dispatchEvent(new MouseEvent("click", { bubbles: true, cancelable: true, ctrlKey, metaKey, shiftKey }));
    }
  });

  // Without a results page there is nowhere to send the form.
  form.addEventListener("submit", (event) => {
    if (!all || input.value.trim() === "") event.preventDefault();
    else save_term();
  });

  // A press would move focus out of the input, and close the keyboard of a phone.
  list.addEventListener("pointerdown", (event) => {
    if (event.pointerType === "mouse" && event.target.closest(".js-finder-option")) event.preventDefault();
  });

  list.addEventListener("pointermove", (event) => {
    const option = event.target.closest(".js-finder-option");
    if (option && option !== active) set_active(option, "pointer");
  });

  list.addEventListener("click", (event) => {
    const option = event.target.closest(".js-finder-option");
    if (!option) return;

    if ("clear" in option.dataset) {
      write_recent(recent_key, []);
      update();
      input.focus();
      return;
    }

    if (option.dataset.term) {
      input.value = option.dataset.term;
      update();
      input.focus();
      return;
    }

    save_term();
    // A link to a section of this page loads nothing, so the dialog would stay open over it.
    if (!event.ctrlKey && !event.metaKey && !event.shiftKey && root instanceof HTMLDialogElement) root.close();
  });

  root.addEventListener("close", reset);
  update();
}

export function init_finders() {
  const finders = document.querySelectorAll(".js-finder");
  if (finders.length === 0) return;

  finders.forEach(setup_finder);
  if (!is_mac) document.querySelectorAll(".js-finder-key").forEach((key) => { key.textContent = "Ctrl K"; });

  // The shortcut presses the button, so focus returns there. It waits while another dialog is open.
  document.addEventListener("keydown", (event) => {
    const is_shortcut = event.key.toLowerCase() === "k" && (event.metaKey || event.ctrlKey) && !event.altKey && !event.shiftKey;
    const finder = is_shortcut ? document.querySelector(".js-finder[data-shortcut]") : null;
    if (!finder) return;

    event.preventDefault();
    if (document.querySelector("dialog:modal")) return;

    const opener = document.querySelector(`.js-dialog-open[data-dialog="${CSS.escape(finder.id)}"]`);
    opener?.focus();
    opener?.click();
  });
}
