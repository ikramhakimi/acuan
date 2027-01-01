<?php // The comparison is the subject of the card, so it sits inside it: a small margin on three sides. ?>
<?php ob_start(); ?>
<div class="p-related pb-0">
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
</div>
<?= $pattern_card([
  'title'       => 'One bed, twelve weeks',
  'description' => 'Drag the handle to see what grows from bare soil.',
  'media'       => ob_get_clean(),
]); ?>
