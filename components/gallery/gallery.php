<?php
/**
 * Component: gallery
 * Purpose:   Pictures of one subject: one large picture, with a thumbnail for each.
 * Structure: Wrapper > stage (slides that scroll and snap, count), thumbnails, and a lightbox for the full size.
 *            Swiping needs no JavaScript. Thumbnails and the count are in gallery.js. One picture has neither.
 * Data:      See gallery.docs.php.
 */
$props = array_merge([
  'id'    => '',
  'label' => '',
  'items' => [],
  'ratio' => 'square',
  'class' => '',
], $props);

$items       = array_map(fn ($item) => array_merge(['src' => '', 'alt' => '', 'caption' => '', 'thumb' => ''], $item), array_values($props['items']));
$count       = count($items);
$has_many    = $count > 1;
$lightbox_id = $props['id'] . '-lightbox';

$list_classes = class_names(
  'gallery-list relative flex snap-x snap-mandatory overflow-x-auto overscroll-x-contain rounded-container scroll-smooth',
  '[scrollbar-width:none] motion-reduce:scroll-auto js-gallery-list'
);

$slide_classes = class_names(
  'gallery-slide block w-full cursor-zoom-in rounded-container outline-ring',
  'focus-visible:outline-2 focus-visible:-outline-offset-2 js-gallery-slide js-dialog-open'
);

$thumb_classes = class_names(
  'gallery-thumb block w-full cursor-pointer overflow-hidden rounded-container border-2 border-transparent',
  'transition-colors duration-fast motion-reduce:transition-none hover:border-control aria-[current=true]:border-inverse',
  'outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 js-gallery-thumb'
);
?>
<div
  class="<?= e(class_names('gallery grid w-full min-w-0 gap-related', $props['class'], 'js-gallery')); ?>"
  role="group"
  aria-label="<?= e($props['label']); ?>"
  <?= attributes(['id' => $props['id']]); ?>
>
  <div class="gallery-stage relative min-w-0">
    <ul class="<?= e($list_classes); ?>">
      <?php foreach ($items as $index => $item): ?>
        <li class="gallery-item w-full shrink-0 snap-start">
          <button
            class="<?= e($slide_classes); ?>"
            type="button"
            aria-haspopup="dialog"
            aria-label="<?= e('View larger: ' . $item['alt']); ?>"
            data-dialog="<?= e($lightbox_id); ?>"
            data-lightbox-index="<?= $index; ?>"
          >
            <?php component('image', [
              'src'        => $item['src'],
              'ratio'      => $props['ratio'],
              'attributes' => $index === 0 ? ['loading' => 'eager', 'fetchpriority' => 'high'] : [],
            ]); ?>
          </button>
        </li>
      <?php endforeach; ?>
    </ul>
    <?php if ($has_many): ?>
      <p
        class="gallery-count pointer-events-none absolute right-inset bottom-inset rounded-full bg-overlay px-pill-x py-pill-y text-sm font-medium text-on-inverse tabular-nums sm:hidden noscript:hidden"
        aria-hidden="true"
      >
        <span class="js-gallery-current">1</span> / <?= $count; ?>
      </p>
    <?php endif; ?>
  </div>
  <?php if ($has_many): ?>
    <ul class="gallery-thumbs hidden grid-cols-5 gap-related sm:grid noscript:hidden">
      <?php foreach ($items as $index => $item): ?>
        <li>
          <button
            class="<?= e($thumb_classes); ?>"
            type="button"
            aria-label="<?= e('Show picture ' . ($index + 1) . ' of ' . $count . ': ' . $item['alt']); ?>"
            aria-current="<?= $index === 0 ? 'true' : 'false'; ?>"
          >
            <?php // 6px corners, to fit inside the button's 2px border and 8px corners. ?>
            <?php component('image', [
              'src'     => $item['thumb'] ?: $item['src'],
              'ratio'   => $props['ratio'],
              'variant' => 'flush',
              'class'   => 'overflow-hidden rounded-control overlay-border',
            ]); ?>
          </button>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
  <?php component('lightbox', [
    'id'         => $lightbox_id,
    'label'      => $props['label'],
    'items'      => $items,
    'thumbnails' => false,
  ]); ?>
</div>
