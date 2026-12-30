// Copies the code and says so beside the button or in a toast, for screen readers too.
// Required hooks: .js-code-block on the wrapper, and .js-code-block-source and -copy inside it.
// Inline feedback also needs .js-code-block-status. Toast feedback needs data-toast-label on the wrapper,
// .js-code-block-icon (template with the check icon) and the toaster from the toast component.
import { show_toast } from "../toast/toast.js";

const STATUS_TIME = 2000;
const CHECK_TIME = 10000;
const COPY_ERROR = "Could not copy. The code is selected, so copy it with your keyboard.";

const status_timers = new WeakMap();
const check_resets = new WeakMap();

function show_status(block, message, is_temporary) {
  const status = block.querySelector(".js-code-block-status");

  clearTimeout(status_timers.get(block));
  status.textContent = message;
  if (is_temporary) status_timers.set(block, setTimeout(() => { status.textContent = ""; }, STATUS_TIME));
}

// The icon in the button and the one in the template trade places.
function swap_icon(block) {
  const { content } = block.querySelector(".js-code-block-icon");
  const icon = block.querySelector(".js-code-block-copy svg");

  icon.replaceWith(content.firstElementChild);
  content.append(icon);
}

// Shows the check for a while. It leaves early when the code changes, because the new code is not copied yet.
function show_check(block) {
  check_resets.get(block)?.();
  swap_icon(block);

  const observer = new MutationObserver(reset);
  const timer = setTimeout(reset, CHECK_TIME);

  function reset() {
    clearTimeout(timer);
    observer.disconnect();
    check_resets.delete(block);
    swap_icon(block);
  }

  observer.observe(block.querySelector(".js-code-block-source"), {
    characterData: true,
    childList: true,
    subtree: true,
  });
  check_resets.set(block, reset);
}

function show_result(block, is_copied) {
  const label = block.dataset.toastLabel;

  if (!label) {
    show_status(block, is_copied ? "Copied" : COPY_ERROR, is_copied);
    return;
  }

  if (is_copied) show_check(block);
  else check_resets.get(block)?.();
  show_toast(is_copied
    ? { message: `${label} copied`, variant: "success" }
    : { message: COPY_ERROR, variant: "danger" });
}

async function copy_code(block) {
  const source = block.querySelector(".js-code-block-source");
  let is_copied = true;

  try {
    await navigator.clipboard.writeText(source.textContent);
  } catch {
    // The clipboard needs HTTPS or localhost, and permission. Select the code so it can be copied by hand.
    getSelection().selectAllChildren(source);
    is_copied = false;
  }
  show_result(block, is_copied);
}

export function init_code_blocks() {
  document.addEventListener("click", (event) => {
    if (!(event.target instanceof Element)) return;

    const block = event.target.closest(".js-code-block-copy")?.closest(".js-code-block");
    if (block) copy_code(block);
  });
}
