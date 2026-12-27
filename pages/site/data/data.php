<?php

// Reads the data files of the public site. Each file in this folder returns one list of records with a unique `id`.

/** Published records of a data file, keyed by ID: site_data('products')['PR-001']. */
function site_data(string $name): array
{
  $records   = require __DIR__ . '/' . $name . '.php';
  $published = array_filter($records, fn (array $record): bool => $record['status'] === 'published');

  return array_column($published, null, 'id');
}

/** Formats an amount in RM: 68 => "RM 68.00". */
function site_price(float $amount): string
{
  return 'RM ' . number_format($amount, 2);
}

/** Address of a product page: product_url('PR-001') => "/acuan/product?id=PR-001". */
function product_url(string $id): string
{
  return url('product') . '?id=' . rawurlencode($id);
}

/** WhatsApp chat with a message filled in. */
function whatsapp_url(string $number, string $message): string
{
  return 'https://wa.me/' . $number . '?text=' . rawurlencode($message);
}

/** Photo of a product, named after its ID: PR-001 => pr-001.jpg. A path in public/. Sample photos until launch. */
function product_photo(string $id): string
{
  $path = 'images/products/' . strtolower($id) . '.jpg';

  return is_file(APP_ROOT . '/public/' . $path) ? $path : 'images/products/white-cosmetic-bottle.png';
}
