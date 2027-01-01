<?php
// Every block of one group: a live preview and its code, then when to use it and what it is made of.
// The blocks and their texts are in block_groups() in src/docs.php.
$group_slug = $route_params['group'];
$group      = block_groups()[$group_slug] ?? null;

if ($group === null) {
  http_response_code(404);
  include APP_ROOT . '/pages/404.php';
  return;
}

$page_title   = $group['title'] . ' blocks';
$page_current = 'docs/blocks';
$page_width   = 'max-w-none'; // The previews need all the room beside the menu.
$page_gutter  = 'px-gutter';
$all_docs     = component_docs();
?>
<header class="docs-header">
  <?php component('breadcrumb', ['items' => [
    ['label' => 'Blocks', 'href' => url('docs/blocks')],
    ['label' => $group['title']],
  ]]); ?>
  <h1 class="docs-title mt-item text-page-title text-strong"><?= e($group['title']); ?></h1>
  <p class="docs-description mt-related max-w-reading text-lg text-body"><?= e($group['description']); ?></p>
</header>

<?php foreach ($group['blocks'] as $name => $block): ?>
  <?php
  $code       = block_code($group_slug, $name);
  $components = array_fill_keys(block_components($code), '') + ($block['needs'] ?? []);
  ?>
  <section class="docs-block mt-section scroll-mt-group" id="<?= e($name); ?>">
    <h2 class="docs-section-title text-section-title text-strong"><?= e($block['title']); ?></h2>
    <p class="docs-block-description mt-tight max-w-reading leading-content"><?= e($block['description']); ?></p>
    <?php if (empty($block['views'])): ?>
      <?php $view = ''; ?>
      <?php include __DIR__ . '/partials/block-demo.php'; ?>
    <?php else: ?>
      <?php foreach ($block['views'] as $view => [$view_title, $view_description]): ?>
        <div class="docs-block-view mt-group scroll-mt-group" id="<?= e($name . '-' . $view); ?>">
          <h3 class="docs-block-view-title text-group-title text-strong"><?= e($view_title); ?></h3>
          <p class="docs-block-view-description"><?= e($view_description); ?></p>
          <?php include __DIR__ . '/partials/block-demo.php'; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

    <div class="docs-block-notes mt-group grid gap-group lg:grid-cols-3">
      <?php foreach (['When to use it' => $block['use'], 'When not to' => $block['avoid']] as $title => $notes): ?>
        <section class="docs-block-note">
          <h3 class="docs-block-note-title text-group-title text-strong"><?= e($title); ?></h3>
          <ul class="docs-block-note-list mt-related grid max-w-reading list-square gap-related pl-indent-list leading-content">
            <?php foreach ($notes as $note): ?>
              <li class="docs-block-note-item"><?= e($note); ?></li>
            <?php endforeach; ?>
          </ul>
        </section>
      <?php endforeach; ?>
      <section class="docs-block-note">
        <h3 class="docs-block-note-title text-group-title text-strong">Components it uses</h3>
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
  </section>
<?php endforeach; ?>
