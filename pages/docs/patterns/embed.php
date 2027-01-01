<?php
$button_color  = '#4f46e5';
$snippet       = <<<HTML
<script
  src="https://example.com/buy.js"
  data-product="dome-table-lamp"
  data-color="{$button_color}"
  async
></script>
HTML;
// The browser draws the color input, so its swatch needs its own corners and no border.
$color_classes = class_names(
  'block h-control-md cursor-pointer p-tight pointer-coarse:h-control-lg',
  '[&::-moz-color-swatch]:rounded-item [&::-moz-color-swatch]:border-0',
  '[&::-webkit-color-swatch-wrapper]:p-0',
  '[&::-webkit-color-swatch]:rounded-item [&::-webkit-color-swatch]:border-0',
  require APP_ROOT . '/components/field/control-classes.php',
  'js-embed-color'
);
$color_attributes = [
  'id'               => 'pattern_embed_color',
  'name'             => 'pattern_embed_color',
  'type'             => 'color',
  'value'            => $button_color,
  'aria-describedby' => 'pattern_embed_color-hint',
];
?>
<?php ob_start(); ?>
<div class="grid gap-item js-embed">
  <?php component('field', [
    'label'   => 'Button color',
    'id'      => 'pattern_embed_color',
    'hint'    => 'The code below follows your choice.',
    'content' => '<input class="' . e($color_classes) . '"' . attributes($color_attributes) . '>',
  ]); ?>
  <?php component('code-block', [
    'label'    => 'Code for the buy button',
    'language' => 'text',
    'code'     => $snippet,
  ]); ?>
  <p class="text-hint text-muted">Paste it where the button should show. It works on any website.</p>
</div>
<?= $pattern_card([
  'title'       => 'Add the shop to your site',
  'description' => 'Sell the Dome Table Lamp from your own page.',
  'content'     => ob_get_clean(),
]); ?>
