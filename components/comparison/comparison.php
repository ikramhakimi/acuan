<?php
/**
 * Component: comparison
 * Purpose:   Two versions of the same picture or layout in one frame, with a divider that shows more of either one.
 * Structure: <figure> > frame (before, after, native range input, handle), <figcaption>.
 *            The range input is visually hidden. It holds the position and gives the divider its keyboard keys.
 * Data:      See comparison.docs.php. comparison.js moves the divider. Without JavaScript it stays where it starts.
 */
$props = array_merge([
  'before'  => [],
  'after'   => [],
  'label'   => 'Divider position',
  'value'   => 50,
  'step'    => 1,
  'mode'    => 'drag',
  'caption' => '',
  'ratio'   => 'video',
  'variant' => 'default',
  'class'   => '',
], $props);

$ratios = [
  'video'    => 'aspect-video',
  'photo'    => 'aspect-4/3',
  'square'   => 'aspect-square',
  'portrait' => 'aspect-3/4',
];

$variants = [
  'default' => 'rounded-container',
  'flush'   => '',
];

$frame_modes = [
  'drag'  => 'cursor-ew-resize',
  'hover' => '',
];

// With a mouse, hover mode shows the grip only on keyboard focus, because it would cover what people look at.
$grip_modes = [
  'drag'  => '',
  'hover' => 'pointer-fine:opacity-0 pointer-fine:group-has-focus-visible/comparison:opacity-100',
];

$sides = [
  'before' => [
    'layer' => '[clip-path:inset(0_calc(100%-var(--comparison-position))_0_0)]',
    'label' => 'left-inset',
  ],
  'after'  => [
    'layer' => '[clip-path:inset(0_0_0_var(--comparison-position))]',
    'label' => 'right-inset',
  ],
];

$value = max(0, min(100, $props['value']));

$frame_classes = class_names(
  'comparison-frame group/comparison relative w-full touch-pan-y overflow-hidden bg-muted select-none',
  variant($ratios, $props['ratio']),
  variant($variants, $props['variant']),
  variant($frame_modes, $props['mode']),
  'js-comparison'
);

$grip_classes = class_names(
  'comparison-grip absolute top-1/2 left-1/2 flex size-control-md -translate-1/2 items-center justify-center rounded-full',
  'border border-control bg-surface text-strong outline-offset-2 outline-ring pointer-coarse:size-control-lg',
  'group-has-focus-visible/comparison:outline-2',
  variant($grip_modes, $props['mode'])
);

$control_attributes = [
  'type'           => 'range',
  'min'            => 0,
  'max'            => 100,
  'step'           => $props['step'],
  'value'          => $value,
  'aria-label'     => $props['label'],
  'aria-valuetext' => $value . '%',
  'autocomplete'   => 'off',
];
?>
<figure class="<?= e(class_names('comparison grid w-full gap-related', $props['class'])); ?>">
  <div
    class="<?= e($frame_classes); ?>"
    style="--comparison-position: <?= e($value); ?>%"
    data-mode="<?= e($props['mode']); ?>"
  >
    <?php foreach ($sides as $side => $side_classes): ?>
      <?php $item = $props[$side] + ['src' => '', 'alt' => '', 'content' => '', 'label' => '', 'class' => '']; ?>
      <?php // Layers ignore the pointer, so dragging works everywhere and never picks up the image. ?>
      <div class="<?= e('comparison-' . $side . ' pointer-events-none absolute inset-0 ' . $side_classes['layer']); ?>">
        <?php if ($item['content'] !== ''): ?>
          <?= $item['content']; ?>
        <?php else: ?>
          <img
            class="<?= e(class_names('comparison-media block size-full object-cover', $item['class'])); ?>"
            src="<?= e($item['src']); ?>"
            alt="<?= e($item['alt']); ?>"
            loading="lazy"
            decoding="async"
          >
        <?php endif; ?>
        <?php if ($item['label'] !== ''): ?>
          <?php component('badge', [
            'label' => $item['label'],
            'class' => 'comparison-label absolute top-inset ' . $side_classes['label'],
          ]); ?>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
    <input class="comparison-control pointer-events-none sr-only js-comparison-control"<?= attributes($control_attributes); ?>>
    <div
      class="comparison-handle pointer-events-none absolute inset-y-0 left-(--comparison-position) w-1 -translate-x-1/2 border-x border-control bg-surface"
      aria-hidden="true"
    >
      <span class="<?= e($grip_classes); ?>">
        <?php component('icon', ['name' => 'chevrons-left-right', 'size' => 'sm']); ?>
      </span>
    </div>
  </div>
  <?php if ($props['caption'] !== ''): ?>
    <figcaption class="comparison-caption text-sm text-body"><?= e($props['caption']); ?></figcaption>
  <?php endif; ?>
</figure>
