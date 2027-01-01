<?php
$meter = component_html('chart', [
  'type'   => 'meter',
  'label'  => 'Storage by type of file',
  'suffix' => ' GB',
  'series' => [
    ['label' => 'Photos', 'value' => 28],
    ['label' => 'Videos', 'value' => 19],
    ['label' => 'Other', 'value' => 9],
    ['label' => 'Free', 'value' => 44, 'color' => 'track'],
  ],
]);
?>
<?php ob_start(); ?>
<div class="flex items-center justify-between gap-item">
  <?php component('avatar-group', ['label' => 'Who has access', 'items' => array_values($people), 'size' => 'sm']); ?>
  <?php component('button', ['label' => 'Edit Access', 'variant' => 'secondary', 'size' => 'sm']); ?>
</div>
<?php $access = ob_get_clean(); ?>
<?= $pattern_frame([
  'title'       => 'Shared files',
  'description' => '56 GB of 100 GB used',
  'panels'      => [
    ['title' => 'Storage', 'content' => $meter],
    ['title' => 'Access', 'content' => $access],
  ],
]); ?>
