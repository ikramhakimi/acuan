<?php
// The product removed last, once, so people can put it back.
$cart_removed = $_SESSION['cart_removed'] ?? null;
if ($cart_removed !== null) {
  unset($_SESSION['cart_removed']);
}
$cart_removed_name = shop_products()[$cart_removed['id'] ?? '']['name'] ?? '';
?>
<?php if ($cart_removed_name !== ''): ?>
  <form class="cart-undo mb-item flex items-center justify-between gap-item rounded-container bg-muted py-related pr-related pl-item js-cart-form" method="post" action="<?= e(url('cart')); ?>">
    <?php include __DIR__ . '/cart-view.php'; ?>
    <input type="hidden" name="action" value="add">
    <input type="hidden" name="id" value="<?= e($cart_removed['id']); ?>">
    <input type="hidden" name="quantity" value="<?= e($cart_removed['quantity']); ?>">
    <p class="min-w-0"><?= e($cart_removed_name); ?> removed</p>
    <?php component('button', [
      'label'      => 'Undo',
      'type'       => 'submit',
      'variant'    => 'secondary',
      'size'       => 'sm',
      'attributes' => ['aria-label' => 'Undo: put ' . $cart_removed_name . ' back'],
    ]); ?>
  </form>
<?php endif; ?>
