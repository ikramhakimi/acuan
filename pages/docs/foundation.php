<?php
$slug  = $route_params['slug'];
$topic = foundation_docs()[$slug] ?? null;

if ($topic === null) {
  http_response_code(404);
  include APP_ROOT . '/pages/404.php';
  return;
}

$page_title   = $topic['title'];
$page_current = 'docs/foundations/' . $slug;
?>
<h1 class="docs-title text-3xl font-semibold tracking-tight text-strong"><?= e($topic['title']); ?></h1>
<p class="docs-description mt-related text-lg text-body"><?= e($topic['description']); ?></p>
<?php include __DIR__ . '/foundations/' . $slug . '.php'; ?>
