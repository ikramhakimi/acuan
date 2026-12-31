<?php

// Fonts to try in the font picker and the studio: name => [family, stack, href]. The font of the current token is left out.
$google_fonts = [
  'Be Vietnam Pro',
  'DM Sans',
  'Figtree',
  'Geist',
  'Google Sans Flex',
  // 'Hanken Grotesk',
  'IBM Plex Sans',
  'Instrument Sans',
  'Inter',
  'Rubik',
  'Onest',
  'Outfit',
  'Poppins',
  // 'Plus Jakarta Sans',
  // 'Public Sans',
  'Rethink Sans',
  // 'Source Sans 3',
  // 'Strichpunkt Sans',
  // 'Work Sans',
];

$fallbacks = array_slice(array_map('trim', explode(',', token_values()['--font-sans'])), 1);

$fonts = [];
foreach (array_diff($google_fonts, [font_family_name('--font-sans')]) as $family) {
  $name           = '"' . $family . '"';
  $fonts[$family] = [
    'family' => $family,
    'stack'  => implode(', ', array_merge([$name], array_diff($fallbacks, [$name]))),
    'href'   => 'https://fonts.googleapis.com/css2?family=' . str_replace(' ', '+', $family)
      . ':wght@400;500;600;700;900&display=swap',
  ];
}
$fonts['System font'] = [
  'family' => 'System font',
  'stack'  => 'ui-sans-serif, system-ui, sans-serif',
  'href'   => '',
];

return $fonts;
