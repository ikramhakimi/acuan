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
