<?php ob_start(); ?>
<div class="grid gap-item">
  <?php component('select', [
    'label'   => 'Period',
    'name'    => 'pattern_dates_period',
    'options' => ['month' => 'This month', 'quarter' => 'This quarter', 'custom' => 'Other dates'],
    'value'   => 'custom',
  ]); ?>
  <div class="grid grid-cols-2 gap-related">
    <?php component('input', ['label' => 'From', 'name' => 'pattern_dates_from', 'value' => '1 Dec 2026']); ?>
    <?php component('input', ['label' => 'To', 'name' => 'pattern_dates_to', 'value' => '24 Dec 2026']); ?>
  </div>
  <?php component('button', ['label' => 'Show Sales']); ?>
</div>
<?php $fields = ob_get_clean(); ?>
<?= $pattern_card([
  'title'   => 'Sales',
  'content' => component_html('popover', [
    'id'      => 'pattern-popover-dates',
    'title'   => 'Choose dates',
    'trigger' => ['label' => '1 to 24 December', 'icon' => 'calendar'],
    'content' => $fields,
    'preview' => true,
  ]),
]); ?>
