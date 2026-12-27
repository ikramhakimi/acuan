// Runs the switcher of the hero explorations, and pauses the heroes that are out of view.
// Hooks: .js-switcher > links to #hero-<n>, .js-motion. Each hero is a .hero with an id.
(() => {
  const switcher = document.querySelector(".js-switcher");
  const motion = switcher.querySelector(".js-motion");
  const heroes = [...document.querySelectorAll(".hero")];
  const link_to = (hero) => switcher.querySelector(`a[href="#${hero.id}"]`);

  motion.addEventListener("click", () => {
    const is_paused = document.documentElement.classList.toggle("motion-paused");
    motion.setAttribute("aria-pressed", String(is_paused));
  });

  const visibility = new IntersectionObserver((entries) => {
    entries.forEach(({ target, isIntersecting }) => target.classList.toggle("is-away", !isIntersecting));
  });

  // The current hero is the one that crosses the middle of the screen.
  const position = new IntersectionObserver((entries) => {
    entries.forEach(({ target, isIntersecting }) => {
      const link = link_to(target);
      if (!link) return;
      if (isIntersecting) link.setAttribute("aria-current", "true");
      else link.removeAttribute("aria-current");
    });
  }, { rootMargin: "-50% 0px -50% 0px" });

  heroes.forEach((hero) => {
    visibility.observe(hero);
    position.observe(hero);
  });
})();
