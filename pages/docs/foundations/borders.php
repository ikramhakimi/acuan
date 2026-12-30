<?php
$tokens = [
  'border'         => ['bg-border', 'Cards and other containers.'],
  'field'          => ['bg-field', 'Inputs, selects, textareas, checkboxes and radios. Darker than border, lighter than control. Below 3:1 contrast.'],
  'control'        => ['bg-control', 'Switches. Darker than field, so they are easier to find. Below 3:1 contrast.'],
  'border-overlay' => ['bg-border-overlay', 'Secondary buttons, overlays such as dialogs and menus, and the edge of a picture. Translucent, so it takes its shade from what is behind it.'],
  'ring'           => ['bg-ring', 'Keyboard focus outline. Indigo, the accent, so it stands out from zinc.'],
  'ring-soft'      => ['bg-ring-soft', 'Focus outline of fields, checkboxes, radios and switches. Always together with a primary border, because it is too light alone.'],
];

$backdrops = ['bg-surface', 'bg-muted', 'bg-selected', 'bg-warning-border', 'bg-primary'];

$pictures = [
  ['src' => url('samples/homeware/rounded-vase.webp'), 'alt' => 'Rounded vase', 'caption' => 'Image'],
  [
    'src'     => url('samples/homeware/rounded-vase.webp'),
    'alt'     => 'Rounded vase',
    'caption' => 'Flush, without an edge',
    'variant' => 'flush',
  ],
];
?>
<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Usage</h2>
  <p class="docs-section-description mt-tight leading-content text-body">In docs and dashboard, use a border before you reach for a shadow. On public pages, separate cards and sections with space and color first. Borders are 1px. A selected container adds a 1px inset ring in the same color, so its size does not change.</p>
  <div class="docs-sample mt-item rounded-container border border-border grid gap-item bg-surface p-container sm:grid-cols-2">
    <div class="rounded-container border border-border p-container">Container: border</div>
    <div class="rounded-control border border-field p-container">Field: field</div>
    <div class="rounded-control border border-control p-container">Control: control</div>
    <div class="rounded-container border border-primary p-container inset-ring-1 inset-ring-primary">Selected: primary border and inset ring</div>
    <div class="rounded-control border border-control p-container outline-2 outline-offset-2 outline-ring">Focus: 2px ring</div>
    <div class="rounded-control border border-primary p-container outline-2 outline-ring-soft">Field focus: primary border and soft ring</div>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">On colors and pictures</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    A gray border looks dirty on a color. Secondary buttons use border-border-overlay with bg-clip-padding and
    shadow-raised instead. Both are translucent, so they darken whatever is behind them.
    Dialogs, drawers, popovers and menus use the same border and clipping, because they also sit on top of other content.
  </p>
  <div class="docs-sample mt-item grid grid-cols-2 overflow-hidden rounded-container border border-border sm:grid-cols-3">
    <?php foreach ($backdrops as $backdrop_class): ?>
      <div class="flex items-center justify-center p-container-lg <?= e($backdrop_class); ?>">
        <?php component('button', ['label' => 'Next', 'variant' => 'secondary', 'icon' => 'arrow-right', 'icon_position' => 'end']); ?>
      </div>
    <?php endforeach; ?>
    <div class="relative flex items-center justify-center p-container-lg">
      <img class="absolute inset-0 size-full object-cover object-bottom" src="<?= e(asset('images/avatars/male-02.jpeg')); ?>" alt="">
      <?php component('button', ['label' => 'Next', 'variant' => 'secondary', 'icon' => 'arrow-right', 'icon_position' => 'end']); ?>
    </div>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Edge of a picture</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Every picture with its own corners gets a thin edge, so a pale photo does not fade into a pale page. Image and Avatar
    have it already. For a picture without them, put overlay-border on the element that has the rounded corners. It is
    drawn on top of the picture and takes no space. Leave it out when the picture fills a card or frame that has its own
    border, and never put two edges on the same picture. Cut-out pictures without a background, Comparison and Lightbox do
    not have one.
  </p>
  <div class="docs-sample mt-item grid grid-cols-2 gap-item rounded-container border border-border bg-surface p-container sm:grid-cols-4">
    <?php foreach ($pictures as $picture): ?>
      <?php component('image', $picture + ['ratio' => 'square']); ?>
    <?php endforeach; ?>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Focus with other states</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    The focus outline is 2px wide with a 2px gap. It sits outside the border, so a selected border stays visible.
    Fields, checkboxes, radios and switches get a primary border and a soft 2px outline without a gap. In the card
    variant, the outline is on the card. An invalid field keeps its danger border.
    Press Tab to try it.
  </p>
  <div class="docs-sample mt-item grid gap-item rounded-container border border-border bg-surface p-container sm:grid-cols-2">
    <label class="docs-choice flex cursor-pointer items-center gap-related self-start rounded-container border border-border p-container text-strong has-checked:border-primary has-checked:inset-ring-1 has-checked:inset-ring-primary has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-ring">
      <input class="size-4 accent-primary outline-hidden" type="checkbox" checked> Selected, then focused
    </label>
    <?php component('input', [
      'label' => 'Invalid, then focused',
      'name'  => 'border_invalid',
      'value' => 'name@',
      'error' => 'Enter a full email address.',
    ]); ?>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Tokens</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Each name works with border-, for example border-control. Use outline-ring for focus, and outline-ring-soft for fields, checkboxes, radios and switches. Status borders are listed in
    <?php component('link', ['label' => 'Colors', 'href' => url('docs/foundations/colors')]); ?>.
  </p>
  <?php include APP_ROOT . '/pages/docs/partials/token-list.php'; ?>
</section>
