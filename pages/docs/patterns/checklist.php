<?php
$tasks = [
  ['label' => 'Add your logo', 'name' => 'pattern_task_logo', 'checked' => true],
  ['label' => 'List your first product', 'name' => 'pattern_task_product', 'checked' => true],
  ['label' => 'Set delivery prices', 'name' => 'pattern_task_delivery', 'checked' => true],
  ['label' => 'Connect a bank account', 'name' => 'pattern_task_bank', 'hint' => 'Needed before your first payout.'],
  ['label' => 'Invite a teammate', 'name' => 'pattern_task_team'],
];
?>
<?php ob_start(); ?>
<div class="grid gap-item">
  <?php component('progress', ['label' => 'Setup', 'label_hidden' => true, 'value' => 3, 'max' => 5, 'steps' => true]); ?>
  <?php foreach ($tasks as $task): ?>
    <?php component('checkbox', $task); ?>
  <?php endforeach; ?>
  <?php component('button', ['label' => 'Continue Setup', 'variant' => 'secondary']); ?>
</div>
<?= $pattern_card([
  'title'       => 'Open your shop',
  'description' => 'Two steps left. About 5 minutes.',
  'content'     => ob_get_clean(),
]); ?>
