<?php
// Field that tells cart.php which version of the cart to send back. Only the cart page sets $cart_view, to 'page'.
if (($cart_view ?? '') !== ''): ?>
  <input type="hidden" name="view" value="<?= e($cart_view); ?>">
<?php endif; ?>
