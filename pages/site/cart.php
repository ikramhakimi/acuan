<?php
/**
 * Cart. Forms with .js-cart-form post here. cart.js asks for JSON and updates the drawer in place;
 * without JavaScript the browser comes back to this page, which shows the same contents.
 * Fields: action (add, update, remove or swap), id and quantity.
 */
require_once __DIR__ . '/data/account.php';

$page_title   = 'Your cart';
$page_current = 'cart';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_same_origin();
  cart_start(true);
  $fields = posted_fields();
  $result = cart_change($fields['action'] ?? '', $fields['id'] ?? '', (int) ($fields['quantity'] ?? 1));

  if (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
    ob_start();
    include __DIR__ . '/partials/cart-contents.php';
    $html = ob_get_clean();

    header('Content-Type: application/json; charset=utf-8');
    http_response_code($result['ok'] ? 200 : 422);
    echo json_encode($result + [
      'count'           => cart_count(),
      'label'           => cart_label(cart_count()),
      'html'            => $html,
      'rx_alternatives' => rx_alternatives(),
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
?>
<section class="cart mx-auto grid w-full max-w-reading gap-group px-gutter">
  <h1 class="cart-title text-3xl font-semibold tracking-tight text-strong">Your cart</h1>
  <?php if ($message !== null): ?>
    <?php component('alert', ['message' => $message['message'], 'variant' => $message['ok'] ? 'success' : 'danger']); ?>
  <?php endif; ?>
  <p class="sr-only js-cart-status" role="status"></p>
  <p class="cart-error text-danger js-cart-error" role="alert" hidden></p>
  <?php // Suggestions are for the drawer only. ?>
  <div class="js-cart-contents [&_.cart-suggestions]:hidden">
    <?php include __DIR__ . '/partials/cart-contents.php'; ?>
  </div>
</section>
