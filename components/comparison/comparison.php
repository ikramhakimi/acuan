<?php
/**
 * Component: comparison
 * Purpose:   Two versions of the same picture or layout in one frame, with a divider that shows more of either one.
 * Structure: <figure> > stage > frame (before, after, native range input, handle) and footer (info, tabs),
 *            then <figcaption>. With tabs there is one "after" layer per tab, and only the chosen one shows.
 *            The range input is visually hidden. It holds the position and gives the divider its keyboard keys.
 * Data:      See comparison.docs.php. comparison.js moves the divider and
 *            switches tabs. Without JavaScript the divider stays where it starts and the first tab stays shown.
 */
$props = array_merge([
  'id'            => '',
  'before'        => [],
  'after'         => [],
  'tabs'          => [],
  'tabs_label'    => 'Version',
  'info'          => [],
  'label'         => 'Divider position',
  'value'         => 50,
  'step'          => 1,
  'mode'          => 'drag',
  'caption'       => '',
  'ratio'         => 'video',
  'ratio_desktop' => '',
  'variant'       => 'default',
  'class'         => '',
], $props);

$ratios = [
  'video'    => 'aspect-video',
  'photo'    => 'aspect-4/3',
  'square'   => 'aspect-square',
  'portrait' => 'aspect-3/4',
];

// Optional second ratio from the lg breakpoint. Empty keeps the same ratio on every screen.
$desktop_ratios = [
  'video'    => 'lg:aspect-video',
  'photo'    => 'lg:aspect-4/3',
  'square'   => 'lg:aspect-square',
  'portrait' => 'lg:aspect-3/4',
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
    'label' => 'left-container',
  ],
  'after'  => [
    'layer' => '[clip-path:inset(0_0_0_var(--comparison-position))]',
    'label' => 'right-container',
  ],
];

$value = max(0, min(100, $props['value']));

$frame_classes = class_names(
  'comparison-frame group/comparison relative w-full touch-pan-y overflow-hidden bg-muted select-none',
  variant($ratios, $props['ratio']),
  $props['ratio_desktop'] === '' ? '' : variant($desktop_ratios, $props['ratio_desktop']),
  variant($variants, $props['variant']),
  variant($frame_modes, $props['mode']),
  'js-comparison'
);

$grip_classes = class_names(
  'comparison-grip absolute top-1/2 left-1/2 flex size-control-lg -translate-1/2 items-center justify-center rounded-full',
  'bg-surface text-strong shadow-popover ring-4 ring-inverse/50 outline-offset-4 outline-ring',
  'group-has-focus-visible/comparison:outline-2',
  variant($grip_modes, $props['mode'])
);

// Dark see-through pill, readable on light and dark pictures.
$label_classes = 'comparison-label absolute top-container rounded-full bg-inverse/60 px-row-x py-row-y-sm text-sm font-medium '
  . 'uppercase text-on-inverse';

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

// One "before" layer, then one "after" layer, or one for each tab. A tab's label is also its default picture label.
$layers = [['side' => 'before', 'item' => $props['before'], 'id' => '', 'hidden' => false]];
foreach (array_values($props['tabs']) as $index => $tab) {
  $layers[] = [
    'side'   => 'after',
    'item'   => ($tab['after'] ?? []) + ['label' => $tab['label']],
    'id'     => $props['id'] . '-after-' . $index,
    'hidden' => $index > 0,
  ];
}
if ($props['tabs'] === []) {
  $layers[] = ['side' => 'after', 'item' => $props['after'], 'id' => '', 'hidden' => false];
}

$info = $props['info'] === [] ? [] : $props['info'] + ['title' => '', 'meta' => '', 'avatar' => []];

$tab_classes = class_names(
  'comparison-tab-label flex h-control-md items-center rounded-control px-control-x-sm text-base font-medium whitespace-nowrap',
  'text-on-inverse outline-surface peer-checked:bg-surface peer-checked:text-strong peer-focus-visible:outline-2',
  'peer-focus-visible:outline-offset-2 pointer-coarse:h-control-lg'
);
?>
<figure class="<?= e(class_names('comparison grid w-full gap-related', $props['class'])); ?>">
  <div class="comparison-stage relative">
    <div
      class="<?= e($frame_classes); ?>"
      style="--comparison-position: <?= e($value); ?>%"
      data-mode="<?= e($props['mode']); ?>"
    >
      <?php foreach ($layers as $layer): ?>
        <?php
        $side_classes = $sides[$layer['side']];
        $item         = $layer['item'] + ['src' => '', 'alt' => '', 'content' => '', 'label' => '', 'class' => ''];
        $layer_class  = 'comparison-' . $layer['side'] . ' pointer-events-none absolute inset-0 ' . $side_classes['layer'];
        ?>
        <?php // Layers ignore the pointer, so dragging works everywhere and never picks up the image. ?>
        <div
          class="<?= e($layer_class); ?>"
          <?= $layer['id'] === '' ? '' : 'id="' . e($layer['id']) . '"'; ?>
          <?= $layer['hidden'] ? 'hidden' : ''; ?>
        >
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
            <span class="<?= e($label_classes . ' ' . $side_classes['label']); ?>"><?= e($item['label']); ?></span>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
      <input class="comparison-control pointer-events-none sr-only js-comparison-control"<?= attributes($control_attributes); ?>>
      <div
        class="comparison-handle pointer-events-none absolute inset-y-0 left-(--comparison-position) w-px -translate-x-1/2 bg-inverse/10"
        aria-hidden="true"
      >
        <span class="<?= e($grip_classes); ?>">
          <?php component('icon', ['name' => 'expand-left-right-fill', 'size' => 'lg']); ?>
        </span>
      </div>
    </div>
    <?php if ($info !== [] || $props['tabs'] !== []): ?>
      <?php // Outside the frame, so a press on a tab does not move the divider. Only the tabs take the pointer. ?>
      <div class="comparison-footer pointer-events-none absolute inset-x-0 bottom-0 flex flex-wrap items-end gap-related p-container">
        <?php if ($info !== []): ?>
          <div class="comparison-info flex max-w-full items-center gap-related rounded-container bg-surface p-related shadow-popover">
            <?php component('avatar', $info['avatar'] + ['name' => $info['title'], 'size' => 'lg', 'decorative' => true]); ?>
            <div class="comparison-info-content min-w-0 pr-related">
              <p class="comparison-info-title font-semibold wrap-break-word text-strong"><?= e($info['title']); ?></p>
              <?php if ($info['meta'] !== ''): ?>
                <p class="comparison-info-meta wrap-break-word text-muted"><?= e($info['meta']); ?></p>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>
        <?php if ($props['tabs'] !== []): ?>
          <?php // Dark see-through bar, so the white tab text is readable on light pictures. ?>
          <fieldset
            class="comparison-tabs pointer-events-auto ml-auto flex max-w-full flex-wrap justify-end rounded-container bg-inverse/60 p-tight"
          >
            <legend class="sr-only"><?= e($props['tabs_label']); ?></legend>
            <?php foreach (array_values($props['tabs']) as $index => $tab): ?>
              <label class="comparison-tab relative cursor-pointer">
                <input
                  class="comparison-tab-control peer sr-only js-comparison-tab"
                  type="radio"
                  name="<?= e($props['id']); ?>-tab"
                  value="<?= e($props['id'] . '-after-' . $index); ?>"
                  autocomplete="off"
                  <?= $index === 0 ? 'checked' : ''; ?>
                >
                <span class="<?= e($tab_classes); ?>"><?= e($tab['label']); ?></span>
              </label>
            <?php endforeach; ?>
          </fieldset>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
  <?php if ($props['caption'] !== ''): ?>
    <figcaption class="comparison-caption text-sm text-muted"><?= e($props['caption']); ?></figcaption>
  <?php endif; ?>
</figure>
