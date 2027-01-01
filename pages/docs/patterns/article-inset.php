<?php // The picture sits inside the card: a small margin on three sides, and all four corners round. ?>
<?php ob_start(); ?>
<div class="p-related pb-0">
  <?php component('image', [
    'src'   => asset('samples/homeware/desk-flat-lay.webp'),
    'alt'   => 'Desk from above with a notebook, pens and two cups',
    'ratio' => 'photo',
  ]); ?>
</div>
<?php $media = ob_get_clean(); ?>
<?php ob_start(); ?>
<div class="grid gap-item">
  <div class="grid justify-items-start gap-related">
    <span class="text-hint text-muted">Ideas, 4 min read</span>
    <h2 class="text-content-title text-pretty text-strong">Five things a small desk needs</h2>
    <p class="leading-content">Clear the rest away. What stays should be within reach and easy on the eye.</p>
  </div>
  <?php component('link', ['label' => 'Read the guide', 'href' => '#article-inset-pattern']); ?>
</div>
<?= $pattern_card(['media' => $media, 'content' => ob_get_clean()]); ?>
