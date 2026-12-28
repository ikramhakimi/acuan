// Draws the Mermaid diagrams on /flows. Mermaid is large, so it loads only on a page that has a diagram.
// Required hooks: .js-flow-figure > a scrolling element > .js-flow-diagram, a <pre> with the Mermaid text, data-mermaid and
// data-elk (addresses of both scripts).
// ELK routes the lines around nodes and labels. Without it, Mermaid uses its own layout.
// If Mermaid does not load, the text of the diagram stays.

const MIN_SCALE = 12 / 14;

function load_script(src) {
  return new Promise((resolve, reject) => {
    const script = document.createElement("script");
    script.src = src;
    script.addEventListener("load", resolve);
    script.addEventListener("error", reject);
    document.head.append(script);
  });
}

// Mermaid reads hex colors only, and the tokens are oklch. Painting one pixel converts them.
function token_color(name) {
  const context = document.createElement("canvas").getContext("2d", { willReadFrequently: true });
  context.fillStyle = getComputedStyle(document.documentElement).getPropertyValue(name);
  context.fillRect(0, 0, 1, 1);
  const [red, green, blue] = context.getImageData(0, 0, 1, 1).data;
  return `#${[red, green, blue].map((value) => value.toString(16).padStart(2, "0")).join("")}`;
}

// Gives a wide diagram a wider panel, then shrinks it to fit. It stays large enough to read, and scrolls when that is
// not enough. The scroll starts at the first step.
function fit_diagram(diagram) {
  const svg = diagram.querySelector("svg");
  const scroller = diagram.parentElement;
  if (!svg) return;

  const figure = diagram.closest(".js-flow-figure");
  figure.querySelectorAll("[data-node-selector]").forEach((key) => {
    key.hidden = !svg.querySelector(key.dataset.nodeSelector);
  });

  const padding = parseFloat(getComputedStyle(scroller).paddingLeft) * 2;
  const width = svg.getBoundingClientRect().width;
  const has_overflow = () => width > scroller.clientWidth - padding;
  if (!has_overflow()) return;

  figure.toggleAttribute("data-wide", true);
  if (has_overflow()) {
    svg.style.width = `${Math.max(width * MIN_SCALE, scroller.clientWidth - padding)}px`;
    svg.style.height = "auto";
  }

  const first_step = svg.querySelector(".node").getBoundingClientRect();
  const view = scroller.getBoundingClientRect();
  scroller.scrollLeft = first_step.left + first_step.width / 2 - view.left - view.width / 2;
}

async function draw_diagrams(diagrams) {
  const { mermaid: mermaid_src, elk: elk_src } = diagrams[0].dataset;
  const font = getComputedStyle(document.body).fontFamily;

  await load_script(mermaid_src);
  window.mermaid.initialize({ startOnLoad: false });

  let layout = "elk";
  try {
    const { default: elk_layouts } = await import(new URL(elk_src, location.href).href);
    window.mermaid.registerLayoutLoaders(elk_layouts);
  } catch {
    layout = "dagre";
  }

  const colors = {
    surface: token_color("--color-surface"),
    mist: token_color("--color-mist"),
    selected: token_color("--color-selected"),
    control: token_color("--color-control"),
    primary: token_color("--color-primary"),
    text: token_color("--text-color-strong"),
  };

  window.mermaid.initialize({
    startOnLoad: false,
    securityLevel: "strict",
    theme: "base",
    layout,
    // Keep the routed points. A step curve can add a horizontal segment at the arrowhead.
    elk: { nodePlacementAlignment: "BALANCED" },
    flowchart: { useMaxWidth: false, curve: "linear", padding: 10 },
    themeVariables: {
      fontFamily: font,
      fontSize: "14px",
      primaryColor: colors.surface,
      primaryBorderColor: colors.control,
      primaryTextColor: colors.text,
      lineColor: token_color("--text-color-muted"),
      clusterBkg: colors.mist,
      clusterBorder: colors.control,
      edgeLabelBackground: colors.mist,
    },
  });

  // Text is measured while drawing, so the font has to be ready.
  await document.fonts.load(`14px ${font}`);

  const sources = diagrams.map((diagram) => diagram.textContent);
  diagrams.forEach((diagram) => {
    diagram.textContent += `\n  classDef linked fill:${colors.selected},stroke:${colors.primary},color:${colors.text}`;
  });
  try {
    await window.mermaid.run({ nodes: diagrams });
  } finally {
    diagrams.forEach((diagram, index) => {
      if (diagram.querySelector("svg .node")) {
        fit_diagram(diagram);
      } else {
        diagram.textContent = sources[index];
      }
    });
  }
}

export function init_flow_diagrams() {
  const diagrams = [...document.querySelectorAll(".js-flow-diagram")];
  if (diagrams.length === 0) return;

  draw_diagrams(diagrams).catch((error) => console.warn("The flow diagrams could not be drawn.", error));
}
