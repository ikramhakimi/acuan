<?php
$photo = fn (string $file, string $alt, string $caption = ''): array => [
  'src'     => asset('samples/homeware/' . $file . '.webp'),
  'alt'     => $alt,
  'caption' => $caption,
];

component('lightbox', [
  'id'      => 'pattern-lightbox',
  'label'   => 'Photos of the Dome Table Lamp',
  'items'   => [
    $photo('dome-table-lamp-pair', 'Two dome table lamps side by side', 'Dome Table Lamp, 24 cm and 32 cm'),
    $photo('dome-table-lamp', 'Dome table lamp on a wooden surface'),
    $photo('dome-table-lamp-three-quarter', 'Dome table lamp from the side'),
    $photo('furnished-room', 'The lamp on a side table in a living room'),
  ],
  'preview' => true,
]);
