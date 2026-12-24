<?php
$page_title   = 'Components';
$page_current = 'docs/components';

$docs = component_docs();
?>
<h1 class="docs-title text-3xl font-semibold tracking-tight text-strong">Components</h1>
<p class="docs-description mt-related text-lg text-body">
  Reusable parts for building pages. Open a component for its examples, code and props.
</p>

<?php foreach (grouped_component_docs() as $group => $items): ?>
  <h2 class="docs-section-title mt-section text-xl font-semibold text-strong"><?= e($group); ?></h2>
  <ul class="docs-topics mt-item grid gap-item sm:grid-cols-2">
    <?php foreach ($items as $name => $item): ?>
      <li>
        <a
          class="docs-topic block h-full rounded-container border border-border bg-surface p-container transition-colors duration-fast hover:border-control outline-ring focus-visible:outline-2 focus-visible:outline-offset-2"
          href="<?= e(url('docs/components/' . $name)); ?>"
        >
          <span class="docs-topic-title flex items-center gap-related font-semibold text-strong">
            <?php component('icon', ['name' => $item['icon'], 'size' => 'sm']); ?>
            <?= e($item['title']); ?>
          </span>
          <span class="docs-topic-description block text-body"><?= e($docs[$name]['description']); ?></span>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endforeach; ?>
