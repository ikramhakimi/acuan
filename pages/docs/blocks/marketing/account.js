// Login and Register share a local demo. No account, credential, provider request or email leaves the page.
// Hooks: .js-account contains [data-step] panels. Buttons and forms use data-next to name the next step.
function show(root, next, focus = null) {
  const panel = root.querySelector(`[data-step="${next}"]`);
  for (const step of root.querySelectorAll("[data-step]")) step.hidden = step !== panel;
  const policy = root.querySelector(".js-account-policy");
  if (policy) policy.hidden = next !== "entry" && next !== "email";
  (focus || panel.querySelector("h2")).focus();
}

function restart(root, remember = false) {
  const remembered = root.querySelector(".js-account-remembered");
  if (remembered) remembered.hidden = !remember;
  for (const form of root.querySelectorAll("form")) {
    form.reset();
    form.querySelector(".js-form-summary").hidden = true;
    for (const control of form.querySelectorAll('[aria-invalid="true"]')) {
      control.removeAttribute("aria-invalid");
      const error = control.closest(".js-field").querySelector(".js-field-error");
      error.hidden = true;
      const ids = control.getAttribute("aria-describedby").split(" ").filter((id) => id !== error.id);
      control.setAttribute("aria-describedby", ids.join(" "));
    }
  }
  root.querySelector(".js-account-address").textContent = "";
}

function handle_click(root, event) {
  const button = event.target.closest("button");
  if (!button) return;
  const column = root.querySelector(".js-account-column");
  const opener = root.querySelector(".js-account-open");

  if (button.matches(".js-account-close")) {
    restart(root);
    column.hidden = true;
    opener.hidden = false;
    opener.focus();
  } else if (button === opener) {
    opener.hidden = true;
    column.hidden = false;
    show(root, "entry");
  } else if (button.matches(".js-account-resend")) {
    const notice = root.querySelector(".js-account-notice");
    const count = Number(notice.dataset.count || 0) + 1;
    notice.dataset.count = count;
    notice.textContent = `Preview link refreshed (${count}). No email was sent.`;
  } else if (button.matches(".js-account-next")) {
    const { next, provider, edit } = button.dataset;
    if (provider) root.querySelector(".js-account-provider").textContent = provider;
    if (next === "recover" && edit === undefined) {
      const value = root.querySelector("[data-entry] input").value;
      root.querySelector('[data-step="recover"] input').value = value.includes("@") ? value : "";
    }
    if (next === "complete") restart(root);
    const target = root.querySelector(`[data-step="${next}"]`);
    const focus = edit !== undefined ? target.querySelector('input[type="email"]') : null;
    show(root, next, focus);
  }
}

// The card view: the chosen swatch sets the pattern behind the form. The browser can restore a choice after a reload.
function init_textures(root) {
  const options = root.querySelector(".js-account-textures");
  if (!options) return;

  const apply = () => {
    root.querySelector(".js-account-texture").dataset.pattern = options.querySelector("input:checked").value;
  };
  apply();
  options.addEventListener("change", apply);
}

export function init_accounts() {
  document.querySelectorAll(".js-account").forEach((root) => {
    init_textures(root);
    root.addEventListener("click", (event) => handle_click(root, event));
    const close = root.querySelector(".js-account-close");
    if (close) {
      root.addEventListener("keydown", (event) => {
        if (event.key !== "Escape" || event.target.closest("dialog") || close.closest("[hidden]")) return;
        close.click();
      });
    }
  });

  // Registered after Form. Let its validation summary keep focus if any field is invalid.
  document.addEventListener("submit", (event) => {
    const form = event.target;
    const root = form.closest(".js-account");
    if (!root || !form.dataset.next || event.defaultPrevented) return;
    event.preventDefault();

    const next = form.dataset.next;
    if (next === "inbox") {
      root.querySelector(".js-account-address").textContent = form.querySelector('input[type="email"]').value;
      const notice = root.querySelector(".js-account-notice");
      notice.textContent = "";
      notice.dataset.count = 0;
    } else {
      restart(root, Boolean(form.querySelector(".checkbox-control:checked")));
    }
    show(root, next);
  });
}
