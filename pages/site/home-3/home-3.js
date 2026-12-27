// Draws hair on a curved scalp, and grows it with the month. Isolated to the home-3 prototype.
// Hooks: .js-months (data-stages) > .js-stage > .js-scalp, .js-sun and .js-range, plus .js-jump buttons and text hooks.
// .js-field canvases show one fixed month (data-month).
(() => {
  const LAST_MONTH = 12;
  const ARC_START = 0.9 * Math.PI;
  const ARC_END = 0.1 * Math.PI;
  const reduced_motion = matchMedia("(prefers-reduced-motion: reduce)");
  const clamp = (value, min, max) => Math.min(max, Math.max(min, value));
  const mix = (from, to, amount) => from + (to - from) * amount;

  // Same numbers on every load, so the hair does not jump when it is drawn again.
  function create_random(seed) {
    return () => {
      seed = (seed * 16807) % 2147483647;
      return seed / 2147483647;
    };
  }

  function create_strands(count) {
    const random = create_random(71);

    return Array.from({ length: count }, () => {
      const is_old = random() < 0.3;

      return {
        x: random(),
        depth: random() ** 0.8,
        is_old,
        sheds: is_old && random() < 0.6,
        birth: is_old ? -4 - random() * 5 : 2.6 + random() * 6,
        size: 0.65 + random() * 0.5,
        lean: (random() - 0.5) * 0.45,
        curl: random() - 0.5,
        shade: random(),
      };
    }).sort((a, b) => a.depth - b.depth);
  }

  // 0 to 1. Old hairs that shed fall out around month two and start again.
  function strand_length(strand, month) {
    if (strand.sheds && month > 1.2) {
      const fallen = clamp(1 - (month - 1.2) / 1.4, 0, 1) * 0.42;
      return Math.max(fallen, clamp((month - 3.4) / 8.6, 0, 1));
    }
    if (strand.is_old) return mix(0.42, 0.95, clamp(month / LAST_MONTH, 0, 1));
    return clamp((month - strand.birth) / 7.5, 0, 1);
  }

  function fit_canvas(canvas) {
    const ratio = Math.min(devicePixelRatio || 1, 2);
    const width = canvas.clientWidth;
    const height = canvas.clientHeight;

    if (canvas.width !== Math.round(width * ratio) || canvas.height !== Math.round(height * ratio)) {
      canvas.width = Math.round(width * ratio);
      canvas.height = Math.round(height * ratio);
    }

    const context = canvas.getContext("2d");
    context.setTransform(ratio, 0, 0, ratio, 0, 0);
    context.clearRect(0, 0, width, height);
    return { context, width, height };
  }

  function draw_strand(context, x, y, length, strand, scale) {
    // Neighbors lean together, in slow waves, so the hair falls in locks.
    const wave = Math.sin(x * 0.011) * 0.16 + Math.sin(x * 0.037 + strand.depth * 5) * 0.09;
    const sway = length * (0.5 + wave + strand.lean * 0.5);
    const tip_x = x + sway + length * length * 0.0016;
    const tip_y = y - length * (0.86 - Math.abs(strand.lean) * 0.2) + length * length * 0.0007;
    const bend_x = x + sway * 0.12 + strand.curl * length * 0.2;
    const bend_y = y - length * 0.68;
    const half = scale * (strand.is_old ? 0.95 : 0.8) * mix(0.5, 1, clamp(length / 90, 0, 1));
    const light = mix(9, 30, strand.shade ** 2.4) * mix(1.25, 0.85, strand.depth);

    context.fillStyle = `hsl(${mix(16, 28, strand.shade)} 38% ${light}%)`;
    context.beginPath();
    context.moveTo(x - half, y);
    context.quadraticCurveTo(bend_x - half, bend_y, tip_x, tip_y);
    context.quadraticCurveTo(bend_x + half, bend_y, x + half, y);
    context.fill();
  }

  function draw_scalp(canvas, strands, month, options) {
    const { context, width, height } = fit_canvas(canvas);
    if (!width) return;

    const { top, drop, reach, depth } = options;
    const surface = (x) => height * top + (2 * (x / width) - 1) ** 2 * height * drop;
    const skin = context.createLinearGradient(0, height * top, 0, height);
    skin.addColorStop(0, "#e9bd9b");
    skin.addColorStop(0.3, "#cf9672");
    skin.addColorStop(1, "#8f5b43");

    context.fillStyle = skin;
    context.beginPath();
    context.moveTo(0, height);
    for (let x = 0; x <= width + 8; x += 8) context.lineTo(x, surface(x));
    context.lineTo(width, height);
    context.fill();

    strands.forEach((strand) => {
      const x = mix(-0.04, 1.02, strand.x) * width;
      const y = surface(x) + 2 + strand.depth * height * depth;
      const scale = mix(0.6, 1.25, strand.depth);
      const length = strand_length(strand, month) * strand.size * reach * height * scale;

      // The opening of the follicle, so an empty one still shows.
      context.fillStyle = "rgb(96 50 34 / 38%)";
      context.beginPath();
      context.ellipse(x, y, 1.7 * scale, 1 * scale, 0, 0, Math.PI * 2);
      context.fill();

      if (length > 1.5) draw_strand(context, x, y, length, strand, scale);
    });
  }

  function init_fields(root) {
    const options = { top: 0.45, drop: 0.3, reach: 0.5, depth: 0.5 };
    const draw = (canvas) => {
      const strands = create_strands(Math.round(canvas.clientWidth * 1.8));
      draw_scalp(canvas, strands, Number(canvas.dataset.month), options);
    };
    const observer = new ResizeObserver((entries) => entries.forEach((entry) => draw(entry.target)));

    root.querySelectorAll(".js-field").forEach((canvas) => observer.observe(canvas));
  }

  function init_months(root) {
    const stage = root.querySelector(".js-stage");
    const canvas = root.querySelector(".js-scalp");
    const sun = root.querySelector(".js-sun");
    const range = root.querySelector(".js-range");
    const jumps = [...root.querySelectorAll(".js-jump")];
    const stages = JSON.parse(root.dataset.stages);
    const text = (name) => root.querySelector(`.js-${name}`);
    let strands = [];
    let month = Number(range.value);
    let current_stage = null;
    let frame = 0;

    // The arc in pixels. Narrow screens get a flatter one, so the sun stays on screen.
    function arc_point(value) {
      const angle = mix(ARC_START, ARC_END, value / LAST_MONTH);
      const width = stage.clientWidth;
      const height = stage.clientHeight;
      const radius_x = Math.min(width * 0.46, 660);

      return { x: width / 2 + Math.cos(angle) * radius_x, y: height * 0.65 - Math.sin(angle) * height * 0.38 };
    }

    function find_stage(value) {
      if (value < 1.5) return stages[0];
      if (value < 4.5) return stages[1];
      return value < 9 ? stages[2] : stages[3];
    }

    function find_density(value) {
      const next = stages.findIndex((item) => item.month >= value);
      if (next <= 0) return stages[0].density;
      const from = stages[next - 1];
      const to = stages[next];
      return Math.round(mix(from.density, to.density, (value - from.month) / (to.month - from.month)));
    }

    function draw_arc() {
      const context = canvas.getContext("2d");
      context.globalCompositeOperation = "destination-over";

      for (let step = 0; step <= 120; step++) {
        const value = (step / 120) * LAST_MONTH;
        const { x, y } = arc_point(value);
        const is_month = step % 10 === 0;

        context.fillStyle = value <= month ? "#c4631f" : "rgb(94 62 34 / 32%)";
        context.beginPath();
        context.arc(x, y, is_month ? 4.5 : 1.5, 0, Math.PI * 2);
        context.fill();
      }
      context.globalCompositeOperation = "source-over";
    }

    function render() {
      const { x, y } = arc_point(month);
      const is_narrow = stage.clientWidth < 640;

      draw_scalp(canvas, strands, month, { top: 0.66, drop: is_narrow ? 0.05 : 0.15, reach: 0.4, depth: 0.32 });
      draw_arc();
      sun.style.transform = `translate(${x}px, ${y}px) translate(-50%, -50%)`;
      root.style.setProperty("--sun-x", `${x}px`);
      root.style.setProperty("--sun-y", `${stage.offsetTop + y}px`);
      root.style.setProperty("--light", month / LAST_MONTH);
      text("month").textContent = Math.round(month);
      text("density").textContent = find_density(month);
    }

    function set_month(value) {
      month = clamp(value, 0, LAST_MONTH);
      const next_stage = find_stage(month);

      if (next_stage !== current_stage) {
        current_stage = next_stage;
        text("phase").textContent = next_stage.phase;
        text("text").textContent = next_stage.text;
        text("note").textContent = next_stage.note;
        jumps.forEach((jump) => {
          jump.setAttribute("aria-pressed", String(Number(jump.dataset.month) === next_stage.month));
        });
      }
      range.value = month;
      range.setAttribute("aria-valuetext", `Month ${Math.round(month)}, ${next_stage.phase}`);
      render();
    }

    function move_to(target, duration) {
      cancelAnimationFrame(frame);
      if (reduced_motion.matches) return set_month(target);

      const from = month;
      const start = performance.now();
      const tick = (now) => {
        const progress = clamp((now - start) / duration, 0, 1);
        set_month(mix(from, target, 1 - (1 - progress) ** 3));
        if (progress < 1) frame = requestAnimationFrame(tick);
      };
      frame = requestAnimationFrame(tick);
    }

    function follow_pointer(event) {
      const box = stage.getBoundingClientRect();
      const radius_x = Math.min(box.width * 0.46, 660);
      const cosine = clamp((event.clientX - box.left - box.width / 2) / radius_x, -1, 1);
      set_month(((Math.acos(cosine) - ARC_START) / (ARC_END - ARC_START)) * LAST_MONTH);
    }

    stage.addEventListener("pointerdown", (event) => {
      if (event.button !== 0) return;
      cancelAnimationFrame(frame);
      stage.setPointerCapture(event.pointerId);
      follow_pointer(event);
    });
    stage.addEventListener("pointermove", (event) => {
      if (stage.hasPointerCapture(event.pointerId)) follow_pointer(event);
    });
    range.addEventListener("keydown", (event) => {
      const steps = { ArrowRight: 1, ArrowUp: 1, ArrowLeft: -1, ArrowDown: -1 };
      if (!steps[event.key]) return;
      event.preventDefault();
      cancelAnimationFrame(frame);
      set_month(Math.round(month) + steps[event.key]);
    });
    range.addEventListener("input", () => {
      cancelAnimationFrame(frame);
      set_month(Number(range.value));
    });
    jumps.forEach((jump) => jump.addEventListener("click", () => move_to(Number(jump.dataset.month), 1400)));

    new ResizeObserver(() => {
      strands = create_strands(Math.round(clamp(stage.clientWidth * 2.9, 1300, 4400)));
      render();
    }).observe(stage);

    strands = create_strands(Math.round(clamp(stage.clientWidth * 2.9, 1300, 4400)));
    const target = Number(new URLSearchParams(location.search).get("month") ?? month);
    if (reduced_motion.matches) return set_month(target);
    set_month(0);
    move_to(target, 3200);
  }

  document.querySelectorAll(".js-months").forEach(init_months);
  init_fields(document);
})();
