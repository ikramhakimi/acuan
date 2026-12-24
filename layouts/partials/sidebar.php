<?php
/**
 * Partial:   sidebar
 * Purpose:   Main navigation for the docs and dashboard layouts.
 * Structure: Small screens show a bar with a Menu button that opens the navigation as a native popover,
 *            so Escape, outside clicks and focus return work without JavaScript. From lg it is a fixed column.
 * Data:      The layout sets $sidebar: id (connects the Menu button to the navigation), label (name of the
 *            navigation for screen readers), brand, href (brand link) and groups (optional title, and links
 *            that take link props).
 */
$sidebar_classes = class_names(
  'sidebar border-b border-border bg-surface',
  'scrollbar-thin scrollbar-thumb-transparent hover:scrollbar-thumb-border has-focus-visible:scrollbar-thumb-border',
  'lg:sticky lg:top-0 lg:h-screen lg:overflow-y-auto lg:border-r lg:border-b-0'
);

$nav_classes = class_names(
  'sidebar-nav fixed inset-y-0 right-auto left-0 h-full w-72 max-w-full overflow-y-auto border-r border-border',
  'bg-surface p-gutter text-strong shadow-modal backdrop:bg-overlay',
  'scrollbar-thin scrollbar-thumb-border',
  'lg:static lg:block lg:h-auto lg:w-auto lg:overflow-visible lg:border-r-0 lg:pt-0 lg:shadow-none'
);
?>
<header class="<?= e($sidebar_classes); ?>">
  <div class="sidebar-bar flex h-16 items-center justify-between gap-item px-gutter">
    <?php component('link', [
      'label'   => $sidebar['brand'],
      'href'    => $sidebar['href'],
      'variant' => 'standalone',
      'class'   => 'font-semibold text-strong',
    ]); ?>
    <?php component('button', [
      'label'      => 'Menu',
      'variant'    => 'secondary',
      'icon'       => 'menu',
      'class'      => 'lg:hidden',
      'attributes' => ['popovertarget' => $sidebar['id']],
    ]); ?>
  </div>
  <nav class="<?= e($nav_classes); ?>" id="<?= e($sidebar['id']); ?>" aria-label="<?= e($sidebar['label']); ?>" popover>
    <?php component('button', [
      'label'      => 'Close menu',
      'variant'    => 'ghost',
      'icon'       => 'x',
      'icon_only'  => true,
      'class'      => 'mb-item lg:hidden',
      'attributes' => ['popovertarget' => $sidebar['id'], 'popovertargetaction' => 'hide'],
    ]); ?>
    <div class="sidebar-groups grid gap-group">
      <?php foreach ($sidebar['groups'] as $group): ?>
        <div class="sidebar-group">
          <?php if (!empty($group['title'])): ?>
            <p class="sidebar-title mb-related text-sm font-medium text-body"><?= e($group['title']); ?></p>
          <?php endif; ?>
          <ul class="sidebar-list grid text-sm">
            <?php foreach ($group['links'] as $link): ?>
              <li><?php component('link', ['variant' => 'nav'] + $link); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>
  </nav>
</header>
