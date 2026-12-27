// Pumps foam out of the bottle in the hero. Isolated to the home-4 prototype.
// Hooks: .js-pump (data-notes) > .js-bottle, .js-foam (canvas), .js-pump-button and .js-pump-note.
// With reduced motion, the button changes the note only.
(() => {
  // Where the nozzle is on bottle-hero.webp, as a share of its width and height.
  const NOZZLE = { x: 0.418, y: 0.066 };
  const PER_PRESS = 34;
  const MAX_BUBBLES = 160;
  const hero = document.querySelector(".js-pump");
  const bottle = hero.querySelector(".js-bottle");
  const canvas = hero.querySelector(".js-foam");
  const note = hero.querySelector(".js-pump-note");
  const context = canvas.getContext("2d");
  const notes = JSON.parse(hero.dataset.notes);
  const reduced_motion = matchMedia("(prefers-reduced-motion: reduce)");
  const between = (min, max) => min + Math.random() * (max - min);
  const sprite = draw_sprite();
  let bubbles = [];
  let presses = 0;
  let last_time = 0;
  let is_running = false;

  // One soap bubble, drawn once and then copied for each bubble.
  function draw_sprite() {
    const size = 160;
    const middle = size / 2;
    const image = Object.assign(document.createElement("canvas"), { width: size, height: size });
    const brush = image.getContext("2d");
    const body = brush.createRadialGradient(middle, middle * 1.1, middle * 0.35, middle, middle, middle * 0.96);
    const shine = brush.createRadialGradient(middle * 0.66, middle * 0.58, 0, middle * 0.66, middle * 0.58, middle * 0.34);

    body.addColorStop(0, "rgb(255 255 255 / 10%)");
    body.addColorStop(0.62, "rgb(214 203 255 / 30%)");
    body.addColorStop(0.84, "rgb(255 178 214 / 62%)");
    body.addColorStop(1, "rgb(255 255 255 / 92%)");
    brush.fillStyle = body;
    brush.beginPath();
    brush.arc(middle, middle, middle * 0.96, 0, Math.PI * 2);
    brush.fill();

    shine.addColorStop(0, "rgb(255 255 255 / 95%)");
    shine.addColorStop(1, "rgb(255 255 255 / 0%)");
    brush.fillStyle = shine;
    brush.fillRect(0, 0, size, size);
    return image;
  }

  function fit_canvas() {
    const ratio = Math.min(devicePixelRatio || 1, 2);
    canvas.width = Math.round(canvas.clientWidth * ratio);
    canvas.height = Math.round(canvas.clientHeight * ratio);
    context.setTransform(ratio, 0, 0, ratio, 0, 0);
  }

  function add_bubbles(count) {
    const frame = canvas.getBoundingClientRect();
    const box = bottle.getBoundingClientRect();
    const x = box.left - frame.left + box.width * NOZZLE.x;
    const y = box.top - frame.top + box.height * NOZZLE.y;
    const scale = Math.min(1, frame.width / 1100);

    for (let index = 0; index < count; index++) {
      bubbles.push({
        x,
        y,
        speed_x: between(-330, -60) * (0.45 + scale * 0.55),
        speed_y: between(-40, 210),
        rise: between(26, 74),
        radius: (Math.random() < 0.16 ? between(34, 62) : between(7, 26)) * (0.55 + scale * 0.45),
        sway: between(0, Math.PI * 2),
        age: -index * 0.014,
        life: between(3.2, 7),
      });
    }
    bubbles = bubbles.slice(-MAX_BUBBLES);
  }

  // Bubbles shoot out, slow down in the air, then float up and pop.
  function move(bubble, seconds) {
    const drag = Math.exp(-1.7 * seconds);

    bubble.age += seconds;
    if (bubble.age < 0) return;
    bubble.speed_x *= drag;
    bubble.speed_y = bubble.speed_y * drag - bubble.rise * (1 - drag);
    bubble.x += (bubble.speed_x + Math.sin(bubble.age * 1.6 + bubble.sway) * 16) * seconds;
    bubble.y += bubble.speed_y * seconds;
  }

  function draw(bubble) {
    if (bubble.age < 0) return;
    const grown = Math.min(1, bubble.age / 0.5);
    const left = bubble.life - bubble.age;
    const popping = Math.max(0, 1 - left / 0.18);
    const radius = bubble.radius * (1 - (1 - grown) ** 3) * (1 + popping * 0.35);

    context.globalAlpha = 1 - popping;
    context.drawImage(sprite, bubble.x - radius, bubble.y - radius, radius * 2, radius * 2);
  }

  function tick(time) {
    const seconds = Math.min(0.05, (time - last_time) / 1000);
    last_time = time;

    context.clearRect(0, 0, canvas.clientWidth, canvas.clientHeight);
    bubbles.forEach((bubble) => move(bubble, seconds));
    bubbles = bubbles.filter((bubble) => bubble.age < bubble.life);
    bubbles.forEach(draw);
    context.globalAlpha = 1;

    is_running = bubbles.length > 0;
    if (is_running) requestAnimationFrame(tick);
  }

  function pump(count) {
    if (reduced_motion.matches) return;

    bottle.animate(
      [{ transform: "none" }, { transform: "translateY(1.4%) scaleY(.982)", offset: 0.3 }, { transform: "none" }],
      { duration: 420, easing: "ease-out" }
    );
    add_bubbles(count);
    if (is_running) return;
    is_running = true;
    last_time = performance.now();
    requestAnimationFrame(tick);
  }

  hero.querySelector(".js-pump-button").addEventListener("click", () => {
    note.textContent = notes[Math.min(presses, notes.length - 1)];
    presses += 1;
    pump(PER_PRESS);
  });
  addEventListener("resize", fit_canvas);
  fit_canvas();

  // One press by itself, so people see what the button does.
  const start = () => setTimeout(() => pump(22), 700);
  if (bottle.complete) start();
  else bottle.addEventListener("load", start, { once: true });
})();
