<?php
/**
 * Component: nav-menu
 * Purpose:   Row of navigation links. An item with `items` opens a dropdown of links.
 * Structure: <nav> > <ul> > one link, or a <button> and a native popover with a list of links.
 *            Position, toggle and Escape come from popover.js and the browser. nav-menu.js closes it after a link.
 * Data:      See nav-menu.docs.php.
 */
$props = array_merge([
  'id'    => '',
  'label' => 'Main',
  'items' => [],
  'class' => '',
], $props);

$item_classes = 'px-row-x py-row-y-sm text-base font-medium text-strong hover:bg-hover pointer-coarse:py-row-y-md';

$trigger_classes = class_names(
  'nav-menu-trigger flex cursor-pointer aria-expanded:bg-hover aria-expanded:[&>svg]:rotate-180 items-center gap-related rounded-item outline-ring',
  'focus-visible:outline-2 focus-visible:outline-offset-2',
  $item_classes
);

// The chevron turns while its dropdown is open.
$chevron_classes = 'transition-transform duration-normal ease-move motion-reduce:transition-none';

$panel_classes = class_names(
  'nav-menu-panel fixed inset-auto max-h-[calc(100dvh-1rem)] min-w-48 max-w-[calc(100vw-1rem)] overflow-y-auto',
  'rounded-container border border-border-overlay bg-surface bg-clip-padding p-popover text-base shadow-popover',
  'opacity-0 open:opacity-100 starting:open:opacity-0',
  'transition-[opacity,overlay,display] transition-discrete duration-normal ease-exit open:ease-enter',
  'motion-reduce:transition-none js-nav-menu-panel js-popover'
);
?>
<nav class="<?= e(class_names('nav-menu', $props['class'])); ?>" aria-label="<?= e($props['label']); ?>">
  <ul class="nav-menu-list flex flex-wrap items-center gap-tight">
    <?php foreach ($props['items'] as $index => $item): ?>
      <li class="nav-menu-item">
        <?php if (empty($item['items'])): ?>
          <?php component('link', [
            'label'   => $item['label'],
            'href'    => $item['href'],
            'variant' => 'standalone',
            'current' => $item['current'] ?? false,
            'class'   => class_names('block', $item_classes),
          ]); ?>
        <?php else: ?>
          <?php $panel_id = $props['id'] . '-' . $index; ?>
          <button
            class="<?= e($trigger_classes); ?>"
            id="<?= e($panel_id); ?>-trigger"
            type="button"
            popovertarget="<?= e($panel_id); ?>"
            aria-expanded="false"
          >
            <?= e($item['label']); ?>
            <?php component('icon', ['name' => 'chevron-down', 'size' => 'sm', 'class' => $chevron_classes]); ?>
          </button>
          <div
            class="<?= e($panel_classes); ?>"
            id="<?= e($panel_id); ?>"
            tabindex="-1"
            data-side="bottom"
            data-align="start"
            popover
          >
            <ul class="grid gap-tight">
              <?php foreach ($item['items'] as $link): ?>
                <li>
                  <?php component('link', [
                    'label'   => $link['label'],
                    'href'    => $link['href'],
                    'variant' => 'standalone',
                    'current' => $link['current'] ?? false,
                    'class'   => 'block px-row-x py-row-y-sm hover:bg-hover pointer-coarse:py-row-y-md',
                  ]); ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
</nav>
