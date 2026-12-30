// Makes each chosen photo small enough to send and shows a preview of it. Three photos from a phone are more than PHP accepts.
// Required hooks: .js-photo around each photo, with .js-photo-input, -preview, -status and -error inside.
// data-busy on the input means that the photo is not ready. assessment.js waits for it, and checks again on the change event
// that follows.
const MAX_SIDE = 1600;
const MAX_BYTES = 1024 * 1024;
const TYPES = ["image/jpeg", "image/png"];
const ERROR = "Choose a JPG or PNG photo.";

// Photos from a phone can be stored on their side. Browsers that do not know this option turn them the right way by default.
async function read_bitmap(file) {
  try {
    return await createImageBitmap(file, { imageOrientation: "from-image" });
  } catch {
    return createImageBitmap(file);
  }
}

async function shrink(file) {
  if (!TYPES.includes(file.type)) throw new Error(ERROR);

  const bitmap = await read_bitmap(file);
  const scale = Math.min(1, MAX_SIDE / Math.max(bitmap.width, bitmap.height));
  if (scale === 1 && file.size <= MAX_BYTES) return file;

  const canvas = document.createElement("canvas");
  canvas.width = Math.round(bitmap.width * scale);
  canvas.height = Math.round(bitmap.height * scale);

  const context = canvas.getContext("2d");
  context.fillStyle = "white"; // A JPG has no transparency.
  context.fillRect(0, 0, canvas.width, canvas.height);
  context.drawImage(bitmap, 0, 0, canvas.width, canvas.height);
  bitmap.close();

  const blob = await new Promise((resolve) => canvas.toBlob(resolve, "image/jpeg", 0.85));
  if (!blob) throw new Error(ERROR);

  return new File([blob], "photo.jpg", { type: "image/jpeg" });
}

function show_photo(photo, file, error) {
  const input = photo.querySelector(".js-photo-input");
  const preview = photo.querySelector(".js-photo-preview");
  const message = photo.querySelector(".js-photo-error");

  if (preview.src) URL.revokeObjectURL(preview.src);
  preview.hidden = !file;
  if (file) preview.src = URL.createObjectURL(file);
  else preview.removeAttribute("src");

  photo.querySelector(".js-photo-status").textContent = file ? "Photo added. Choose again to change it." : "";
  message.textContent = error;
  message.hidden = error === "";
  if (error) input.setAttribute("aria-invalid", "true");
  else input.removeAttribute("aria-invalid");
}

async function read_photo(photo, input, choice) {
  const file = input.files[0];
  let ready = null;
  let error = "";

  if (file) {
    try {
      ready = await shrink(file);
    } catch {
      error = ERROR;
    }
  }

  // The client chose another photo in the meantime.
  if (input.dataset.busy !== String(choice)) return;

  if (ready && ready !== file) {
    const files = new DataTransfer();
    files.items.add(ready);
    input.files = files.files;
  } else if (!ready) {
    input.value = "";
  }

  show_photo(photo, ready, error);
  delete input.dataset.busy;
  input.dispatchEvent(new CustomEvent("change", { bubbles: true, detail: "ready" }));
}

export function init_photo_steps() {
  let choice = 0;

  // Capture, so the photo is marked as not ready before assessment.js looks at it.
  document.addEventListener("change", (event) => {
    if (event.detail === "ready" || !event.target.matches(".js-photo-input")) return;
    choice++;
    event.target.dataset.busy = String(choice);
    read_photo(event.target.closest(".js-photo"), event.target, choice);
  }, true);
}
