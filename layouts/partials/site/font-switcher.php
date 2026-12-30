<?php
/**
 * Local font switcher. Previews a sans font on every page in this browser, so fonts can be compared on real pages.
 * Needs font-preview.php in <head>. Include it on local requests only, once per page, before </body>.
 * The font list and data shape follow font-picker.php on main: { family, stack, href }.
 */
$google_fonts = [
  'Be Vietnam Pro',
  'DM Sans',
  'Figtree',
  'Geist',
  'Google Sans Flex',
  'IBM Plex Sans',
  'Instrument Sans',
  'Inter',
  'Onest',
  'Outfit',
  'Poppins',
  'Rethink Sans',
  'Rubik',
];

$token_stack = array_map('trim', explode(',', token_values()['--font-sans']));
$token_font  = trim($token_stack[0], '"\'');
$fallbacks   = array_slice($token_stack, 1);

$fonts = [];
foreach (array_diff($google_fonts, [$token_font]) as $family) {
  $name           = '"' . $family . '"';
  $fonts[$family] = [
    'family' => $family,
    'stack'  => implode(', ', array_merge([$name], array_diff($fallbacks, [$name]))),
    'href'   => 'https://fonts.googleapis.com/css2?family=' . str_replace(' ', '+', $family)
      . ':wght@400;500;600;700&display=swap',
  ];
}
$fonts['System font'] = [
  'family' => 'System font',
  'stack'  => 'ui-sans-serif, system-ui, sans-serif',
  'href'   => '',
];

$font_options = ['' => $token_font . ' (current)'] + array_column($fonts, 'family', 'family');
?>
<style>
  /* --preview-bottom clears the product and cart bars. Only pages with a preview switcher set it. */
  .font-switcher {
    --font-switcher-lift: 0rem;
    bottom: calc(var(--preview-bottom, calc(1rem + env(safe-area-inset-bottom))) + var(--font-switcher-lift));
    left: var(--spacing-item);
    width: 14rem;
  }

  .font-switcher .field {
    grid-template-columns: auto minmax(0, 1fr);
    column-gap: var(--spacing-related);
  }

  /* Too narrow to sit beside the preview switcher: move above it, and above its message while that shows. */
  @media (width < 64rem) {
    .preview-switcher ~ .font-switcher {
      --font-switcher-lift: 2.5rem;
    }

    .preview-switcher:has(> .preview-status:not(:empty)) ~ .font-switcher {
      --font-switcher-lift: 5.5rem;
    }
  }

  /* Clear the 16rem sidebar column. */
  @media (width >= 64rem) {
    :is(.docs-body, .dashboard-body) > .font-switcher {
      left: calc(16rem + var(--spacing-item));
    }
  }
</style>
<div
  class="font-switcher fixed z-dropdown rounded-container border border-border-overlay bg-surface bg-clip-padding p-popover pl-row-x shadow-popover js-font-switcher"
  data-fonts="<?= e(json_encode($fonts)); ?>"
>
  <p class="font-switcher-status py-row-y-sm text-sm text-body empty:sr-only js-font-switcher-status" role="status"></p>
  <?php component('select', [
    'label'       => 'Font',
    'name'        => 'font_switcher',
    'options'     => $font_options,
    'orientation' => 'horizontal',
    'attributes'  => ['autocomplete' => 'off'],
  ]); ?>
</div>
<script>
  (() => {
    const switcher    = document.querySelector(".js-font-switcher");
    const select      = switcher.querySelector("select");
    const status      = switcher.querySelector(".js-font-switcher-status");
    const fonts       = JSON.parse(switcher.dataset.fonts);
    let latest_change = 0;

    function show_failure(font) {
      status.textContent = `${font.family} did not load. Check your connection, then reload the page.`;
    }

    // Matches the select to the saved font. On page load, a font that is now the token, or has left the list, ends the
    // preview. Later calls never clear it: a tab opened before a font was added would undo the choice in every tab.
    function show_saved({ can_clear = false } = {}) {
      const saved = window.font_preview.read();
      const font  = saved ? fonts[saved.family] ?? null : null;

      if (can_clear && saved && !font) {
        window.font_preview.save(null);
        window.font_preview.apply();
      }
      latest_change++;
      select.value       = font?.family ?? "";
      status.textContent = "";
      return font;
    }

    select.addEventListener("change", async () => {
      const font   = fonts[select.value] ?? null;
      const change = ++latest_change;

      status.textContent = "";
      if (!window.font_preview.save(font)) {
        select.value       = window.font_preview.read()?.family ?? "";
        status.textContent = "The browser blocked storage. Allow site data and try again.";
        return;
      }

      const is_loaded = await window.font_preview.apply();
      if (change === latest_change && !is_loaded) show_failure(font);
    });

    // font-preview.php already requested the saved font. Check it after load, as a second apply() would make it flash.
    async function check_saved(font) {
      const change = latest_change;
      const faces  = await document.fonts.load(`400 1rem "${font.family}"`).catch(() => []);
      if (change === latest_change && faces.length === 0) show_failure(font);
    }

    addEventListener("storage", () => show_saved());
    addEventListener("pageshow", (event) => {
      if (event.persisted) show_saved();
    });

    const saved_font = show_saved({ can_clear: true });
    if (saved_font?.href) addEventListener("load", () => check_saved(saved_font));
  })();
</script>
