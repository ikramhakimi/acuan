<?php ob_start(); ?>
<?php component('radio', [
  'legend'  => 'Size',
  'name'    => 'pattern_filters_size',
  'variant' => 'segmented',
  'options' => ['any' => 'Any', 'small' => 'Small', 'large' => 'Large'],
  'value'   => 'any',
]); ?>
<?php component('switch', ['label' => 'On sale', 'name' => 'pattern_filters_sale']); ?>
<?php component('switch', ['label' => 'Ready to ship', 'name' => 'pattern_filters_ready', 'checked' => true]); ?>
<?php $extra_filters = ob_get_clean(); ?>
<?php // The side column of a shop page: lines split the groups, and the button closes the list. ?>
<?php ob_start(); ?>
<div class="flex items-center justify-between gap-item pb-item">
  <h2 class="text-content-title text-strong">Filter products</h2>
  <?php component('button', ['label' => 'Clear', 'variant' => 'ghost', 'class' => '-mr-control-x-md']); ?>
</div>
<div class="grid gap-item border-y border-border py-item">
  <?php component('fieldset', [
    'legend'  => 'Material',
    'id'      => 'pattern-filters-material',
    'content' => component_html('checkbox', ['label' => 'Ceramic', 'name' => 'pattern_filters_ceramic', 'checked' => true])
      . component_html('checkbox', ['label' => 'Wood', 'name' => 'pattern_filters_wood', 'checked' => true])
      . component_html('checkbox', ['label' => 'Steel', 'name' => 'pattern_filters_steel']),
  ]); ?>
  <?php component('slider', [
    'label' => 'Highest price',
    'class' => 'border-t border-border pt-item',
    'name'  => 'pattern_filters_price',
    'value' => 120,
    'min'   => 10,
    'max'   => 200,
    'step'  => 10,
    'unit'  => ' dollars',
  ]); ?>
  <?php // Starts open, because one of its filters is on. ?>
  <?php component('collapse', [
    'id'      => 'pattern-filters-extra',
    'trigger' => [
      'label'      => 'More Filters',
      'open_label' => 'Fewer Filters',
      'variant'    => 'ghost',
      'class'      => '-ml-control-x-md',
    ],
    'content' => $extra_filters,
    'open'    => true,
  ]); ?>
</div>
<div class="grid pt-item">
  <?php component('button', ['label' => 'Show 24 Products']); ?>
</div>
<?= $pattern_open(ob_get_clean(), 'px-container-md pt-container-md'); ?>
