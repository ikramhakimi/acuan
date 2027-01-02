<?php
$head_title   = ($page_title ?? 'Docs') . ' | Acuan design system';
$head_noindex = true;

$nav_paths = [
  'Overview'    => [
    'docs'             => 'Getting started',
    'docs/overview'    => 'Design system',
    'docs/showcase'    => 'Showcase',
    'docs/studio'      => 'Studio',
    'docs/studio/glow' => 'Studio: Glow',
  ],
  'Foundations' => ['docs/foundations' => 'Overview'],
  'Components'  => ['docs/components' => 'Overview'],
  'Blocks'      => ['docs/blocks' => 'Overview'],
];

// Topics without a group sit beside Overview. The others fold in sections, like the components.
$foundation_sections = [];
foreach (foundation_groups() as $group => $topics) {
  $links = [];
  foreach ($topics as $slug => $topic) {
    $path = 'docs/foundations/' . $slug;

    if ($group === '') {
      $nav_paths['Foundations'][$path] = $topic['title'];
      continue;
    }

    $links[] = [
      'label'   => $topic['title'],
      'href'    => url($path),
      'variant' => 'nav-subtle',
      'icon'    => $topic['icon'],
      'current' => ($page_current ?? '') === $path,
    ];
  }

  if ($links !== []) {
    $foundation_sections[] = ['title' => $group, 'links' => $links];
  }
}

$component_sections = [];
foreach (grouped_component_docs() as $group => $items) {
  $links = [];
  foreach ($items as $name => $item) {
    $path    = 'docs/components/' . $name;
    $links[] = [
      'label'   => $item['title'],
      'href'    => url($path),
      'variant' => 'nav-subtle',
      'icon'    => $item['icon'],
      'current' => ($page_current ?? '') === $path,
    ];
  }
  $component_sections[] = ['title' => $group, 'links' => $links];
}

$block_sections = [];
foreach (block_groups() as $group_slug => $group) {
  $links = [];
  foreach ($group['blocks'] as $name => $block) {
    $path    = 'docs/blocks/' . $group_slug . '/' . $name;
    $links[] = [
      'label'   => $block['title'],
      'href'    => url($path),
      'variant' => 'nav-subtle',
      'current' => ($page_current ?? '') === $path,
    ];
  }
  $block_sections[] = ['title' => $group['title'], 'links' => $links];
}

$nav_sections = [
  'Foundations' => $foundation_sections,
  'Components'  => $component_sections,
  'Blocks'      => $block_sections,
];

$nav_groups = [];
foreach ($nav_paths as $group => $paths) {
  $links = [];
  foreach ($paths as $path => $label) {
    $links[] = [
      'label'   => $label,
      'href'    => url($path),
      'variant' => 'nav-subtle',
      'current' => ($page_current ?? '') === $path,
    ];
  }
  $nav_groups[] = [
    'title'    => $group,
    'links'    => $links,
    'sections' => $nav_sections[$group] ?? [],
  ];
}

$sidebar = [
  'id'     => 'docs-nav',
  'label'  => 'Documentation',
  'brand'  => 'Acuan',
  'href'   => url(),
  'finder' => 'Find a page',
  'groups' => $nav_groups,
];

// The content is centered beside the menu. With $page_toc, it is centered together with "On this page" from xl.
// $page_width and $page_gutter are the width and side padding classes of the content, for a page that needs more room.
$page_toc        = $page_toc ?? [];
$page_width      = $page_width ?? 'max-w-content';
$page_gutter     = $page_gutter ?? 'px-gutter lg:px-gutter-lg';
$content_classes = class_names(
  'docs-content min-w-0',
  $page_toc !== [] ? 'xl:grid xl:grid-cols-[minmax(0,var(--container-content))_15rem] xl:justify-center' : ''
);
?>
<!doctype html>
<html class="scrollbar-thin scrollbar-thumb-border pointer-fine:not-hover:scrollbar-thumb-transparent" lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body class="docs-body min-h-screen bg-surface font-sans text-base text-body has-[dialog:modal]:overflow-hidden has-[dialog:modal]:pr-(--scrollbar-width) lg:grid lg:grid-cols-[16rem_minmax(0,1fr)]">
  <?php include __DIR__ . '/partials/skip-link.php'; ?>
  <?php include __DIR__ . '/partials/sidebar.php'; ?>
  <div class="<?= e($content_classes); ?>">
    <main class="docs-main mx-auto w-full min-w-0 <?= e($page_width); ?> <?= e($page_gutter); ?> py-section outline-hidden" id="main" tabindex="-1">
      <?= $content; ?>
    </main>
    <?php if ($page_toc !== []): ?>
      <?php include __DIR__ . '/partials/toc.php'; ?>
    <?php endif; ?>
  </div>
  <?php component('toast'); ?>
  <?php if (is_local_request()): ?>
    <?php include __DIR__ . '/partials/site/font-switcher.php'; ?>
  <?php endif; ?>
</body>
</html>
