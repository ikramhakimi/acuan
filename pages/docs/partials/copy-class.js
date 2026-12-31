// Copies the class of a token swatch in the docs and says so in a toast.
// Required hook: .js-docs-copy with data-copy. The page needs the toaster from the toast component.
import { show_toast } from "../../../components/toast/toast.js";

async function copy_class(name) {
  try {
    await navigator.clipboard.writeText(name);
    show_toast({ message: `${name} copied`, variant: "success" });
  } catch {
    // The clipboard needs HTTPS or localhost, and permission.
    show_toast({ message: `Could not copy. The class is ${name}.`, variant: "danger" });
  }
}

export function init_class_copy() {
  document.addEventListener("click", (event) => {
    const button = event.target instanceof Element ? event.target.closest(".js-docs-copy") : null;
    if (button) copy_class(button.dataset.copy);
  });
}
