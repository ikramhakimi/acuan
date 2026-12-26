<?php
/**
 * Component: carousel
 * Purpose:   Row of similar items that scrolls sideways when they do not all fit.
 * Structure: Wrapper > header (title, previous and next buttons), then a list that scrolls and snaps to its items.
 *            Swiping and scrolling need no JavaScript. The buttons are in carousel.js, and hide when everything fits.
 * Data:      See carousel.docs.php. `items` is a list of raw HTML: escape dynamic values with e().
 */
$props = array_merge([
  'title'         => '',
  'heading_level' => 2,
  'items'         => [],
  'columns'       => 4,
  'class'         => '',
], $props);

// Below lg part of the next item shows, as a sign that there is more.
$columns = [
  '2' => 'basis-5/6 sm:basis-1/2',
  '3' => 'basis-3/4 sm:basis-2/5 lg:basis-1/3',
  '4' => 'basis-2/3 sm:basis-2/5 lg:basis-1/4',
];

// The gap is padding on each item, so the widths add up to whole columns. The list takes back the first gap.
// relative keeps hidden text in items out of view inside the list. Without it, that text makes the page scroll sideways.
$list_classes = class_names(
  'carousel-list relative -ml-item flex snap-x snap-mandatory overflow-x-auto overscroll-x-contain scroll-smooth',
  '[scrollbar-width:none] motion-reduce:scroll-auto',
  'outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 js-carousel-list'
);

$title_classes = 'carousel-title min-w-0 text-2xl font-semibold tracking-tight text-pretty text-strong';

$buttons = [
  ['label' => 'Previous: ' . $props['title'], 'icon' => 'chevron-left', 'class' => 'js-carousel-previous'],
  ['label' => 'Next: ' . $props['title'], 'icon' => 'chevron-right', 'class' => 'js-carousel-next'],
];
?>
<div class="<?= e(class_names('carousel grid w-full min-w-0 gap-group', $props['class'], 'js-carousel')); ?>">
  <div class="carousel-header flex items-end justify-between gap-item">
    <?php if ($props['heading_level'] === 3): ?>
      <h3 class="<?= e($title_classes); ?>"><?= e($props['title']); ?></h3>
    <?php else: ?>
      <h2 class="<?= e($title_classes); ?>"><?= e($props['title']); ?></h2>
    <?php endif; ?>
    <div class="carousel-buttons flex shrink-0 gap-related js-carousel-buttons" hidden>
      <?php foreach ($buttons as $button): ?>
        <?php component('button', $button + ['variant' => 'secondary', 'icon_only' => true]); ?>
      <?php endforeach; ?>
    </div>
  </div>
  <ul class="<?= e($list_classes); ?>" aria-label="<?= e($props['title']); ?>" tabindex="0">
    <?php foreach ($props['items'] as $item): ?>
      <li class="<?= e(class_names('carousel-item min-w-0 shrink-0 snap-start pl-item', variant($columns, (string) $props['columns']))); ?>"><?= $item; ?></li>
    <?php endforeach; ?>
  </ul>
</div>
