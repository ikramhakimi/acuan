<?php // The pictures are the surface. They run the full width of the column, with a caption below. ?>
<?php ob_start(); ?>
<?php component('comparison', [
  'before' => [
    'src'   => asset('samples/garden/bare-bed.webp'),
    'alt'   => 'Wooden garden bed with bare soil, next to a watering can',
    'label' => 'Before',
  ],
  'after'  => [
    'src'   => asset('samples/garden/planted-bed.webp'),
    'alt'   => 'The same bed full of cabbages, lettuces, carrots, tomatoes and marigolds',
    'label' => 'After',
  ],
  'label'  => 'Divider between the bare and planted garden bed',
]); ?>
<div class="flex flex-wrap items-baseline justify-between gap-x-item gap-y-tight">
  <h2 class="text-content-title text-strong">One bed, twelve weeks</h2>
  <p class="leading-content">Drag the handle to see what grows from bare soil.</p>
</div>
<?= $pattern_open(ob_get_clean(), 'grid gap-item pb-container-md'); ?>
