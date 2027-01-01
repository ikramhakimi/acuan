<?php ob_start(); ?>
<div class="grid gap-item">
  <span class="grid size-control-lg place-items-center rounded-full bg-danger-soft text-danger">
    <?php component('icon', ['name' => 'trash']); ?>
  </span>
  <div class="grid gap-tight">
    <h2 class="text-card-title text-strong">Delete “Summer lamps”?</h2>
    <p class="leading-content">This removes the collection and its page. The 12 products in it stay in your shop.</p>
  </div>
  <div class="grid grid-cols-2 gap-related">
    <?php component('button', ['label' => 'Cancel', 'variant' => 'secondary']); ?>
    <?php component('button', ['label' => 'Delete', 'variant' => 'danger']); ?>
  </div>
</div>
<?= $pattern_card(['content' => ob_get_clean()]); ?>
