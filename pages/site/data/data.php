<?php

// Reads the data files of the public site. Each file in this folder returns one list of records with a unique `id`.

/** Published records of a data file, keyed by ID: site_data('products')['PR-001']. */
function site_data(string $name): array
{
  $records   = require __DIR__ . '/' . $name . '.php';
  $published = array_filter($records, fn (array $record): bool => $record['status'] === 'published');

  return array_column($published, null, 'id');
}

/** Published products of the shop, keyed by ID: shop_products()['RR-001']. The one place that picks the catalogue. */
function shop_products(): array
{
  static $catalogue = null;
  $catalogue = $catalogue ?? site_data('clinic-products');

  // Apply preview stock to a copy so the cached catalogue stays unchanged.
  $products = $catalogue;
  foreach ($_SESSION['preview_stock'] ?? [] as $id => $stock) {
    if (isset($products[$id])) {
      $products[$id]['stock'] = $stock;
    }
  }

  return $products;
}

/** Whether people can buy a product themselves. Prescription products need a doctor first. */
function can_add_to_cart(array $product): bool
{
  return $product['stock'] > 0 && !$product['prescription'];
}

// Class for a card on the order pages: its title has the size and font of the Order Summary title beside it.
const ORDER_CARD_TITLE = '[&_.card-title]:text-2xl [&_.card-title]:font-display';

/** What one of a product costs less than its regular price, or 0. */
function product_saving(array $product): float
{
  return max(0, ($product['regular_price'] ?? 0) - $product['price']);
}

/** Formats an amount in RM: 68 => "RM 68.00". */
function site_price(float $amount): string
{
  return 'RM ' . number_format($amount, 2);
}

/** Address of a product page: product_url('RR-001') => "/acuan/product?id=RR-001". */
function product_url(string $id): string
{
  return url('product') . '?id=' . rawurlencode($id);
}

/** Product name without its pack size: "Finas Blue, 30 Capsules" => "Finas Blue". Other names stay as they are. */
function product_base_name(array $product): string
{
  return preg_replace('/, \d+ Capsules$/', '', $product['name']);
}

/** The pack sizes of a product, itself included, in catalogue order. One record means there is no size to choose. */
function product_sizes(array $product): array
{
  $base_name = product_base_name($product);

  return array_values(array_filter(
    shop_products(),
    fn (array $item): bool => product_base_name($item) === $base_name
  ));
}

/** WhatsApp chat with a message filled in. */
function whatsapp_url(string $number, string $message): string
{
  return 'https://wa.me/' . $number . '?text=' . rawurlencode($message);
}

/** Relative path for both assessment links and the redirect after Start New Assessment. */
function assessment_quiz_path(string $id = ''): string
{
  return 'assessment-quiz' . ($id === '' ? '' : '?product=' . rawurlencode($id));
}

/** Attributes that give rx-dialog.js the product to show. Leave out the link on the page of the product itself. */
function rx_attributes(array $product, bool $has_link = true, ?string $state = null): array
{
  if (!$product['prescription']) {
    return [];
  }

  $state = $state ?? rx_state($product);
  if (in_array($state, ['recommended', 'refill', 'sold_out'], true)) {
    return [];
  }

  $copy = rx_dialog_copy($product, $state);

  return [
    'data-rx-state'       => $state,
    'data-rx-name'        => $product['name'],
    'data-rx-title'       => $copy['title'],
    'data-rx-description' => $copy['description'],
    'data-rx-price'       => site_price($product['price']),
    'data-rx-photo'       => asset(product_photo($product['id'])),
    'data-rx-href'        => $has_link ? product_url($product['id']) : '',
    'data-rx-assessment'  => $state === 'start' ? url(assessment_quiz_path($product['id'])) : '',
  ];
}

/** Photo of a product, from its record. A path in public/. Sample photos until launch. */
function product_photo(string $id): string
{
  $path = shop_products()[$id]['photo'] ?? '';

  return $path !== '' ? $path : 'images/products/pr-013.jpg';
}

// Whether the clinic is open at this moment, in the clinic's own time. Public holidays are not taken into account.
function clinic_is_open(array $clinic, DateTime $now): bool
{
  $today = (int) $now->format('N');
  $time  = $now->format('H:i');

  foreach ($clinic['hours'] as $row) {
    if (in_array($today, $row['days'], true) && $row['open'] !== '') {
      return $time >= $row['open'] && $time < $row['close'];
    }
  }

  return false;
}
