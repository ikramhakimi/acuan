<?php
/**
 * Glow editor: shape the lights of the glow component, then copy the component call, or HTML and CSS.
 * Structure: controls on the left, a sample panel with one handle per light on the right, as in the studio.
 * Data:      components/glow/presets.json. glow-state.js writes the code, and glow.js runs the page. The draft is in the address.
 */
$page_title   = 'Glow editor';
$page_current = 'docs/studio/glow';

$presets = json_decode((string) file_get_contents(APP_ROOT . '/components/glow/presets.json'), true);

$preset_groups = ['light' => 'Light', 'solid' => 'Solid', 'dark' => 'Dark'];

$motions = [
  'still'   => 'Still',
  'drift'   => 'Drift',
  'sway'    => 'Sway',
  'rise'    => 'Rise',
  'breathe' => 'Breathe',
  'orbit'   => 'Circle',
  'candle'  => 'Candle',
];

// Name => [label, min, max, unit]. The limits are also in glow-state.js.
$light_sliders = [
  'x'       => ['Across', -20, 120, '%'],
  'y'       => ['Down', -20, 140, '%'],
  'width'   => ['Width', 10, 120, '%'],
  'height'  => ['Height', 10, 150, '%'],
  'angle'   => ['Angle', -90, 90, '°'],
  'opacity' => ['Opacity', 10, 100, '%'],
  'fade'    => ['Spread', 40, 100, '%'],
];
$motion_sliders = [
  'seconds'  => ['Duration', 4, 40, 's'],
  'distance' => ['Amount', 2, 40, '%'],
];
$grain_sliders = [
  'hardness' => ['Hardness', 0, 100, '%'],
  'strength' => ['Strength', 5, 100, '%'],
  'size'     => ['Size', 1, 10, ''],
];

$group       = 'glow-editor-group grid gap-item border-t border-border p-container';
$group_title = 'glow-editor-group-title text-group-title text-strong';
?>
<?php $render_sliders = function (array $sliders): void { ?>
  <?php foreach ($sliders as $name => [$label, $min, $max, $unit]): ?>
    <?php component('slider', ['label' => $label, 'name' => $name, 'min' => $min, 'max' => $max, 'unit' => $unit]); ?>
  <?php endforeach; ?>
<?php }; ?>

<?php // A hex field beside the color picker of the browser, as in the studio. ?>
<?php $render_color = function (string $label, string $name): void { ?>
  <div class="glow-editor-color flex items-start gap-related">
    <?php component('input', [
      'label'      => $label,
      'name'       => $name,
      'class'      => 'glow-editor-color-field min-w-0 flex-1',
      'attributes' => ['maxlength' => 7, 'spellcheck' => 'false'],
    ]); ?>
    <input
      class="<?= e('glow-editor-color-picker mt-7 h-control-md w-control-lg shrink-0 cursor-pointer rounded-control border border-field bg-surface p-tight outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 pointer-coarse:h-control-lg js-glow-' . $name . '-picker'); ?>"
      type="color"
      data-color="<?= e($name); ?>"
      aria-label="<?= e('Pick: ' . $label); ?>"
    >
  </div>
<?php }; ?>

<?php ob_start(); ?>
<div class="glow-editor-export grid gap-item">
  <p class="glow-editor-export-text leading-content">In Acuan, use the PHP. On any other page, use the HTML and the CSS. Neither needs JavaScript to move.</p>
  <?php foreach (['php' => 'PHP', 'html' => 'HTML', 'css' => 'CSS'] as $type => $label): ?>
    <div class="<?= e('glow-editor-code grid min-w-0 gap-related js-glow-' . $type); ?>">
      <h3 class="glow-editor-code-title text-group-title text-strong"><?= e($label); ?></h3>
      <?php component('code-block', [
        'code'     => $type === 'css' ? (string) file_get_contents(APP_ROOT . '/components/glow/glow.css') : ' ',
        'label'    => $label,
        'language' => 'text',
        'feedback' => 'toast',
        'class'    => '[&_pre]:max-h-[24dvh] [&_pre]:overflow-y-auto',
      ]); ?>
    </div>
  <?php endforeach; ?>
  <p class="glow-editor-export-note leading-content">Motion stops by itself when people ask for reduced motion. The PHP comes with a pause button. With the HTML, add your own: it sets <code class="font-mono text-sm">data-paused</code> on the glow.</p>
  <?php component('button', ['label' => 'Copy Link to This Glow', 'variant' => 'secondary', 'icon' => 'link', 'class' => 'w-fit js-glow-link']); ?>
</div>
<?php $export_content = ob_get_clean(); ?>

<div class="glow-editor lg:grid lg:h-full lg:grid-cols-[20rem_minmax(0,1fr)] js-glow-editor">
  <form class="glow-editor-controls border-border bg-surface lg:min-h-0 lg:overflow-y-auto lg:border-r js-glow-form" aria-label="Glow controls" autocomplete="off">
    <div class="glow-editor-intro grid gap-item p-container">
      <?php component('link', ['label' => 'Back to Glow', 'href' => url('docs/components/glow'), 'class' => 'w-fit']); ?>
      <div class="glow-editor-heading grid gap-tight">
        <h1 class="glow-editor-title text-section-title text-strong">Glow editor</h1>
        <p class="glow-editor-description">Start from a preset and drag the lights. Back in the browser undoes a preset, a new light or a deleted one.</p>
      </div>
      <?php foreach ($preset_groups as $preset_group => $group_label): ?>
        <div class="glow-editor-preset-group grid gap-related">
          <h2 class="glow-editor-preset-title text-label text-strong" id="<?= e('glow-presets-' . $preset_group); ?>"><?= e($group_label); ?></h2>
          <div class="glow-editor-presets grid grid-cols-3 gap-related" role="group" aria-labelledby="<?= e('glow-presets-' . $preset_group); ?>">
            <?php foreach ($presets as $preset_key => $preset): ?>
              <?php if ($preset['group'] !== $preset_group) continue; ?>
              <button
                class="glow-editor-preset grid cursor-pointer gap-tight rounded-control text-center text-sm text-body outline-ring hover:text-strong focus-visible:outline-2 focus-visible:outline-offset-2 js-glow-preset"
                type="button"
                data-preset="<?= e($preset_key); ?>"
              >
                <span class="glow-editor-preset-media relative isolate block aspect-3/2 overflow-hidden rounded-control overlay-border">
                  <?php $glow = ['motion' => 'still'] + $preset; ?>
                  <?php include APP_ROOT . '/components/glow/backdrop.php'; ?>
                </span>
                <?= e($preset['name']); ?>
              </button>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
      <?php component('button', ['label' => 'Surprise Me', 'variant' => 'secondary', 'icon' => 'shuffle', 'class' => 'js-glow-random']); ?>
    </div>

    <section class="<?= e($group); ?>" aria-labelledby="glow-lights">
      <h2 class="<?= e($group_title); ?>" id="glow-lights">Lights</h2>
      <div class="glow-editor-lights-row flex flex-wrap items-center gap-related">
        <ul class="glow-editor-lights flex flex-wrap gap-related js-glow-lights" aria-label="Choose a light"></ul>
        <?php component('button', ['label' => 'Add light', 'variant' => 'secondary', 'icon' => 'plus', 'icon_only' => true, 'class' => 'js-glow-add']); ?>
      </div>
      <template class="js-glow-light-template">
        <li class="glow-editor-light">
          <button class="glow-editor-light-button flex h-control-md cursor-pointer items-center gap-tight rounded-control border border-field bg-surface px-related text-label text-strong outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 aria-pressed:border-primary aria-pressed:bg-checked pointer-coarse:h-control-lg" type="button">
            <span class="glow-editor-light-color size-4 rounded-full overlay-border js-glow-light-color"></span>
            <span class="glow-editor-light-name js-glow-light-name"></span>
          </button>
        </li>
      </template>
      <h3 class="glow-editor-light-title text-label text-strong js-glow-light-title" aria-live="polite">Light 1</h3>
      <?php $render_color('Color', 'color'); ?>
      <?php $render_sliders($light_sliders); ?>
      <div class="glow-editor-light-actions flex flex-wrap gap-related">
        <?php component('button', ['label' => 'Bring to Front', 'variant' => 'secondary', 'class' => 'js-glow-front']); ?>
        <?php component('button', ['label' => 'Delete Light', 'variant' => 'secondary', 'icon' => 'trash', 'class' => 'js-glow-delete']); ?>
      </div>
    </section>

    <section class="<?= e($group); ?>" aria-labelledby="glow-motion">
      <h2 class="<?= e($group_title); ?>" id="glow-motion">Motion</h2>
      <?php component('select', ['label' => 'Movement', 'name' => 'motion', 'options' => $motions, 'value' => 'drift']); ?>
      <p class="glow-editor-reduced text-hint js-glow-reduced" hidden>Your device asks for reduced motion, so the preview stays still.</p>
      <div class="glow-editor-motion-fields grid gap-item js-glow-motion-fields"><?php $render_sliders($motion_sliders); ?></div>
    </section>

    <section class="<?= e($group); ?>" aria-labelledby="glow-grain">
      <h2 class="<?= e($group_title); ?>" id="glow-grain">Grain</h2>
      <?php component('switch', ['label' => 'Add grain', 'name' => 'grain', 'hint' => 'Costs a little more to move than lights alone.']); ?>
      <div class="glow-editor-grain-fields grid gap-item js-glow-grain-fields"><?php $render_sliders($grain_sliders); ?></div>
    </section>

    <section class="<?= e($group); ?>" aria-labelledby="glow-surface">
      <h2 class="<?= e($group_title); ?>" id="glow-surface">Background and text</h2>
      <?php $render_color('Background', 'base'); ?>
      <?php component('radio', [
        'legend'  => 'Sample text',
        'name'    => 'tone',
        'variant' => 'segmented',
        'options' => ['light' => 'Dark', 'dark' => 'Light'],
        'value'   => 'light',
      ]); ?>
      <div class="glow-editor-contrast grid gap-tight">
        <p class="glow-editor-contrast-row flex items-center justify-between gap-related">
          <span class="glow-editor-contrast-label">Lowest text contrast</span>
          <span class="glow-editor-contrast-result flex items-center gap-related tabular-nums">
            <span class="js-glow-ratio"></span>
            <span class="js-glow-pass"><?php component('badge', ['label' => 'Pass', 'variant' => 'success']); ?></span>
            <span class="js-glow-fail" hidden><?php component('badge', ['label' => 'Fail', 'variant' => 'danger']); ?></span>
          </span>
        </p>
        <p class="glow-editor-contrast-advice text-hint js-glow-contrast" role="status"></p>
      </div>
    </section>
  </form>

  <?php // On small screens the preview stays at the bottom, so a change shows while the controls scroll. ?>
  <section class="glow-editor-preview sticky bottom-0 z-sticky flex h-[45dvh] min-w-0 flex-col border-t border-border bg-muted lg:static lg:h-full lg:border-t-0" aria-label="Preview">
    <div class="glow-editor-toolbar flex items-center gap-item border-b border-border bg-surface px-container py-related">
      <div class="glow-editor-width max-lg:hidden js-glow-width">
        <?php component('radio', [
          'legend'        => 'Preview width',
          'name'          => 'glow_width',
          'variant'       => 'segmented',
          'options'       => ['full' => 'Full', '640' => 'Tablet', '342' => 'Phone'],
          'value'         => 'full',
          'legend_hidden' => true,
        ]); ?>
      </div>
      <label class="glow-editor-handles-label flex cursor-pointer items-center gap-related text-label text-strong lg:ml-auto">
        <input class="glow-editor-handles-input size-4 cursor-pointer accent-primary js-glow-show-handles" type="checkbox" checked>
        Handles
      </label>
      <div class="glow-editor-actions flex shrink-0 gap-related max-lg:ml-auto">
        <button class="glow-editor-pause button button-secondary button-md js-button js-glow-pause" type="button"><span class="js-glow-pause-label">Pause</span></button>
        <?php component('dialog', [
          'id'      => 'glow-export',
          'title'   => 'Copy the glow',
          'size'    => 'xl',
          'content' => $export_content,
          'trigger' => ['label' => 'Get Code'],
        ]); ?>
      </div>
    </div>
    <div class="glow-editor-area relative grid min-h-0 flex-1 place-items-center overflow-hidden px-gutter lg:px-gutter-lg js-glow-area">
      <div class="glow-editor-panel glow @container grid h-3/4 w-full max-w-wide place-items-center rounded-container-lg overlay-border lg:h-[56%] js-glow-panel">
        <span class="glow-backdrop" aria-hidden="true"></span>
        <?php // Sized by the panel, not the screen, so it fits every preview width. ?>
        <div class="glow-editor-sample grid justify-items-center gap-[clamp(0.5rem,2cqi,1.5rem)] px-container text-center js-glow-text" inert>
          <p class="glow-editor-sample-title text-[clamp(1.5rem,6.4cqi,4.5rem)] leading-[1.05] font-semibold tracking-tight text-balance">Make tonight a little warmer</p>
          <p class="glow-editor-sample-text text-[clamp(0.875rem,1.9cqi,1.25rem)] text-pretty">Lamps that dim with one touch, for the hours after dinner.</p>
        </div>
      </div>
      <div class="glow-editor-handles pointer-events-none absolute inset-0 js-glow-handles" role="group" aria-label="Lights. Drag, or use the arrow keys"></div>
      <template class="js-glow-handle-template">
        <button class="glow-editor-handle pointer-events-auto absolute grid size-8 -translate-1/2 cursor-grab touch-none place-items-center rounded-full border-4 bg-surface text-sm font-medium text-strong shadow-popover outline-ring select-none focus-visible:outline-2 focus-visible:outline-offset-4 active:cursor-grabbing aria-pressed:ring-2 aria-pressed:ring-primary pointer-coarse:size-control-lg" type="button"></button>
      </template>
    </div>
  </section>
</div>
