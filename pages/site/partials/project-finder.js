// Filters the tasks of the roadmap while someone types in its finder. Parts with a match open, the rest hide.
// An empty finder brings back every task, and the parts that were open before.
// Required hooks: .js-project-roadmap around everything, .js-project-finder around the input, .js-project-status on
// the element with role="status", and .js-project-task on each task, inside the <details> of its part.
// data-part on a task holds the name of its part, so that searching for a part finds all its tasks.
function normalize(text) {
  return text.trim().toLowerCase().replace(/\s+/g, " ");
}

function init_finder(roadmap) {
  const finder = roadmap.querySelector(".js-project-finder input");
  const status = roadmap.querySelector(".js-project-status");
  if (!finder || !status) return;

  const parts = [...roadmap.querySelectorAll("details")];
  const tasks = [...roadmap.querySelectorAll(".js-project-task")].map((element) => ({
    element,
    label: normalize(`${element.dataset.part} ${element.textContent}`),
  }));
  let saved_open = null;

  function open_matching_parts() {
    saved_open ??= parts.map((part) => part.open);

    parts.forEach((part) => {
      part.hidden = !part.querySelector(".js-project-task:not([hidden])");
      part.open = !part.hidden;
    });
  }

  function restore_parts() {
    saved_open?.forEach((open, index) => {
      parts[index].hidden = false;
      parts[index].open = open;
    });
    saved_open = null;
  }

  function filter() {
    const words = normalize(finder.value).split(" ").filter(Boolean);
    const matches = tasks.filter(({ element, label }) => {
      element.hidden = !words.every((word) => label.includes(word));
      return !element.hidden;
    });

    if (words.length === 0) {
      restore_parts();
      status.textContent = "";
      return;
    }

    open_matching_parts();
    status.textContent = matches.length > 0
      ? `${matches.length} ${matches.length === 1 ? "task" : "tasks"} found`
      : "No tasks found. Try another word.";
  }

  finder.addEventListener("input", filter);

  finder.addEventListener("keydown", (event) => {
    if (event.key !== "Escape" || event.isComposing || finder.value === "") return;

    event.preventDefault();
    finder.value = "";
    filter();
  });

  // The browser can bring back the text after a reload or the Back button.
  filter();
}

export function init_project_finders() {
  document.querySelectorAll(".js-project-roadmap").forEach(init_finder);
}
