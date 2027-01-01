// Shows the values of one point of a line, area or bar chart, on hover, touch and with the arrow keys.
// Required hooks: .js-chart (with data-type) around .js-chart-plot, .js-chart-tooltip and .js-chart-data.
// The plot has one .js-chart-point per row of the table. The open one gets data-active, which shows its marker.
// The tooltip holds .js-chart-title and one .js-chart-value per column. All text comes from the table.
const GAP = 12;

function init_chart(chart) {
  const plot = chart.querySelector(".js-chart-plot");
  if (!plot) return;

  const tooltip = plot.querySelector(".js-chart-tooltip");
  const title = tooltip.querySelector(".js-chart-title");
  const values = [...tooltip.querySelectorAll(".js-chart-value")];
  const points = [...plot.querySelectorAll(".js-chart-point")];
  const rows = [...chart.querySelectorAll(".js-chart-data tbody tr")];
  const is_bar = chart.dataset.type === "bar";
  let current = -1;

  if (rows.length === 0) return;

  function hide() {
    points[current]?.removeAttribute("data-active");
    current = -1;
    tooltip.hidden = true;
  }

  function get_center(index) {
    if (is_bar) return ((index + 0.5) / rows.length) * plot.clientWidth;
    return rows.length > 1 ? (index / (rows.length - 1)) * plot.clientWidth : plot.clientWidth / 2;
  }

  // Beside the point, on the side with more room, so it never covers the value it explains.
  function place(index) {
    const center = get_center(index);
    const width = tooltip.offsetWidth;
    const left = center > plot.clientWidth / 2 ? center - width - GAP : center + GAP;
    const limit = Math.max(0, plot.clientWidth - width);

    tooltip.style.translate = `${Math.round(Math.min(limit, Math.max(0, left)))}px 0`;
  }

  function show(index) {
    const next = Math.min(rows.length - 1, Math.max(0, index));
    if (next === current) return;

    points[current]?.removeAttribute("data-active");
    points[next].setAttribute("data-active", "");
    current = next;
    title.textContent = rows[next].cells[0].textContent;
    values.forEach((value, column) => {
      value.textContent = rows[next].cells[column + 1].textContent;
    });
    tooltip.hidden = false;
    place(next);
  }

  function show_nearest(event) {
    const { left, width } = plot.getBoundingClientRect();
    const share = (event.clientX - left) / width;

    show(is_bar ? Math.floor(share * rows.length) : Math.round(share * (rows.length - 1)));
  }

  const keys = {
    ArrowLeft: () => show(current === -1 ? rows.length - 1 : current - 1),
    ArrowRight: () => show(current + 1),
    Home: () => show(0),
    End: () => show(rows.length - 1),
  };

  plot.addEventListener("pointermove", show_nearest);
  plot.addEventListener("pointerdown", show_nearest);
  plot.addEventListener("pointerleave", hide);
  plot.addEventListener("pointercancel", hide);
  plot.addEventListener("blur", hide);
  plot.addEventListener("focus", () => {
    if (plot.matches(":focus-visible")) show(rows.length - 1);
  });
  plot.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && current !== -1) {
      event.stopPropagation();
      hide();
      return;
    }
    if (!keys[event.key]) return;

    event.preventDefault();
    keys[event.key]();
  });
}

export function init_charts() {
  document.querySelectorAll(".js-chart").forEach(init_chart);
}
