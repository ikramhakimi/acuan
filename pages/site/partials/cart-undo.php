<?php
// The last removal or swap to a set, once, so people can take it back.
$cart_removed = $_SESSION['cart_removed'] ?? null;
if ($cart_removed !== null) {
  unset($_SESSION['cart_removed']);
}

// A swap stays in the session after it shows, because Undo needs the cart from before.
$cart_swap = cart_last_swap();
if ($cart_swap !== null && $cart_swap['is_shown']) {
  $cart_swap = null;
}
if ($cart_swap !== null) {
  $_SESSION['cart_swapped']['is_shown'] = true;
}

$cart_undo_name   = shop_products()[$cart_swap['id'] ?? $cart_removed['id'] ?? '']['name'] ?? '';
$cart_undo_text   = $cart_swap !== null ? 'Swapped to ' . $cart_undo_name : $cart_undo_name . ' removed';
$cart_undo_label  = $cart_swap !== null
  ? 'Undo: go back from ' . $cart_undo_name . ' to your earlier products'
  : 'Undo: put ' . $cart_undo_name . ' back';
$cart_undo_fields = $cart_swap !== null
  ? ['action' => 'undo-swap']
  : ['action' => 'add', 'id' => $cart_removed['id'] ?? '', 'quantity' => $cart_removed['quantity'] ?? ''];
?>
<?php if ($cart_undo_name !== ''): ?>
  <form class="cart-undo mb-item flex items-center justify-between gap-item rounded-container bg-muted py-related pr-related pl-item js-cart-form" method="post" action="<?= e(url('cart')); ?>">
    <?php include __DIR__ . '/cart-view.php'; ?>
    <?php foreach ($cart_undo_fields as $cart_undo_field => $cart_undo_value): ?>
      <input type="hidden" name="<?= e($cart_undo_field); ?>" value="<?= e($cart_undo_value); ?>">
    <?php endforeach; ?>
    <p class="min-w-0"><?= e($cart_undo_text); ?></p>
    <?php component('button', [
      'label'      => 'Undo',
      'type'       => 'submit',
      'variant'    => 'secondary',
      'size'       => 'sm',
      'attributes' => ['aria-label' => $cart_undo_label],
    ]); ?>
  </form>
<?php endif; ?>
