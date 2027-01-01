// Fills a month with days and writes the chosen date to the native date input beside it.
// Required hooks: .js-calendar (with data-week-start) around a date input and .js-calendar-month. The month holds
// .js-calendar-title, -previous, -next, seven .js-calendar-weekday, and six .js-calendar-week with seven .js-calendar-day.
// Optional: data-disabled-dates and data-disabled-days on .js-calendar, min and max on the input.
// The input sends input and change events, as if the date was typed. Listen to those.
// Dates are handled in UTC, so a change of the clock never skips a day.
const DAY = 86400000;
const UNAVAILABLE = "Choose a date that is not crossed out.";

const to_key = (date) => date.toISOString().slice(0, 10);
const from_key = (key) => new Date(`${key}T00:00:00Z`);
const add_days = (date, days) => new Date(date.getTime() + days * DAY);
const get_month_start = (date) => new Date(Date.UTC(date.getUTCFullYear(), date.getUTCMonth(), 1));

// 31 January plus one month is the last day of February, not a day in March.
function add_months(date, months) {
  const last = new Date(Date.UTC(date.getUTCFullYear(), date.getUTCMonth() + months + 1, 0));
  return new Date(Date.UTC(last.getUTCFullYear(), last.getUTCMonth(), Math.min(date.getUTCDate(), last.getUTCDate())));
}

function get_today() {
  const now = new Date();
  return new Date(Date.UTC(now.getFullYear(), now.getMonth(), now.getDate()));
}

function init_calendar(calendar) {
  const input = calendar.querySelector('input[type="date"]');
  const month = calendar.querySelector(".js-calendar-month");
  const popover = month.closest("[popover]");
  const title = month.querySelector(".js-calendar-title");
  const previous = month.querySelector(".js-calendar-previous");
  const next = month.querySelector(".js-calendar-next");
  const days = [...month.querySelectorAll(".js-calendar-day")];
  const weeks = [...month.querySelectorAll(".js-calendar-week")];
  const week_start = Number(calendar.dataset.weekStart);
  const blocked_dates = new Set((calendar.dataset.disabledDates ?? "").split(" ").filter(Boolean));
  const blocked_days = new Set((calendar.dataset.disabledDays ?? "").split(" ").filter(Boolean).map(Number));

  const { lang } = document.documentElement;
  const format = (options) => new Intl.DateTimeFormat(lang || "en", { timeZone: "UTC", ...options });
  const month_name = format({ month: "long", year: "numeric" });
  const day_name = format({ weekday: "long", day: "numeric", month: "long", year: "numeric" });
  const weekday_name = { short: format({ weekday: "short" }), long: format({ weekday: "long" }) };

  // The day that takes the Tab key. Its month is the one that shows.
  let active = get_today();

  const is_out_of_range = (key) => (input.min && key < input.min) || (input.max && key > input.max);
  const is_blocked = (date) => (
    Boolean(is_out_of_range(to_key(date))) || blocked_dates.has(to_key(date)) || blocked_days.has(date.getUTCDay())
  );

  function clamp(date) {
    const key = to_key(date);
    if (input.min && key < input.min) return from_key(input.min);
    if (input.max && key > input.max) return from_key(input.max);
    return date;
  }

  function render() {
    const first = get_month_start(active);
    const offset = (first.getUTCDay() - week_start + 7) % 7;
    const start = add_days(first, -offset);
    const today = to_key(get_today());

    title.textContent = month_name.format(first);
    previous.disabled = Boolean(input.min) && to_key(add_days(first, -1)) < input.min;
    next.disabled = Boolean(input.max) && to_key(add_months(first, 1)) > input.max;

    days.forEach((button, index) => {
      const date = add_days(start, index);
      const key = to_key(date);
      const is_in_month = date.getUTCMonth() === first.getUTCMonth();

      button.hidden = !is_in_month;
      button.dataset.date = key;
      button.textContent = date.getUTCDate();
      button.tabIndex = key === to_key(active) ? 0 : -1;
      button.toggleAttribute("autofocus", Boolean(popover) && key === to_key(active));
      button.setAttribute("aria-label", day_name.format(date));
      button.setAttribute("aria-pressed", String(key === input.value));
      button.setAttribute("aria-disabled", String(is_blocked(date)));
      if (key === today) button.setAttribute("aria-current", "date");
      else button.removeAttribute("aria-current");
    });
    weeks.forEach((week, index) => {
      week.hidden = days.slice(index * 7, index * 7 + 7).every((button) => button.hidden);
    });
  }

  function show(date, is_focused) {
    active = clamp(date);
    render();
    if (is_focused) days.find((button) => button.tabIndex === 0)?.focus();
  }

  // A typed date can be one that is crossed out, which min and max do not catch.
  function check() {
    const is_wrong = input.value !== "" && !is_out_of_range(input.value) && is_blocked(from_key(input.value));
    input.setCustomValidity(is_wrong ? UNAVAILABLE : "");
  }

  function sync() {
    check();
    show(input.value ? from_key(input.value) : get_today(), false);
  }

  function choose(key) {
    input.value = key;
    check();
    input.dispatchEvent(new Event("input", { bubbles: true }));
    input.dispatchEvent(new Event("change", { bubbles: true }));
    popover?.hidePopover();
  }

  month.querySelectorAll(".js-calendar-weekday").forEach((cell, index) => {
    // 1 January 2023 was a Sunday.
    const date = new Date(Date.UTC(2023, 0, 1 + week_start + index));
    cell.textContent = weekday_name.short.format(date);
    cell.abbr = weekday_name.long.format(date);
  });

  const week_position = () => (active.getUTCDay() - week_start + 7) % 7;
  const moves = {
    ArrowLeft: () => add_days(active, -1),
    ArrowRight: () => add_days(active, 1),
    ArrowUp: () => add_days(active, -7),
    ArrowDown: () => add_days(active, 7),
    Home: () => add_days(active, -week_position()),
    End: () => add_days(active, 6 - week_position()),
    PageUp: () => add_months(active, -1),
    PageDown: () => add_months(active, 1),
  };

  month.addEventListener("keydown", (event) => {
    if (!event.target.closest(".js-calendar-day") || !moves[event.key]) return;
    event.preventDefault();
    show(moves[event.key](), true);
  });
  month.addEventListener("click", (event) => {
    const day = event.target.closest(".js-calendar-day");
    if (!day || day.getAttribute("aria-disabled") === "true") return;

    active = from_key(day.dataset.date);
    choose(day.dataset.date);
  });
  previous.addEventListener("click", () => show(add_months(active, -1), false));
  next.addEventListener("click", () => show(add_months(active, 1), false));

  input.addEventListener("input", sync);
  // The form puts the first value back after this event.
  input.form?.addEventListener("reset", () => setTimeout(sync));

  if (popover) {
    popover.addEventListener("beforetoggle", (event) => {
      if (event.newState === "open") sync();
    });
  } else {
    // The native input only holds the value. Its label and the links in an error summary lead to the month.
    input.tabIndex = -1;
    input.addEventListener("focus", () => days.find((button) => button.tabIndex === 0)?.focus());
  }

  sync();
}

export function init_calendars() {
  document.querySelectorAll(".js-calendar").forEach(init_calendar);
}
