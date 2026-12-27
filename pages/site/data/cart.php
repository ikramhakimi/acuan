<?php

// Shopping cart, kept in the session as product ID => quantity. Prices and stock always come from the catalogue.
// Starting a session sends a cookie, so call cart_start() before any output.
require_once __DIR__ . '/data.php';

// The cart, the account and the last order stay for 30 days.
const SESSION_DAYS = 30;

/** Opens the session. Without $create it does so only for people who have a cart, so others get no cookie. */
function cart_start(bool $create = false): void
{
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

/** Lines of the cart: [product, quantity, amount]. Leaves out products that can no longer be bought. */
function cart_lines(): array
{
  $products = site_data('products');
  $lines    = [];

  foreach ($_SESSION['cart'] ?? [] as $id => $quantity) {
    $product  = $products[$id] ?? null;
    $quantity = min((int) $quantity, $product['stock'] ?? 0);

    if ($quantity > 0) {
      $lines[] = ['product' => $product, 'quantity' => $quantity, 'amount' => $product['price'] * $quantity];
    }
  }

  return $lines;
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
 * Returns the set, its products, the IDs of those in the cart, the saving against buying each on its own,
 * and what a swap adds to the total (negative when the cart gets cheaper).
 */
function cart_set_offer(): ?array
{
  $products = site_data('products');
  $in_cart  = array_column(array_column(cart_lines(), 'product'), 'id');
  $covered  = array_merge([], ...array_map(fn (string $id): array => $products[$id]['items'] ?? [], $in_cart));
  $price_of = fn (array $ids): float => (float) array_sum(array_map(fn (string $id): float => $products[$id]['price'], $ids));
  $offers   = [];

  foreach ($products as $set) {
    $items = $set['items'] ?? [];
    $owned = array_values(array_intersect($items, $in_cart));

    // Leaves out sets that repeat a product of a set in the cart, and sets with a product that is not published.
    if ($set['type'] !== 'set' || $set['stock'] < 1 || $owned === [] || array_intersect($items, $covered) !== []
      || array_diff($items, array_keys($products)) !== []) {
      continue;
    }

    $offers[] = [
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

/** Puts a set in the cart in place of one of each of its products. Any extra quantity of a product stays. */
function cart_swap(array $set): array
{
  $quantities = array_column(array_map(
    fn (array $line): array => ['id' => $line['product']['id'], 'quantity' => $line['quantity']],
    cart_lines()
  ), 'quantity', 'id');
  $owned      = array_intersect($set['items'] ?? [], array_keys($quantities));

  if ($owned === []) {
    return ['ok' => false, 'message' => 'Your cart has no products from this set. Add the set from its page instead.'];
  }

  $result = cart_change('add', $set['id'], 1);
  if (!$result['ok']) {
    return $result;
  }

  foreach ($owned as $id) {
    $_SESSION['cart'][$id] = $quantities[$id] - 1;
    if ($_SESSION['cart'][$id] < 1) {
      unset($_SESSION['cart'][$id]);
    }
  }

  return ['ok' => true, 'message' => 'Swapped to ' . $set['name'] . '.'];
}

/** Adds, updates or removes a product, or swaps products for a set. Returns ['ok' => bool, 'message' => text for the person]. */
function cart_change(string $action, string $id, int $quantity): array
{
  $product = site_data('products')[$id] ?? null;
  $current = 0;

  foreach (cart_lines() as $line) {
    if ($line['product']['id'] === $id) {
      $current = $line['quantity'];
    }
  }

  if ($action === 'remove') {
    unset($_SESSION['cart'][$id]);
    // The next time the cart shows, it offers to put this back.
    $_SESSION['cart_removed'] = $current > 0 ? ['id' => $id, 'quantity' => $current] : null;
    return ['ok' => true, 'message' => ($product['name'] ?? 'The product') . ' removed.'];
  }

  if ($product === null || $product['stock'] < 1 || !in_array($action, ['add', 'update', 'swap'], true)) {
    return ['ok' => false, 'message' => 'This product is not available right now.'];
  }

  if ($action === 'swap') {
    return cart_swap($product);
  }

  if ($quantity < 1) {
    return ['ok' => false, 'message' => 'Choose a quantity of 1 or more.'];
  }

  $total = $action === 'add' ? $current + $quantity : $quantity;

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
