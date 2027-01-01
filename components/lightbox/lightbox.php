<?php
/**
 * Component: lightbox
 * Purpose:   Shows images and videos at full size above the page, one at a time.
 * Structure: Thumbnails or a trigger button, then native <dialog> > toolbar (count, close button),
 *            stage (previous, items, next), thumbnail strip. One item has no count, arrows or strip.
 *            dialog.js opens and closes it. Moving between items is in lightbox.js.
 *            With preview, it shows open in the page without a <dialog>, for docs.
 * Data:      See lightbox.docs.php. An item is an image unless its type is video.
 */
$props = array_merge([
  'id'         => '',
  'label'      => '',
  'items'      => [],
  'trigger'    => [],
  'thumbnails' => true,
  'preview'    => false,
  'class'      => '',
], $props);

$items = array_map(fn ($item) => array_merge([
  'type'    => 'image',
  'src'     => '',
  'alt'     => '',
  'caption' => '',
  'thumb'   => '',
  'poster'  => '',
  'mime'    => 'video/mp4',
  'tracks'  => [],
], $item), array_values($props['items']));

$count           = count($items);
$is_gallery      = $count > 1;
$has_thumbnails  = $props['thumbnails'] && $props['trigger'] === [];
$open_attributes = ['aria-haspopup' => 'dialog', 'data-dialog' => $props['id']];

// The ring turns white here, because the page's ring color is hard to see on the dark overlay.
$panel_classes = class_names(
  'w-full overflow-hidden p-container text-base text-on-inverse [--color-ring:var(--text-color-on-inverse)]',
  'grid-rows-[auto_minmax(0,1fr)_auto] gap-item'
);

$dialog_classes = class_names(
  'lightbox m-0 h-dvh max-h-none max-w-none bg-transparent open:grid',
  $panel_classes,
  'backdrop:bg-overlay-strong',
  require APP_ROOT . '/components/dialog/motion-classes.php',
  'js-dialog js-lightbox js-dialog-outside'
);

// On phones the arrows sit side by side under the item. From sm they sit on either side of it.
$stage_classes = class_names(
  'lightbox-stage grid min-h-0 gap-item js-dialog-outside',
  $is_gallery
    ? 'grid-cols-2 grid-rows-[minmax(0,1fr)_auto] sm:grid-cols-[auto_minmax(0,1fr)_auto] sm:grid-rows-1 sm:items-center'
    : 'grid-rows-1'
);

$items_classes = class_names(
  'lightbox-items h-full min-h-0 min-w-0 js-dialog-outside',
  $is_gallery ? 'max-sm:order-first max-sm:col-span-2' : ''
);

$thumb_classes = class_names(
  'lightbox-thumb relative block w-full cursor-pointer overflow-hidden rounded-container bg-media',
  'outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 js-dialog-open'
);

$strip_classes = class_names(
  'lightbox-strip-item relative block size-14 shrink-0 cursor-pointer overflow-hidden rounded-control border-2 border-transparent',
  'opacity-60 transition-opacity duration-fast hover:opacity-100 motion-reduce:transition-none',
  'aria-[current=true]:border-current aria-[current=true]:opacity-100',
  'outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 js-lightbox-thumb'
);
?>
<?php ob_start(); ?>
<span class="lightbox-play absolute inset-0 flex items-center justify-center bg-overlay text-on-inverse">
  <?php component('icon', ['name' => 'play', 'size' => 'lg']); ?>
</span>
<?php $play_mark = ob_get_clean(); ?>
<?php ob_start(); ?>
<div class="lightbox-toolbar flex items-center justify-between gap-item js-dialog-outside">
  <p class="lightbox-count tabular-nums" aria-hidden="true">
    <?php if ($is_gallery): ?>
      <span class="js-lightbox-current">1</span> / <?= $count; ?>
    <?php endif; ?>
  </p>
  <?php component('button', [
    'label'      => 'Close',
    'variant'    => 'secondary',
    'icon'       => 'x',
    'icon_only'  => true,
    'class'      => 'js-dialog-close',
    // A preview cannot close, so its close button is only for show.
    'attributes' => ['inert' => $props['preview']],
  ]); ?>
</div>
<div class="<?= e($stage_classes); ?>">
  <?php if ($is_gallery): ?>
    <?php component('button', [
      'label'     => 'Previous',
      'variant'   => 'secondary',
      'icon'      => 'chevron-left',
      'icon_only' => true,
      'class'     => 'max-sm:justify-self-end js-lightbox-previous',
    ]); ?>
  <?php endif; ?>
  <div class="<?= e($items_classes); ?>">
    <?php foreach ($items as $index => $item): ?>
      <figure
        class="lightbox-item grid h-full grid-rows-[minmax(0,1fr)_auto] justify-items-center gap-item js-lightbox-item js-dialog-outside"
        data-label="<?= e('Item ' . ($index + 1) . ' of ' . $count . ': ' . $item['alt']); ?>"
        <?= attributes(['hidden' => $index > 0]); ?>
      >
        <?php if ($item['type'] === 'video'): ?>
          <video
            class="lightbox-media max-h-full max-w-full self-center rounded-container bg-inverse outline-ring focus-visible:outline-2 focus-visible:outline-offset-2"
            controls
            playsinline
            <?= attributes([
              'aria-label' => $item['alt'],
              'poster'     => $item['poster'],
              'preload'    => $item['poster'] !== '' ? 'none' : 'metadata',
            ]); ?>
          >
            <source src="<?= e($item['src']); ?>" type="<?= e($item['mime']); ?>">
            <?php foreach ($item['tracks'] as $track): ?>
              <track<?= attributes($track + ['kind' => 'captions']); ?>>
            <?php endforeach; ?>
          </video>
        <?php else: ?>
          <img
            class="lightbox-media max-h-full max-w-full self-center rounded-container bg-media object-contain"
            src="<?= e($item['src']); ?>"
            alt="<?= e($item['alt']); ?>"
            loading="lazy"
          >
        <?php endif; ?>
        <?php if ($item['caption'] !== ''): ?>
          <figcaption class="lightbox-caption max-w-reading text-center wrap-anywhere"><?= e($item['caption']); ?></figcaption>
        <?php endif; ?>
      </figure>
    <?php endforeach; ?>
  </div>
  <?php if ($is_gallery): ?>
    <?php component('button', [
      'label'     => 'Next',
      'variant'   => 'secondary',
      'icon'      => 'chevron-right',
      'icon_only' => true,
      'class'     => 'js-lightbox-next',
    ]); ?>
  <?php endif; ?>
</div>
<?php if ($is_gallery): ?>
  <div class="lightbox-strip mx-auto flex max-w-full gap-related overflow-x-auto p-tight" role="group" aria-label="All items">
    <?php foreach ($items as $index => $item): ?>
      <?php $thumb = $item['thumb'] ?: ($item['type'] === 'video' ? $item['poster'] : $item['src']); ?>
      <button
        class="<?= e($strip_classes); ?>"
        type="button"
        aria-label="<?= e('Show item ' . ($index + 1) . ': ' . $item['alt']); ?>"
        aria-current="<?= $index === 0 ? 'true' : 'false'; ?>"
      >
        <?php if ($thumb !== ''): ?>
          <img class="size-full bg-media object-cover" src="<?= e($thumb); ?>" alt="" loading="lazy">
        <?php endif; ?>
        <?= $item['type'] === 'video' ? $play_mark : ''; ?>
      </button>
    <?php endforeach; ?>
  </div>
  <p class="sr-only js-lightbox-status" role="status"></p>
<?php endif; ?>
<?php $panel = ob_get_clean(); ?>
<?php if ($props['preview']): ?>
  <div class="<?= e(class_names('lightbox lightbox-preview grid h-112 rounded-container-lg bg-overlay-strong', $panel_classes, 'js-lightbox')); ?>" role="group" aria-label="<?= e($props['label']); ?>"><?= $panel; ?></div>
  <?php return; ?>
<?php endif; ?>
<?php if ($props['trigger'] !== []): ?>
  <?php component('button', array_merge($props['trigger'], [
    'class'      => class_names($props['trigger']['class'] ?? '', 'js-dialog-open'),
    'attributes' => $open_attributes + ($props['trigger']['attributes'] ?? []),
  ])); ?>
<?php elseif ($has_thumbnails): ?>
  <ul class="<?= e(class_names('lightbox-thumbs grid w-full gap-related', $is_gallery ? 'grid-cols-2 sm:grid-cols-4' : '', $props['class'])); ?>">
    <?php foreach ($items as $index => $item): ?>
      <?php $thumb = $item['thumb'] ?: ($item['type'] === 'video' ? $item['poster'] : $item['src']); ?>
      <li>
        <button
          class="<?= e($thumb_classes); ?>"
          type="button"
          aria-label="<?= e(($item['type'] === 'video' ? 'Open video: ' : 'Open image: ') . $item['alt']); ?>"
          data-lightbox-index="<?= $index; ?>"
          <?= attributes($open_attributes); ?>
        >
          <?php if ($thumb !== ''): ?>
            <img class="aspect-4/3 w-full object-cover" src="<?= e($thumb); ?>" alt="" loading="lazy">
          <?php else: ?>
            <span class="block aspect-4/3"></span>
          <?php endif; ?>
          <?= $item['type'] === 'video' ? $play_mark : ''; ?>
        </button>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
<dialog
  class="<?= e($dialog_classes); ?>"
  id="<?= e($props['id']); ?>"
  aria-label="<?= e($props['label']); ?>"
  data-close-on-backdrop
><?= $panel; ?></dialog>
