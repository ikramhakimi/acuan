<?php
// One block: a live preview and its code for each view, then when to use it and what it is made of.
// The blocks and their texts are in block_groups() in src/docs.php.
$group_slug = $route_params['group'];
$name       = $route_params['slug'];
$group      = block_groups()[$group_slug] ?? null;
$block      = $group['blocks'][$name] ?? null;

if ($block === null) {
  http_response_code(404);
  include APP_ROOT . '/pages/404.php';
  return;
}

$page_title   = $block['title'] . ' block';
$page_current = 'docs/blocks/' . $group_slug . '/' . $name;
$page_width   = 'max-w-none'; // The previews need all the room beside the menu.
$page_gutter  = 'px-gutter';
$all_docs     = component_docs();
$components   = array_fill_keys(block_components(block_code($group_slug, $name)), '') + ($block['needs'] ?? []);
?>
<header class="docs-header">
  <?php component('breadcrumb', ['items' => [
    ['label' => 'Blocks', 'href' => url('docs/blocks')],
    ['label' => $group['title'], 'href' => url('docs/blocks/' . $group_slug)],
    ['label' => $block['title']],
  ]]); ?>
  <h1 class="docs-title mt-item text-page-title text-strong"><?= e($block['title']); ?></h1>
  <p class="docs-description mt-related max-w-reading text-lg text-body"><?= e($block['description']); ?></p>
</header>

<?php if (empty($block['views'])): ?>
  <?php $view = ''; ?>
  <?php include __DIR__ . '/partials/block-demo.php'; ?>
<?php else: ?>
  <?php foreach ($block['views'] as $view => [$view_title, $view_description]): ?>
    <section class="docs-block-view mt-section scroll-mt-group" id="<?= e($name . '-' . $view); ?>">
      <h2 class="docs-block-view-title text-section-title text-strong"><?= e($view_title); ?></h2>
      <p class="docs-block-view-description mt-tight"><?= e($view_description); ?></p>
      <?php include __DIR__ . '/partials/block-demo.php'; ?>
    </section>
  <?php endforeach; ?>
<?php endif; ?>

<div class="docs-block-notes mt-section grid gap-group lg:grid-cols-3">
  <?php foreach (['When to use it' => $block['use'], 'When not to' => $block['avoid']] as $title => $notes): ?>
    <section class="docs-block-note">
      <h2 class="docs-block-note-title text-group-title text-strong"><?= e($title); ?></h2>
      <ul class="docs-block-note-list mt-related grid max-w-reading list-square gap-related pl-indent-list leading-content">
        <?php foreach ($notes as $note): ?>
          <li class="docs-block-note-item"><?= e($note); ?></li>
        <?php endforeach; ?>
      </ul>
    </section>
  <?php endforeach; ?>
  <section class="docs-block-note">
    <h2 class="docs-block-note-title text-group-title text-strong">Components it uses</h2>
    <ul class="docs-block-note-list mt-related grid list-square gap-related pl-indent-list leading-content">
      <?php foreach ($components as $component_name => $reason): ?>
        <li class="docs-block-note-item">
          <?php component('link', [
            'label' => $all_docs[$component_name]['title'],
            'href'  => url('docs/components/' . $component_name),
            'class' => 'docs-block-note-link text-strong',
          ]); ?><?= $reason !== '' ? '. ' . e($reason) : ''; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
</div>
