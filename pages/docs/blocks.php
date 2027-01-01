<?php
$page_title   = 'Blocks';
$page_current = 'docs/blocks';
?>
<h1 class="docs-title text-page-title text-strong">Blocks</h1>
<p class="docs-description mt-related max-w-reading text-lg text-body">
  Complete page sections, built from the components. Try one at each screen size, then copy its code into your page.
</p>

<?php foreach (block_groups() as $group_slug => $group): ?>
  <section class="docs-block-group mt-section">
    <h2 class="docs-section-title flex items-center gap-related text-section-title text-strong">
      <?php component('icon', ['name' => $group['icon']]); ?>
      <?php component('link', [
        'label'   => $group['title'],
        'href'    => url('docs/blocks/' . $group_slug),
        'variant' => 'standalone',
        'class'   => 'docs-block-group-link',
      ]); ?>
    </h2>
    <p class="docs-block-group-description mt-tight text-body"><?= e($group['description']); ?></p>
    <?php include __DIR__ . '/partials/block-list.php'; ?>
  </section>
<?php endforeach; ?>
