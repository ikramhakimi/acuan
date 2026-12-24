<?php
$head_title   = ($page_title ?? 'Dashboard') . ' | Acuan';
$head_noindex = true;

// Add dashboard pages here: path => [label, icon].
$nav_items = [
  'dashboard'              => ['Overview', 'calendar'],
  'dashboard/example-form' => ['Example form', 'pencil'],
];

$nav_links = [];
foreach ($nav_items as $path => [$label, $icon]) {
  $nav_links[] = [
    'label'   => $label,
    'href'    => url($path),
    'icon'    => $icon,
    'current' => ($page_current ?? '') === $path,
  ];
}

$sidebar = [
  'id'     => 'dashboard-nav',
  'label'  => 'Dashboard',
  'brand'  => 'Acuan',
  'href'   => url('dashboard'),
  'groups' => [['links' => $nav_links]],
];
?>
<!doctype html>
<html class="scrollbar-thin scrollbar-thumb-border pointer-fine:not-hover:scrollbar-thumb-transparent" lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body class="dashboard-body min-h-screen bg-background font-sans text-base text-body has-[dialog:modal]:overflow-hidden has-[dialog:modal]:pr-(--scrollbar-width) lg:grid lg:grid-cols-[16rem_minmax(0,1fr)]">
  <?php include __DIR__ . '/partials/skip-link.php'; ?>
  <?php include __DIR__ . '/partials/sidebar.php'; ?>
  <main class="dashboard-main w-full min-w-0 max-w-wide px-gutter py-section outline-hidden lg:px-gutter-lg" id="main" tabindex="-1">
    <?= $content; ?>
  </main>
</body>
</html>
