<?php
// One block without the docs around it. The heading names the page for screen readers, because a block starts at h2.
$group = $route_params['group'];
$name  = $route_params['slug'];
$block = block_groups()[$group]['blocks'][$name] ?? null;

if ($block === null) {
  http_response_code(404);
  include APP_ROOT . '/pages/404.php';
  return;
}

// An unknown view shows the first one.
$views = array_keys($block['views'] ?? []);
$view  = in_array($_GET['view'] ?? '', $views, true) ? $_GET['view'] : ($views[0] ?? null);

$page_title = $block['title'] . ' block';
?>
<h1 class="sr-only"><?= e($page_title); ?></h1>
<?php include block_file($group, $name); ?>
