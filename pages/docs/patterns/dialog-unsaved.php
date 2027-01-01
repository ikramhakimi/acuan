<?php
$changes = component_html('data-list', [
  'items'   => [
    ['label' => 'Price', 'value' => '$84.00 to $79.00'],
    ['label' => 'Stock', 'value' => '12 to 30'],
  ],
  'divided' => true,
]);
?>
<?= $pattern_dialog([
  'id'          => 'pattern-dialog-unsaved',
  'title'       => 'Save your changes?',
  'description' => 'You changed two details of Dome Table Lamp.',
  'content'     => $changes,
  'actions'     => [
    ['label' => 'Save'],
    ['label' => 'Discard', 'variant' => 'secondary'],
  ],
]); ?>
