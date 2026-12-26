// Shows one screen at a time: two questions, then the products and reply that fit the answers.
// Hidden screens stay in the layout (invisible), so the card never changes height.
// Required hooks: .js-product-quiz around .js-product-quiz-screen (data-screen, data-status),
// .js-product-quiz-answer (data-value, data-next, and data-reply on the first question), .js-product-quiz-title,
// .js-product-quiz-reply (data-reply), .js-product-quiz-kit (data-concern), .js-product-quiz-status,
// .js-product-quiz-back and .js-product-quiz-restart.
function init_product_quiz(quiz) {
  const screens = [...quiz.querySelectorAll(".js-product-quiz-screen")];
  const replies = [...quiz.querySelectorAll(".js-product-quiz-reply")];
  const kits = [...quiz.querySelectorAll(".js-product-quiz-kit")];
  const answers = [...quiz.querySelectorAll(".js-product-quiz-answer")];
  const back = quiz.querySelector(".js-product-quiz-back");
  const status = quiz.querySelector(".js-product-quiz-status");
  const first_screen = screens[0].dataset.screen;
  let visited = [first_screen];

  function show_only(elements, is_shown) {
    elements.forEach((element) => element.classList.toggle("invisible", !is_shown(element)));
  }

  function get_answer(screen_name) {
    return quiz.querySelector(`[data-screen="${screen_name}"] .js-product-quiz-answer[aria-pressed="true"]`);
  }

  function fill_result() {
    const concern = get_answer("concern");
    const is_skipped = concern.dataset.next === "result";
    const reply = is_skipped ? concern.dataset.reply : `${concern.dataset.reply}-${get_answer("duration").dataset.value}`;

    show_only(replies, (element) => element.dataset.reply === reply);
    show_only(kits, (element) => element.dataset.concern === concern.dataset.value);
  }

  function show_screen() {
    const name = visited.at(-1);
    const screen = screens.find((element) => element.dataset.screen === name);

    if (name === "result") fill_result();
    show_only(screens, (element) => element === screen);
    back.classList.toggle("invisible", visited.length === 1);
    status.textContent = screen.dataset.status;

    // Focus tells screen readers about the new screen. The page only scrolls when the top of the card is out of view.
    const title = [...screen.querySelectorAll(".js-product-quiz-title")].find((element) => !element.closest(".invisible"));
    title.focus({ preventScroll: true });
    if (title.getBoundingClientRect().top < parseFloat(getComputedStyle(quiz).scrollMarginTop)) quiz.scrollIntoView();
  }

  function choose(answer) {
    answer.closest(".js-product-quiz-screen").querySelectorAll(".js-product-quiz-answer").forEach((element) => {
      element.setAttribute("aria-pressed", String(element === answer));
    });
    visited.push(answer.dataset.next);
    show_screen();
  }

  answers.forEach((answer) => answer.addEventListener("click", () => choose(answer)));

  back.addEventListener("click", () => {
    visited.pop();
    show_screen();
  });

  quiz.querySelector(".js-product-quiz-restart").addEventListener("click", () => {
    answers.forEach((answer) => answer.setAttribute("aria-pressed", "false"));
    visited = [first_screen];
    show_screen();
  });
}

export function init_product_quizzes() {
  document.querySelectorAll(".js-product-quiz").forEach(init_product_quiz);
}
