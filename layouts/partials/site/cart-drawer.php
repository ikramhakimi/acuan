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
// The close button takes the look of a secondary button.
component('drawer', [
  'id'                => 'cart-drawer',
  'title'             => 'Your Cart',
  'content'           => ob_get_clean(),
  'inset'             => true,
  'close_on_backdrop' => true,
  'class'             => '[&.drawer]:rounded-container [&.drawer]:bg-mist'
    . ' [&_.drawer-content]:flex [&_.drawer-content]:grow [&_.drawer-content]:flex-col'
    . ' [&_.drawer-scroller]:flex [&_.drawer-scroller]:flex-col [&_.drawer-scroller]:scroll-pb-40'
    . ' [&_.drawer-header>.button]:border-border-overlay [&_.drawer-header>.button]:bg-surface'
    . ' [&_.drawer-header>.button]:bg-clip-padding [&_.drawer-header>.button]:shadow-raised'
    . ' [&_.drawer-header>.button:hover]:bg-hover [&_.drawer-header>.button:active]:bg-pressed',
]); ?>
