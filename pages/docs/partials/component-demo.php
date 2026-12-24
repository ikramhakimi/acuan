<?php
/**
 * Preview and Code tabs for one example on a component page.
 * Data: $name (component), $example (items, and optional code), $demo_id and $demo_label.
 *       An example can set component, to show another component than the page's own.
 */
?>
<?php ob_start(); ?>
<div class="docs-preview flex min-h-48 flex-wrap content-center items-center justify-center gap-item p-container-lg">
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
