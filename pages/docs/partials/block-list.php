<?php
/**
 * Cards that link to the blocks of one group.
 * Data: $group_slug, and $group from block_groups(). Optional $list_class sets the space above.
 */
?>
<ul class="docs-topics <?= e($list_class ?? 'mt-item'); ?> grid gap-item sm:grid-cols-2">
  <?php foreach ($group['blocks'] as $name => $block): ?>
    <?php $view_count = max(1, count($block['views'] ?? [])); ?>
    <li class="docs-topics-item">
      <a
        class="docs-topic flex h-full flex-col rounded-container border border-border bg-surface p-container transition-colors duration-fast hover:border-control outline-ring focus-visible:outline-2 focus-visible:outline-offset-2"
        href="<?= e(url('docs/blocks/' . $group_slug . '/' . $name)); ?>"
      >
        <span class="docs-topic-title font-semibold text-strong"><?= e($block['title']); ?></span>
        <span class="docs-topic-description text-body"><?= e($block['description']); ?></span>
        <span class="docs-topic-footer mt-auto flex items-center justify-between gap-item pt-item text-hint text-muted">
          <span class="docs-topic-count"><?= e($view_count . ($view_count === 1 ? ' view' : ' views')); ?></span>
          <?php component('icon', ['name' => 'arrow-up-right', 'size' => 'sm']); ?>
        </span>
      </a>
    </li>
  <?php endforeach; ?>
</ul>
