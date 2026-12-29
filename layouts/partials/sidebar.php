<?php
/**
 * Partial:   sidebar
 * Purpose:   Main navigation for the docs and dashboard layouts.
 * Structure: Small screens show a bar with a Menu button that opens the navigation as a native popover,
 *            so Escape, outside clicks and focus return work without JavaScript. From lg it is a fixed column.
 * Data:      The layout sets $sidebar: id (connects the Menu button to the navigation), label (name of the
 *            navigation for screen readers), brand, href (brand link) and groups.
 *            A group has links (link props), or sections that each have a title and links.
 *            A group with a title folds, as do sections. Only one per level is open at a time, because
 *            <details> elements with the same name close each other. Those with the current page start open.
 *            Optional finder is the label of a field that filters the links by name. It needs sidebar.js.
 */
$sidebar_classes = class_names(
  'sidebar border-b border-border bg-surface',
  'scrollbar-thin scrollbar-thumb-transparent hover:scrollbar-thumb-border has-focus-visible:scrollbar-thumb-border',
  'lg:sticky lg:top-0 lg:h-screen lg:overflow-y-auto lg:border-b-0'
);

$nav_classes = class_names(
  'sidebar-nav fixed inset-y-0 right-auto left-0 h-full w-72 max-w-full overflow-y-auto border-r',
  'border-border-overlay bg-surface bg-clip-padding p-gutter text-strong shadow-modal backdrop:bg-overlay',
  'scrollbar-thin scrollbar-thumb-border',
  'lg:static lg:block lg:h-auto lg:w-auto lg:overflow-visible lg:border-r-0 lg:pt-0 lg:shadow-none',
  'js-sidebar-nav'
);

$has_current = fn (array $links): bool => in_array(true, array_column($links, 'current'), true);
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
    <?php if (!empty($sidebar['finder'])): ?>
      <?php component('input-group', [
        'label'      => $sidebar['finder'],
        'id'         => $sidebar['id'] . '-finder',
        'type'       => 'search',
        'start'      => [['icon' => 'search']],
        'class'      => 'sidebar-finder mb-item [&>.field-label]:sr-only noscript:hidden js-sidebar-finder',
        'attributes' => ['placeholder' => $sidebar['finder'], 'autocomplete' => 'off', 'spellcheck' => 'false'],
      ]); ?>
      <p class="sidebar-status text-sm text-body js-sidebar-status" role="status"></p>
    <?php endif; ?>
    <?php // Rows reach past the text on both sides, so chevrons line up with the brand. Each level starts at its title's text. ?>
    <div class="sidebar-groups -mx-row-x grid">
      <?php foreach ($sidebar['groups'] as $group): ?>
        <?php if (empty($group['title'])): ?>
          <ul class="sidebar-list mx-row-x grid text-sm">
            <?php foreach ($group['links'] as $link): ?>
              <li><?php component('link', $link + ['variant' => 'nav']); ?></li>
            <?php endforeach; ?>
          </ul>
          <?php continue; ?>
        <?php endif; ?>
        <?php
        $sections    = $group['sections'] ?? [];
        $group_links = array_merge($group['links'] ?? [], ...array_column($sections, 'links'));
        $summary     = [
          'title'         => $group['title'],
          'count'         => count($group_links),
          'class'         => 'text-base',
          'chevron_class' => 'group-open/nav:rotate-90',
          'count_class'   => 'group-open/nav:hidden',
        ];
        ?>
        <details class="sidebar-group group/nav" name="<?= e($sidebar['id']); ?>-groups"<?= attributes(['open' => $has_current($group_links)]); ?>>
          <?php include __DIR__ . '/sidebar-summary.php'; ?>
          <?php if (!empty($group['links'])): ?>
            <ul class="sidebar-list grid text-sm">
              <?php foreach ($group['links'] as $link): ?>
                <li><?php component('link', $link + ['variant' => 'nav', 'class' => 'pl-9']); ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
          <?php if ($sections !== []): ?>
            <div class="sidebar-sections">
              <?php foreach ($sections as $section): ?>
                <?php
                $summary = [
                  'title'         => $section['title'],
                  'count'         => count($section['links']),
                  'class'         => 'pl-9 text-sm',
                  'chevron_class' => 'group-open/section:rotate-90',
                  'count_class'   => 'group-open/section:hidden',
                ];
                ?>
                <details class="sidebar-section group/section" name="<?= e($sidebar['id']); ?>-sections"<?= attributes(['open' => $has_current($section['links'])]); ?>>
                  <?php include __DIR__ . '/sidebar-summary.php'; ?>
                  <ul class="sidebar-list grid text-sm">
                    <?php foreach ($section['links'] as $link): ?>
                      <li><?php component('link', $link + ['variant' => 'nav', 'class' => 'pl-15']); ?></li>
                    <?php endforeach; ?>
                  </ul>
                </details>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </details>
      <?php endforeach; ?>
    </div>
  </nav>
</header>
