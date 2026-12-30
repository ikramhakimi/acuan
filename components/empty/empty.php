<?php
/**
 * Component: empty
 * Purpose:   Fills the place of content that is not there yet, and says what to do next.
 * Structure: Centered wrapper > header (icon or media, title, description), content, actions.
 *            Empty parts are not rendered.
 * Data:      See empty.docs.php. `media` and `content` are raw HTML: escape dynamic values with e().
 */
$props = array_merge([
  'title'         => '',
  'heading_level' => 3,
  'description'   => '',
  'icon'          => '',
  'media'         => '',
  'content'       => '',
  'actions'       => [],
  'variant'       => 'plain',
  'class'         => '',
  'attributes'    => [],
], $props);

$variants = [
  'plain'   => '',
  'outline' => 'border border-dashed border-border',
  'muted'   => 'bg-muted',
];

// The icon tile needs a fill that differs from the surface behind it.
$icon_variants = [
  'plain'   => 'bg-muted',
  'outline' => 'bg-muted',
  'muted'   => 'border border-border bg-surface',
];

$classes = class_names(
  'empty flex w-full min-w-0 flex-col items-center justify-center gap-group rounded-container px-container py-section',
  'text-center text-base text-balance text-body',
  variant($variants, $props['variant']),
  $props['class']
);

$icon_classes = class_names(
  'empty-icon flex size-control-lg items-center justify-center rounded-container text-strong',
  variant($icon_variants, $props['variant'])
);

$has_media     = $props['media'] !== '' || $props['icon'] !== '';
$has_header    = $has_media || $props['title'] !== '' || $props['description'] !== '';
$title_classes = 'empty-title text-lg font-semibold text-strong';
?>
<div class="<?= e($classes); ?>"<?= attributes($props['attributes']); ?>>
  <?php if ($has_header): ?>
    <div class="empty-header flex w-full max-w-narrow flex-col items-center gap-tight">
      <?php if ($has_media): ?>
        <div class="empty-media mb-related flex max-w-full shrink-0 items-center justify-center">
          <?php if ($props['media'] !== ''): ?>
            <?= $props['media']; ?>
          <?php else: ?>
            <span class="<?= e($icon_classes); ?>">
              <?php component('icon', ['name' => $props['icon'], 'size' => 'lg']); ?>
            </span>
          <?php endif; ?>
        </div>
      <?php endif; ?>
      <?php if ($props['title'] !== '' && $props['heading_level'] === 2): ?>
        <h2 class="<?= e($title_classes); ?>"><?= e($props['title']); ?></h2>
      <?php elseif ($props['title'] !== '' && $props['heading_level'] === 4): ?>
        <h4 class="<?= e($title_classes); ?>"><?= e($props['title']); ?></h4>
      <?php elseif ($props['title'] !== ''): ?>
        <h3 class="<?= e($title_classes); ?>"><?= e($props['title']); ?></h3>
      <?php endif; ?>
      <?php if ($props['description'] !== ''): ?>
        <p class="empty-description leading-content"><?= e($props['description']); ?></p>
      <?php endif; ?>
    </div>
  <?php endif; ?>
  <?php if ($props['content'] !== ''): ?>
    <div class="empty-content w-full max-w-narrow min-w-0"><?= $props['content']; ?></div>
  <?php endif; ?>
  <?php if ($props['actions'] !== []): ?>
    <div class="empty-actions flex flex-wrap justify-center gap-related">
      <?php foreach ($props['actions'] as $action): ?>
        <?php component('button', $action); ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
