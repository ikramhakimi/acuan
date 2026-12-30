// Lets people choose or drop files, then preview, reorder and remove them. The chosen files stay in the native input,
// so a form sends them as usual. Nothing is uploaded here.
// Required hooks: .js-file-upload around .js-file-upload-input, -choose, -problem and -status.
//   One file: -preview, -name, -meta, -replace and -remove. With a current file also -removed.
//   More files: -panel, -label, -files, -list, -count, -clear and -template (a card with -item, -preview, -name, -meta,
//   -earlier, -later and -remove).
// Options on .js-file-upload: data-max-files, data-max-size (bytes), data-shrink-to (longest side of an image, in px).
// While files are read, the input has data-busy and is invalid. A change event with detail "ready" follows. Dropped files
// also send one with detail "reading" at the start, because the browser sends none for them.
const ROOT = ".js-file-upload";
const ITEM = ".js-file-upload-item";
const JPEG_QUALITY = 0.85;
const REPEAT_DELAY = 50; // Milliseconds

const chosen_files = new WeakMap(); // Root => File[]
const waiting = new WeakMap(); // Root => Promise of the files being read
const list_versions = new WeakMap(); // Root => number that goes up when the list is emptied
const preview_urls = new WeakMap(); // File => object URL
const file_cards = new WeakMap(); // File => card
let dragged_item = null;

const part = (root, name) => root.querySelector(`.js-file-upload-${name}`);
const get_files = (root) => chosen_files.get(root) ?? [];
const get_limit = (root) => Number(root.dataset.maxFiles);
const get_version = (root) => list_versions.get(root) ?? 0;
const is_multiple = (root) => get_limit(root) > 1;

function format_size(bytes) {
  const megabytes = bytes / 1048576;
  return megabytes >= 1 ? `${Number(megabytes.toFixed(1))} MB` : `${Math.max(1, Math.round(bytes / 1024))} KB`;
}

function is_accepted(file, accept) {
  if (accept === "") return true;

  return accept.toLowerCase().split(",").some((entry) => {
    const type = entry.trim();
    if (type.startsWith(".")) return file.name.toLowerCase().endsWith(type);
    if (type.endsWith("/*")) return file.type.startsWith(type.slice(0, -1));
    return file.type === type;
  });
}

// Photos from phones are often stored on their side. Older browsers do not know the option that turns them upright.
async function read_bitmap(file) {
  try {
    return await createImageBitmap(file, { imageOrientation: "from-image" });
  } catch {
    return createImageBitmap(file);
  }
}

function draw_image(bitmap, scale, type) {
  const canvas = document.createElement("canvas");
  canvas.width = Math.round(bitmap.width * scale);
  canvas.height = Math.round(bitmap.height * scale);

  // JPEG has no transparency, so a see-through image gets a white background instead of black.
  const context = canvas.getContext("2d");
  if (type === "image/jpeg") {
    context.fillStyle = "white";
    context.fillRect(0, 0, canvas.width, canvas.height);
  }
  context.drawImage(bitmap, 0, 0, canvas.width, canvas.height);
  return canvas;
}

// Returns the file itself when it is small enough, otherwise a smaller JPEG. A field that does not accept JPEG keeps the type.
async function shrink_image(file, max_side, max_size, accept) {
  const bitmap = await read_bitmap(file);

  try {
    const scale = Math.min(1, max_side / Math.max(bitmap.width, bitmap.height));
    if (scale === 1 && (max_size === 0 || file.size <= max_size)) return file;

    const name = file.name.replace(/\.[^.]+$/, "");
    const takes_jpeg = is_accepted({ name: `${name}.jpg`, type: "image/jpeg" }, accept);
    const type = takes_jpeg ? "image/jpeg" : file.type;
    const canvas = draw_image(bitmap, scale, type);
    const blob = await new Promise((resolve) => canvas.toBlob(resolve, type, JPEG_QUALITY));

    // A browser that cannot write the type gives a PNG instead.
    if (!blob || blob.type !== type) throw new Error("The image could not be saved.");
    return new File([blob], takes_jpeg ? `${name}.jpg` : file.name, { type });
  } finally {
    bitmap.close();
  }
}

// Returns the file to keep, or a text that says why it was refused.
async function prepare_file(root, file) {
  const max_size = Number(root.dataset.maxSize ?? 0);
  const max_side = Number(root.dataset.shrinkTo ?? 0);
  const { accept } = part(root, "input");
  let ready = file;

  if (!is_accepted(file, accept)) return `${file.name} is not an accepted file type.`;

  if (max_side > 0 && file.type.startsWith("image/")) {
    try {
      ready = await shrink_image(file, max_side, max_size, accept);
    } catch {
      return `${file.name} could not be opened. Choose another file.`;
    }
  }

  if (max_size > 0 && ready.size > max_size) {
    return `${file.name} is larger than ${format_size(max_size)}. Choose a smaller file.`;
  }
  return ready;
}

function get_preview_url(file) {
  if (!preview_urls.has(file)) preview_urls.set(file, URL.createObjectURL(file));
  return preview_urls.get(file);
}

function show_file(element, file) {
  const preview = part(element, "preview");
  const is_image = file.type.startsWith("image/");

  part(element, "name").textContent = file.name;
  part(element, "name").title = file.name;
  part(element, "meta").textContent = format_size(file.size);
  preview.hidden = !is_image;
  // The icon behind the preview shows instead when the browser cannot draw the image.
  preview.onerror = () => { preview.hidden = true; };
  if (is_image) preview.src = get_preview_url(file);
}

function render_row(root) {
  const [file] = get_files(root);
  const name = part(root, "name");
  const preview = part(root, "preview");
  const removed = part(root, "removed");
  const has_value = removed !== null && !("removed" in root.dataset);

  if (file) {
    show_file(root, file);
  } else {
    name.textContent = has_value ? name.dataset.value : name.dataset.empty;
    name.removeAttribute("title");
    part(root, "meta").textContent = has_value ? "Current file" : "";
    preview.hidden = !(has_value && preview.dataset.src);
    if (preview.hidden) preview.removeAttribute("src");
    else preview.src = preview.dataset.src;
  }

  const is_empty = !file && !has_value;
  part(root, "choose").hidden = !is_empty;
  part(root, "replace").hidden = is_empty;
  part(root, "remove").disabled = is_empty || part(root, "input").disabled;
  part(root, "input").required = "required" in root.dataset && !has_value;
  // A new file replaces the current one, so the form does not ask to remove it too.
  if (removed) removed.disabled = has_value || file !== undefined;
}

function get_card(root, file) {
  if (!file_cards.has(file)) {
    const card = part(root, "template").content.cloneNode(true).firstElementChild;
    show_file(card, file);
    card.querySelectorAll("button").forEach((button) => {
      button.setAttribute("aria-label", `${button.getAttribute("aria-label")}: ${file.name}`);
    });
    file_cards.set(file, card);
  }
  return file_cards.get(file);
}

function render_cards(root) {
  const files = get_files(root);
  const list = part(root, "list");
  const cards = files.map((file) => get_card(root, file));

  // Cards that keep their place are not touched, so a button in one of them keeps the focus.
  [...list.children].filter((card) => !cards.includes(card)).forEach((card) => card.remove());
  cards.forEach((card, index) => {
    if (list.children[index] !== card) list.insertBefore(card, list.children[index] ?? null);
    part(card, "earlier").disabled = index === 0;
    part(card, "later").disabled = index === cards.length - 1;
  });

  part(root, "count").textContent = `${files.length} of ${get_limit(root)} files`;
  part(root, "files").hidden = files.length === 0;
  part(root, "panel").hidden = files.length > 0;

  // The choose label sits in the panel, then beside Clear All.
  if (files.length > 0) part(root, "clear").before(part(root, "label"));
  else part(root, "panel").append(part(root, "label"));
}

function render(root) {
  if (is_multiple(root)) render_cards(root);
  else render_row(root);
}

// Keeps the list, the input and the page the same.
function set_files(root, files) {
  const transfer = new DataTransfer();

  for (const file of get_files(root)) {
    if (files.includes(file) || !preview_urls.has(file)) continue;
    URL.revokeObjectURL(preview_urls.get(file));
    preview_urls.delete(file);
  }

  files.forEach((file) => transfer.items.add(file));
  part(root, "input").files = transfer.files;
  chosen_files.set(root, files);
  render(root);
}

// Files that are still being read do not come back into an emptied list.
function empty_list(root) {
  list_versions.set(root, get_version(root) + 1);
  set_files(root, []);
  show_problem(root, "");
}

// Screen readers can skip a text that did not change, so the same text is written again after a moment.
function write_text(element, text) {
  const is_same = text !== "" && element.textContent === text;
  element.textContent = is_same ? "" : text;
  if (!is_same) return;
  setTimeout(() => {
    if (element.textContent === "") element.textContent = text;
  }, REPEAT_DELAY);
}

// The text also describes the input, for people who come back to it later.
function show_problem(root, text) {
  const problem = part(root, "problem");
  const input = part(root, "input");
  const ids = (input.getAttribute("aria-describedby") ?? "").split(" ").filter((id) => id && id !== problem.id);

  problem.hidden = text === "";
  write_text(problem, text);
  if (text !== "") ids.push(problem.id);
  if (ids.length > 0) input.setAttribute("aria-describedby", ids.join(" "));
  else input.removeAttribute("aria-describedby");
}

function announce(root, text) {
  write_text(part(root, "status"), text);
}

function send_change(root, detail = "ready") {
  part(root, "input").dispatchEvent(new CustomEvent("change", { bubbles: true, detail }));
}

async function read_files(root, added, version) {
  if (version !== get_version(root)) return;

  const limit = get_limit(root);
  const room = is_multiple(root) ? limit - get_files(root).length : 1;
  const problems = [];
  const ready = [];

  for (const file of added.slice(0, room)) {
    const result = await prepare_file(root, file);
    if (typeof result === "string") problems.push(result);
    else ready.push(result);
  }
  if (version !== get_version(root)) return;
  if (added.length > room) problems.push(`You can add ${limit === 1 ? "1 file" : `${limit} files`} at most.`);

  // A refused file never replaces one that was fine.
  if (is_multiple(root)) set_files(root, [...get_files(root), ...ready]);
  else set_files(root, ready.length > 0 ? ready : get_files(root));

  show_problem(root, problems.join(" "));
  if (ready.length > 0) announce(root, `Added ${ready.map((file) => file.name).join(", ")}.`);
}

// The browser could not do what is needed here. The list starts again, so it never differs from the input.
function handle_failed_read(root) {
  part(root, "input").value = "";
  chosen_files.set(root, []);
  render(root);
  show_problem(root, "The files could not be read. Choose them again.");
}

// Files added while others are still being read wait for their turn.
function add_files(root, added) {
  const input = part(root, "input");
  const version = get_version(root);
  input.dataset.busy = "";
  input.setCustomValidity("Wait until the files are ready.");

  const reading = (waiting.get(root) ?? Promise.resolve()).then(() => read_files(root, added, version));
  const task = reading.catch(() => handle_failed_read(root)).then(() => {
    if (waiting.get(root) !== task) return;
    waiting.delete(root);
    delete input.dataset.busy;
    input.setCustomValidity("");
    send_change(root);
  });
  waiting.set(root, task);
}

function move_file(root, from, to) {
  const files = [...get_files(root)];
  files.splice(to, 0, ...files.splice(from, 1));
  set_files(root, files);
  announce(root, `${files[to].name} is now file ${to + 1} of ${files.length}.`);
  send_change(root);
}

function remove_file(root, index) {
  const files = get_files(root);

  // In a row, Remove takes away the new file first. The current file shows again and can be removed next.
  if (files.length === 0 && part(root, "removed")) root.dataset.removed = "";
  set_files(root, files.filter((file, position) => position !== index));
  show_problem(root, "");
  announce(root, "File removed.");
  send_change(root);
}

function handle_card_button(root, button) {
  const item = button.closest(ITEM);
  const index = [...part(root, "list").children].indexOf(item);

  if (button.matches(".js-file-upload-remove")) {
    remove_file(root, index);
    const items = part(root, "list").children;
    const next = items[Math.min(index, items.length - 1)];
    (next ? part(next, "remove") : part(root, "input")).focus();
    return;
  }

  const direction = button.matches(".js-file-upload-earlier") ? "earlier" : "later";
  const target = index + (direction === "earlier" ? -1 : 1);
  move_file(root, index, target);

  // At either end the pressed button is disabled, so focus goes to the other one.
  const moved = part(root, "list").children[target];
  const same = part(moved, direction);
  (same.disabled ? part(moved, direction === "earlier" ? "later" : "earlier") : same).focus();
}

function handle_click(event) {
  const button = event.target.closest?.("button");
  const root = button?.closest(ROOT);
  if (!root) return;

  if (button.closest(ITEM)) {
    handle_card_button(root, button);
  } else if (button.matches(".js-file-upload-remove")) {
    remove_file(root, 0);
    if (button.disabled) part(root, "input").focus();
  } else if (button.matches(".js-file-upload-clear")) {
    empty_list(root);
    announce(root, "All files removed.");
    send_change(root);
    part(root, "input").focus();
  }
}

function clear_marks() {
  document.querySelectorAll(`${ROOT}[data-over], ${ITEM}[data-over]`).forEach((element) => {
    delete element.dataset.over;
  });
}

// True when files from outside the page are dragged. A plain file input, or another script, handles its own.
function is_file_drag(event) {
  const has_files = event.dataTransfer.types.includes("Files");
  return has_files && !event.defaultPrevented && !event.target.closest?.("input[type=file]");
}

// The element a drag may be dropped on: another card of the same list, or the whole component for new files.
function get_drop_target(event) {
  const root = event.target.closest?.(ROOT);
  if (dragged_item && !dragged_item.isConnected) dragged_item = null;
  if (!root || part(root, "input").disabled) return null;

  if (dragged_item) {
    const item = event.target.closest(ITEM);
    return item && item !== dragged_item && root.contains(dragged_item) ? item : null;
  }
  return is_file_drag(event) ? root : null;
}

// Beside a drop target, the browser would open the file in place of the page, and the form would be lost.
function refuse_drop(event) {
  if (!is_file_drag(event) || !document.querySelector(ROOT)) return;
  event.preventDefault();
  event.dataTransfer.dropEffect = "none";
}

function handle_drag_over(event) {
  const target = get_drop_target(event);
  if (target && "over" in target.dataset) return event.preventDefault();

  clear_marks();
  if (!target) return refuse_drop(event);
  target.dataset.over = "";
  event.preventDefault();
}

function handle_drop(event) {
  const target = get_drop_target(event);
  clear_marks();
  if (!target) return refuse_drop(event);

  event.preventDefault();
  if (!dragged_item) {
    const added = [...event.dataTransfer.files];
    if (added.length === 0) return;
    add_files(target, added);
    send_change(target, "reading");
    return;
  }

  const root = target.closest(ROOT);
  const items = [...part(root, "list").children];
  move_file(root, items.indexOf(dragged_item), items.indexOf(target));
  dragged_item = null;
}

export function init_file_uploads() {
  // Some browsers keep the chosen files, or the state of buttons and hidden fields, when the page is reloaded.
  document.querySelectorAll(ROOT).forEach((root) => {
    const { files } = part(root, "input");
    if (files.length > 0) set_files(root, [...files]);
    else render(root);
  });

  // Runs before other change listeners, so they can see that the input is busy.
  document.addEventListener("change", (event) => {
    if (!event.target.matches?.(".js-file-upload-input")) return;
    if (event.detail === "ready" || event.detail === "reading") return;
    add_files(event.target.closest(ROOT), [...event.target.files]);
  }, true);

  document.addEventListener("click", handle_click);
  document.addEventListener("dragstart", (event) => {
    dragged_item = event.target.closest?.(ITEM) ?? null;
    if (dragged_item) event.dataTransfer.effectAllowed = "move";
  });
  document.addEventListener("dragover", handle_drag_over);
  document.addEventListener("dragleave", (event) => {
    if (!event.relatedTarget) clear_marks();
  });
  document.addEventListener("drop", handle_drop);
  document.addEventListener("dragend", () => {
    dragged_item = null;
    clear_marks();
  });

  document.addEventListener("reset", (event) => {
    if (event.defaultPrevented) return;
    event.target.querySelectorAll(ROOT).forEach((root) => {
      delete root.dataset.removed;
      empty_list(root);
    });
  });
}
