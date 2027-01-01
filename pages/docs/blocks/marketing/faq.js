// Runs the FAQ block: search, links to a question, feedback, the marked line or pin, and a form that acts out sending.
// Nothing is sent or saved.
// Required hooks: .js-faq around everything. .js-faq-answer with an ID inside the panel of each question, and
// .js-faq-text on its text. Optional: data-keywords on the answer, with other words to find it by.
// In each answer: -copy, and -feedback with -feedback-question, -yes, -no, -thanks and -sorry.
// Search: a -search form with one field, -count, -status, -results, -empty, -clear and -ask-search. A -topic with an ID.
// Menu of topics: a -menu with a -menu-link to the ID of each topic, and a -menu-count inside.
// Places: -place with an ID on each part that shows alone, with data-shown on the first, and -place-title inside.
// Receipt or picture: -line with data-question="<answer ID>".
// Form: -form in a dialog, with fields named faq_question and faq_email, -form-send, -suggestions (-list, -template,
// -status), and -done with -done-message and -done-email.
import { set_button_loading } from "../../../../components/button/button.js";
import { show_toast } from "../../../../components/toast/toast.js";

const PAUSE = 500;
const SENDING_TIME = 1000;
const MIN_QUERY = 2;
const MAX_SUGGESTIONS = 3;
const TITLE_POINTS = 3;
// Words that are in most questions, so they say nothing about the subject.
const COMMON_WORDS = new Set((
  "about and any are can could did does for from get had has have how not our out should some than that the their them then "
  + "there they this was what when where which who why will with would you your"
).split(" "));

const count_text = (count) => `${count} ${count === 1 ? "question" : "questions"}`;
const escape_pattern = (text) => text.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");

// A word matches from its start, so "art" does not find "start".
const word_pattern = (words) => new RegExp(`(?<![\\p{L}\\p{N}])(?:${words.map(escape_pattern).join("|")})`, "giu");

// Runs once people stop typing.
function debounce(callback) {
  let timer = 0;
  return (...values) => {
    clearTimeout(timer);
    timer = setTimeout(callback, PAUSE, ...values);
  };
}

function read_questions(root) {
  return [...root.querySelectorAll(".js-faq-answer")].map((answer) => {
    const details = answer.closest("details");
    const title = details.querySelector(".accordion-title");
    const text = answer.querySelector(".js-faq-text");
    return {
      answer, details, title, text,
      title_text: title.textContent,
      answer_text: text.textContent,
      keywords: answer.dataset.keywords ?? "",
    };
  });
}

/* Marks: wraps matching words in <mark>, and takes them out again. */

function set_marked_text(element, text, pattern) {
  const parts = [];
  let end = 0;

  for (const match of pattern ? text.matchAll(pattern) : []) {
    const mark = document.createElement("mark");
    mark.className = "faq-mark rounded-item bg-warning-soft text-warning-strong";
    mark.textContent = match[0];
    parts.push(text.slice(end, match.index), mark);
    end = match.index + match[0].length;
  }

  element.replaceChildren(...parts, text.slice(end));
}

/* Search. Returns a function that clears it. */

function init_search(root, questions, places) {
  const form = root.querySelector(".js-faq-search");
  if (!form) return () => {};

  const find = (name) => root.querySelector(`.js-faq-${name}`);
  const [count, status, results, empty] = ["count", "status", "results", "empty"].map(find);
  const input = form.querySelector("input");
  const topics = [...root.querySelectorAll(".js-faq-topic")].map((topic) => ({
    topic,
    link: root.querySelector(`.js-faq-menu-link[href="#${CSS.escape(topic.id)}"]`),
  }));
  // Opened by the search, so the search closes them again. What people opened themselves stays open.
  const opened = new Set();
  const announce = debounce((text) => {
    status.textContent = text;
  });

  function update() {
    const query = input.value.trim();
    const words = query.length < MIN_QUERY ? [] : query.toLowerCase().split(/\s+/);
    const patterns = words.map((word) => word_pattern([word]));
    const all_words = words.length > 0 ? word_pattern(words) : null;
    let matches = 0;

    questions.forEach((question) => {
      const { details, title, text, title_text, answer_text, keywords } = question;
      // search() ignores the position that a global pattern keeps.
      const is_match = patterns.every((pattern) => `${title_text} ${answer_text} ${keywords}`.search(pattern) >= 0);
      const is_in_answer = is_match && patterns.some((pattern) => title_text.search(pattern) < 0);

      matches += Number(is_match);
      details.hidden = !is_match;
      set_marked_text(title, title_text, is_match ? all_words : null);
      set_marked_text(text, answer_text, is_match ? all_words : null);

      // A match that only the answer has would be out of sight.
      if (is_in_answer && !details.open) {
        details.open = true;
        opened.add(details);
      } else if (!is_in_answer && opened.delete(details)) {
        details.open = false;
      }
    });

    topics.forEach(({ topic, link }) => {
      const topic_matches = topic.querySelectorAll("details:not([hidden])").length;
      topic.hidden = topic_matches === 0;
      if (!link) return; // The help view has no menu.
      link.parentElement.hidden = topic_matches === 0;
      link.querySelector(".js-faq-menu-count").textContent = topic_matches;
    });

    places.set_searching(words.length > 0);
    const total = count_text(questions.length);
    const text = words.length > 0 ? `${matches} of ${total}` : total;
    count.textContent = text;
    results.hidden = matches === 0;
    empty.hidden = matches > 0;
    announce(matches === 0 ? "No questions match" : text);
    window.dispatchEvent(new Event("scroll")); // The menu marks the topic in view.
  }

  function clear() {
    if (input.value === "") return;
    input.value = "";
    update();
  }

  input.addEventListener("input", update);
  // Enter would reload the page.
  form.addEventListener("submit", (event) => event.preventDefault());
  find("clear").addEventListener("click", () => {
    clear();
    input.focus();
  });
  // Before the dialog opens, so the question is there when it does.
  find("ask-search").addEventListener("click", () => {
    const field = root.querySelector(".js-faq-form").elements.faq_question;
    field.value = input.value.trim();
    field.dispatchEvent(new Event("input", { bubbles: true }));
  });

  // The browser can keep the text after a reload.
  if (input.value !== "") update();
  return clear;
}

/* Places: one part of the block shows at a time. A search shows all of them but the first, which is the start. */

function init_places(root) {
  const places = [...root.querySelectorAll(".js-faq-place")];
  let current = places[0];
  let is_searching = false;

  function update() {
    places.forEach((place) => {
      place.toggleAttribute("data-shown", is_searching ? place !== places[0] : place === current);
    });
  }

  return {
    find: (hash) => (hash === "" ? places[0] : places.find((place) => `#${place.id}` === hash)),
    show(place) {
      current = place;
      update();
    },
    show_around(element) {
      const place = places.find((other) => other.contains(element));
      if (place) this.show(place);
    },
    set_searching(value) {
      is_searching = value;
      root.toggleAttribute("data-searching", value);
      update();
    },
  };
}

/* Menu: marks the last topic that reached the top part of the screen, and keeps its link in view. */

function init_menu(root) {
  const menu = root.querySelector(".js-faq-menu");
  if (!menu) return;

  const links = [...menu.querySelectorAll(".js-faq-menu-link")];

  function update() {
    const shown = links.filter((link) => !link.parentElement.hidden);
    if (shown.length === 0) return;

    const line = window.innerHeight / 3;
    const reached = shown.filter((link) => document.getElementById(link.hash.slice(1)).getBoundingClientRect().top <= line);
    const current = reached.at(-1) ?? shown[0];
    if (current.getAttribute("aria-current") === "true") return;

    links.forEach((link) => link.removeAttribute("aria-current"));
    current.setAttribute("aria-current", "true");
    menu.scrollTo({ left: current.offsetLeft - (menu.clientWidth - current.offsetWidth) / 2 });
  }

  update();
  window.addEventListener("scroll", update, { passive: true });
}

/* Links: a link to a question opens it, and a link to a place shows it. */

function init_links(root, questions, clear_search, places) {
  const find_question = (hash) => questions.find(({ answer }) => `#${answer.id}` === hash);

  // The question can be out of the search results, in another place, or in another tab.
  function reveal(details) {
    if (details.hidden) clear_search();
    places.show_around(details);
    const panel = details.closest('[role="tabpanel"][hidden]');
    if (panel) document.getElementById(panel.getAttribute("aria-labelledby")).click();
  }

  async function open_question({ details }, block) {
    reveal(details);
    details.open = true;
    // Another question may be closing above this one, which moves it.
    await new Promise(requestAnimationFrame);
    await Promise.allSettled(root.getAnimations({ subtree: true }).map((animation) => animation.finished));
    details.scrollIntoView({ block });
  }

  function open_location() {
    const question = find_question(location.hash);
    const place = places.find(location.hash);
    if (question) open_question(question, "start");
    if (!place) return;

    clear_search();
    places.show(place);
    return place;
  }

  // The link that was pressed is gone, so focus goes to the title of the new place.
  function follow_location() {
    const title = open_location()?.querySelector(".js-faq-place-title");
    title?.focus({ preventScroll: true });
    title?.scrollIntoView({ block: "nearest" });
  }

  root.addEventListener("click", (event) => {
    const link = event.target.closest('a[href^="#faq-"]');
    const question = link && find_question(link.hash);
    if (!question || event.ctrlKey || event.metaKey || event.shiftKey) return;

    event.preventDefault();
    history.pushState(null, "", link.hash);
    // Closing returns focus to the button that opened the dialog, so the question takes it after that.
    link.closest("dialog")?.close();
    reveal(question.details);
    question.details.querySelector("summary").focus({ preventScroll: true });
    open_question(question, "nearest");
  });

  window.addEventListener("hashchange", follow_location);
  open_location();
}

async function copy_link(answer) {
  const link = new URL(`#${answer.id}`, location.href).href;

  try {
    await navigator.clipboard.writeText(link);
    show_toast({ message: "Link copied", variant: "success" });
  } catch {
    // Blocked, or the page is not on HTTPS. The address bar has the link instead.
    history.replaceState(null, "", link);
    show_toast({ message: "Could not copy. The link is in the address bar", variant: "warning" });
  }
}

/* Feedback: the buttons make way for a reply, which takes the focus. */

function give_feedback(button, reply) {
  const feedback = button.closest(".js-faq-feedback");
  const message = feedback.querySelector(`.js-faq-feedback-${reply}`);
  feedback.querySelector(".js-faq-feedback-question").hidden = true;
  message.hidden = false;
  message.focus();
}

/* Form */

// Takes off common endings, so "returning" finds "return".
const get_stem = (word) => (word.length > 4 ? word.replace(/(ing|ed|s)$/, "") : word);

function get_suggestions(text, questions) {
  const words = (text.toLowerCase().match(/[\p{L}\p{N}]+/gu) ?? []).filter((word) => word.length > 2 && !COMMON_WORDS.has(word));
  const has = (source, pattern) => source.search(pattern) >= 0;
  const patterns = [...new Set(words.map(get_stem))].map((word) => word_pattern([word]));

  return questions
    .map((question) => ({
      question,
      points: patterns.reduce((sum, pattern) => (
        sum + (has(`${question.title_text} ${question.keywords}`, pattern) ? TITLE_POINTS : Number(has(question.answer_text, pattern)))
      ), 0),
    }))
    // One word in an answer can be chance.
    .filter(({ points }) => points > 1)
    .sort((one, other) => other.points - one.points)
    .slice(0, MAX_SUGGESTIONS)
    .map(({ question }) => question);
}

function init_form(root, questions) {
  const form = root.querySelector(".js-faq-form");
  if (!form) return;

  const find = (name) => root.querySelector(`.js-faq-${name}`);
  const [suggestions, list, template, status, send, done, done_message, done_email] = [
    "suggestions", "suggestions-list", "suggestion-template", "suggestions-status", "form-send", "done", "done-message", "done-email",
  ].map(find);
  const dialog = form.closest("dialog");
  let send_timer = 0;
  const announce = debounce((count) => {
    status.textContent = count > 0 ? `We may have answered this. ${count_text(count)} below.` : "";
  });

  function update_suggestions() {
    const matches = get_suggestions(form.elements.faq_question.value, questions);
    list.replaceChildren(...matches.map(({ answer, title_text }) => {
      const item = template.content.cloneNode(true);
      const link = item.querySelector("a");
      link.href = `#${answer.id}`;
      link.textContent = title_text;
      return item;
    }));
    suggestions.hidden = matches.length === 0;
    announce(matches.length);
  }

  function finish() {
    done_email.textContent = form.elements.faq_email.value;
    set_button_loading(send, false);
    form.hidden = true;
    done.hidden = false;
    done_message.focus();
  }

  form.elements.faq_question.addEventListener("input", update_suggestions);

  // On document, so form.js has checked the fields first.
  document.addEventListener("submit", (event) => {
    if (event.target !== form || event.defaultPrevented) return;
    event.preventDefault();
    set_button_loading(send, true);
    send_timer = setTimeout(finish, SENDING_TIME);
  });

  // A question that is not sent stays, in case the dialog closed by accident.
  dialog.addEventListener("close", () => {
    clearTimeout(send_timer);
    set_button_loading(send, false);
    if (done.hidden) return;

    form.reset();
    update_suggestions();
    form.hidden = false;
    done.hidden = true;
  });
}

function init_faq(root) {
  const questions = read_questions(root);

  const places = init_places(root);

  init_form(root, questions);
  const clear_search = init_search(root, questions, places);
  init_menu(root);
  init_links(root, questions, clear_search, places);

  root.addEventListener("click", (event) => {
    const button = event.target.closest("button");
    if (!button) return;
    if (button.matches(".js-faq-copy")) copy_link(button.closest(".js-faq-answer"));
    if (button.matches(".js-faq-feedback-yes")) give_feedback(button, "thanks");
    if (button.matches(".js-faq-feedback-no")) give_feedback(button, "sorry");
  });

  // A line of the receipt, or a pin on the picture. The toggle event does not bubble, so listen in the capture phase.
  root.addEventListener("toggle", ({ target }) => {
    const answer = target.querySelector?.(".js-faq-answer");
    const line = answer && root.querySelector(`.js-faq-line[data-question="${CSS.escape(answer.id)}"]`);
    line?.toggleAttribute("data-active", target.open);
  }, true);
}

export function init_faqs() {
  document.querySelectorAll(".js-faq").forEach(init_faq);
}
