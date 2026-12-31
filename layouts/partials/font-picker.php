<?php
/**
 * Local font picker, for /development and /docs/showcase. Previews a font on every page and gives the code to keep it.
 * Needs font-preview.php in <head>. Include it on local requests only, once per page.
 */
$google_fonts = [
  'Be Vietnam Pro',
  'DM Sans',
  'Figtree',
  'Geist',
  'Google Sans Flex',
  // 'Hanken Grotesk',
  'IBM Plex Sans',
  'Instrument Sans',
  'Inter',
  'Rubik',
  'Onest',
  'Outfit',
  'Poppins',
  // 'Plus Jakarta Sans',
  // 'Public Sans',
  'Rethink Sans',
  // 'Source Sans 3',
  // 'Strichpunkt Sans',
  // 'Work Sans',
];

$token_font  = font_family_name('--font-sans');
$token_stack = token_values()['--font-sans'];
$fallbacks   = array_slice(array_map('trim', explode(',', $token_stack)), 1);

$fonts = [];
foreach (array_diff($google_fonts, [$token_font]) as $family) {
  $name           = '"' . $family . '"';
  $fonts[$family] = [
    'family' => $family,
    'stack'  => implode(', ', array_merge([$name], array_diff($fallbacks, [$name]))),
    'href'   => 'https://fonts.googleapis.com/css2?family=' . str_replace(' ', '+', $family)
      . ':wght@400;500;600;700;900&display=swap',
  ];
}
$fonts['System font'] = [
  'family' => 'System font',
  'stack'  => 'ui-sans-serif, system-ui, sans-serif',
  'href'   => '',
];

$token_option = ['' => $token_font . ' (current token)'];
$font_options = $token_option + array_column($fonts, 'family', 'family');
?>
<?php ob_start(); ?>
<div class="font-picker grid grid-cols-1 gap-group lg:grid-cols-2 js-font-picker" data-fonts="<?= e(json_encode($fonts)); ?>">
  <div class="grid min-w-0 content-start gap-related">
    <?php component('select', [
      'label'      => 'Sans font',
      'name'       => 'font_preview',
      'options'    => $font_options,
      'hint'       => 'Changes every page in this browser only. No files are edited.',
      'attributes' => ['autocomplete' => 'off'],
    ]); ?>
    <p class="text-sm text-body js-font-picker-status" role="status"></p>
  </div>
  <div class="grid min-w-0 content-start gap-item">
    <div class="grid min-w-0 gap-related">
      <p>To keep this font, replace the line in <span class="font-mono text-sm">styles/tokens.css</span>:</p>
      <div class="min-w-0 js-font-picker-token">
        <?php component('code-block', [
          'code'     => '--font-sans: ' . $token_stack . ';',
          'label'    => 'Font token',
          'language' => 'css',
          'feedback' => 'toast',
        ]); ?>
      </div>
    </div>
    <div class="grid min-w-0 gap-related js-font-picker-link" hidden>
      <p>Then add the font to <span class="font-mono text-sm">layouts/partials/head.php</span>:</p>
      <?php component('code-block', [
        'code'     => ' ',
        'label'    => 'Font link',
        'language' => 'html',
        'feedback' => 'toast',
      ]); ?>
    </div>
  </div>
</div>
<?php
component('card', [
  'title'         => 'Font preview',
  'heading_level' => 2,
  'class'         => 'grid-cols-1', // Lets the code scroll inside the card on phones.
  'content'       => ob_get_clean(),
]);
?>
<script>
  (() => {
    const picker      = document.querySelector(".js-font-picker");
    const select      = picker.querySelector("select");
    const status      = picker.querySelector(".js-font-picker-status");
    const token_code  = picker.querySelector(".js-font-picker-token .js-code-block-source");
    const link_part   = picker.querySelector(".js-font-picker-link");
    const link_code   = link_part.querySelector(".js-code-block-source");
    const fonts       = JSON.parse(picker.dataset.fonts);
    const token_line  = token_code.textContent;
    const page_fonts  = document.querySelector('link[href*="fonts.googleapis.com/css2"]:not([data-font-preview])');
    let latest_change = 0;

    // The page may already load the font as a fallback. Then the token line is enough.
    function needs_link(font) {
      const families = page_fonts ? new URL(page_fonts.href).searchParams.getAll("family") : [];
      return font.href !== "" && !families.some((family) => family.split(":")[0] === font.family);
    }

    async function show(font) {
      const change = ++latest_change;

      select.value           = font?.family ?? "";
      token_code.textContent = font ? `--font-sans: ${font.stack};` : token_line;
      link_part.hidden       = !font || !needs_link(font);
      link_code.textContent  = font ? `<link href="${font.href}" rel="stylesheet">` : "";
      status.textContent     = "";

      const is_loaded = await window.font_preview.apply();
      if (change !== latest_change || !font) return;
      status.textContent = is_loaded
        ? `Previewing ${font.family} on every page.`
        : `${font.family} did not load. Check your connection, then choose it again.`;
    }

    // On page load, a saved font that is now the token, or has left the list, ends the preview. Later calls never clear
    // it: a tab opened before a font was added would undo the choice in every tab.
    function show_saved({ can_clear = false } = {}) {
      const saved = window.font_preview.read();
      const font  = saved ? fonts[saved.family] ?? null : null;

      if (can_clear && saved && !font) window.font_preview.save(null);
      show(font);
    }

    select.addEventListener("change", () => {
      const font = fonts[select.value] ?? null;

      if (window.font_preview.save(font)) {
        show(font);
        return;
      }
      select.value       = "";
      status.textContent = "The browser blocked storage, so nothing was saved. Allow site data and try again.";
    });
    addEventListener("storage", () => show_saved());
    addEventListener("pageshow", (event) => {
      if (event.persisted) show_saved();
    });
    show_saved({ can_clear: true });
  })();
</script>
