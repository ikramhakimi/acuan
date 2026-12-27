<?php
// Cart drawer of the public site. The cart button in the navbar opens it, and cart.js after something is added.
ob_start();
?>
<p class="sr-only js-cart-status" role="status"></p>
<p class="cart-error mb-item text-danger js-cart-error" role="alert" hidden></p>
<div class="js-cart-contents">
  <?php include APP_ROOT . '/pages/site/partials/cart-contents.php'; ?>
</div>
<?php component('drawer', [
  'id'                => 'cart-drawer',
  'title'             => 'Your cart',
  'content'           => ob_get_clean(),
  'close_on_backdrop' => true,
]); ?>
