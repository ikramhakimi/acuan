<?php
$head_title   = ($page_title ?? 'Docs') . ' | Acuan design system';
$head_noindex = true;

$nav_paths = [
  'Overview'    => ['docs' => 'Getting started', 'docs/overview' => 'Design system'],
  'Foundations' => ['docs/foundations' => 'Overview'],
  'Components'  => [],
];

foreach (foundation_docs() as $slug => $foundation_doc) {
  $nav_paths['Foundations']['docs/foundations/' . $slug] = $foundation_doc['title'];
}

foreach (component_docs() as $name => $component_doc) {
  $nav_paths['Components']['docs/components/' . $name] = $component_doc['title'];
}

$nav_groups = [];
foreach ($nav_paths as $group => $paths) {
  $links = [];
  foreach ($paths as $path => $label) {
    $links[] = ['label' => $label, 'href' => url($path), 'current' => ($page_current ?? '') === $path];
  }
  $nav_groups[] = ['title' => $group, 'links' => $links];
}

$sidebar = [
  'id'     => 'docs-nav',
  'label'  => 'Documentation',
  'brand'  => 'Acuan',
  'href'   => url(),
  'groups' => $nav_groups,
];

// A page that sets $page_toc gets a third column with "On this page" from xl.
$page_toc     = $page_toc ?? [];
$body_columns = $page_toc === []
  ? 'lg:grid-cols-[16rem_minmax(0,1fr)]'
  : 'lg:grid-cols-[16rem_minmax(0,1fr)] xl:grid-cols-[16rem_minmax(0,var(--container-content))_15rem]';
?>
<!doctype html>
<html class="scrollbar-thin scrollbar-thumb-border pointer-fine:not-hover:scrollbar-thumb-transparent" lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body class="docs-body min-h-screen bg-white font-sans text-base text-body has-[dialog:modal]:overflow-hidden lg:grid <?= e($body_columns); ?>">
  <?php include __DIR__ . '/partials/skip-link.php'; ?>
  <?php include __DIR__ . '/partials/sidebar.php'; ?>
  <main class="docs-main w-full min-w-0 max-w-content px-gutter py-section outline-hidden lg:px-gutter-lg" id="main" tabindex="-1">
    <?= $content; ?>
  </main>
  <?php if ($page_toc !== []): ?>
    <?php include __DIR__ . '/partials/toc.php'; ?>
  <?php endif; ?>
</body>
</html>
