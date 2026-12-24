<?php
/**
 * Component: icon
 * Purpose:   Inline SVG icon that takes the current text color.
 * Structure: Single <svg>. Hidden from screen readers unless `label` is set.
 * Data:      See icon.docs.php. SVG files come from Lucide (see LICENSE) and live in svg/.
 */
$props = array_merge([
  'name'  => '',
  'size'  => 'md',
  'label' => '',
  'class' => '',
], $props);

$file = __DIR__ . '/svg/' . $props['name'] . '.svg';
if (preg_match('/^[a-z0-9-]+$/D', $props['name']) !== 1 || !is_file($file)) {
  throw new InvalidArgumentException('Unknown icon: ' . $props['name']);
}

$sizes = [
  'sm' => 'size-4',
  'md' => 'size-5',
  'lg' => 'size-6',
];

preg_match('/<svg[^>]*>(.*)<\/svg>/s', (string) file_get_contents($file), $matches);

$icon_attributes = $props['label'] !== ''
  ? ['role' => 'img', 'aria-label' => $props['label']]
  : ['aria-hidden' => 'true'];
?>
<svg
  class="<?= e(class_names('icon shrink-0', variant($sizes, $props['size']), $props['class'])); ?>"
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="2"
  stroke-linecap="round"
  stroke-linejoin="round"
  <?= attributes($icon_attributes); ?>
><?= trim($matches[1] ?? ''); ?></svg>
