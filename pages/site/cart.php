<?php
/**
 * Cart. Forms with .js-cart-form post here. cart.js asks for JSON and updates the drawer in place;
 * without JavaScript the browser comes back to this page, which shows the same contents.
 * Fields: action (add, update, remove, swap, undo-swap or reorder), id (the order number for reorder) and quantity.
 * view is 'page' for the forms of this page, so cart.js gets the contents of the page back in place of those of the drawer.
 * product is the ID of the product page a form is on, so cart.js also gets its Complete the Set section
 * and the parts of its buy column and bar.
 */
require_once __DIR__ . '/data/sets.php';
require_once __DIR__ . '/partials/page-shell.php';

$page_title    = 'Your Cart | RR HairClinic';
$page_current  = 'cart';
$page_has_band = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_same_origin();
  cart_start(true);
  $fields = posted_fields();
  $result = cart_change($fields['action'] ?? '', $fields['id'] ?? '', (int) ($fields['quantity'] ?? 1));

  if (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
    ob_start();
    include __DIR__ . (($fields['view'] ?? '') === 'page' ? '/partials/cart-page.php' : '/partials/cart-contents.php');
    $html    = ob_get_clean();
    $viewing = shop_products()[$fields['product'] ?? ''] ?? null;

    header('Content-Type: application/json; charset=utf-8');
    http_response_code($result['ok'] ? 200 : 422);
    echo json_encode($result + [
      'count'           => cart_count(),
      'label'           => cart_label(cart_count()),
      'html'            => $html,
      'rx_alternatives' => rx_alternatives(),
      'set_html'        => ($fields['product'] ?? '') === '' ? null : set_steps_html($fields['product']),
      'product_parts'   => $viewing !== null && can_order($viewing) ? product_cart_parts($viewing) : [],
    ]);
    exit;
  }

  $_SESSION['cart_message'] = $result;
  redirect_to('cart');
}

cart_start();
$message = $_SESSION['cart_message'] ?? null;
if ($message !== null) {
  unset($_SESSION['cart_message']);
}

$refusal = cart_refuse();
if ($refusal !== '') {
  $message = ['ok' => false, 'message' => trim(($message['message'] ?? '') . ' ' . $refusal)];
}

$cart_error = preview_state() === 'cart-error'
  ? 'Only ' . shop_products()['RR-001']['stock'] . ' left. Choose a lower quantity.'
  : '';
?>
<div class="cart">
  <p class="sr-only js-cart-status" role="status"></p>
  <?php // Sticky, so the message shows wherever the change was made. ?>
  <p
    class="cart-error sticky top-0 z-sticky border-b border-danger-border bg-danger-subtle px-gutter py-row-y-md text-center text-danger js-cart-error"
    role="alert"<?= attributes(['hidden' => $cart_error === '']); ?>
  ><?= e($cart_error); ?></p>
  <?php if ($message !== null): ?>
    <?php // Same background as the header band below it. ?>
    <div class="cart-message bg-background pt-group">
      <div class="mx-auto w-full max-w-page px-gutter">
        <?php component('alert', ['message' => $message['message'], 'variant' => $message['ok'] ? 'success' : 'danger']); ?>
      </div>
    </div>
  <?php endif; ?>
  <div class="js-cart-contents">
    <?php include __DIR__ . '/partials/cart-page.php'; ?>
  </div>
</div>
