<?php
/**
 * Preview and Code tabs for one example on a component page.
 * Data: $name (component), $example (items, and optional code), $demo_id and $demo_label.
 *       An example can set component, to show another component than the page's own, and overlay, to put
 *       the preview on the color behind a dialog. scene (mist or ink) puts it on that scene color.
 */
$scene_classes = [
  'mist' => 'rounded-b-container bg-mist text-strong',
  'ink'  => 'rounded-b-container bg-ink text-on-ink',
];

$preview_classes = class_names(
  'docs-preview flex min-h-48 flex-wrap content-center items-center justify-center gap-item p-container-lg',
  !empty($example['overlay']) ? 'rounded-b-container bg-overlay' : '',
  !empty($example['scene']) ? variant($scene_classes, $example['scene']) : ''
);
?>
<?php ob_start(); ?>
<div class="<?= e($preview_classes); ?>">
  <?php foreach ($example['items'] as $props): ?>
    <?php component($example['component'] ?? $name, $props); ?>
  <?php endforeach; ?>
</div>
<?php
$preview = ob_get_clean();

component('tabs', [
  'id'      => $demo_id,
  'label'   => $demo_label,
  'variant' => 'framed',
  'class'   => 'docs-demo mt-item',
  'tabs'    => [
    ['label' => 'Preview', 'content' => $preview],
    [
      'label'   => 'Code',
      'content' => component_html('code-block', [
        'code'    => component_example_code($name, $example),
        'label'   => $demo_label . ' code',
        'variant' => 'flush',
      ]),
    ],
  ],
]);
