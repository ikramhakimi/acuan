// Behavior of the appointments prototype. Works on the sample data in memory: a reload brings it back.
// The page builds dialogs, menus, forms, tabs and toasts from the shared components. This script only fills them and
// reacts to them. Shared scripts run first, because scripts/app.js loads in the <head>.
const PAGE_SIZE = 10;
const LOADING_TIME = 900;
const SAVING_TIME = 700;
const FIRST_START = 9 * 60;
const CLOSING_TIME = 17 * 60 + 30;
const LUNCH = [12 * 60 + 30, 13 * 60 + 30];
const SLOT = 30;
const LATE_LIMIT = 10;

const NO_MATCH_QUERY = "Zelda Quinn";
const ACTIVE = ["unconfirmed", "confirmed", "late", "arrived", "in_visit"];
const FREES_TIME = ["cancelled", "no_show"];
const VISIT_TYPES = { in_person: "In person", video: "Video call" };
const REMINDERS = { text: "Text message", email: "Email" };

// Status => what the next-step button does to it.
const STEPS = {
  unconfirmed: { label: "Confirm", status: "confirmed", event: "Confirmed", done: "is confirmed", next: "Patient confirms" },
  confirmed: { label: "Check In", status: "arrived", event: "Checked in", done: "is checked in", next: "Check in at the front desk" },
  late: { label: "Check In", status: "arrived", event: "Checked in", done: "is checked in", next: "Check in at the front desk" },
  arrived: { label: "Start Visit", status: "in_visit", event: "Visit started", done: "is with the clinician", next: "Visit starts" },
  in_visit: { label: "End Visit", status: "completed", event: "Visit completed", done: "has finished the visit", next: "Visit ends" },
};

const page = document.querySelector(".js-appt");
const data = JSON.parse(document.querySelector(".js-appt-data").textContent);
const { today, now, patients, services, clinicians } = data;
let { appointments } = data;

const find = (selector, scope = page) => scope.querySelector(selector);
const find_all = (selector, scope = page) => [...scope.querySelectorAll(selector)];

const drawer = document.getElementById("appt-details");
const new_dialog = document.getElementById("appt-new");
const cancel_dialog = document.getElementById("appt-cancel");
const new_form = document.getElementById("appt-new-form");
const cancel_form = document.getElementById("appt-cancel-form");
const state_select = document.getElementById("appt-state");

const lists = Object.fromEntries(find_all(".js-appt-list").map((element) => [
  element.dataset.list,
  { element, query: "", status: "", clinician: "", page: 1 },
]));

let preview = "normal";
let current_id = 0;
let newest_id = 0;
let loading_timer = 0;

/* Dates and times. Dates are YYYY-MM-DD, so they compare as text. Times are HH:MM. */

const to_minutes = (time) => Number(time.slice(0, 2)) * 60 + Number(time.slice(3));
const to_time = (minutes) => `${String(Math.floor(minutes / 60)).padStart(2, "0")}:${String(minutes % 60).padStart(2, "0")}`;
const get_weekday = (date) => new Date(`${date}T00:00:00Z`).getUTCDay();

function format_date(date, options = { weekday: "short", day: "numeric", month: "short" }) {
  return new Intl.DateTimeFormat("en-GB", { ...options, timeZone: "UTC" }).format(new Date(`${date}T00:00:00Z`));
}

const format_when = ({ date, time }) => `${date === today ? "Today" : format_date(date)}, ${time}`;

/* Appointments */

const get_appointment = (id) => appointments.find((appointment) => appointment.id === Number(id));
const get_name = (appointment) => patients[appointment.patient].name;
const get_clinician_id = (appointment) => services[appointment.service].clinician;
const get_clinician = (appointment) => clinicians[get_clinician_id(appointment)];
const get_reference = (appointment) => `A-${appointment.id}`;
const get_minutes_late = (appointment) => to_minutes(now) - to_minutes(appointment.time);

const needs_attention = ({ date, status }) => date === today && ["late", "unconfirmed"].includes(status);

// Check-in and the steps after it are for today only.
function get_step(appointment) {
  if (appointment.date < today) return null;
  if (appointment.date > today && appointment.status !== "unconfirmed") return null;
  return STEPS[appointment.status] ?? null;
}

function get_scope(list_name) {
  const is_in_scope = {
    today: ({ date }) => date === today,
    upcoming: ({ date }) => date > today,
    past: ({ date }) => date < today,
  }[list_name];
  const direction = list_name === "past" ? -1 : 1;
  const key = ({ date, time }) => `${date} ${time}`;

  if (preview === "empty") return [];
  return appointments.filter(is_in_scope).sort((first, second) => direction * key(first).localeCompare(key(second)));
}

// Ignores case and accents.
const normalize = (text) => text.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase().trim();

function get_matches(list_name) {
  const { query, status, clinician } = lists[list_name];
  const words = normalize(query).split(/\s+/);

  return get_scope(list_name).filter((appointment) => {
    const text = normalize([
      get_name(appointment), patients[appointment.patient].phone, get_reference(appointment), services[appointment.service].name,
    ].join(" "));
    const has_status = status === "" || appointment.status === status || (status === "attention" && needs_attention(appointment));

    return has_status && words.every((word) => text.includes(word)) && (clinician === "" || get_clinician_id(appointment) === clinician);
  });
}

function change_appointment(id, change, event) {
  appointments = appointments.map((appointment) => {
    if (appointment.id !== Number(id)) return appointment;
    return { ...appointment, ...change, events: [...appointment.events, { date: today, time: now, by: "Front desk", ...event }] };
  });
}

/* Free times */

function is_free(clinician_id, date, start, minutes) {
  const end = start + minutes;
  if (end > CLOSING_TIME || (start < LUNCH[1] && end > LUNCH[0])) return false;
  if (date === today && start <= to_minutes(now)) return false;

  return !appointments.some((appointment) => {
    if (appointment.date !== date || get_clinician_id(appointment) !== clinician_id) return false;
    if (FREES_TIME.includes(appointment.status)) return false;

    const taken_start = to_minutes(appointment.time);
    return start < taken_start + services[appointment.service].minutes && end > taken_start;
  });
}

function get_starts() {
  const starts = [];
  for (let start = FIRST_START; start < CLOSING_TIME; start += SLOT) {
    if (start < LUNCH[0] || start >= LUNCH[1]) starts.push(start);
  }
  return starts;
}

/* Parts copied from the templates */

function clone(selector) {
  return document.querySelector(selector).content.cloneNode(true);
}

function build_badge(status) {
  return clone(`.js-appt-badge-template[data-status="${status}"]`);
}

function build_avatar(patient, place) {
  const avatar = clone(`.js-appt-avatar-template[data-place="${place}"]`);
  const names = patient.name.split(" ");
  const image = find(".js-avatar-image", avatar);

  find(".avatar-initials", avatar).textContent = names[0][0] + names[names.length - 1][0];
  if (patient.photo) image.src = patient.photo;
  else image.remove();
  return avatar;
}

function set_text(scope, selector, text) {
  find_all(selector, scope).forEach((element) => { element.textContent = text; });
}

// Removes the buttons that make no sense for this appointment. Hidden menu items would still take the arrow keys.
function keep_actions(scope, appointment) {
  const step = get_step(appointment);
  const is_active = ACTIVE.includes(appointment.status) && appointment.date >= today;
  const can_remind = is_active && ["unconfirmed", "confirmed", "late"].includes(appointment.status);

  const is_wanted = [
    [".js-appt-next", (button) => button.dataset.label === step?.label],
    [".js-appt-remind", () => can_remind],
    [".js-appt-cancel", () => is_active && appointment.status !== "in_visit"],
    [".js-appt-rebook", () => !is_active && preview !== "disabled"],
  ];

  return is_wanted.flatMap(([selector, test]) => find_all(selector, scope).map((button) => [button, test(button)]));
}

function build_row(appointment, list_name) {
  const template = document.querySelector(".js-appt-row-template");
  const holder = document.createElement("template");
  holder.innerHTML = template.innerHTML.replaceAll("__ID__", String(appointment.id));

  const row = holder.content.firstElementChild;
  const patient = patients[appointment.patient];
  const service = services[appointment.service];
  const { name, room } = get_clinician(appointment);
  const is_done = !ACTIVE.includes(appointment.status);

  set_text(row, ".js-appt-date", list_name === "today" ? "" : format_date(appointment.date));
  set_text(row, ".js-appt-time", appointment.time);
  set_text(row, "th .js-appt-details", patient.name);
  set_text(row, ".js-appt-reference", `${get_reference(appointment)} · ${patient.phone}`);
  set_text(row, ".js-appt-short", `${service.name} · ${name}`);
  set_text(row, ".js-appt-service", service.name);
  set_text(row, ".js-appt-length", `${service.minutes} min · ${VISIT_TYPES[appointment.visit_type]}`);
  set_text(row, ".js-appt-clinician", name);
  set_text(row, ".js-appt-room", room);
  find(".js-appt-avatar", row).append(build_avatar(patient, "row"));
  find_all(".js-appt-badge", row).forEach((place) => place.append(build_badge(appointment.status)));

  if (is_done) find(".js-appt-time", row).classList.replace("text-strong", "text-body");
  if (appointment.id === newest_id) row.classList.add("bg-checked");

  find_all(".js-appt-next, .js-appt-menu", row).forEach((button) => {
    if (button.matches(".js-menu-item")) return;
    button.setAttribute("aria-label", `${button.dataset.label ?? "Actions"}: ${patient.name}, ${appointment.time}`);
  });

  keep_actions(row, appointment).forEach(([button, is_kept]) => { if (!is_kept) button.remove(); });
  return row;
}

/* Lists */

function get_view(list_name, matches) {
  if (preview === "loading" || preview === "error") return preview;
  if (get_scope(list_name).length === 0) return "empty";
  return matches.length === 0 ? "no-results" : "table";
}

function render_pages(list, page_count) {
  const place = find(".js-appt-pages", list.element);
  const template = document.querySelector(`.js-appt-pages-template[data-pages="${list.page}-${page_count}"]`);
  place.replaceChildren(...(template ? [template.content.cloneNode(true)] : []));
}

function render_count(list, view, first, shown, total) {
  const texts = {
    table: `${first + 1}–${first + shown} of ${total} ${total === 1 ? "appointment" : "appointments"}`,
    loading: "Loading appointments",
  };
  const count = find(".js-appt-count", list.element);
  if (count.textContent !== (texts[view] ?? "")) count.textContent = texts[view] ?? "";
  count.classList.toggle("sr-only", view === "loading");
}

function render_filters(list, view) {
  const is_filtered = list.query !== "" || list.status !== "" || list.clinician !== "";
  const is_usable = view === "table" || view === "no-results";

  find_all("[data-filter]", list.element).forEach((control) => {
    if (control.value !== list[control.dataset.filter]) control.value = list[control.dataset.filter];
    control.disabled = !is_usable;
  });
  find(".appt-filters .js-appt-clear", list.element).disabled = !is_filtered || !is_usable;
}

function render_error(list, view) {
  const place = find(".js-appt-error-message", list.element);
  if (view !== "error") {
    place.replaceChildren();
    return;
  }
  if (place.childElementCount === 0) place.append(clone(".js-appt-error-template"));
}

function render_list(list_name) {
  const list = lists[list_name];
  const matches = get_matches(list_name);
  const view = get_view(list_name, matches);
  const page_count = Math.max(1, Math.ceil(matches.length / PAGE_SIZE));
  list.page = Math.min(list.page, page_count);

  const first = (list.page - 1) * PAGE_SIZE;
  const shown = view === "table" ? matches.slice(first, first + PAGE_SIZE) : [];

  find(".js-appt-rows", list.element).replaceChildren(...shown.map((appointment) => build_row(appointment, list_name)));
  find_all(".js-appt-view", list.element).forEach((element) => { element.hidden = element.dataset.view !== view; });
  list.element.setAttribute("aria-busy", String(view === "loading"));
  render_error(list, view);
  render_filters(list, view);
  render_count(list, view, first, shown.length, matches.length);
  render_pages(list, view === "table" ? page_count : 1);
}

/* Summary and notices */

function set_figure(name, value, note) {
  set_text(page, `.js-appt-figure[data-figure="${name}"]`, value);
  set_text(page, `.js-appt-figure-note[data-figure="${name}"]`, note);
}

function get_longest_wait(waiting) {
  const arrivals = waiting.map(({ events }) => to_minutes(events.findLast(({ label }) => label === "Checked in").time));
  return to_minutes(now) - Math.min(...arrivals);
}

function render_open_times() {
  const slots = get_starts().flatMap((start) => Object.keys(clinicians)
    .filter((clinician_id) => is_free(clinician_id, today, start, SLOT))
    .map((clinician_id) => ({ start, clinician_id })));

  if (slots.length === 0) {
    set_figure("open", "0", "The day is full");
    return;
  }
  set_figure("open", String(slots.length), `Next at ${to_time(slots[0].start)}, ${clinicians[slots[0].clinician_id].name}`);
}

function render_summary() {
  if (preview === "error") {
    ["total", "waiting", "unconfirmed", "open"].forEach((name) => set_figure(name, "–", "Not available"));
    return;
  }

  const day = get_scope("today");
  const with_status = (...statuses) => day.filter(({ status }) => statuses.includes(status));
  const waiting = with_status("arrived");
  const unconfirmed = with_status("unconfirmed");
  const finished = with_status("completed", "cancelled", "no_show").length;

  set_figure("total", String(day.length), day.length === 0 ? "Nothing booked yet" : `${finished} finished, ${day.length - finished} to go`);
  set_figure("waiting", String(waiting.length), waiting.length === 0 ? "Nobody is waiting" : `Longest wait ${get_longest_wait(waiting)} min`);
  const all_confirmed = day.length === 0 ? "Nothing to confirm" : "Everyone has confirmed";
  set_figure("unconfirmed", String(unconfirmed.length), unconfirmed.length === 0 ? all_confirmed : `First one at ${unconfirmed[0].time}`);

  if (preview === "empty") set_figure("open", String(count_empty_day()), "The whole day is free");
  else render_open_times();
}

// The empty state shows a day without appointments, so only the time that has passed is taken.
function count_empty_day() {
  return get_starts().filter((start) => start > to_minutes(now)).length * Object.keys(clinicians).length;
}

const join_names = (names) => new Intl.ListFormat("en-GB", { type: "conjunction" }).format(names);

function render_notices() {
  const shows_data = !["loading", "error"].includes(preview);
  const urgent = shows_data ? get_scope("today").filter(needs_attention) : [];
  const late = urgent.filter(({ status }) => status === "late");
  const unconfirmed = urgent.filter(({ status }) => status === "unconfirmed");
  const attention = find(".js-appt-attention");
  const is_paused = preview === "disabled";
  const sentences = [];

  if (late.length > 0) {
    const names = late.map((appointment) => {
      const minutes = get_minutes_late(appointment);
      return minutes >= LATE_LIMIT ? `${get_name(appointment)} (${minutes} min)` : get_name(appointment);
    });
    sentences.push(`Late: ${join_names(names)}.`);
  }
  if (unconfirmed.length > 0) {
    sentences.push(`Not confirmed: ${join_names(unconfirmed.map((appointment) => `${get_name(appointment)} (${appointment.time})`))}.`);
  }

  set_text(attention, ".js-appt-attention-title", urgent.length === 1 ? "1 appointment needs attention" : `${urgent.length} appointments need attention`);
  set_text(attention, ".js-appt-attention-text", sentences.join(" "));
  attention.hidden = urgent.length === 0;
  find(".js-appt-paused").hidden = !is_paused;
  find(".js-appt-notices").hidden = urgent.length === 0 && !is_paused;
}

/* Details */

function build_event({ label, text, kind }) {
  const item = clone(".js-appt-event-template").firstElementChild;
  item.dataset.kind = kind;
  set_text(item, ".js-appt-event-label", label);
  set_text(item, ".js-appt-event-text", text);
  return item;
}

function get_timeline(appointment) {
  const is_stopped = FREES_TIME.includes(appointment.status);
  const last = appointment.events.length - 1;
  const past = appointment.events.map((event, index) => ({
    label: event.label,
    text: `${format_when(event)} · ${event.by}`,
    kind: is_stopped && index === last ? "stopped" : "done",
  }));

  const step = appointment.date >= today ? STEPS[appointment.status] : null;
  if (!step) return past;

  const end = to_time(to_minutes(appointment.time) + services[appointment.service].minutes);
  const time = appointment.status === "in_visit" ? end : appointment.time;
  const text = `Planned for ${format_when({ ...appointment, time }).replace("Today", "today")}`;
  return [...past, { label: `Next: ${step.next}`, text, kind: "next" }];
}

function build_items(texts) {
  return texts.map((text) => {
    const item = document.createElement("li");
    item.textContent = text;
    return item;
  });
}

function render_details() {
  const appointment = get_appointment(current_id);
  if (!appointment) return;

  const patient = patients[appointment.patient];
  const service = services[appointment.service];
  const { name, room } = get_clinician(appointment);
  const end = to_time(to_minutes(appointment.time) + service.minutes);
  const fields = {
    when: `${appointment.date === today ? "Today" : format_date(appointment.date)}, ${appointment.time}–${end}`,
    service: service.name,
    clinician: name,
    room: appointment.visit_type === "video" ? "Not needed" : room,
    visit_type: VISIT_TYPES[appointment.visit_type],
    phone: patient.phone,
    reminders: appointment.reminders.map((reminder) => REMINDERS[reminder]).join(", ") || "None",
    files: appointment.files.join(", ") || "None",
    reason: appointment.reason,
  };

  document.getElementById("appt-details-title").textContent = patient.name;
  document.getElementById("appt-details-description").textContent = `Appointment ${get_reference(appointment)}`;
  find(".js-appt-avatar", drawer).replaceChildren(build_avatar(patient, "details"));
  find(".js-appt-badge", drawer).replaceChildren(build_badge(appointment.status));
  find_all(".js-appt-field", drawer).forEach((field) => {
    field.textContent = fields[field.dataset.field];
    field.closest(".data-list-item").hidden = fields[field.dataset.field] === "";
  });
  find(".js-appt-timeline", drawer).replaceChildren(...get_timeline(appointment).map(build_event));
  find(".js-appt-preparation", drawer).replaceChildren(...build_items(service.preparation));
  find(".js-appt-notes", drawer).replaceChildren(...build_items([...appointment.notes, ...patient.notes]));
  keep_actions(drawer, appointment).forEach(([button, is_kept]) => { button.hidden = !is_kept; });
}

/* Focus. Rows are built again on every change, so focus goes back to the same button of the same appointment. */

const FOCUS_HOOKS = [".js-appt-next:not(.js-menu-item)", ".js-appt-menu", ".js-appt-details"];

const is_visible = (element) => element.getClientRects().length > 0;

function focus_row(id, hook = ".js-appt-details") {
  const row = find_all(`.js-appt-row[data-appointment="${id}"]`).find(is_visible);
  const target = row && [hook, ".js-appt-menu", ".js-appt-details"]
    .map((selector) => row.querySelector(selector))
    .find((element) => element && is_visible(element));

  (target ?? find_all(".js-appt-list").find(is_visible))?.focus({ preventScroll: Boolean(!target) });
}

function render() {
  const active = document.activeElement;
  const row = active?.closest?.(".js-appt-row");
  const hook = row && FOCUS_HOOKS.find((selector) => active.matches(selector));

  page.dataset.preview = preview;
  render_summary();
  render_notices();
  Object.keys(lists).forEach(render_list);
  find_all(".js-appt-new:not(.js-appt-rebook)").forEach((button) => { button.disabled = preview === "disabled"; });
  (preview === "disabled" ? pause_item : resume_item).replaceWith(preview === "disabled" ? resume_item : pause_item);
  if (drawer.open) render_details();
  if (row) focus_row(row.dataset.appointment, hook);
}

function show_toast(message, variant = "success") {
  document.dispatchEvent(new CustomEvent("toast-show", { detail: { message, variant } }));
}

/* States of the page */

function clear_filters(list) {
  Object.assign(list, { query: "", status: "", clinician: "", page: 1 });
}

function set_preview(next) {
  clearTimeout(loading_timer);
  // The search text of the “no results” state leaves with it.
  if (next === "no-results") Object.values(lists).forEach((list) => Object.assign(list, { query: NO_MATCH_QUERY, page: 1 }));
  else if (preview === "no-results") Object.values(lists).forEach(clear_filters);

  preview = next;
  state_select.value = next;
  render();
}

function load_list(then = () => {}) {
  const after = preview === "disabled" ? "disabled" : "normal";
  set_preview("loading");
  loading_timer = setTimeout(() => {
    set_preview(after);
    then();
  }, LOADING_TIME);
}

function set_filters(list, change) {
  Object.assign(list, change, { page: 1 });
  if (preview === "no-results") {
    preview = "normal";
    state_select.value = "normal";
    Object.values(lists).filter((other) => other !== list).forEach(clear_filters);
  }
  render();
}

function open_tab(list_name) {
  const panel = lists[list_name].element.closest("[role=tabpanel]");
  document.getElementById(panel.getAttribute("aria-labelledby")).click();
}

const get_active_list_name = () => Object.keys(lists).find((name) => is_visible(lists[name].element));

function review_urgent() {
  open_tab("today");
  clear_filters(lists.today);
  set_filters(lists.today, { status: "attention" });
  lists.today.element.focus({ preventScroll: true });
  document.getElementById("appt-schedule-title").scrollIntoView({ block: "start" });
}

/* Row and drawer actions */

function get_target_id(element) {
  return element.closest(".js-appt-row")?.dataset.appointment ?? current_id;
}

function advance(id) {
  const appointment = get_appointment(id);
  const step = get_step(appointment);
  if (!step) return;

  change_appointment(id, { status: step.status }, { label: step.event });
  render();
  if (drawer.open && (!drawer.contains(document.activeElement) || !is_visible(document.activeElement))) focus_drawer();
  show_toast(`${get_name(appointment)} ${step.done}`);
}

// The pressed button is gone, so focus goes to the button that took its place.
function focus_drawer() {
  const next = find_all(".js-appt-next", drawer).find(is_visible);
  (next ?? find(".js-dialog-close", drawer)).focus();
}

function send_reminder(id) {
  const appointment = get_appointment(id);
  change_appointment(id, {}, { label: "Reminder sent" });
  render();
  show_toast(`Reminder sent to ${get_name(appointment)}`);
}

function export_list() {
  const list_name = get_active_list_name();
  const quote = (value) => `"${String(value).replaceAll('"', '""')}"`;
  const matches = ["loading", "error"].includes(preview) ? [] : get_matches(list_name);

  if (matches.length === 0) {
    show_toast("There are no appointments to export", "warning");
    return;
  }

  const rows = matches.map((appointment) => [
    get_reference(appointment), appointment.date, appointment.time, get_name(appointment), patients[appointment.patient].phone,
    services[appointment.service].name, get_clinician(appointment).name, appointment.status.replace("_", " "),
  ]);
  const csv = [["Reference", "Date", "Time", "Patient", "Phone", "Service", "Clinician", "Status"], ...rows]
    .map((row) => row.map(quote).join(",")).join("\r\n");
  const link = document.createElement("a");

  link.href = URL.createObjectURL(new Blob(["\ufeff", csv], { type: "text/csv" }));
  link.download = `appointments-${list_name}.csv`;
  link.click();
  setTimeout(() => URL.revokeObjectURL(link.href), 1000);
  show_toast(`Exported ${matches.length} ${matches.length === 1 ? "appointment" : "appointments"}`);
}

/* Forms */

function set_busy(form, is_busy) {
  const button = document.querySelector(`button[type=submit][form="${form.id}"]`);
  ["aria-busy", "aria-disabled"].forEach((name) => {
    if (is_busy) button.setAttribute(name, "true");
    else button.removeAttribute(name);
  });
}

// form.js clears an error when its field is corrected, but not when the form is reset.
function reset_form(form) {
  form.reset();
  find(".js-form-summary", form).hidden = true;
  find_all("[aria-invalid]", form).forEach((control) => control.removeAttribute("aria-invalid"));
  find_all(".js-field-error", form).forEach((error) => {
    error.textContent = "";
    error.hidden = true;
  });
}

const get_control = (name) => new_form.elements.namedItem(name);

function validate_date() {
  const date = get_control("date");
  const is_closed = date.value !== "" && date.value !== today && get_weekday(date.value) === 0;
  date.setCustomValidity(is_closed ? "The clinic is closed on Sunday. Choose another day." : "");
}

function update_times() {
  const date = get_control("date");
  const time = get_control("time");
  const service = services[get_control("service").value];
  const hint = document.getElementById("appt-new-time-hint");
  const chosen = time.value;
  const is_ready = service !== undefined && date.validity.valid;

  time.length = 1;
  time.disabled = !is_ready;
  if (!is_ready) {
    hint.textContent = "Choose a service and a date first.";
    return;
  }

  let free = 0;
  get_starts().filter((start) => start + service.minutes <= CLOSING_TIME).forEach((start) => {
    const is_open = is_free(service.clinician, date.value, start, service.minutes);
    const option = new Option(`${to_time(start)}${is_open ? "" : " (not free)"}`, to_time(start));
    option.disabled = !is_open;
    option.selected = is_open && option.value === chosen;
    free += is_open ? 1 : 0;
    time.add(option);
  });

  time.disabled = free === 0;
  hint.textContent = free === 0
    ? `${clinicians[service.clinician].name} has no free time on this day. Choose another date.`
    : `${free} free with ${clinicians[service.clinician].name}, ${clinicians[service.clinician].room}.`;
}

function update_visit_types() {
  const service = services[get_control("service").value];
  const [in_person, video] = new_form.querySelectorAll("[name=visit_type]");
  const allows_video = service?.video ?? true;

  video.disabled = !allows_video;
  if (!allows_video) in_person.checked = true;
  document.getElementById("appt-new-visit-type-hint").textContent = allows_video
    ? "Consultations and follow-up visits can also be a video call."
    : `${service.name} is in person only.`;
}

function update_new_form() {
  validate_date();
  update_times();
  update_visit_types();
}

function prefill_new_form(appointment) {
  reset_form(new_form);
  const patient = get_control("patient");
  patient.value = appointment.patient;
  patient.dispatchEvent(new Event("change", { bubbles: true }));
  get_control("service").value = appointment.service;
  update_new_form();
}

function save_new_appointment() {
  const form = new FormData(new_form);
  const note = form.get("notes").trim();
  const id = Math.max(...appointments.map((appointment) => appointment.id)) + 1;
  const appointment = {
    id,
    patient: form.get("patient"),
    service: form.get("service"),
    date: form.get("date"),
    time: form.get("time"),
    status: "confirmed",
    visit_type: form.get("visit_type"),
    reminders: form.getAll("reminders[]"),
    notes: note === "" ? [] : [note],
    files: form.getAll("documents[]").map((file) => file.name).filter(Boolean),
    reason: "",
    events: ["Booked", "Confirmed"].map((label) => ({ label, date: today, time: now, by: "Front desk" })),
  };
  const list_name = appointment.date === today ? "today" : "upcoming";

  appointments = [...appointments, appointment];
  newest_id = id;
  new_dialog.close();
  reset_form(new_form);
  update_new_form();

  // The list opens on the page that has the new appointment.
  clear_filters(lists[list_name]);
  if (preview !== "normal") set_preview("normal");
  lists[list_name].page = Math.floor(get_scope(list_name).findIndex((item) => item.id === id) / PAGE_SIZE) + 1;
  open_tab(list_name);
  render();
  show_toast(`${get_name(appointment)} is booked for ${format_when(appointment).replace("Today", "today")}`);
}

function open_cancel(id) {
  const appointment = get_appointment(id);
  reset_form(cancel_form);
  update_reason();
  document.getElementById("appt-cancel-description").textContent = `${get_name(appointment)}, ${services[appointment.service].name}, `
    + `${format_when(appointment).replace("Today", "today")}. The time opens up for someone else, and you cannot undo this.`;
}

// The text field counts only when the reason is not in the list.
function update_reason() {
  const text = cancel_form.elements.namedItem("reason_text");
  const is_other = cancel_form.elements.namedItem("reason").value === "other";
  text.disabled = !is_other;
  text.required = is_other;
}

function save_cancellation() {
  const form = new FormData(cancel_form);
  const appointment = get_appointment(current_id);
  const reason = form.get("reason") === "other" ? form.get("reason_text").trim() : form.get("reason");
  const is_told = form.has("notify");

  change_appointment(current_id, { status: "cancelled", reason }, { label: "Cancelled" });
  cancel_dialog.close();
  render();
  show_toast(`Appointment of ${get_name(appointment)} cancelled${is_told ? ". Text message sent." : ""}`);
}

const SAVE = new Map([[new_form, save_new_appointment], [cancel_form, save_cancellation]]);

/* Events */

const CLICKS = [
  [".js-appt-next", (button) => advance(get_target_id(button))],
  [".js-appt-remind", (button) => send_reminder(get_target_id(button))],
  [".js-appt-refresh", () => load_list(() => show_toast("List is up to date"))],
  [".js-appt-export", export_list],
  [".js-appt-review", review_urgent],
  [".js-appt-pause", () => {
    set_preview("disabled");
    show_toast("Booking is paused", "info");
  }],
  [".js-appt-resume", (button) => {
    const was_in_notice = Boolean(button.closest(".js-appt-paused"));
    set_preview("normal");
    if (was_in_notice) document.getElementById("appt-new-button").focus();
    show_toast("Booking is open again");
  }],
  [".js-appt-retry", (button) => {
    button.closest(".js-appt-list").focus({ preventScroll: true });
    load_list();
  }],
  [".js-appt-clear", (button) => {
    const list = lists[button.closest(".js-appt-list").dataset.list];
    set_filters(list, { query: "", status: "", clinician: "" });
    find('[data-filter="query"]', list.element).focus();
  }],
  [".js-appt-discard", () => {
    reset_form(new_form);
    update_new_form();
  }],
];

// Runs before dialog.js opens the dialog, so its content is ready. The drawer closes first, so two never stack.
function prepare_dialog(event) {
  const opener = event.target instanceof Element ? event.target.closest(".js-appt .js-dialog-open") : null;
  if (!opener) return;

  current_id = Number(get_target_id(opener));
  if (opener.matches(".js-appt-details")) render_details();
  if (opener.matches(".js-appt-cancel")) open_cancel(current_id);
  if (opener.matches(".js-appt-rebook")) prefill_new_form(get_appointment(current_id));
  if (drawer.open) drawer.close();
}

function change_page(event) {
  const link = event.target instanceof Element ? event.target.closest(".js-appt-pages a[href]") : null;
  if (!link) return;

  event.preventDefault();
  const list = lists[link.closest(".js-appt-list").dataset.list];
  const kind = ["pagination-previous", "pagination-next"].find((name) => link.classList.contains(name));
  list.page = Number(new URL(link.href).searchParams.get("page") ?? 1);
  render();

  // Previous and next keep the focus while they work, otherwise it goes to the number of the page.
  const pages = find(".js-appt-pages", list.element);
  const current = pages.querySelector(".pagination-current");
  current.tabIndex = -1;
  (pages.querySelector(`.${kind}[href]`) ?? current).focus({ preventScroll: true });
  if (list.element.getBoundingClientRect().top < 0) list.element.scrollIntoView({ block: "start" });
}

function handle_filter(event) {
  const control = event.target.closest?.(".js-appt [data-filter]");
  if (!control) return;

  const list = lists[control.closest(".js-appt-list").dataset.list];
  if (list[control.dataset.filter] !== control.value) set_filters(list, { [control.dataset.filter]: control.value });
}

document.addEventListener("click", prepare_dialog, true);
document.addEventListener("click", (event) => {
  if (!(event.target instanceof Element)) return;
  const match = CLICKS.map(([selector, action]) => [event.target.closest(selector), action]).find(([button]) => button);
  match?.[1](match[0]);
});
document.addEventListener("click", change_page);
document.addEventListener("input", handle_filter);
state_select.addEventListener("change", () => set_preview(state_select.value));

// In the capture phase, so the limits are set before form.js checks the field again.
new_form.addEventListener("input", update_new_form, true);
new_form.addEventListener("change", update_new_form, true);
cancel_form.addEventListener("change", update_reason, true);

// form.js stops the event when a field has an error. Otherwise the button already shows that it is loading.
document.addEventListener("submit", (event) => {
  const save = SAVE.get(event.target);
  if (!save || event.defaultPrevented) return;

  event.preventDefault();
  set_busy(event.target, true);
  setTimeout(() => {
    set_busy(event.target, false);
    save();
  }, SAVING_TIME);
});

// The row that opened a dialog may have been built again since then.
document.addEventListener("close", () => {
  if (document.activeElement === document.body && !document.querySelector("dialog:modal")) focus_row(current_id);
}, true);

const pause_item = find(".js-appt-pause");
const resume_item = find(".js-menu-item.js-appt-resume");
resume_item.remove();

set_text(page, ".js-appt-updated", `${format_date(today, { weekday: "long", day: "numeric", month: "long" })}, updated ${now}`);
update_new_form();

const requested = new URLSearchParams(location.search).get("state");
const is_known = [...state_select.options].some((option) => option.value === requested);
set_preview(is_known ? requested : "normal");
