<?php
/**
 * Component: icon-payment
 * Purpose:   Logo of a card brand or payment method, in its own colors on a small card.
 * Structure: Single <svg>. Hidden from screen readers unless `label` is set.
 * Data:      See icon-payment.docs.php. SVG files come from Nucleo (see LICENSE) and live in svg/.
 */
$props = array_merge([
  'name'  => '',
  'size'  => 'sm',
  'label' => '',
  'class' => '',
], $props);

$file = __DIR__ . '/svg/' . $props['name'] . '.svg';
if (preg_match('/^[a-z0-9-]+$/D', $props['name']) !== 1 || !is_file($file)) {
  throw new InvalidArgumentException('Unknown payment icon: ' . $props['name']);
}

$sizes = [
  'sm' => 'h-4.5 w-7',
  'md' => 'h-6.75 w-10.5',
  'lg' => 'h-9 w-14',
];

preg_match('/<svg[^>]*>(.*)<\/svg>/s', (string) file_get_contents($file), $matches);

// Gradient IDs must be unique on the page, or a hidden copy of a logo blanks the visible ones.
static $icon_count = 0;
$icon_count++;
$icon_content = preg_replace(
  '/( id="|url\(#|href="#)/',
  '${1}icon-payment-' . $icon_count . '-',
  trim($matches[1] ?? '')
);

$icon_attributes = $props['label'] !== ''
  ? ['role' => 'img', 'aria-label' => $props['label']]
  : ['aria-hidden' => 'true'];

// The files have a 32px square with space around the card. The viewBox crops to the card, so its edges align with text.
// overflow-visible keeps the circle of the cvc icon, which hangs over the corner.
?>
<svg
  class="<?= e(class_names('icon-payment shrink-0 overflow-visible', variant($sizes, $props['size']), $props['class'])); ?>"
  viewBox="2 7 28 18"
  <?= attributes($icon_attributes); ?>
><?= $icon_content; ?></svg>
