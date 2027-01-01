<?php $losses = ['48 products and their photos', '1,284 past orders', '6 discount codes', 'Access for 4 teammates']; ?>
<?php ob_start(); ?>
<div class="grid gap-item">
  <ul class="grid gap-related rounded-control bg-danger-soft p-inset" role="list">
    <?php foreach ($losses as $loss): ?>
      <li class="flex items-center gap-related text-strong">
        <?php component('icon', ['name' => 'x', 'size' => 'sm', 'class' => 'text-danger']); ?>
        <?= e($loss); ?>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php component('checkbox', [
    'label'   => 'Email me a copy of my orders first',
    'name'    => 'pattern_close_export',
    'checked' => true,
  ]); ?>
  <?php component('select', [
    'label'   => 'Why are you closing?',
    'name'    => 'pattern_close_reason',
    'options' => ['break' => 'Taking a break', 'moving' => 'Moving to another service', 'other' => 'Another reason'],
  ]); ?>
  <?php component('input', [
    'label' => 'Type “Northside Studio” to confirm',
    'name'  => 'pattern_close_name',
    'value' => 'Northside Studio',
  ]); ?>
</div>
<?= $pattern_dialog([
  'id'          => 'pattern-dialog-close-shop',
  'title'       => 'Close this shop?',
  'description' => 'You cannot undo this. You will lose:',
  'content'     => ob_get_clean(),
  'actions'     => [
    ['label' => 'Close Shop', 'variant' => 'danger'],
    ['label' => 'Keep Shop', 'variant' => 'secondary'],
  ],
]); ?>
