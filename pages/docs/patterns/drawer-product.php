<?php ob_start(); ?>
<?php $products_class = 'grid-cols-2 sm:grid-cols-3'; ?>
<?php include __DIR__ . '/drawer-products.php'; ?>
<?php $page = ob_get_clean(); ?>
<?php ob_start(); ?>
<div class="grid gap-item">
  <?php component('input', ['label' => 'Name', 'name' => 'pattern_product_name', 'value' => 'Dome Table Lamp']); ?>
  <div class="grid grid-cols-2 gap-item">
    <?php component('input-number', [
      'label'   => 'Price',
      'name'    => 'pattern_product_price',
      'value'   => 84,
      'min'     => 0,
      'prefix'  => '$',
      'buttons' => false,
    ]); ?>
    <?php component('input-number', ['label' => 'Stock', 'name' => 'pattern_product_stock', 'value' => 12, 'min' => 0]); ?>
  </div>
  <?php component('textarea', [
    'label' => 'Description',
    'name'  => 'pattern_product_description',
    'rows'  => 3,
    'value' => 'A soft, even light for desks and bedside tables. Dims with one touch.',
  ]); ?>
  <?php component('switch', [
    'label'   => 'Show in the shop',
    'name'    => 'pattern_product_visible',
    'hint'    => 'Shoppers see changes right away.',
    'checked' => true,
  ]); ?>
</div>
<?= $pattern_drawer($page, [
  'id'          => 'pattern-drawer-product',
  'title'       => 'Edit product',
  'description' => 'Last changed by Oliver on 30 December.',
  'inset'       => true,
  'content'     => ob_get_clean(),
  'actions'     => [
    ['label' => 'Save Product'],
    ['label' => 'Cancel', 'variant' => 'secondary'],
  ],
]); ?>
