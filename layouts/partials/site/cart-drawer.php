<?php
// Cart drawer of the public site. The cart button in the navbar opens it, and cart.js after something is added.
ob_start();
?>
<p class="sr-only js-cart-status" role="status"></p>
<p class="cart-error mb-item text-danger js-cart-error" role="alert" hidden></p>
<div class="flex grow flex-col js-cart-contents">
  <?php include APP_ROOT . '/pages/site/partials/cart-contents.php'; ?>
</div>
<?php
// The contents fill the drawer, so the total stays at the bottom. The scroll padding keeps focus clear of the total.
component('drawer', [
  'id'                => 'cart-drawer',
  'title'             => 'Your cart',
  'content'           => ob_get_clean(),
  'inset'             => true,
  'close_on_backdrop' => true,
  'class'             => '[&_.drawer-content]:flex [&_.drawer-content]:grow [&_.drawer-content]:flex-col'
    . ' [&_.drawer-scroller]:flex [&_.drawer-scroller]:flex-col [&_.drawer-scroller]:scroll-pb-40',
]); ?>
