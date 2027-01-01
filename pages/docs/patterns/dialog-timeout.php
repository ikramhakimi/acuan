<?php
$time_left = component_html('progress', [
  'label'      => 'Time left',
  'value'      => 48,
  'max'        => 120,
  'value_text' => '0:48',
  'variant'    => 'warning',
]);
?>
<?= $pattern_dialog([
  'id'          => 'pattern-dialog-timeout',
  'title'       => 'Are you still there?',
  'description' => 'We sign you out soon to keep your account safe.',
  'content'     => $time_left,
  'actions'     => [
    ['label' => 'Stay Signed In'],
    ['label' => 'Sign Out', 'variant' => 'secondary'],
  ],
]); ?>
