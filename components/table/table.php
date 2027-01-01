<?php
/**
 * Component: table
 * Purpose:   Shows records or reference data that people compare across columns.
 * Structure: Bordered frame that scrolls sideways > <table>. The first cell of each row is the row heading.
 *            With groups, each group is a <tbody> under its own heading row.
 *            The flush variant has no frame and runs to both edges of the card around it.
 * Data:      See table.docs.php. A cell is text, a label with an href for a link, or html. Only html is raw.
 */
$props = array_merge([
  'label'     => '',
  'columns'   => [],
  'rows'      => [],
  'groups'    => [],
  'variant'   => 'framed',
  'row_align' => 'start',
  'class'     => '',
], $props);

$alignments = [
  'start' => 'text-left',
  'end'   => 'text-right tabular-nums',
];

// Plain rows are one group without a heading.
$groups      = $props['groups'] !== [] ? $props['groups'] : ['' => $props['rows']];
$first_group = array_keys($groups)[0];

$variants = [
  'framed' => 'w-full rounded-container border border-border bg-surface outline-ring focus-visible:outline-2',
  'flush'  => '-mx-(--card-spacing) outline-ring focus-visible:outline-2 focus-visible:-outline-offset-2',
];

$row_alignments = [
  'start'  => 'align-top',
  'center' => 'align-middle',
];

// The card hides its own padding from a flush table, so the outer cells add it back.
$is_flush   = $props['variant'] === 'flush';
$edge_class = $is_flush ? 'first:pl-(--card-spacing) last:pr-(--card-spacing)' : '';

$render_cell = function ($cell): string {
  if (!is_array($cell)) {
    return e((string) $cell);
  }

  return $cell['html'] ?? component_html('link', $cell);
};

$heading_classes = [];
$cell_classes    = [];
foreach ($props['columns'] as $index => $column) {
  $alignment = variant($alignments, $column['align'] ?? 'start');

  $heading_classes[$index] = class_names(
    'table-heading px-row-x py-row-y-sm text-sm font-normal whitespace-nowrap text-muted',
    $alignment,
    $edge_class
  );
  $cell_classes[$index] = class_names(
    'table-data px-row-x py-row-y-md',
    $alignment,
    !empty($column['mono']) ? 'font-mono text-sm' : '',
    !empty($column['wide']) ? 'min-w-64' : 'whitespace-nowrap',
    $edge_class
  );
}
?>
<div
  class="<?= e(class_names('table-frame min-w-0 overflow-x-auto', variant($variants, $props['variant']), $props['class'])); ?>"
  tabindex="0"
  role="region"
  aria-label="<?= e($props['label']); ?>"
>
  <table class="table-content w-full text-base text-body">
    <thead class="<?= e(class_names('table-head border-border bg-muted', $is_flush ? 'border-y' : 'border-b')); ?>">
      <tr>
        <?php foreach ($props['columns'] as $index => $column): ?>
          <th class="<?= e($heading_classes[$index]); ?>" scope="col">
            <?php if (!empty($column['label_hidden'])): ?>
              <span class="sr-only"><?= e($column['label']); ?></span>
            <?php else: ?>
              <?= e($column['label']); ?>
            <?php endif; ?>
          </th>
        <?php endforeach; ?>
      </tr>
    </thead>
    <?php foreach ($groups as $group => $rows): ?>
      <tbody class="table-body divide-y divide-border<?= $group !== $first_group ? ' border-t border-border' : ''; ?>">
        <?php if ($group !== ''): ?>
          <tr class="table-group bg-muted">
            <th class="table-group-title px-row-x py-row-y-sm text-left font-semibold text-strong" colspan="<?= e((string) count($props['columns'])); ?>" scope="rowgroup"><?= e((string) $group); ?></th>
          </tr>
        <?php endif; ?>
        <?php foreach ($rows as $row): ?>
          <tr class="<?= e(class_names('table-record', variant($row_alignments, $props['row_align']))); ?>">
            <?php foreach ($row as $index => $cell): ?>
              <?php if ($index === 0): ?>
                <th class="<?= e($cell_classes[$index]); ?> font-medium text-strong" scope="row"><?= $render_cell($cell); ?></th>
              <?php else: ?>
                <td class="<?= e($cell_classes[$index]); ?>"><?= $render_cell($cell); ?></td>
              <?php endif; ?>
            <?php endforeach; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    <?php endforeach; ?>
  </table>
</div>
