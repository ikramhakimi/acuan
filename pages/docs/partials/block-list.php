<?php
/**
 * Cards that link to the blocks of one group.
 * Data: $group_slug, and $group from block_groups(). Optional $list_class sets the space above.
 */
?>
<ul class="docs-topics <?= e($list_class ?? 'mt-item'); ?> grid gap-item sm:grid-cols-2">
  <?php foreach ($group['blocks'] as $name => $block): ?>
    <li class="docs-topics-item">
      <a
        class="docs-topic block h-full rounded-container border border-border bg-surface p-container transition-colors duration-fast hover:border-control outline-ring focus-visible:outline-2 focus-visible:outline-offset-2"
        href="<?= e(url('docs/blocks/' . $group_slug . '/' . $name)); ?>"
      >
        <span class="docs-topic-title block font-semibold text-strong"><?= e($block['title']); ?></span>
        <span class="docs-topic-description block text-body"><?= e($block['description']); ?></span>
      </a>
    </li>
  <?php endforeach; ?>
</ul>
