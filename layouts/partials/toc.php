<?php
/**
 * Partial:   toc
 * Purpose:   "On this page" links beside the content, from xl. Smaller screens do not show it.
 * Structure: <nav> > list, with one nested level. The browser marks the current section through :target-current.
 *            Browsers without it show the same links, unmarked.
 * Data:      The page sets $page_toc: a list of links with label, href and optional children (same shape).
 */
$toc_link_classes = 'text-sm [&:target-current]:border-primary [&:target-current]:text-strong';
?>
<nav class="toc sticky top-0 hidden h-screen overflow-y-auto py-section pr-gutter text-body [scroll-target-group:auto] xl:block" aria-labelledby="toc-title">
  <p class="toc-title mb-related border-l-2 border-transparent px-row-x text-sm font-medium text-strong" id="toc-title">On this page</p>
  <ul class="toc-list">
    <?php foreach ($page_toc as $toc_item): ?>
      <li>
        <?php component('link', [
          'label'   => $toc_item['label'],
          'href'    => $toc_item['href'],
          'variant' => 'nav',
          'class'   => $toc_link_classes,
        ]); ?>
        <?php if (!empty($toc_item['children'])): ?>
          <ul class="toc-sublist">
            <?php foreach ($toc_item['children'] as $toc_child): ?>
              <li>
                <?php component('link', [
                  'label'   => $toc_child['label'],
                  'href'    => $toc_child['href'],
                  'variant' => 'nav',
                  'class'   => class_names($toc_link_classes, 'pl-gutter'),
                ]); ?>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
</nav>
