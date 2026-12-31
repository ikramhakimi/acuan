<?php

// Complete the Set: what a set offers to someone who has, or is looking at, one of its products.
// Used by partials/set-steps.php on the cart and product pages. Prices always come from the catalogue.
require_once __DIR__ . '/account.php';

// Names for sentences and buttons, where the full name is too long. Other products use their full name.
const SET_SHORT_NAMES = [
  'RR-001' => 'Shampoo',
  'RR-002' => 'Solution',
  'RR-003' => 'Powder',
  'RR-004' => 'Duo',
  'RR-005' => 'Trio',
];

/** Sets that people can buy and whose products are all published, smallest first. */
function sets_on_offer(): array
{
  $products = shop_products();
  $sets     = array_filter($products, function (array $item) use ($products): bool {
    return $item['type'] === 'set' && can_add_to_cart($item) && array_diff($item['items'], array_keys($products)) === [];
  });

  uasort($sets, fn (array $a, array $b): int => count($a['items']) <=> count($b['items']));

  return $sets;
}

/** What one of each of these products costs on its own. */
function set_separate_price(array $ids): float
{
  return (float) array_sum(array_map(fn (string $id): float => shop_products()[$id]['price'], $ids));
}

/**
 * Data of the section. $viewing is the ID of the product page, or '' in the cart.
 *   kind:   offer, complete (a set in the cart has the product already), inside (page of a set), prescription or none.
 *   base:   IDs of the products people start from: those in the cart, or the product of the page when there are none.
 *   owned:  IDs of the set products in the cart, on their own or in a smaller set.
 *   held:   IDs of the sets in the cart.
 *   cost:   what the base costs now.
 *   offers: sets that have everything in the base, smallest first: set, missing (IDs), separate (price on their own),
 *           saving, replaces (IDs in the cart) and extra (change in what people pay, negative when it is less).
 */
function set_steps(string $viewing = ''): array
{
  $products = shop_products();
  $product  = $products[$viewing] ?? null;
  $steps    = ['kind' => 'none', 'viewing' => $viewing, 'base' => [], 'owned' => [], 'held' => [], 'cost' => 0, 'offers' => []];

  if (($product['type'] ?? '') === 'set') {
    $items = array_values(array_intersect($product['items'], array_keys($products)));

    return ['kind' => $items === [] ? 'none' : 'inside', 'base' => $items] + $steps;
  }

  if ($product !== null && $product['prescription']) {
    return ['kind' => rx_state($product) === 'start' ? 'prescription' : 'none'] + $steps;
  }

  $sets    = sets_on_offer();
  $in_cart = array_column(array_column(cart_lines(), 'product'), 'id');
  $held    = array_values(array_intersect(array_keys($sets), $in_cart));
  $items   = fn (array $ids): array => array_merge([], ...array_map(fn (string $id): array => $products[$id]['items'] ?? [], $ids));
  $members = array_unique($items(array_keys($sets)));
  $owned   = array_values(array_intersect($members, array_merge($in_cart, $items($held))));
  // Products of a kit in the cart. A set with one of them would repeat it.
  $blocked = $items(array_diff($in_cart, $held));
  $base    = $owned === [] && in_array($viewing, $members, true) ? [$viewing] : $owned;

  if ($base === [] || ($viewing !== '' && !in_array($viewing, $members, true))) {
    return $steps;
  }

  $steps['base']  = $base;
  $steps['owned'] = $owned;
  $steps['held']  = $held;
  $steps['cost']  = set_separate_price($held === [] ? $base : array_merge($held, array_diff($base, $items($held))));

  foreach ($sets as $id => $set) {
    if (in_array($id, $held, true) || array_diff($base, $set['items']) !== [] || array_intersect($set['items'], $blocked) !== []) {
      continue;
    }

    $separate          = set_separate_price($set['items']);
    $steps['offers'][] = [
      'set'      => $set,
      'missing'  => array_values(array_diff($set['items'], $base)),
      'separate' => $separate,
      'saving'   => $separate - $set['price'],
      'replaces' => cart_replaced($set),
      'extra'    => $set['price'] - $steps['cost'],
    ];
  }

  if ($steps['offers'] !== []) {
    $steps['kind'] = 'offer';
  } elseif ($viewing !== '' && in_array($viewing, $items($held), true)) {
    $steps['kind'] = 'complete';
  }

  return $steps;
}

/** What the set of the page saves: separate, price and saving. Empty when it saves nothing or a product is not published. */
function set_deal(array $steps): array
{
  $set = shop_products()[$steps['viewing']] ?? [];

  if ($steps['kind'] !== 'inside' || count($steps['base']) !== count($set['items'])) {
    return [];
  }

  $separate = set_separate_price($steps['base']);
  $saving   = $separate - $set['price'];

  return $saving > 0 ? ['separate' => $separate, 'price' => $set['price'], 'saving' => $saving] : [];
}

/** The section as HTML, or '' when there is nothing to show. $viewing is as in set_steps(). */
function set_steps_html(string $viewing = ''): string
{
  $steps = set_steps($viewing);

  if ($steps['kind'] === 'none') {
    return '';
  }

  ob_start();
  include __DIR__ . '/../partials/set-steps.php';

  return trim((string) ob_get_clean());
}

/** "RM 149", or "RM 79.67" when there are cents. The space does not break, so the number stays beside RM. */
function set_price(float $amount): string
{
  return "RM\u{00A0}" . number_format($amount, abs($amount - round($amount)) < 0.005 ? 0 : 2);
}

function set_short_name(string $id): string
{
  return SET_SHORT_NAMES[$id] ?? shop_products()[$id]['name'];
}

/** Joins words: "Solution and Powder", or "Shampoo, Solution and Powder". */
function set_join(array $words): string
{
  $last = (string) array_pop($words);

  return $words === [] ? $last : implode(', ', $words) . ' and ' . $last;
}

function set_steps_title(array $steps): string
{
  $titles = [
    'inside'       => 'Inside the Set',
    'complete'     => 'Your Set Is Complete',
    'prescription' => 'Two Ways to Start',
  ];

  if (isset($titles[$steps['kind']])) {
    return $titles[$steps['kind']];
  }

  // Only the largest set can still have something missing when a smaller one does not.
  return end($steps['offers'])['missing'] === [] ? 'Pay Less with the Set' : 'Complete the Set';
}

/** One or two sentences with the title. The product page gets one short sentence, because it stands beside the title. */
function set_steps_text(array $steps): string
{
  $products = shop_products();

  if ($steps['kind'] === 'prescription') {
    return product_base_name($products[$steps['viewing']]) . ' needs a doctor first. Daily care products do not.';
  }

  if ($steps['kind'] === 'inside') {
    return count($steps['base']) . ' products in one set, in the order you use them.';
  }

  if ($steps['kind'] === 'complete') {
    return 'All of these are in your cart, in the ' . $products[end($steps['held'])]['name'] . '.';
  }

  $offers  = $steps['offers'];
  $offer   = end($offers);
  $is_cart = $steps['viewing'] === '';

  if (count($offers) > 1) {
    $smaller = $offers[0]['set'];
    $added   = array_diff($offer['set']['items'], $smaller['items']);

    if (!$is_cart) {
      return 'The ' . set_short_name($offer['set']['id']) . ' adds the ' . set_join(array_map('set_short_name', $added))
        . ' for ' . set_price($offer['set']['price'] - $smaller['price']) . ' more than the '
        . set_short_name($smaller['id']) . '.';
    }

    return 'The ' . set_short_name($offer['set']['id']) . ' is ' . set_price($offer['set']['price'] - $smaller['price'])
      . ' more than the ' . set_short_name($smaller['id']) . ' and adds the ' . set_join(array_map('set_short_name', $added))
      . ', which is ' . set_price(set_separate_price($added)) . ' on its own.';
  }

  if ($offer['missing'] === []) {
    return 'The same products for ' . set_price(-$offer['extra']) . ' less than you pay now.';
  }

  $names  = set_join(array_map('set_short_name', $offer['missing']));
  $change = set_price(abs($offer['extra']));
  $text   = $offer['extra'] < 0
    ? 'Get the ' . $names . ' and pay ' . $change . ' less.'
    : 'Add the ' . $names . ' for ' . $change . ' more.';

  if (!$is_cart) {
    return $text;
  }

  return $text . (count($offer['missing']) === 1 ? ' On its own it costs ' : ' On their own they cost ')
    . set_price(set_separate_price($offer['missing'])) . '.';
}

/** Explains the saving of a set through its cheapest product, so the amount is easy to picture. */
function set_deal_text(array $steps, array $deal): string
{
  $prices = array_map(fn (string $id): float => set_separate_price([$id]), $steps['base']);
  $lowest = min($prices);
  $id     = $steps['base'][array_search($lowest, $prices, true)];
  $name   = set_short_name($id);
  $text   = 'You get the same ' . count($steps['base']) . ' products, in the same sizes, for ' . set_price($deal['saving']) . ' less. ';

  if ($deal['saving'] >= $lowest) {
    return $text . 'That covers the full price of the ' . $name . ', ' . set_price($lowest) . ' on its own.';
  }

  return $text . 'It is like paying ' . set_price($lowest - $deal['saving']) . ' for the ' . $name
    . ' instead of ' . set_price($lowest) . '.';
}

/** Exactly what the button of an offer does. */
function set_offer_note(array $offer): string
{
  if ($offer['replaces'] === []) {
    return 'Adds the ' . set_short_name($offer['set']['id']) . ' to your cart for ' . set_price($offer['set']['price']) . '.';
  }

  $names = array_map(fn (string $id): string => '1 ' . shop_products()[$id]['name'], $offer['replaces']);

  return 'Replaces ' . set_join($names) . ' in your cart. You pay ' . set_price(abs($offer['extra']))
    . ($offer['extra'] < 0 ? ' less.' : ' more.');
}
