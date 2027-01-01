<?php ob_start(); ?>
<div class="p-related pb-0">
  <img class="aspect-video w-full rounded-container bg-media object-cover" src="<?= e(asset('samples/homeware/wall-shelves.webp')); ?>" alt="Wall shelves with bowls and vases" loading="lazy">
</div>
<?php $media = ob_get_clean(); ?>
<?php ob_start(); ?>
<div class="grid gap-item">
  <div class="grid justify-items-start gap-related">
    <?php component('badge', ['label' => 'Guide', 'variant' => 'info']); ?>
    <h2 class="text-content-title text-pretty text-strong">How to style a shelf you use every day</h2>
    <p class="leading-content">Start with the things you reach for, then leave a third of the space empty.</p>
  </div>
  <div class="flex items-center gap-inset">
    <?php component('avatar', $people['mei_ling'] + ['decorative' => true]); ?>
    <div class="grid">
      <span class="font-medium text-strong">Mei Ling Tan</span>
      <span class="text-hint text-muted">12 Dec, 6 min read</span>
    </div>
  </div>
</div>
<?= $pattern_card(['media' => $media, 'content' => ob_get_clean()]); ?>
