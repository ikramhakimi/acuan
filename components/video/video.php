<?php
/**
 * Component: video
 * Purpose:   Video file in the browser's own player, with a poster, captions and a fixed ratio.
 * Structure: <figure> > <video> (source, tracks), <figcaption>.
 * Data:      See video.docs.php. Inside a dialog or lightbox, dialog.js pauses it on close.
 */
$props = array_merge([
  'src'        => '',
  'type'       => 'video/mp4',
  'label'      => '',
  'poster'     => '',
  'tracks'     => [],
  'caption'    => '',
  'ratio'      => 'video',
  'fit'        => 'contain',
  'variant'    => 'default',
  'class'      => '',
  'attributes' => [],
], $props);

$ratios = [
  'video'    => 'aspect-video',
  'auto'     => 'h-auto',
  'photo'    => 'aspect-4/3',
  'square'   => 'aspect-square',
  'portrait' => 'aspect-9/16',
];

$fits = [
  'contain' => 'object-contain',
  'cover'   => 'object-cover',
];

$variants = [
  'default' => 'rounded-container',
  'flush'   => '',
];

$video_classes = class_names(
  'video-media block w-full bg-inverse outline-ring focus-visible:outline-2 focus-visible:outline-offset-2',
  variant($ratios, $props['ratio']),
  variant($fits, $props['fit']),
  variant($variants, $props['variant'])
);

// With a poster there is something to show, so nothing loads until the video plays.
$video_attributes = $props['attributes'] + [
  'aria-label'  => $props['label'],
  'poster'      => $props['poster'],
  'preload'     => $props['poster'] !== '' ? 'none' : 'metadata',
  'controls'    => true,
  'playsinline' => true,
];
?>
<figure class="<?= e(class_names('video grid w-full gap-related', $props['class'])); ?>">
  <video class="<?= e($video_classes); ?>"<?= attributes($video_attributes); ?>>
    <source src="<?= e($props['src']); ?>" type="<?= e($props['type']); ?>">
    <?php foreach ($props['tracks'] as $track): ?>
      <track<?= attributes($track + ['kind' => 'captions']); ?>>
    <?php endforeach; ?>
  </video>
  <?php if ($props['caption'] !== ''): ?>
    <figcaption class="video-caption text-hint text-muted"><?= e($props['caption']); ?></figcaption>
  <?php endif; ?>
</figure>
