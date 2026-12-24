<?php
/**
 * Component: table
 * Purpose:   Shows records or reference data that people compare across columns.
 * Structure: Bordered frame that scrolls sideways > <table>. The first cell of each row is the row heading.
 * Data:      See table.docs.php. Cells are text and are escaped here.
 */
$props = array_merge([
  'label'   => '',
  'columns' => [],
  'rows'    => [],
  'class'   => '',
], $props);

$alignments = [
  'start' => 'text-left',
  'end'   => 'text-right tabular-nums',
];

$heading_classes = [];
$cell_classes    = [];
foreach ($props['columns'] as $index => $column) {
  $alignment = variant($alignments, $column['align'] ?? 'start');

  $heading_classes[$index] = class_names(
    'table-heading px-row-x py-row-y-sm text-sm font-normal whitespace-nowrap text-muted',
    $alignment
  );
  $cell_classes[$index] = class_names(
    'table-data px-row-x py-row-y-md',
    $alignment,
    !empty($column['mono']) ? 'font-mono text-sm' : '',
    !empty($column['wide']) ? 'min-w-64' : 'whitespace-nowrap'
  );
}
?>
<div
  class="<?= e(class_names('table-frame w-full min-w-0 overflow-x-auto rounded-container border border-border bg-surface outline-ring focus-visible:outline-2', $props['class'])); ?>"
  tabindex="0"
  role="region"
  aria-label="<?= e($props['label']); ?>"
>
  <table class="table-content w-full text-base text-body">
    <thead class="table-head border-b border-border bg-muted">
      <tr>
        <?php foreach ($props['columns'] as $index => $column): ?>
          <th class="<?= e($heading_classes[$index]); ?>" scope="col"><?= e($column['label']); ?></th>
        <?php endforeach; ?>
      </tr>
    </thead>
    <tbody class="table-body divide-y divide-border">
      <?php foreach ($props['rows'] as $row): ?>
        <tr class="table-record align-top">
          <?php foreach ($row as $index => $cell): ?>
            <?php if ($index === 0): ?>
              <th class="<?= e($cell_classes[$index]); ?> font-medium text-strong" scope="row"><?= e($cell); ?></th>
            <?php else: ?>
              <td class="<?= e($cell_classes[$index]); ?>"><?= e($cell); ?></td>
            <?php endif; ?>
          <?php endforeach; ?>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
