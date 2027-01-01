<?php
$files = [
  ['label' => 'lamp-front.jpg', 'value' => 100, 'value_text' => 'Uploaded', 'variant' => 'success'],
  ['label' => 'lamp-detail.jpg', 'value' => 100, 'value_text' => 'Uploaded', 'variant' => 'success'],
  ['label' => 'lamp-side.jpg', 'value' => 64, 'value_text' => '3.1 of 4.8 MB'],
  ['label' => 'lamp-video.mp4', 'value' => 22, 'value_text' => 'Failed', 'variant' => 'danger', 'hint' => 'The connection was lost. Add the file again.'],
];
?>
<?php ob_start(); ?>
<div class="grid gap-item">
  <?php component('file-upload', [
    'label'     => 'Product photos',
    'name'      => 'pattern_photos',
    'accept'    => 'image/jpeg,image/png',
    'max_files' => 6,
  ]); ?>
  <?php foreach ($files as $file): ?>
    <?php component('progress', $file + ['size' => 'sm']); ?>
  <?php endforeach; ?>
</div>
<?= $pattern_card(['title' => 'Add photos', 'content' => ob_get_clean()]); ?>
