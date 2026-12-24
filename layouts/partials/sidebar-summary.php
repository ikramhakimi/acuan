<?php
/**
 * Partial:   sidebar-summary
 * Purpose:   Title row that opens and closes a group or section in the sidebar.
 * Structure: <summary> with a chevron, the title and the number of links, which hides while open.
 * Data:      The sidebar sets $summary: title, count, class, chevron_class and count_class.
 */
$summary_classes = class_names(
  'sidebar-summary flex cursor-pointer list-none items-center gap-related rounded-container px-row-x py-1.5',
  'font-medium text-strong outline-ring hover:bg-muted/60 active:bg-muted focus-visible:outline-2',
  'focus-visible:outline-offset-2 pointer-coarse:py-row-y-md [&::-webkit-details-marker]:hidden',
  $summary['class']
);
?>
<summary class="<?= e($summary_classes); ?>">
  <?php component('icon', [
    'name'  => 'chevron-right',
    'size'  => 'sm',
    'class' => 'transition-transform duration-fast ease-move motion-reduce:transition-none ' . $summary['chevron_class'],
  ]); ?>
  <?= e($summary['title']); ?>
  <span class="sidebar-count ml-auto text-xs font-normal text-muted <?= e($summary['count_class']); ?>" aria-hidden="true"><?= e($summary['count']); ?></span>
</summary>
