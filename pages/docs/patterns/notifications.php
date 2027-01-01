<?php
$settings = [
  ['label' => 'New orders', 'name' => 'pattern_orders', 'hint' => 'As soon as someone pays.', 'checked' => true],
  ['label' => 'Low stock', 'name' => 'pattern_stock', 'hint' => 'When fewer than five are left.', 'checked' => true],
  ['label' => 'Mentions', 'name' => 'pattern_mentions', 'hint' => 'When a teammate writes your name.'],
];
?>
<?php ob_start(); ?>
<div class="grid gap-item">
  <div class="divide-y divide-border">
    <?php foreach ($settings as $setting): ?>
      <?php component('switch', $setting + ['class' => 'py-row-y-md first:pt-0 last:pb-0']); ?>
    <?php endforeach; ?>
  </div>
  <div class="-mx-(--card-spacing) flex justify-end gap-related border-t border-border px-(--card-spacing) pt-(--card-spacing)">
    <?php component('button', ['label' => 'Cancel', 'variant' => 'secondary']); ?>
    <?php component('button', ['label' => 'Save Changes']); ?>
  </div>
</div>
<?= $pattern_card([
  'title'       => 'Notifications',
  'description' => 'Choose what you hear about.',
  'content'     => ob_get_clean(),
]); ?>
