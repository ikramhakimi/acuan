<?php
// Two items keep a state, with the same colors as hover: and active: in the menu.
$items = [
  ['label' => 'Edit', 'icon' => 'pencil'],
  ['label' => 'Duplicate', 'icon' => 'copy', 'class' => 'bg-hover'],
  ['label' => 'View in Shop', 'icon' => 'external-link'],
  ['label' => 'Share', 'icon' => 'share-2', 'class' => 'bg-pressed'],
  ['label' => 'Hide', 'icon' => 'eye-off'],
  ['label' => 'Delete', 'icon' => 'trash', 'variant' => 'danger'],
];
?>
<?php ob_start(); ?>
<div class="grid gap-item">
  <?php component('menu', [
    'id'      => 'pattern-menu-product',
    'trigger' => ['label' => 'Actions', 'icon' => 'chevron-down', 'icon_position' => 'end'],
    'items'   => $items,
    'preview' => true,
  ]); ?>
  <p class="text-hint text-muted">Duplicate shows the hover state, and Share the active state.</p>
</div>
<?= $pattern_card(['title' => 'Dome Table Lamp', 'content' => ob_get_clean()]); ?>
