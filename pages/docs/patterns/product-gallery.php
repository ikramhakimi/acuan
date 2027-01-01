<?php
$pictures = [
  ['src' => 'dome-table-lamp-three-quarter', 'alt' => 'The lamp from slightly above', 'caption' => 'Steel shade with a matte white finish'],
  ['src' => 'dome-table-lamp', 'alt' => 'White table lamp with a dome shade', 'caption' => 'The shade hides the bulb'],
  ['src' => 'dome-table-lamp-pair', 'alt' => 'The large and small lamp side by side', 'caption' => '32 cm and 24 cm'],
  ['src' => 'design-studio', 'alt' => 'The lamp on a worktable', 'caption' => 'In our studio'],
  ['src' => 'furnished-room', 'alt' => 'The lamp in a bright living room', 'caption' => 'In a living room'],
];
$items = array_map(
  fn ($picture) => ['src' => asset('samples/homeware/' . $picture['src'] . '.webp')] + $picture,
  $pictures
);
?>
<?php ob_start(); ?>
<div class="grid gap-item">
  <?php component('gallery', [
    'id'    => 'pattern-gallery',
    'label' => 'Pictures of the Dome Table Lamp',
    'items' => $items,
    'ratio' => 'photo',
  ]); ?>
  <div class="flex items-start justify-between gap-item">
    <div class="grid gap-tight">
      <h2 class="text-content-title text-pretty text-strong">Dome Table Lamp</h2>
      <p>Matte white steel, 32 cm</p>
    </div>
    <p class="text-section-title text-strong tabular-nums">$84.00</p>
  </div>
</div>
<?= $pattern_card(['content' => ob_get_clean()]); ?>
