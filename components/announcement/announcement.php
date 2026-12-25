<?php
/**
 * Component: announcement
 * Purpose:   One line of news for the whole site, in a strip across the top of the page.
 * Structure: <section> across the screen > container as wide as the page > message with an optional link,
 *            and an optional dismiss button.
 * Data:      See announcement.docs.php. The dismiss button uses the hooks and behaviour of alert.js.
 */
$props = array_merge([
  'message'     => '',
  'link'        => [],
  'label'       => 'Announcement',
  'dismissible' => false,
  'class'       => '',
], $props);

$classes = class_names(
  'announcement w-full border-b border-info-border bg-info-subtle text-base text-info',
  $props['class'],
  'js-alert'
);

$dismiss_classes = class_names(
  'announcement-dismiss relative -my-tight shrink-0 cursor-pointer rounded-control px-related py-tight font-medium',
  'underline outline-ring focus-visible:outline-2 pointer-coarse:after:absolute pointer-coarse:after:-inset-2',
  'js-alert-dismiss'
);
?>
<section class="<?= e($classes); ?>" aria-label="<?= e($props['label']); ?>">
  <div class="announcement-container mx-auto flex w-full max-w-page items-start justify-between gap-item px-gutter py-row-y-md">
    <p class="announcement-message min-w-0">
      <?= e($props['message']); ?>
      <?php if ($props['link'] !== []): ?>
        <?php component('link', $props['link'] + ['class' => 'announcement-link font-medium']); ?>
      <?php endif; ?>
    </p>
    <?php if ($props['dismissible']): ?>
      <button class="<?= e($dismiss_classes); ?>" type="button">Dismiss</button>
    <?php endif; ?>
  </div>
</section>
