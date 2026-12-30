<?php
/**
 * Component: accordion
 * Purpose:   Stacked headings that each open a section of content below them.
 * Structure: Wrapper > one native <details> per item > <summary> (start, heading, meta, chevron), then the panel.
 *            Items share a name, so the browser closes the others when one opens. No JavaScript.
 *            <details> cannot be disabled, so a disabled item is a heading with a disabled button and no panel.
 * Data:      See accordion.docs.php. Item `start`, `meta` and `content` are raw HTML: escape dynamic values with e().
 */
$props = array_merge([
  'id'            => '',
  'items'         => [],
  'multiple'      => false,
  'heading_level' => 3,
  'variant'       => 'plain',
  'class'         => '',
], $props);

$items = array_map(fn ($item) => array_merge([
  'title'    => '',
  'start'    => '',
  'meta'     => '',
  'content'  => '',
  'open'     => false,
  'disabled' => false,
], $item), $props['items']);

$variants = [
  'plain'    => '',
  'bordered' => 'rounded-container border border-border bg-surface',
];

$trigger_variants = [
  'plain'    => 'focus-visible:outline-offset-2',
  'bordered' => 'px-container focus-visible:-outline-offset-2',
];

$panel_variants = [
  'plain'    => '',
  'bordered' => 'px-container',
];

// The height animates where the browser supports interpolate-size. Elsewhere the panel opens at once.
$item_classes = class_names(
  'accordion-item [interpolate-size:allow-keywords]',
  'details-content:h-0 details-content:overflow-y-clip open:details-content:h-auto',
  'details-content:transition-[height,content-visibility] details-content:transition-discrete',
  'details-content:duration-normal details-content:ease-move motion-reduce:details-content:transition-none',
  'open:[&>summary>svg]:rotate-180'
);

$trigger_classes = class_names(
  'accordion-trigger flex w-full items-start justify-between gap-item rounded-control py-row-y-md text-left',
  'text-base font-medium',
  variant($trigger_variants, $props['variant'])
);

$summary_classes = class_names(
  $trigger_classes,
  'cursor-pointer list-none text-strong hover:underline outline-ring focus-visible:outline-2',
  '[&::-webkit-details-marker]:hidden'
);

$panel_classes = class_names(
  'accordion-panel pb-row-y-lg text-base leading-content wrap-anywhere text-body',
  variant($panel_variants, $props['variant'])
);

$title_classes   = 'accordion-title mr-auto min-w-0 wrap-anywhere';
$start_classes   = 'accordion-start flex h-5 shrink-0 items-center';
$meta_classes    = 'accordion-meta flex shrink-0 font-normal';
$chevron_classes = 'accordion-chevron mt-0.5 transition-transform duration-normal ease-move motion-reduce:transition-none';
?>
<div
  class="<?= e(class_names('accordion w-full min-w-0 divide-y divide-border', variant($variants, $props['variant']), $props['class'])); ?>"
  <?= attributes(['id' => $props['id']]); ?>
>
  <?php foreach ($items as $item): ?>
    <?php if ($item['disabled']): ?>
      <?php ob_start(); ?>
      <button class="<?= e(class_names($trigger_classes, 'cursor-not-allowed text-muted')); ?>" type="button" disabled>
        <?php if ($item['start'] !== ''): ?>
          <span class="<?= e($start_classes); ?>"><?= $item['start']; ?></span>
        <?php endif; ?>
        <span class="<?= e($title_classes); ?>"><?= e($item['title']); ?></span>
        <?php if ($item['meta'] !== ''): ?>
          <span class="<?= e($meta_classes); ?>"><?= $item['meta']; ?></span>
        <?php endif; ?>
        <?php component('icon', ['name' => 'chevron-down', 'size' => 'sm', 'class' => 'accordion-chevron mt-0.5']); ?>
      </button>
      <?php $disabled_trigger = ob_get_clean(); ?>
      <div class="accordion-item">
        <?php if ($props['heading_level'] === 2): ?>
          <h2><?= $disabled_trigger; ?></h2>
        <?php elseif ($props['heading_level'] === 4): ?>
          <h4><?= $disabled_trigger; ?></h4>
        <?php else: ?>
          <h3><?= $disabled_trigger; ?></h3>
        <?php endif; ?>
      </div>
      <?php continue; ?>
    <?php endif; ?>
    <details
      class="<?= e($item_classes); ?>"
      <?= attributes(['name' => $props['multiple'] ? '' : $props['id'], 'open' => $item['open']]); ?>
    >
      <summary class="<?= e($summary_classes); ?>">
        <?php if ($item['start'] !== ''): ?>
          <span class="<?= e($start_classes); ?>"><?= $item['start']; ?></span>
        <?php endif; ?>
        <?php if ($props['heading_level'] === 2): ?>
          <h2 class="<?= e($title_classes); ?>"><?= e($item['title']); ?></h2>
        <?php elseif ($props['heading_level'] === 4): ?>
          <h4 class="<?= e($title_classes); ?>"><?= e($item['title']); ?></h4>
        <?php else: ?>
          <h3 class="<?= e($title_classes); ?>"><?= e($item['title']); ?></h3>
        <?php endif; ?>
        <?php if ($item['meta'] !== ''): ?>
          <span class="<?= e($meta_classes); ?>"><?= $item['meta']; ?></span>
        <?php endif; ?>
        <?php component('icon', ['name' => 'chevron-down', 'size' => 'sm', 'class' => $chevron_classes]); ?>
      </summary>
      <div class="<?= e($panel_classes); ?>"><?= $item['content']; ?></div>
    </details>
  <?php endforeach; ?>
</div>
