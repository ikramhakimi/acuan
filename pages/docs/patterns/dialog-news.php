<?php ob_start(); ?>
<div class="grid gap-item">
  <img class="aspect-4/3 w-full rounded-container bg-media object-cover" src="<?= e(asset('samples/homeware/furnished-room.webp')); ?>" alt="Living room with a sofa, a side table and a lamp" loading="lazy">
  <p class="leading-content">Add up to six products to one photo. Shoppers tap a product to see its price.</p>
  <?php component('progress', [
    'label'        => 'Tour',
    'label_hidden' => true,
    'value'        => 1,
    'max'          => 3,
    'steps'        => true,
    'value_text'   => '1 of 3',
    'size'         => 'sm',
  ]); ?>
</div>
<?= $pattern_dialog([
  'id'      => 'pattern-dialog-news',
  'title'   => 'New: shop from a photo',
  'content' => ob_get_clean(),
  'actions' => [
    ['label' => 'Next', 'icon' => 'arrow-right', 'icon_position' => 'end'],
    ['label' => 'Skip Tour', 'variant' => 'ghost'],
  ],
]); ?>
