// Shows a block at the width of a desktop, tablet or phone. A frame wider than its stage is scaled down to fit, so the
// block always gets the breakpoints of the chosen width. The widest choice is a minimum: it grows to fill a wider
// stage. A small screen starts with the phone, which fits best.
// Required hooks: .js-block-preview around everything, .js-block-preview-width around the radios with a width in pixels,
// .js-block-preview-stage around the frame, and .js-block-preview-frame on the iframe.
const SMALL_STAGE = 640;

function init_preview(preview) {
  const stage = preview.querySelector(".js-block-preview-stage");
  const frame = preview.querySelector(".js-block-preview-frame");
  const widths = preview.querySelector(".js-block-preview-width");
  if (!stage || !frame || !widths) return;

  const widest = Math.max(...[...widths.querySelectorAll("input")].map((radio) => Number(radio.value)));

  function fit() {
    const chosen = Number(widths.querySelector("input:checked")?.value);
    // The stage has no size while the Code tab is open.
    if (!chosen || stage.clientWidth === 0) return;

    const width = chosen === widest ? Math.max(chosen, stage.clientWidth) : chosen;
    const scale = Math.min(1, stage.clientWidth / width);
    frame.style.width = `${width}px`;
    frame.style.height = `${stage.clientHeight / scale}px`;
    frame.style.transform = scale < 1 ? `scale(${scale})` : "";
  }

  if (stage.clientWidth < SMALL_STAGE) {
    const radios = [...widths.querySelectorAll("input")];
    radios.reduce((one, other) => (Number(other.value) < Number(one.value) ? other : one)).checked = true;
  }

  fit();
  widths.addEventListener("change", fit);
  new ResizeObserver(fit).observe(stage);
}

export function init_block_previews() {
  document.querySelectorAll(".js-block-preview").forEach(init_preview);
}
