<?php
/**
 * Local font preview. Swaps --font-sans for the font saved by the picker, on every page in this browser.
 * Included by head.php on local requests only. It runs in <head>, so the page never paints in the old font first.
 * window.font_preview is the API for font-picker.php: read(), save(font or null) and apply().
 * A font is { family, stack, href }. The system font has no href.
 */
?>
<script>
  window.font_preview = (() => {
    const STORAGE_KEY = "acuan-font-preview";
    const FONT_HOST   = "https://fonts.googleapis.com/";

    function read() {
      try {
        const font = JSON.parse(localStorage.getItem(STORAGE_KEY));
        return font && font.family && font.stack ? font : null;
      } catch {
        return null;
      }
    }

    // Resolves to false when the font file does not arrive.
    async function load(font) {
      document.querySelector("link[data-font-preview]")?.remove();
      if (!font?.href?.startsWith(FONT_HOST)) return true;

      const link = Object.assign(document.createElement("link"), { rel: "stylesheet", href: font.href });
      link.dataset.fontPreview = "";
      const is_ready = new Promise((resolve) => {
        link.onload  = () => resolve(true);
        link.onerror = () => resolve(false);
      });
      document.head.append(link);
      if (!await is_ready) return false;

      try {
        return (await document.fonts.load(`400 1rem "${font.family}"`)).length > 0;
      } catch {
        return false;
      }
    }

    function apply() {
      const font = read();
      const root = document.documentElement;

      if (font) root.style.setProperty("--font-sans", font.stack);
      else root.style.removeProperty("--font-sans");
      return load(font);
    }

    // Returns false when the browser blocks storage.
    function save(font) {
      try {
        if (font) localStorage.setItem(STORAGE_KEY, JSON.stringify(font));
        else localStorage.removeItem(STORAGE_KEY);
        return true;
      } catch {
        return false;
      }
    }

    // Other open tabs follow at once. A page restored by the Back button may have missed a change.
    addEventListener("storage", (event) => {
      if (event.key === STORAGE_KEY || event.key === null) apply();
    });
    addEventListener("pageshow", (event) => {
      if (event.persisted) apply();
    });

    apply();
    return { read, save, apply };
  })();
</script>
