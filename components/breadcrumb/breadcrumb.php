<?php
/**
 * Component: breadcrumb
 * Purpose:   Shows where a page sits in the site, with links to the pages above it.
 * Structure: <nav> > <ol> > one <li> per page. The last one is the current page: plain text, cut off when it is too long.
 *            An item without href is plain text too, for a level that has no page.
 * Data:      See breadcrumb.docs.php.
 */
$props = array_merge([
  'items' => [],
  'label' => 'Breadcrumb',
  'class' => '',
], $props);

$items      = array_values($props['items']);
$last_index = count($items) - 1;
?>
<nav class="<?= e(class_names('breadcrumb w-full min-w-0 text-sm text-body', $props['class'])); ?>" aria-label="<?= e($props['label']); ?>">
  <ol class="breadcrumb-list flex min-w-0 items-center gap-tight">
    <?php foreach ($items as $index => $item): ?>
      <?php $item += ['label' => '', 'href' => '']; ?>
      <?php if ($index === $last_index): ?>
        <li class="breadcrumb-item min-w-0">
          <span class="breadcrumb-current block truncate font-medium text-strong" aria-current="page"><?= e($item['label']); ?></span>
        </li>
      <?php else: ?>
        <li class="breadcrumb-item flex shrink-0 items-center gap-tight">
          <?php if ($item['href'] !== ''): ?>
            <?php component('link', [
              'label'   => $item['label'],
              'href'    => $item['href'],
              'variant' => 'standalone',
              'class'   => 'relative pointer-coarse:after:absolute pointer-coarse:after:-inset-y-3 pointer-coarse:after:inset-x-0',
            ]); ?>
          <?php else: ?>
            <span><?= e($item['label']); ?></span>
          <?php endif; ?>
          <?php component('icon', ['name' => 'chevron-right', 'size' => 'sm', 'class' => 'breadcrumb-separator text-muted']); ?>
        </li>
      <?php endif; ?>
    <?php endforeach; ?>
  </ol>
</nav>
