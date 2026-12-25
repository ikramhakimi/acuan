<?php
$tokens = [
  'background'              => ['bg-background', 'The page itself.'],
  'surface'                 => ['bg-surface', 'Cards, inputs, sidebars, menus and dialogs.'],
  'muted'                   => ['bg-muted', 'Inset areas inside a surface: code, and read-only or disabled fields.'],
  'inverse'                 => ['bg-inverse', 'Tooltips, toasts and dark buttons that must stand out from any surface.'],
  'inverse-hover'           => ['bg-inverse-hover', 'Dark button on hover. Lighter, because inverse is almost black.'],
  'inverse-pressed'         => ['bg-inverse-pressed', 'Dark button while pressed.'],
  '--text-color-on-inverse' => ['bg-(--text-color-on-inverse)', 'Text on inverse.'],
  'overlay'                 => ['bg-overlay', 'Dims the page behind a dialog.'],
  'overlay-strong'          => ['bg-overlay-strong', 'Hides the page behind an image or video in a lightbox.'],
];
?>
<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Levels</h2>
  <p class="docs-section-description mt-tight text-body">Build up from background to surface to muted. See Layering for full examples.</p>
  <div class="docs-sample mt-item rounded-container border border-border bg-background p-container">
    <p class="font-mono text-sm">background</p>
    <div class="mt-related rounded-container border border-border bg-surface p-container">
      <p class="font-mono text-sm">surface</p>
      <div class="mt-related rounded-control bg-muted p-container">
        <p class="font-mono text-sm">muted</p>
      </div>
    </div>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Muted and hover on each surface</h2>
  <p class="docs-section-description mt-tight text-body">
    Muted almost disappears on background, so add a border there. Hover has its own, darker color that shows on both.
  </p>
  <div class="docs-sample mt-item grid overflow-hidden rounded-container border border-border sm:grid-cols-2">
    <?php foreach (['background' => 'bg-background', 'surface' => 'bg-surface'] as $level => $level_class): ?>
      <div class="grid justify-items-start gap-item p-container <?= e($level_class); ?>">
        <p class="font-mono text-sm">On <?= e($level); ?></p>
        <p class="rounded-control bg-muted px-row-x py-row-y-sm">muted, no border</p>
        <p class="rounded-control border border-border bg-muted px-row-x py-row-y-sm">muted with border</p>
        <p class="rounded-control bg-hover px-row-x py-row-y-sm">hover</p>
        <?php component('badge', ['label' => 'Neutral badge']); ?>
        <?php component('button', ['label' => 'Ghost Button', 'variant' => 'ghost']); ?>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Floating surfaces</h2>
  <p class="docs-section-description mt-tight text-body">Menus and dialogs also use surface. A shadow or an overlay lifts them off the page.</p>
  <div class="docs-sample mt-item rounded-container border border-border grid gap-item bg-background p-container sm:grid-cols-2">
    <div class="grid place-items-center rounded-control bg-overlay p-container">
      <p class="rounded-container-lg bg-surface p-container shadow-modal">Dialog on overlay</p>
    </div>
    <div class="grid place-items-center p-container">
      <p class="rounded-control bg-inverse px-row-x py-row-y-sm text-sm text-on-inverse">Tooltip on inverse</p>
    </div>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Tokens</h2>
  <p class="docs-section-description mt-tight text-body">Each name works with bg-, for example bg-surface.</p>
  <?php include APP_ROOT . '/pages/docs/partials/token-list.php'; ?>
</section>
