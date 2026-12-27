// Leans the scalp in hero 4 towards the cursor, and grows its hair as the cursor crosses the stage.
// Away from the stage it returns to the month of the pressed button. Buttons work alone on touch and keyboard.
// Hooks: .js-follicle > .js-follicle-stage > .js-follicle-object > .js-follicle-layer (months 0, 6, 12 in order),
// .js-follicle-arc, .js-follicle-dot, .js-follicle-month, .js-follicle-count, .js-follicle-button (data-month, data-count).
(() => {
  const hero = document.querySelector(".js-follicle");
  const get = (name) => hero.querySelector(`.js-follicle-${name}`);
  const stage = get("stage");
  const layers = [...hero.querySelectorAll(".js-follicle-layer")];
  const buttons = [...hero.querySelectorAll(".js-follicle-button")];
  const [thin, middle, full] = buttons.map((button) => Number(button.dataset.count));
  const is_still = matchMedia("(prefers-reduced-motion: reduce)");
  const clamp = (value, min, max) => Math.min(max, Math.max(min, value));
  const now = { month: 12, x: 0, y: 0 };
  const goal = { month: 12, x: 0, y: 0 };
  let chosen = 12;
  let frame = 0;

  const count_at = (month) => (month < 6
    ? thin + ((middle - thin) * month) / 6
    : middle + ((full - middle) * (month - 6)) / 6);

  function draw() {
    const { month, x, y } = now;
    layers[1].style.opacity = clamp(month / 6, 0, 1);
    layers[2].style.opacity = clamp((month - 6) / 6, 0, 1);
    get("object").style.transform = `rotateX(${-y * 9}deg) rotateY(${x * 14}deg) translate(${x * 2}%, ${y * 2}%)`;
    get("arc").style.strokeDashoffset = 100 - (month / 12) * 100;
    get("dot").setAttribute("transform", `rotate(${(month / 12) * 270} 300 300)`);
    get("month").textContent = Math.round(month);
    get("count").textContent = Math.round(count_at(month));
  }

  function step() {
    const speed = is_still.matches ? 1 : 0.09;
    let distance = 0;
    Object.keys(now).forEach((key) => {
      const gap = goal[key] - now[key];
      now[key] += gap * speed;
      distance = Math.max(distance, Math.abs(gap));
    });
    if (distance < 0.002) Object.assign(now, goal);
    draw();
    frame = distance < 0.002 ? 0 : requestAnimationFrame(step);
  }

  function move_to(values) {
    Object.assign(goal, values);
    if (!frame) frame = requestAnimationFrame(step);
  }

  const is_paused = () => is_still.matches || document.documentElement.classList.contains("motion-paused");

  hero.addEventListener("pointermove", (event) => {
    if (event.pointerType !== "mouse" || is_paused()) return;
    const box = stage.getBoundingClientRect();
    const x = (event.clientX - box.left) / box.width;
    const y = (event.clientY - box.top) / box.height;
    const is_over_stage = x > 0.1 && x < 1.1 && y > 0 && y < 1;
    move_to({
      month: is_over_stage ? clamp((x - 0.2) / 0.6, 0, 1) * 12 : chosen,
      x: clamp(x * 2 - 1, -1.2, 1.2),
      y: clamp(y * 2 - 1, -1, 1),
    });
  });

  hero.addEventListener("pointerleave", () => move_to({ month: chosen, x: 0, y: 0 }));

  buttons.forEach((button) => {
    button.addEventListener("click", () => {
      chosen = Number(button.dataset.month);
      buttons.forEach((item) => item.setAttribute("aria-pressed", String(item === button)));
      move_to({ month: chosen });
    });
  });

  draw();
})();
