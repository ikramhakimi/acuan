<?php ob_start(); ?>
<?php $products_class = 'grid-cols-2'; ?>
<?php include __DIR__ . '/drawer-products.php'; ?>
<?php $page = ob_get_clean(); ?>
<?php ob_start(); ?>
<div class="grid gap-item">
  <?php component('slider', [
    'label' => 'Highest price',
    'name'  => 'pattern_filter_price',
    'value' => 90,
    'min'   => 10,
    'max'   => 200,
    'step'  => 10,
    'unit'  => ' dollars',
  ]); ?>
  <?php component('radio', [
    'legend'  => 'Color',
    'name'    => 'pattern_filter_color',
    'variant' => 'segmented',
    'options' => ['all' => 'All', 'white' => 'White', 'sand' => 'Sand'],
    'value'   => 'white',
  ]); ?>
  <?php component('switch', ['label' => 'In stock only', 'name' => 'pattern_filter_stock', 'checked' => true]); ?>
</div>
<?= $pattern_drawer($page, [
  'id'      => 'pattern-drawer-filters',
  'title'   => 'Filters',
  'side'    => 'bottom',
  'content' => ob_get_clean(),
  'actions' => [
    ['label' => 'Show 18 Products'],
    ['label' => 'Clear All', 'variant' => 'secondary'],
  ],
]); ?>
