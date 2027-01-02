<?php
/**
 * Component: nav-menu
 * Purpose:   Row of navigation links. An item with `items` opens a dropdown of links, and one with `columns` a panel.
 * Structure: <nav> > <ul> > one link, or a <button> and a native popover with a list of links.
 *            Links with an image show it beside the list. nav-menu.js changes it with the link.
 *            A panel has one list per column, then an optional featured card and footer. Links are in panel-link.php.
 *            Position, toggle and Escape come from popover.js and the browser. nav-menu.js closes it after a link.
 * Data:      See nav-menu.docs.php.
 */
$props = array_merge([
  'id'    => '',
  'label' => 'Main',
  'items' => [],
  'class' => '',
], $props);

$item_classes = 'px-row-x py-row-y-sm text-base text-strong hover:bg-hover pointer-coarse:py-row-y-md';

$trigger_classes = class_names(
  'nav-menu-trigger flex cursor-pointer aria-expanded:bg-hover aria-expanded:[&>svg]:rotate-180 items-center gap-related rounded-item outline-ring',
  'focus-visible:outline-2 focus-visible:outline-offset-2',
  $item_classes
);

// The chevron turns while its dropdown is open.
$chevron_classes = 'transition-transform duration-normal ease-move motion-reduce:transition-none';

$panel_classes = class_names(
  'nav-menu-panel fixed inset-auto max-h-[calc(100dvh-1rem)] min-w-48 max-w-[calc(100vw-1rem)] overflow-y-auto',
  'rounded-container border border-border-overlay bg-surface bg-clip-padding text-base shadow-popover outline-none',
  'opacity-0 open:opacity-100 starting:open:opacity-0',
  'transition-[opacity,overlay,display] transition-discrete duration-normal ease-exit open:ease-enter',
  'motion-reduce:transition-none js-nav-menu-panel js-popover'
);

// Each column, and the featured card, takes one cell. A panel wider than the window shrinks, and folds to two columns.
$panel_widths = [
  '1' => 'w-80',
  '2' => 'w-xl',
  '3' => 'w-3xl',
  '4' => 'w-5xl',
  '5' => 'w-7xl',
];
$panel_grids = [
  '1' => 'grid-cols-1',
  '2' => 'grid-cols-2',
  '3' => 'grid-cols-2 md:grid-cols-3',
  '4' => 'grid-cols-2 lg:grid-cols-4',
  '5' => 'grid-cols-2 lg:grid-cols-5',
];

$featured_classes = class_names(
  'nav-menu-featured group/featured flex min-w-0 flex-col overflow-hidden rounded-control bg-muted outline-ring',
  'hover:bg-hover focus-visible:outline-2 focus-visible:-outline-offset-2'
);
$footer_link_classes = class_names(
  'nav-menu-footer-link flex items-center gap-related rounded-item px-row-x py-row-y-sm font-medium text-strong',
  'outline-ring hover:bg-hover focus-visible:outline-2 focus-visible:-outline-offset-2 pointer-coarse:py-row-y-md'
);
?>
<nav class="<?= e(class_names('nav-menu', $props['class'])); ?>" aria-label="<?= e($props['label']); ?>">
  <ul class="nav-menu-list flex flex-wrap items-center gap-tight">
    <?php foreach ($props['items'] as $index => $item): ?>
      <li class="nav-menu-item">
        <?php if (empty($item['items']) && empty($item['columns'])): ?>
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
          <?php
          $columns    = $item['columns'] ?? [['items' => $item['items'] ?? []]];
          $featured   = $item['featured'] ?? [];
          $footer     = $item['footer'] ?? [];
          $is_wide    = !empty($item['columns']) || $featured !== [] || $footer !== [];
          $pictures   = array_values(array_unique(array_filter(array_column($item['items'] ?? [], 'image'))));
          $has_media  = !$is_wide && $pictures !== [];
          $cell_count = (string) min(5, count($columns) + ($featured === [] ? 0 : 1));
          ?>
          <div
            class="<?= e(class_names($panel_classes, $is_wide ? variant($panel_widths, $cell_count) : 'p-popover', $has_media ? 'sm:w-2xl' : '')); ?>"
            id="<?= e($panel_id); ?>"
            tabindex="-1"
            data-side="bottom"
            data-align="<?= e($item['align'] ?? 'start'); ?>"
            popover
          >
            <?php if ($has_media): ?>
              <div class="nav-menu-preview grid gap-related sm:grid-cols-5 js-nav-menu-preview">
                <ul class="nav-menu-links grid content-start gap-tight sm:col-span-2">
                  <?php foreach ($item['items'] as $link): ?>
                    <li><?php include __DIR__ . '/panel-link.php'; ?></li>
                  <?php endforeach; ?>
                </ul>
                <?php // The pictures lie on top of each other. They repeat the links, so screen readers skip them. ?>
                <div class="nav-menu-pictures relative min-h-72 overflow-hidden rounded-item bg-media max-sm:hidden sm:col-span-3" aria-hidden="true">
                  <?php foreach ($pictures as $picture_index => $image): ?>
                    <img
                      class="nav-menu-picture absolute inset-0 size-full object-cover opacity-0 transition-opacity duration-slow ease-move data-active:opacity-100 motion-reduce:transition-none js-nav-menu-picture"
                      src="<?= e($image); ?>"
                      alt=""
                      loading="lazy"
                      <?= attributes(['data-picture' => $image, 'data-active' => $picture_index === 0]); ?>
                    >
                  <?php endforeach; ?>
                </div>
              </div>
            <?php elseif (!$is_wide): ?>
              <ul class="nav-menu-links grid gap-tight">
                <?php foreach ($item['items'] as $link): ?>
                  <li><?php include __DIR__ . '/panel-link.php'; ?></li>
                <?php endforeach; ?>
              </ul>
            <?php else: ?>
              <div class="<?= e(class_names('nav-menu-columns grid gap-related p-related', variant($panel_grids, $cell_count))); ?>">
                <?php foreach ($columns as $column_index => $column): ?>
                  <?php
                  $has_title = ($column['title'] ?? '') !== '';
                  $title_id  = $panel_id . '-column-' . $column_index;
                  ?>
                  <div class="nav-menu-column min-w-0">
                    <?php if ($has_title): ?>
                      <p class="nav-menu-column-title px-row-x py-row-y-sm text-sm font-medium text-muted" id="<?= e($title_id); ?>">
                        <?= e($column['title']); ?>
                      </p>
                    <?php endif; ?>
                    <ul class="nav-menu-links grid gap-tight"<?= attributes(['aria-labelledby' => $has_title ? $title_id : '']); ?>>
                      <?php foreach ($column['items'] as $link): ?>
                        <li><?php include __DIR__ . '/panel-link.php'; ?></li>
                      <?php endforeach; ?>
                    </ul>
                  </div>
                <?php endforeach; ?>
                <?php if ($featured !== []): ?>
                  <a class="<?= e($featured_classes); ?>" href="<?= e($featured['href']); ?>">
                    <?php if (!empty($featured['image'])): ?>
                      <?php // Fills the height that the columns leave. The image adds no height of its own. ?>
                      <span class="nav-menu-featured-media relative block min-h-32 flex-1 overflow-hidden bg-media">
                        <img
                          class="nav-menu-featured-image absolute inset-0 size-full object-cover"
                          src="<?= e($featured['image']); ?>"
                          alt=""
                          loading="lazy"
                        >
                      </span>
                    <?php endif; ?>
                    <span class="nav-menu-featured-content grid gap-tight p-inset">
                      <span class="nav-menu-featured-title font-medium text-strong group-hover/featured:underline underline-offset-4">
                        <?= e($featured['title']); ?>
                      </span>
                      <?php if (($featured['description'] ?? '') !== ''): ?>
                        <span class="nav-menu-featured-description text-sm text-body"><?= e($featured['description']); ?></span>
                      <?php endif; ?>
                    </span>
                  </a>
                <?php endif; ?>
              </div>
              <?php if ($footer !== []): ?>
                <ul class="nav-menu-footer flex flex-wrap gap-tight border-t border-border bg-muted p-related">
                  <?php foreach ($footer as $link): ?>
                    <li>
                      <a class="<?= e($footer_link_classes); ?>" href="<?= e($link['href']); ?>">
                        <?php if (!empty($link['icon'])): ?>
                          <?php component('icon', ['name' => $link['icon'], 'size' => 'sm', 'class' => 'opacity-60']); ?>
                        <?php endif; ?>
                        <?= e($link['label']); ?>
                      </a>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
</nav>
