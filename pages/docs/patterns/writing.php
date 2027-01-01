<?php ob_start(); ?>
<div class="grid gap-item js-writing">
  <div class="flex items-center gap-inset rounded-control bg-muted p-inset">
    <div class="w-12 shrink-0">
      <?php component('image', ['src' => asset('samples/homeware/rounded-vase.webp'), 'ratio' => 'square']); ?>
    </div>
    <div class="grid min-w-0">
      <span class="font-medium text-strong">Rounded Vase</span>
      <span class="text-hint text-muted">3 photos and 6 details</span>
    </div>
  </div>
  <div class="grid gap-related">
    <p>
      <?php component('shimmer', [
        'text'       => 'Writing from your photos…',
        'class'      => 'js-writing-status',
        'attributes' => ['role' => 'status'],
      ]); ?>
    </p>
    <p class="leading-content text-strong">
      A quiet shape for a single branch or a full bunch. The sand glaze is mixed by hand, so no two vases look quite
      the same. The narrow neck keeps tall stems upright, and the base is heavy enough to
      <span class="ml-0.5 inline-block h-4 w-0.5 translate-y-0.5 bg-primary js-writing-caret" aria-hidden="true"></span>
    </p>
  </div>
  <?php component('button', ['label' => 'Stop Writing', 'variant' => 'secondary', 'class' => 'js-writing-toggle']); ?>
</div>
<?= $pattern_card(['title' => 'Product description', 'content' => ob_get_clean()]); ?>
