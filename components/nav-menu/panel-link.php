<?php
/**
 * One link in a nav-menu panel. Included by nav-menu.php, once per link.
 * Data: $link => label and href, plus optional icon, description, badge (badge props), current and image.
 * With an image, data-picture ties the link to its picture beside the list. See nav-menu.js.
 * A link with only a label stays one plain row. An icon beside a description sits in a tile, as tall as both lines.
 */
$has_description = ($link['description'] ?? '') !== '';
$is_plain        = !$has_description && empty($link['icon']) && empty($link['badge']);
$is_current      = $link['current'] ?? false;
$picture         = ['data-picture' => $link['image'] ?? ''];

if ($is_plain) {
  component('link', [
    'label'      => $link['label'],
    'href'       => $link['href'],
    'variant'    => 'standalone',
    'current'    => $is_current,
    'class'      => 'block px-row-x py-row-y-sm data-active:bg-selected hover:bg-hover pointer-coarse:py-row-y-md',
    'attributes' => $picture,
  ]);
  return;
}

$link_classes = class_names(
  'nav-menu-link group/link flex gap-inset rounded-item px-row-x py-row-y-sm outline-ring data-active:bg-selected',
  'hover:bg-hover',
  'focus-visible:outline-2 focus-visible:-outline-offset-2 pointer-coarse:py-row-y-md',
  $has_description ? 'items-start' : 'items-center'
);
$tile_classes = class_names(
  'nav-menu-link-icon flex size-control-md shrink-0 items-center justify-center rounded-control border',
  'border-border-overlay bg-surface bg-clip-padding text-strong'
);
?>
<a class="<?= e($link_classes); ?>" href="<?= e($link['href']); ?>"<?= attributes(['aria-current' => $is_current ? 'page' : ''] + $picture); ?>>
  <?php if (!empty($link['icon']) && $has_description): ?>
    <span class="<?= e($tile_classes); ?>"><?php component('icon', ['name' => $link['icon'], 'size' => 'sm']); ?></span>
  <?php elseif (!empty($link['icon'])): ?>
    <?php component('icon', ['name' => $link['icon'], 'size' => 'sm', 'class' => $is_current ? '' : 'opacity-60']); ?>
  <?php endif; ?>
  <span class="nav-menu-link-text grid min-w-0">
    <span class="nav-menu-link-label flex flex-wrap items-center gap-x-related font-medium text-strong">
      <?= e($link['label']); ?>
      <?php if (!empty($link['badge'])): ?>
        <?php component('badge', $link['badge'] + ['variant' => 'info', 'class' => '-my-0.5']); ?>
      <?php endif; ?>
    </span>
    <?php if ($has_description): ?>
      <?php // Muted text is too light on the hover fill. ?>
      <span class="nav-menu-link-description text-sm text-muted group-hover/link:text-body"><?= e($link['description']); ?></span>
    <?php endif; ?>
  </span>
</a>
