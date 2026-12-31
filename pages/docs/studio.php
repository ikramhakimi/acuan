<?php
/**
 * Design studio: try a brand on the sample screens, then export DESIGN.md and tokens.css for an agent.
 * Everything starts from styles/tokens.css. No files are edited. Behavior is in studio/studio.js.
 */
$page_title   = 'Studio';
$page_current = 'docs/studio';

$values     = token_values();
$metadata   = token_metadata();
$typography = require APP_ROOT . '/pages/docs/partials/typography.php';
$fonts      = require APP_ROOT . '/layouts/partials/preview-fonts.php';
$neutrals   = require __DIR__ . '/studio/neutrals.php';
$token_font = font_family_name('--font-sans');
$text_size  = (int) $values['--text-base'];

// The ramp behind the page color is the one the neutral roles use.
$neutral = (string) strtok($values['--color-background'], '-');
$neutral = isset($neutrals[$neutral]) ? $neutral : 'zinc';

$tokens = [];
foreach (theme_declarations() as $token) {
  [$utility, $role] = $metadata[$token['name']] ?? ['', ''];
  $tokens[]         = $token + ['utility' => $utility, 'role' => $role];
}

$components = [];
foreach (grouped_component_docs() as $group => $items) {
  foreach (array_keys($items) as $name) {
    $components[$group][$name] = component_docs()[$name]['description'];
  }
}

// Read by studio.js.
$studio_data = [
  'tokens'     => $tokens,
  'css'        => (string) file_get_contents(APP_ROOT . '/styles/tokens.css'),
  'fonts'      => $fonts,
  'neutral'    => $neutral,
  'neutrals'   => $neutrals,
  'roles'      => $typography['roles'],
  'weights'    => $typography['weights'],
  'components' => $components,
];

$screens = [
  url('docs/showcase') . '?embed=1#dashboard' => 'App dashboard',
  url('docs/showcase') . '?embed=1#settings'  => 'Settings form',
  url('docs/showcase') . '?embed=1#product'   => 'Product page',
  url('docs/showcase') . '?embed=1#marketing' => 'Marketing page',
  url('docs/showcase') . '?embed=1#overlays'  => 'Overlays and states',
  url('dashboard')                            => 'Dashboard starter',
  url('docs/components')                      => 'All components',
];

$swatches = [
  'Blue'   => '#1d4ed8',
  'Violet' => '#7c3aed',
  'Rose'   => '#be123c',
  'Orange' => '#c2410c',
  'Yellow' => '#facc15',
  'Green'  => '#15803d',
  'Teal'   => '#0f766e',
  'Black'  => '#18181b',
];

$text_sizes = array_unique(array_merge([13, 14, 15, 16], [$text_size]));
sort($text_sizes);

$exports = [
  'design' => [
    'tab'      => 'DESIGN.md',
    'text'     => 'The whole system as rules an agent can follow. Save it in the root of the project branch.',
    'download' => 'Download DESIGN.md',
  ],
  'tokens' => [
    'tab'      => 'tokens.css',
    'text'     => 'Replaces styles/tokens.css on the project branch. Lines you did not change stay the same.',
    'download' => 'Download tokens.css',
  ],
  'prompt' => [
    'tab'      => 'Agent Prompt',
    'text'     => 'Paste this to your agent, together with the two files.',
    'download' => '',
  ],
];

$group_title = 'text-base font-semibold text-strong';
$group       = 'studio-group grid gap-item border-t border-border p-container';
?>
<?php ob_start(); ?>
<?php
$tabs = [];
foreach ($exports as $id => $export) {
  ob_start();
  ?>
  <div class="grid gap-item pt-item">
    <div class="flex flex-wrap items-center justify-between gap-related">
      <p class="min-w-0 leading-content"><?= e($export['text']); ?></p>
      <?php if ($export['download'] !== ''): ?>
        <?php component('button', [
          'label'      => $export['download'],
          'variant'    => 'secondary',
          'icon'       => 'download',
          'class'      => 'js-studio-download',
          'attributes' => ['data-export' => $id],
        ]); ?>
      <?php endif; ?>
    </div>
    <div class="min-w-0 js-studio-export" data-export="<?= e($id); ?>">
      <?php component('code-block', [
        'code'     => ' ',
        'label'    => $export['tab'],
        'language' => 'text',
        'feedback' => 'toast',
        'class'    => '[&_pre]:h-[50dvh] [&_pre]:overflow-y-auto',
      ]); ?>
    </div>
  </div>
  <?php
  $tabs[] = ['label' => $export['tab'], 'content' => ob_get_clean()];
}
component('tabs', ['id' => 'studio-export-tabs', 'label' => 'Export', 'tabs' => $tabs]);
?>
<?php $export_content = ob_get_clean(); ?>

<div class="studio lg:grid lg:h-full lg:grid-cols-[20rem_minmax(0,1fr)] js-studio">
  <form class="studio-panel border-border bg-surface lg:min-h-0 lg:overflow-y-auto lg:border-r js-studio-form" aria-label="Design controls" autocomplete="off">
    <div class="grid gap-item p-container">
      <?php component('link', ['label' => 'Back to showcase', 'href' => url('docs/showcase'), 'class' => 'w-fit']); ?>
      <div class="grid gap-tight">
        <h1 class="text-xl font-semibold text-strong">Studio</h1>
        <p>Shape the system, then hand it to an agent. The draft stays in this browser.</p>
      </div>
      <?php component('input', [
        'label'      => 'System name',
        'name'       => 'name',
        'value'      => 'Acuan',
        'attributes' => ['maxlength' => 60],
      ]); ?>
      <?php component('textarea', [
        'label' => 'Direction',
        'name'  => 'direction',
        'rows'  => 4,
        'value' => 'Calm and precise. Neutral surfaces carry the content, one accent color marks actions, '
          . 'and type and space do the work before borders and shadows.',
        'hint'  => 'Goes at the top of DESIGN.md. Say how it should feel and what to avoid.',
      ]); ?>
    </div>

    <section class="<?= e($group); ?>" aria-labelledby="studio-color">
      <h2 class="<?= e($group_title); ?>" id="studio-color">Color</h2>
      <div class="flex items-start gap-related">
        <?php component('input', [
          'label'      => 'Primary',
          'name'       => 'primary',
          'class'      => 'min-w-0 flex-1 js-studio-primary',
          'attributes' => ['maxlength' => 7, 'spellcheck' => 'false', 'placeholder' => '#1d4ed8'],
        ]); ?>
        <input class="mt-7 h-control-md w-control-lg shrink-0 cursor-pointer rounded-control border border-field bg-surface p-tight outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 pointer-coarse:h-control-lg js-studio-picker" type="color" aria-label="Pick the primary color">
      </div>
      <div class="grid grid-cols-8 gap-related pointer-coarse:grid-cols-4" role="group" aria-label="Primary color examples">
        <?php foreach ($swatches as $label => $color): ?>
          <button
            class="overlay-border grid h-control-sm cursor-pointer place-items-center rounded-control text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring pointer-coarse:h-control-lg [&>svg]:invisible aria-pressed:[&>svg]:visible js-studio-swatch"
            type="button"
            style="background-color: <?= e($color); ?>"
            data-color="<?= e($color); ?>"
            aria-label="<?= e($label); ?>"
            aria-pressed="false"
          ><?php component('icon', ['name' => 'check', 'size' => 'sm', 'class' => $label === 'Yellow' ? 'text-strong' : '']); ?></button>
        <?php endforeach; ?>
      </div>
      <?php component('select', [
        'label'   => 'Neutrals',
        'name'    => 'neutral',
        'value'   => $neutral,
        'options' => array_combine(array_keys($neutrals), array_map('ucfirst', array_keys($neutrals))),
        'hint'    => 'Surfaces, text and borders.',
      ]); ?>
    </section>

    <section class="<?= e($group); ?>" aria-labelledby="studio-type">
      <h2 class="<?= e($group_title); ?>" id="studio-type">Typography</h2>
      <?php component('select', [
        'label'   => 'Sans font',
        'name'    => 'font',
        'options' => ['' => $token_font . ' (current)'] + array_column($fonts, 'family', 'family'),
      ]); ?>
      <?php
      $segmented = [
        'legend'  => 'Interface text',
        'name'    => 'text_size',
        'options' => array_combine($text_sizes, array_map(fn ($size) => $size . 'px', $text_sizes)),
        'value'   => $text_size,
        'hint'    => 'The other sizes scale with it. Line heights stay on the 4px grid.',
      ];
      include __DIR__ . '/studio/segmented.php';
      ?>
    </section>

    <section class="<?= e($group); ?>" aria-labelledby="studio-shape">
      <h2 class="<?= e($group_title); ?>" id="studio-shape">Shape and space</h2>
      <?php component('slider', [
        'label' => 'Control radius',
        'name'  => 'radius',
        'min'   => 0,
        'max'   => 12,
        'value' => (int) $values['--radius-control'],
        'unit'  => 'px',
        'hint'  => 'Cards and dialogs follow in proportion.',
      ]); ?>
      <?php
      $segmented = [
        'legend'  => 'Spacing',
        'name'    => 'density',
        'options' => ['tight' => 'Tighter', 'current' => 'Current', 'roomy' => 'Roomier'],
        'value'   => 'current',
        'hint'    => 'Gaps and padding. Control heights stay, so touch areas keep their size.',
      ];
      include __DIR__ . '/studio/segmented.php';

      $segmented = [
        'legend'  => 'Shadows',
        'name'    => 'shadow',
        'options' => ['flat' => 'Flat', 'current' => 'Current', 'deep' => 'Deeper'],
        'value'   => 'current',
      ];
      include __DIR__ . '/studio/segmented.php';
      ?>
    </section>

    <section class="<?= e($group); ?>" aria-labelledby="studio-contrast">
      <div class="grid gap-tight">
        <h2 class="<?= e($group_title); ?>" id="studio-contrast">Contrast</h2>
        <p class="js-studio-contrast-status" role="status"></p>
      </div>
      <ul class="grid gap-related js-studio-contrast"></ul>
      <template class="js-studio-contrast-row">
        <li class="flex items-center justify-between gap-related">
          <span class="min-w-0 js-studio-contrast-label"></span>
          <span class="flex shrink-0 items-center gap-related tabular-nums">
            <span class="js-studio-contrast-ratio"></span>
            <?php component('badge', ['label' => 'Pass', 'variant' => 'success', 'class' => 'js-studio-pass']); ?>
            <?php component('badge', ['label' => 'Fail', 'variant' => 'danger', 'class' => 'js-studio-fail']); ?>
          </span>
        </li>
      </template>
    </section>
  </form>

  <?php // On small screens the preview stays at the bottom, so a change shows while the controls scroll. ?>
  <section class="studio-preview sticky bottom-0 flex h-[45dvh] min-w-0 flex-col border-t border-border bg-muted lg:static lg:h-full lg:border-t-0" aria-label="Preview">
    <div class="studio-toolbar flex items-center gap-related border-b border-border bg-surface px-container py-related">
      <?php component('select', [
        'label'      => 'Screen',
        'name'       => 'screen',
        'options'    => $screens,
        'class'      => 'min-w-0 max-w-60 flex-1 [&>.field-label]:sr-only',
        'attributes' => ['autocomplete' => 'off'],
      ]); ?>
      <div class="max-lg:hidden js-studio-width">
        <?php
        $segmented = [
          'legend'           => 'Preview width',
          'name'             => 'width',
          'options'          => ['full' => 'Full', '768' => 'Tablet', '390' => 'Phone'],
          'value'            => 'full',
          'is_legend_hidden' => true,
        ];
        include __DIR__ . '/studio/segmented.php';
        ?>
      </div>
      <div class="ml-auto flex shrink-0 gap-related">
        <?php component('button', ['label' => 'Reset', 'variant' => 'secondary', 'class' => 'js-studio-reset']); ?>
        <?php component('dialog', [
          'id'      => 'studio-export',
          'title'   => 'Export the design system',
          'size'    => 'xl',
          'content' => $export_content,
          'trigger' => ['label' => 'Export', 'class' => 'js-studio-open-export'],
        ]); ?>
      </div>
    </div>
    <div class="flex min-h-0 flex-1 justify-center">
      <iframe class="h-full w-full bg-background js-studio-frame" src="<?= e(strtok(array_key_first($screens), '#')); ?>" title="Preview of the design system"></iframe>
    </div>
  </section>

  <script class="js-studio-data" type="application/json"><?= json_encode($studio_data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
</div>
