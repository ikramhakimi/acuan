<?php
/**
 * Component: image
 * Purpose:   Image with a fixed ratio, rounded corners, a thin edge and an optional caption.
 * Structure: <figure> > <img>, <figcaption>. The media background shows through a cut-out picture, and while the file
 *            loads.
 *            The edge is overlay-border from styles/app.css. It is drawn on the picture and takes no space.
 * Data:      See image.docs.php.
 */
$props = array_merge([
  'src'        => '',
  'alt'        => '',
  'caption'    => '',
  'ratio'      => 'auto',
  'fit'        => 'cover',
  'variant'    => 'default',
  'class'      => '',
  'attributes' => [],
], $props);

$ratios = [
  'auto'     => 'h-auto',
  'video'    => 'aspect-video',
  'photo'    => 'aspect-4/3',
  'square'   => 'aspect-square',
  'portrait' => 'aspect-3/4',
];

$fits = [
  'cover'   => 'object-cover',
  'contain' => 'object-contain',
];

$variants = [
  'default' => 'rounded-container overlay-border',
  'flush'   => '',
];

$image_classes = class_names(
  'image-media block w-full bg-media',
  variant($ratios, $props['ratio']),
  variant($fits, $props['fit']),
  variant($variants, $props['variant'])
);

$image_attributes = $props['attributes'] + ['loading' => 'lazy', 'decoding' => 'async'];
?>
<figure class="<?= e(class_names('image grid w-full gap-related', $props['class'])); ?>">
  <img
    class="<?= e($image_classes); ?>"
    src="<?= e($props['src']); ?>"
    alt="<?= e($props['alt']); ?>"
    <?= attributes($image_attributes); ?>
  >
  <?php if ($props['caption'] !== ''): ?>
    <figcaption class="image-caption text-hint text-muted"><?= e($props['caption']); ?></figcaption>
  <?php endif; ?>
</figure>
