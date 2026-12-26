// Shows one testimonial at a time, with previous and next buttons and a dot for each one. It never moves by itself.
// Required hooks: .js-testimonials around .js-testimonials-slide, .js-testimonials-dot (one per slide, same order),
// .js-testimonials-previous, .js-testimonials-next, .js-testimonials-current (number of the open slide) and
// .js-testimonials-controls (starts invisible).
function init_testimonial_card(card) {
  const slides = [...card.querySelectorAll(".js-testimonials-slide")];
  const dots = [...card.querySelectorAll(".js-testimonials-dot")];
  const current = card.querySelector(".js-testimonials-current");
  let open_index = 0;

  if (slides.length < 2) return;

  function show_slide(index) {
    open_index = (index + slides.length) % slides.length;
    slides.forEach((slide, position) => slide.classList.toggle("invisible", position !== open_index));
    dots.forEach((dot, position) => dot.setAttribute("aria-current", String(position === open_index)));
    current.textContent = open_index + 1;
  }

  card.querySelector(".js-testimonials-previous").addEventListener("click", () => show_slide(open_index - 1));
  card.querySelector(".js-testimonials-next").addEventListener("click", () => show_slide(open_index + 1));
  dots.forEach((dot, index) => dot.addEventListener("click", () => show_slide(index)));
  card.querySelector(".js-testimonials-controls").classList.remove("invisible");
}

export function init_testimonials() {
  document.querySelectorAll(".js-testimonials").forEach(init_testimonial_card);
}
