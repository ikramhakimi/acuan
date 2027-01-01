<?php
$stats = [
  ['label' => 'Sales', 'value' => '$48,290', 'change' => '+12.4%', 'variant' => 'success'],
  ['label' => 'Orders', 'value' => '1,284', 'change' => '+3.1%', 'variant' => 'success'],
  ['label' => 'Returns', 'value' => '1.8%', 'change' => '+0.4%', 'variant' => 'danger'],
];
?>
<h2 class="sr-only">This month</h2>
<?php // One row of numbers. The lines between them do the work of three cards. ?>
<?php ob_start(); ?>
<div class="grid divide-border max-sm:divide-y sm:grid-cols-3 sm:divide-x">
  <?php foreach ($stats as $stat): ?>
    <?php component('stat', $stat + [
      'size'         => 'lg',
      'change_label' => 'compared with last month',
      'class'        => 'px-container-md max-sm:py-row-y-lg',
    ]); ?>
  <?php endforeach; ?>
</div>
<?= $pattern_open(ob_get_clean(), 'sm:py-container-md'); ?>
