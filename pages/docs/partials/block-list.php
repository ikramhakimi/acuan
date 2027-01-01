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
        class="docs-topic block h-full rounded-container border border-border bg-surface p-container transition-colors duration-fast hover:border-control outline-ring focus-visible:outline-2 focus-visible:outline-offset-2"
        href="<?= e(url('docs/blocks/' . $group_slug . '/' . $name)); ?>"
      >
        <span class="docs-topic-header flex items-baseline justify-between gap-item">
          <span class="docs-topic-title min-w-0 font-semibold text-strong"><?= e($block['title']); ?></span>
          <span class="docs-topic-count shrink-0 text-hint text-muted"><?= e($view_count . ($view_count === 1 ? ' view' : ' views')); ?></span>
        </span>
        <span class="docs-topic-description block text-body"><?= e($block['description']); ?></span>
      </a>
    </li>
  <?php endforeach; ?>
</ul>
