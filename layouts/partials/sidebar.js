// Filters the links of the sidebar while someone types in its finder. Groups with a match open, the rest hide.
// An empty finder brings back every link, and the groups that were open before.
// Required hooks: .js-sidebar-nav around everything, .js-sidebar-finder around the input, .js-sidebar-status on
// the element with role="status", and <details> around each group and section with the links in <li>.
function normalize(text) {
  return text.trim().toLowerCase().replace(/\s+/g, " ");
}

function init_finder(nav) {
  const finder = nav.querySelector(".js-sidebar-finder input");
  const status = nav.querySelector(".js-sidebar-status");
  if (!finder || !status) return;

  const items = [...nav.querySelectorAll("li")].map((element) => ({ element, label: normalize(element.textContent) }));
  const groups = [...nav.querySelectorAll("details")];
  let saved_groups = null;

  // <details> with the same name close each other, so they lose it while several groups have a match.
  function open_groups() {
    saved_groups ??= groups.map(({ name, open }) => ({ name, open }));

    groups.forEach((group) => group.removeAttribute("name"));
    groups.forEach((group) => {
      group.hidden = !group.querySelector("li:not([hidden])");
      group.open = !group.hidden;
    });
  }

  function restore_groups() {
    saved_groups?.forEach(({ name, open }, index) => {
      groups[index].hidden = false;
      groups[index].open = open;
      groups[index].setAttribute("name", name);
    });
    saved_groups = null;
  }

  function filter() {
    const words = normalize(finder.value).split(" ").filter(Boolean);
    const matches = items.filter(({ element, label }) => {
      element.hidden = !words.every((word) => label.includes(word));
      return !element.hidden;
    });

    if (words.length === 0) {
      restore_groups();
      status.textContent = "";
      return;
    }

    open_groups();
    // The number of matches is for screen readers. Others see the links.
    status.classList.toggle("sr-only", matches.length > 0);
    status.textContent = matches.length > 0
      ? `${matches.length} ${matches.length === 1 ? "page" : "pages"} found`
      : "No pages found. Try another word.";
  }

  finder.addEventListener("input", filter);

  // Escape clears the text first. Without text it closes the menu on small screens, as usual.
  finder.addEventListener("keydown", (event) => {
    if (event.key !== "Escape" || event.isComposing || finder.value === "") return;

    event.preventDefault();
    finder.value = "";
    filter();
  });
}

export function init_sidebar_finders() {
  document.querySelectorAll(".js-sidebar-nav").forEach(init_finder);
}
