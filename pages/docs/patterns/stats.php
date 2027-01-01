<?php
$stats = [
  ['label' => 'Sales', 'value' => '$48,290', 'change' => '+12.4%', 'variant' => 'success'],
  ['label' => 'Orders', 'value' => '1,284', 'change' => '+3.1%', 'variant' => 'success'],
  ['label' => 'Returns', 'value' => '1.8%', 'change' => '+0.4%', 'variant' => 'danger'],
];
?>
<h2 class="sr-only">This month</h2>
<div class="grid gap-item sm:grid-cols-3">
  <?php foreach ($stats as $stat): ?>
    <?= $pattern_card(['content' => component_html('stat', $stat + ['change_label' => 'compared with last month'])]); ?>
  <?php endforeach; ?>
</div>
