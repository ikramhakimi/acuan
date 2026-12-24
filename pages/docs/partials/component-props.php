<?php
/**
 * Props table on a component page.
 * Data: $doc (props => [[name, type, default, description], ...]).
 */
$prop_columns = [
  ['label' => 'Name', 'mono' => true],
  ['label' => 'Type'],
  ['label' => 'Default', 'mono' => true],
  ['label' => 'Description', 'wide' => true],
];
?>
<section class="docs-props mt-section">
  <h2 class="docs-props-title scroll-mt-group text-xl font-semibold text-strong" id="props-title">Props</h2>
  <?php component('table', [
    'label'   => $doc['title'] . ' props',
    'columns' => $prop_columns,
    'rows'    => $doc['props'],
    'class'   => 'mt-item',
  ]); ?>
</section>
