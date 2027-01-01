<?php
// The blocks of one group, each with a link to its page.
$group_slug = $route_params['group'];
$group      = block_groups()[$group_slug] ?? null;

if ($group === null) {
  http_response_code(404);
  include APP_ROOT . '/pages/404.php';
  return;
}

$page_title   = $group['title'] . ' blocks';
$page_current = 'docs/blocks';
$list_class   = 'mt-section';
?>
<header class="docs-header">
  <?php component('breadcrumb', ['items' => [
    ['label' => 'Blocks', 'href' => url('docs/blocks')],
    ['label' => $group['title']],
  ]]); ?>
  <h1 class="docs-title mt-item text-page-title text-strong"><?= e($group['title']); ?></h1>
  <p class="docs-description mt-related max-w-reading text-lg text-body"><?= e($group['description']); ?></p>
</header>

<?php include __DIR__ . '/partials/block-list.php'; ?>
