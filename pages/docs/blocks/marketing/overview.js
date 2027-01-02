// Runs the Overview block. The choices are native radios and CSS shows what belongs to them, so this file only speaks:
// .js-overview-form around the place and visit views, with .js-overview-status, which tells screen readers what a choice
// changed (data-status on the radio), and .js-overview-done, which answers the form (data-done on the radio).
// Nothing is sent. In a real project, remove the submit part and give the form an action of your own.
function init_overview(form) {
  const status = form.querySelector(".js-overview-status");
  const done = form.querySelector(".js-overview-done");

  form.addEventListener("change", (event) => {
    status.textContent = event.target.dataset.status;
    done.textContent = "";
  });

  form.addEventListener("submit", (event) => {
    event.preventDefault();
    done.textContent = form.querySelector(":checked").dataset.done;
  });
}

export function init_overviews() {
  document.querySelectorAll(".js-overview-form").forEach(init_overview);
}
