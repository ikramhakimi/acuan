// Copies the code and says so beside the button, for screen readers too.
// Required hooks: .js-code-block on the wrapper, and .js-code-block-source, -copy and -status inside it.
const STATUS_TIME = 2000;

const status_timers = new WeakMap();

function show_status(block, message, is_temporary) {
  const status = block.querySelector(".js-code-block-status");

  clearTimeout(status_timers.get(block));
  status.textContent = message;
  if (is_temporary) status_timers.set(block, setTimeout(() => { status.textContent = ""; }, STATUS_TIME));
}

async function copy_code(block) {
  const source = block.querySelector(".js-code-block-source");

  try {
    await navigator.clipboard.writeText(source.textContent);
    show_status(block, "Copied", true);
  } catch {
    // The clipboard needs HTTPS or localhost, and permission. Select the code so it can be copied by hand.
    getSelection().selectAllChildren(source);
    show_status(block, "Could not copy. The code is selected, so copy it with your keyboard.", false);
  }
}

export function init_code_blocks() {
  document.addEventListener("click", (event) => {
    if (!(event.target instanceof Element)) return;

    const block = event.target.closest(".js-code-block-copy")?.closest(".js-code-block");
    if (block) copy_code(block);
  });
}
