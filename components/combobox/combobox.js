// Turns a native select into a text field that filters its options. The select stays in the form and holds the value.
// Required hooks: .js-combobox around .js-combobox-select, -control (text input), -clear, -toggle, -status and
// -popover, with -listbox, -empty and -template (one option) inside the popover.
// While the list is closed, the input always shows the label of the choice, so people see what will be sent.
// Events: input and change on the select when the choice changes. To set the choice from a script, change the select
// and send a change event on it.
const GAP = 4;
const EDGE = 8;
const MAX_HEIGHT = 320;
const MIN_WIDTH = 192;
const STATUS_DELAY = 500;
const CHOICE_MESSAGE = "Choose an option from the list.";

// These stay on the select. Everything else, such as the ID, the description and data-error, moves to the input.
const SELECT_ATTRIBUTES = ["class", "name"];
const SHARED_ATTRIBUTES = ["disabled", "form"];

// Ignores case, accents, curly apostrophes and extra spaces. Finder uses this and get_rank too.
export function normalize(text) {
  return text
    .normalize("NFD")
    .replace(/[\u0300-\u036f]/g, "")
    .replace(/’/g, "'")
    .toLowerCase()
    .replace(/\s+/g, " ")
    .trim();
}

// 0 when the label starts with the query, 1 when each word starts a word in it, 2 for a match elsewhere, -1 for none.
export function get_rank(text, query) {
  if (text.startsWith(query)) return 0;

  const query_words = query.split(/[\s,]+/).filter(Boolean);
  if (!query_words.every((word) => text.includes(word))) return -1;

  const words = text.split(/[^\p{L}\p{N}]+/u);
  return query_words.every((query_word) => words.some((word) => word.startsWith(query_word))) ? 1 : 2;
}

function move_attributes(select, input) {
  [...select.attributes].forEach(({ name, value }) => {
    if (SELECT_ATTRIBUTES.includes(name)) return;
    if (!SHARED_ATTRIBUTES.includes(name)) select.removeAttribute(name);
    input.setAttribute(name, value);
  });
}

function setup_combobox(root) {
  const [select, input, clear, toggle, status, popover, listbox, empty, template] = [
    "select", "control", "clear", "toggle", "status", "popover", "listbox", "empty", "template",
  ].map((name) => root.querySelector(`.js-combobox-${name}`));

  let items = [];
  let visible_items = [];
  let active_item = null;
  let is_typed = false;
  let is_moved = false;
  let full_height = 0;
  let status_timer = 0;
  let has_message = false;
  let frame = 0;
  let last_place = "";

  // Clipping by the page or a dialog counts too, so the list never floats beside a field that has scrolled away.
  const observer = new IntersectionObserver((entries) => {
    if (!entries[entries.length - 1].isIntersecting) close();
  });

  function get_choice() {
    return select.value === "" ? null : select.options[select.selectedIndex];
  }

  function is_open() {
    return popover.matches(":popover-open");
  }

  // Typed text is not a choice yet, so it does not satisfy a required field.
  function update_validity() {
    const is_pending = input.required && select.value === "" && input.value !== "";
    if (is_pending || has_message) input.setCustomValidity(is_pending ? input.dataset.error || CHOICE_MESSAGE : "");
    has_message = is_pending;
  }

  function show_choice() {
    input.value = get_choice()?.label ?? "";
    root.toggleAttribute("data-filled", select.value !== "");
    update_validity();
  }

  function announce_count() {
    const count = visible_items.length;

    clearTimeout(status_timer);
    // Waits for a pause, so screen readers do not interrupt each letter.
    status_timer = setTimeout(() => {
      status.textContent = count === 0 ? empty.textContent : `${count} ${count === 1 ? "option" : "options"}`;
    }, STATUS_DELAY);
  }

  function set_active(item, source = "keyboard") {
    active_item?.element.removeAttribute("data-active");
    active_item = item ?? null;

    if (!active_item) {
      input.removeAttribute("aria-activedescendant");
      return;
    }

    active_item.element.dataset.active = source;
    input.setAttribute("aria-activedescendant", active_item.element.id);
    // The item under the pointer is in view already.
    if (source === "keyboard") scroll_to(active_item.element);
  }

  // Scrolls the list only. scrollIntoView could move the page or dialog as well.
  function scroll_to(element) {
    const top = element.offsetTop - GAP;
    const bottom = element.offsetTop + element.offsetHeight + GAP;

    if (top < popover.scrollTop) popover.scrollTop = top;
    else if (bottom > popover.scrollTop + popover.clientHeight) popover.scrollTop = bottom - popover.clientHeight;
  }

  // Measures the visible part of the page, because the keyboard of a phone covers the rest.
  function position() {
    const field = input.getBoundingClientRect();
    const { clientWidth, clientHeight } = document.documentElement;
    const { offsetTop = 0, height = clientHeight } = window.visualViewport ?? {};
    const room_above = field.top - GAP - EDGE - offsetTop;
    const room_below = Math.min(offsetTop + height, clientHeight) - EDGE - field.bottom - GAP;
    const is_above = room_below < full_height && room_above > room_below;
    const width = Math.min(Math.max(field.width, MIN_WIDTH), clientWidth - 2 * EDGE);

    // Fixed to the edge nearest the field, so a shorter list stays beside it.
    popover.style.top = is_above ? "auto" : `${field.bottom + GAP}px`;
    popover.style.bottom = is_above ? `${clientHeight - field.top + GAP}px` : "auto";
    popover.style.left = `${Math.max(EDGE, Math.min(field.left, clientWidth - EDGE - width))}px`;
    popover.style.width = `${width}px`;
    popover.style.maxHeight = `${Math.max(0, Math.min(MAX_HEIGHT, is_above ? room_above : room_below))}px`;
  }

  // Checks each frame while the list is open. Not only scrolling moves the field: a dialog can still be sliding in.
  function follow() {
    const { top, left, width } = input.getBoundingClientRect();
    const { offsetTop = 0, height = 0 } = window.visualViewport ?? {};
    const place = [top, left, width, offsetTop, height, window.innerWidth, window.innerHeight].join();

    if (place !== last_place) position();
    last_place = place;
    frame = requestAnimationFrame(follow);
  }

  // Reads the options each time, so a script can change them.
  function build_items() {
    const choice = get_choice();

    items = [...select.options].filter((option) => option.value !== "").map((option, index) => {
      const element = template.content.firstElementChild.cloneNode(true);
      element.id = `${listbox.id}-${index}`;
      element.firstElementChild.textContent = option.label;
      element.setAttribute("aria-selected", String(option === choice));
      return { element, option, text: normalize(option.label) };
    });
  }

  function show_items(next_items) {
    const has_items = next_items.length > 0;

    visible_items = next_items;
    listbox.replaceChildren(...visible_items.map(({ element }) => element));
    listbox.hidden = !has_items;
    empty.hidden = has_items;
    input.setAttribute("aria-expanded", String(has_items));
    popover.scrollTop = 0;
    announce_count();
  }

  function filter() {
    const query = normalize(input.value);
    const matches = items
      .map((item) => ({ item, rank: get_rank(item.text, query) }))
      .filter(({ rank }) => rank !== -1)
      .sort((first, second) => first.rank - second.rank)
      .map(({ item }) => item);

    is_typed = true;
    is_moved = false;
    show_items(matches);
    set_active(query === "" ? null : matches[0]);
    position();
  }

  // Puts the choice in the middle of the list, with its neighbors around it.
  function show_active_choice(source) {
    const item = items.find(({ option }) => option === get_choice());
    if (!item) return;

    const { offsetTop, offsetHeight } = item.element;
    popover.scrollTop = offsetTop - (popover.clientHeight - offsetHeight) / 2;
    set_active(item, source);
  }

  function open(source = "keyboard") {
    if (is_open() || input.matches(":disabled")) return;

    input.scrollIntoView({ block: "nearest" });
    build_items();
    show_items(items);
    popover.style.maxHeight = `${MAX_HEIGHT}px`;
    popover.style.width = `${input.offsetWidth}px`;
    popover.showPopover();
    full_height = popover.offsetHeight;
    follow();
    show_active_choice(source);
    observer.observe(input);
  }

  // Text that was not chosen goes back to the last choice.
  function close() {
    if (is_open()) {
      popover.hidePopover();
      cancelAnimationFrame(frame);
      last_place = "";
      observer.unobserve(input);
    }

    clearTimeout(status_timer);
    status.textContent = "";
    input.setAttribute("aria-expanded", "false");
    set_active(null);
    is_typed = false;
    is_moved = false;
    show_choice();
  }

  function choose(option) {
    const has_changed = option !== get_choice();

    if (option) option.selected = true;
    else select.value = "";
    close();
    if (!has_changed) return;

    select.dispatchEvent(new Event("input", { bubbles: true }));
    select.dispatchEvent(new Event("change", { bubbles: true }));
    // The input has the error, so form.js needs an event from it to check the field again.
    input.dispatchEvent(new Event("change", { bubbles: true }));
  }

  // Keeps typed text only when it is a full label. An emptied field clears the choice.
  function settle_text() {
    const text = normalize(input.value);
    if (text === "") {
      choose(null);
      return;
    }

    const choice = get_choice();
    const matches = [...select.options].filter((option) => option.value !== "" && normalize(option.label) === text);
    if (matches.length === 0) close();
    else choose(matches.includes(choice) ? choice : matches[0]);
  }

  function leave() {
    if (is_typed) settle_text();
    else close();
  }

  function move(step) {
    const index = visible_items.indexOf(active_item);
    const count = visible_items.length;
    if (count === 0) return;

    const start = step > 0 ? -1 : count;
    is_moved = true;
    set_active(visible_items[((index === -1 ? start : index) + step + count) % count]);
  }

  function handle_arrow(event) {
    const step = event.key === "ArrowDown" ? 1 : -1;
    event.preventDefault();

    if (event.altKey) {
      if (step > 0) open();
      else close();
      return;
    }

    if (is_open()) {
      move(step);
      return;
    }

    open();
    if (!active_item) move(step);
  }

  function handle_enter(event) {
    if (!is_open()) return;

    event.preventDefault();
    if (active_item) choose(active_item.option);
    else if (visible_items.length > 0) leave();
  }

  // The first Escape is for the list only, not for a dialog around it.
  function handle_escape(event) {
    if (!is_open()) return;

    event.preventDefault();
    event.stopPropagation();
    close();
  }

  // The first match is only a suggestion. Tab takes it when nothing else matches, or when people moved to it.
  function handle_tab() {
    if (!is_open()) return;

    const is_only_match = is_typed && visible_items.length === 1;
    if (active_item && (is_moved || is_only_match)) choose(active_item.option);
    else leave();
  }

  const key_handlers = {
    ArrowDown: handle_arrow,
    ArrowUp: handle_arrow,
    Enter: handle_enter,
    Escape: handle_escape,
    Tab: handle_tab,
  };

  function get_item(target) {
    const element = target.closest("[role=option]");
    return element ? visible_items.find((item) => item.element === element) : null;
  }

  function open_from_pointer() {
    if (is_open() || input.matches(":disabled")) return;
    input.focus();
    open("pointer");
    // The next letter replaces the current choice.
    input.select();
  }

  input.addEventListener("keydown", (event) => {
    if (event.isComposing || event.ctrlKey || event.metaKey) return;
    key_handlers[event.key]?.(event);
  });

  input.addEventListener("input", () => {
    // Autofill can fill in the field without focus.
    if (document.activeElement !== input) {
      settle_text();
      return;
    }

    open();
    filter();
    update_validity();
  });

  input.addEventListener("click", open_from_pointer);

  input.addEventListener("blur", () => {
    // Focus stays here when people switch to another window or tab.
    if (document.activeElement !== input) leave();
  });

  toggle.addEventListener("click", () => {
    if (is_open()) close();
    else open_from_pointer();
  });

  clear.addEventListener("click", () => {
    choose(null);
    input.focus();
  });

  popover.addEventListener("click", (event) => {
    const item = get_item(event.target);
    if (item) choose(item.option);
  });

  popover.addEventListener("pointermove", (event) => {
    const item = event.pointerType === "mouse" ? get_item(event.target) : null;
    if (item && item !== active_item) set_active(item, "pointer");
  });

  // Focus never leaves the input for its list and buttons.
  [popover, toggle, clear].forEach((element) => {
    element.addEventListener("mousedown", (event) => event.preventDefault());
  });

  select.addEventListener("change", close);

  const had_focus = document.activeElement === select;
  move_attributes(select, input);
  input.hidden = false;
  if (had_focus) input.focus();
  select.hidden = true;
  root.dataset.ready = "";
  show_choice();

  // The reset event comes before the select changes back.
  document.addEventListener("reset", (event) => {
    if (event.target === select.form) setTimeout(close);
  });

  // The browser can restore the select when people come back to the page.
  window.addEventListener("pageshow", close);
}

export function init_comboboxes() {
  document.querySelectorAll(".js-combobox").forEach(setup_combobox);
}
