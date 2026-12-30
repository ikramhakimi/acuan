// Checks the reply when it is sent, and shows every error in one alert above the box until it is fixed or dismissed.
// Photo: one button chooses it, then its name and a remove button take the place of that button.
// Without JavaScript the text can still be sent, and the page of the assessment has a plain file field.
// Required hooks: .js-reply-composer on the form, with one file input inside (data-max-size in bytes), and
// .js-reply-attach, .js-reply-file and .js-reply-remove in the bar. .js-reply-file starts with the hint. The alert is
// .js-reply-alert, with .js-reply-alert-message and .js-reply-alert-dismiss inside.
import { check_fields } from "../../../components/form/form.js";

function get_photo_error(input) {
  const file = input.files[0];
  if (!file) return "";
  if (!input.accept.split(",").includes(file.type)) return "Choose a JPG or PNG photo.";
  if (file.size > Number(input.dataset.maxSize)) return "Choose a photo smaller than 5 MB.";
  return "";
}

function init_composer(form) {
  const reply = form.querySelector("textarea");
  const alert = form.querySelector(".js-reply-alert");
  const alert_message = alert.querySelector(".js-reply-alert-message");
  const photo = form.querySelector('input[type="file"]');
  const attach = form.querySelector(".js-reply-attach");
  const label = form.querySelector(".js-reply-file");
  const remove = form.querySelector(".js-reply-remove");
  const hint = label.textContent;

  // The alert repeats the field errors, which are for screen readers only.
  const update_alert = () => {
    const errors = [...form.querySelectorAll(".js-field-error:not([hidden])")].map((error) => error.textContent);

    alert_message.textContent = errors.join("\n");
    alert.hidden = errors.length === 0;
  };

  const update_photo = () => {
    const file = photo.files[0];

    attach.hidden = Boolean(file);
    remove.hidden = !file;
    label.textContent = file ? file.name : hint;
    // The hint is for screen readers only on small screens. The name of a photo always shows.
    label.classList.toggle("max-sm:sr-only", !file);
    photo.setCustomValidity(get_photo_error(photo));
    const has_photo_error = check_fields({ elements: [photo] }).length > 0;
    // A dismissed alert only comes back for a new error.
    if (has_photo_error || !alert.hidden) update_alert();
  };

  // Turned off here, not in the HTML, so the browser still checks the reply when JavaScript fails to load.
  form.noValidate = true;
  form.addEventListener("submit", (event) => {
    const [first_invalid] = check_fields(form);

    update_alert();
    if (!first_invalid) return;
    event.preventDefault();
    first_invalid.focus();
  });

  reply.addEventListener("input", () => {
    if (reply.getAttribute("aria-invalid") !== "true" || !reply.validity.valid) return;
    check_fields({ elements: [reply] });
    // A dismissed alert stays away until the reply is sent again.
    if (!alert.hidden) update_alert();
  });

  alert.querySelector(".js-reply-alert-dismiss").addEventListener("click", () => {
    alert.hidden = true;
    reply.focus();
  });

  attach.addEventListener("click", () => photo.click());
  // A photo with an error gets focus when the reply is sent, but the file input is not visible.
  photo.addEventListener("focus", () => (attach.hidden ? remove : attach).focus());
  photo.addEventListener("change", () => {
    update_photo();
    (attach.hidden ? remove : attach).focus();
  });
  remove.addEventListener("click", () => {
    photo.value = "";
    update_photo();
    attach.focus();
  });

  // The Back button can bring back a chosen file.
  if (photo.files.length > 0) update_photo();
}

export function init_reply_composers() {
  document.querySelectorAll(".js-reply-composer").forEach(init_composer);
}
