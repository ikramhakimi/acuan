<?php
/**
 * Component: icon-brand
 * Purpose:   A provider mark, decorative beside a label or named when used alone.
 * Structure: One inline SVG. Each file keeps its original aspect ratio in a square slot.
 * Data:      providers.php lists allowed names. See icon-brand.docs.php for sizes and labels.
 */
$props = array_merge([
  'name'  => '',
  'size'  => 'md',
  'label' => '',
  'class' => '',
], $props);

$providers = require __DIR__ . '/providers.php';
if (!isset($providers[$props['name']])) {
  throw new InvalidArgumentException('Unknown brand icon: ' . $props['name']);
}

$sizes = ['sm' => 'size-4', 'md' => 'size-5', 'lg' => 'size-6'];
$svg   = file_get_contents(__DIR__ . '/svg/' . $props['name'] . '.svg');
preg_match('/<svg[^>]*viewBox="([^"]+)"[^>]*>(.*)<\/svg>/s', $svg, $parts);

$icon_attributes = $props['label'] !== ''
  ? ['role' => 'img', 'aria-label' => $props['label']]
  : ['aria-hidden' => 'true'];
?>
<svg
  class="<?= e(class_names('icon-brand shrink-0', variant($sizes, $props['size']), $props['class'])); ?>"
  viewBox="<?= e($parts[1]); ?>"
  <?= attributes($icon_attributes); ?>
><?= trim($parts[2]); ?></svg>
