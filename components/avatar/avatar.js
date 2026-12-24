// Hides an avatar image that fails to load, so the initials or icon behind it show.
// Required hook: .js-avatar-image on the <img>.
export function init_avatars() {
  // Error events do not bubble, so this listens in the capture phase. It also covers avatars added later.
  document.addEventListener(
    "error",
    (event) => {
      if (event.target instanceof Element && event.target.matches(".js-avatar-image")) event.target.hidden = true;
    },
    true,
  );

  // Images that failed before this script ran.
  document.querySelectorAll(".js-avatar-image").forEach((image) => {
    if (image.complete && image.naturalWidth === 0) image.hidden = true;
  });
}
