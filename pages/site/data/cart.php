<?php

// Shopping cart, kept in the session as product ID => quantity. Prices and stock always come from the catalogue.
// Starting a session sends a cookie, so call cart_start() before any output.
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/preview.php';

// The cart, the account and the last order stay for 30 days.
const SESSION_DAYS = 30;

// Products without a prescription to offer in the dialog of an Rx product, best offer first.
const RX_ALTERNATIVES = ['RR-004', 'RR-001', 'RR-002'];

/** Opens the session. Without $create it does so only for people who have a cart, so others get no cookie. */
function cart_start(bool $create = false): void
{
  // Both the page and its layout call here. Keep the same sample, even after a page consumes a notice.
  static $preview_started = false;
  if ($preview_started) {
    return;
  }

  $state = preview_state();
  if ($state !== 'live') {
    $_SESSION        = preview_session($state, preview_group()['states'][$state]);
    $preview_started = true;
    return;
  }

  $name = 'site_cart';

  if (session_status() === PHP_SESSION_ACTIVE || (!$create && !isset($_COOKIE[$name]))) {
    return;
  }

  session_start([
    'name'            => $name,
    'use_strict_mode' => true,
    'gc_maxlifetime'  => SESSION_DAYS * 86400,
    'cookie_lifetime' => SESSION_DAYS * 86400,
    'cookie_path'     => base_path() . '/',
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure'   => ($_SERVER['HTTPS'] ?? 'off') !== 'off',
  ]);
}

/** Stops a form post that comes from another site. Browsers send Origin with every form post. */
function require_same_origin(): void
{
  $origin = parse_url($_SERVER['HTTP_ORIGIN'] ?? '');
  $sender = ($origin['host'] ?? '') . (isset($origin['port']) ? ':' . $origin['port'] : '');

  if ($sender !== '' && $sender !== $_SERVER['HTTP_HOST']) {
    http_response_code(403);
    exit;
  }
}

/** Text fields of a form post, trimmed. Anything that is not text becomes empty. */
function posted_fields(): array
{
  return array_map(fn ($value): string => is_string($value) ? trim($value) : '', $_POST);
}

/** Sends the browser to another page of the site after a form post. */
function redirect_to(string $path): void
{
  header('Location: ' . url($path), true, 303);
  exit;
}

/** The most of one product that the cart can hold. A prescription covers one pack at a time. */
function cart_limit(array $product): int
{
  return $product['prescription'] ? min(1, $product['stock']) : $product['stock'];
}

/** Lines of the cart: [product, quantity, amount]. Leaves out products that can no longer be bought. */
function cart_lines(): array
{
  $products = shop_products();
  $lines    = [];

  foreach ($_SESSION['cart'] ?? [] as $id => $quantity) {
    $product  = $products[$id] ?? null;
    $max      = $product === null || !can_order($product) ? 0 : cart_limit($product);
    $quantity = min((int) $quantity, $max);

    if ($quantity > 0) {
      $lines[] = ['product' => $product, 'quantity' => $quantity, 'amount' => $product['price'] * $quantity];
    }
  }

  return $lines;
}

/**
 * Takes out prescription products that the doctor no longer allows, and says why, or returns ''. One that is sold out only stays
 * out of cart_lines().
 */
function cart_refuse(): string
{
  $products = shop_products();
  $messages = [];

  foreach (array_keys($_SESSION['cart'] ?? []) as $id) {
    $product = $products[$id] ?? null;
    if ($product === null || !$product['prescription'] || $product['stock'] < 1 || can_order($product)) {
      continue;
    }

    unset($_SESSION['cart'][$id]);
    $messages[] = $product['name'] . ' was taken out of your cart. ' . rx_refusal($product);
  }

  return implode(' ', $messages);
}

/**
 * Sends the client back to the cart with the reason, when a product had to leave it. Nothing is ordered. $draft are fields of the
 * checkout form that were not checked yet, so the form can show them again.
 */
function require_cart_approval(array $draft = []): void
{
  $message = cart_refuse();
  if ($message !== '') {
    if ($draft !== []) {
      $_SESSION['checkout_draft'] = $draft;
    }
    $_SESSION['cart_message'] = ['ok' => false, 'message' => $message];
    redirect_to('cart');
  }
}

/** How many of one product are in the cart. */
function cart_quantity(string $id): int
{
  foreach (cart_lines() as $line) {
    if ($line['product']['id'] === $id) {
      return $line['quantity'];
    }
  }

  return 0;
}

/** HTML of the parts of a product page that change with the cart, by name. Only for a product that people can order. */
function product_cart_parts(array $product): array
{
  return include __DIR__ . '/../partials/product-cart.php';
}

/** IDs of RX_ALTERNATIVES that people can buy and the cart does not cover yet, on its own or in a set. */
function rx_alternatives(): array
{
  $products = shop_products();
  $covered  = [];

  foreach (cart_lines() as $line) {
    $covered = array_merge($covered, [$line['product']['id']], $line['product']['items'] ?? []);
  }

  return array_values(array_filter(RX_ALTERNATIVES, function (string $id) use ($products, $covered): bool {
    $ids = array_merge([$id], $products[$id]['items'] ?? []);

    return isset($products[$id]) && can_add_to_cart($products[$id]) && array_intersect($ids, $covered) === [];
  }));
}

/** Number of items in the cart, for the navbar. */
function cart_count(): int
{
  return array_sum(array_column(cart_lines(), 'quantity'));
}

/** Label of the cart button: "Cart, 2 items". */
function cart_label(int $count): string
{
  return $count === 0 ? 'Cart' : 'Cart, ' . $count . ($count === 1 ? ' item' : ' items');
}

/**
 * The set to offer in place of single products in the cart, or null. The one with the fewest products still to get wins.
 * Returns a title, the set, its products, the IDs of those in the cart, the saving against buying each on its own,
 * and what a swap adds to the total (negative when the cart gets cheaper).
 */
function cart_set_offer(): ?array
{
  $products = shop_products();
  $in_cart  = array_column(array_column(cart_lines(), 'product'), 'id');
  $covered  = array_merge([], ...array_map(fn (string $id): array => $products[$id]['items'] ?? [], $in_cart));
  $price_of = fn (array $ids): float => (float) array_sum(array_map(fn (string $id): float => $products[$id]['price'], $ids));
  $offers   = [];

  foreach ($products as $set) {
    $items = $set['items'] ?? [];
    $owned = array_values(array_intersect($items, $in_cart));

    // Leaves out sets that repeat a product of a set in the cart, and sets with a product that is not published.
    if ($set['type'] !== 'set' || !can_add_to_cart($set) || $owned === [] || array_intersect($items, $covered) !== []
      || array_diff($items, array_keys($products)) !== []) {
      continue;
    }

    $offers[] = [
      'title'  => count($owned) === count($items) ? 'Pay Less with the Set' : 'Complete the Set',
      'set'    => $set,
      'items'  => array_map(fn (string $id): array => $products[$id], $items),
      'owned'  => $owned,
      'saving' => $price_of($items) - $set['price'],
      'extra'  => $set['price'] - $price_of($owned),
    ];
  }

  $rank = fn (array $offer): array => [count($offer['items']) - count($offer['owned']), -count($offer['owned']), $offer['set']['id']];
  usort($offers, fn (array $a, array $b): int => $rank($a) <=> $rank($b));

  return $offers[0] ?? null;
}

/**
 * IDs in the cart that a set takes the place of, one of each: smaller sets with only its products, then its products
 * that no such set covers.
 */
function cart_replaced(array $set): array
{
  $products = shop_products();
  $in_cart  = array_column(array_column(cart_lines(), 'product'), 'id');
  $items    = $set['items'] ?? [];
  $replaced = [];
  $covered  = [];

  foreach ($in_cart as $id) {
    $inside = $products[$id]['items'] ?? [];

    if ($id !== $set['id'] && $inside !== [] && array_diff($inside, $items) === [] && array_intersect($inside, $covered) === []) {
      $replaced[] = $id;
      $covered    = array_merge($covered, $inside);
    }
  }

  return array_merge($replaced, array_values(array_diff(array_intersect($items, $in_cart), $covered)));
}

/** Puts a set in the cart in place of one of each thing that cart_replaced() finds. Any extra quantity stays. */
function cart_swap(array $set): array
{
  $quantities = array_column(array_map(
    fn (array $line): array => ['id' => $line['product']['id'], 'quantity' => $line['quantity']],
    cart_lines()
  ), 'quantity', 'id');
  $replaced   = cart_replaced($set);

  if ($replaced === []) {
    return ['ok' => false, 'message' => 'Your cart has no products from this set. Add the set from its page instead.'];
  }

  $before = $_SESSION['cart'];
  $result = cart_change('add', $set['id'], 1);
  if (!$result['ok']) {
    return $result;
  }

  foreach ($replaced as $id) {
    $_SESSION['cart'][$id] = $quantities[$id] - 1;
    if ($_SESSION['cart'][$id] < 1) {
      unset($_SESSION['cart'][$id]);
    }
  }

  // The next time the cart shows, it offers to undo this.
  $_SESSION['cart_swapped'] = [
    'id'       => $set['id'],
    'before'   => $before,
    'after'    => $_SESSION['cart'],
    'is_shown' => false,
  ];

  return ['ok' => true, 'message' => 'Swapped to ' . $set['name'] . '.'];
}

/** The last swap, or null when there was none or the cart has changed since. Undo would lose that change. */
function cart_last_swap(): ?array
{
  $swap = $_SESSION['cart_swapped'] ?? null;

  return $swap !== null && $swap['after'] === ($_SESSION['cart'] ?? []) ? $swap : null;
}

/** Puts the cart back as it was before the last swap, with the same quantities and order. */
function cart_undo_swap(): array
{
  $swap = cart_last_swap();
  unset($_SESSION['cart_swapped']);

  if ($swap === null) {
    return ['ok' => false, 'message' => 'Your cart has changed since the swap. Remove the set and add the products again.'];
  }

  $_SESSION['cart'] = $swap['before'];

  return ['ok' => true, 'message' => 'Swap undone. Your cart is as it was before.'];
}

/**
 * Adds, updates or removes a product, swaps products for a set, undoes the last swap, or adds an earlier order again
 * (its number is the $id).
 * Returns ['ok' => bool, 'message' => text for the person].
 */
function cart_change(string $action, string $id, int $quantity): array
{
  if ($action === 'reorder') {
    return order_again($id);
  }

  if ($action === 'undo-swap') {
    return cart_undo_swap();
  }

  $product = shop_products()[$id] ?? null;
  $current = cart_quantity($id);

  if ($action === 'remove') {
    unset($_SESSION['cart'][$id]);
    // The next time the cart shows, it offers to put this back.
    $_SESSION['cart_removed'] = $current > 0 ? ['id' => $id, 'quantity' => $current] : null;
    return ['ok' => true, 'message' => ($product['name'] ?? 'The product') . ' removed.'];
  }

  if ($product === null || $product['stock'] < 1 || !in_array($action, ['add', 'update', 'swap'], true)) {
    return ['ok' => false, 'message' => 'This product is not available right now.'];
  }

  if (!can_order($product)) {
    return ['ok' => false, 'message' => rx_refusal($product)];
  }

  if ($action === 'swap') {
    return cart_swap($product);
  }

  if ($quantity < 1) {
    return ['ok' => false, 'message' => 'Choose a quantity of 1 or more.'];
  }

  $total = $action === 'add' ? $current + $quantity : $quantity;

  if ($product['prescription'] && $total > cart_limit($product)) {
    return ['ok' => false, 'message' => 'You can order one pack of a prescription product at a time.'];
  }

  if ($total > $product['stock']) {
    $in_cart = $action === 'add' && $current > 0 ? ' and your cart has ' . $current : '';
    return ['ok' => false, 'message' => 'Only ' . $product['stock'] . ' left' . $in_cart . '. Choose a lower quantity.'];
  }

  $_SESSION['cart'][$id] = $total;

  return [
    'ok'      => true,
    'message' => $action === 'add' ? $product['name'] . ' added to your cart.' : 'Quantity changed to ' . $total . '.',
  ];
}
