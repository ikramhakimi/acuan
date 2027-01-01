<?php // An entry from a magazine page: the picture sets the width, and the text hangs below it on the page. ?>
<?php ob_start(); ?>
<div>
  <?php component('image', [
    'src'   => asset('samples/homeware/wall-shelves.webp'),
    'alt'   => 'Wall shelves with bowls and vases',
    'ratio' => 'video',
  ]); ?>
</div>
<div class="grid justify-items-start gap-related">
  <?php component('badge', ['label' => 'Guide', 'variant' => 'info']); ?>
  <h2 class="text-page-title text-pretty text-strong">How to style a shelf you use every day</h2>
  <p class="leading-content">Start with the things you reach for, then leave a third of the space empty.</p>
</div>
<div class="flex items-center gap-inset">
  <?php component('avatar', $people['mei_ling'] + ['decorative' => true]); ?>
  <div class="grid">
    <span class="font-medium text-strong">Mei Ling Tan</span>
    <span class="text-hint text-muted">12 Dec, 6 min read</span>
  </div>
</div>
<?= $pattern_open(ob_get_clean(), 'grid gap-item pb-item'); ?>
