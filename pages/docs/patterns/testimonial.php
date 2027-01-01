<?php // The quote is the design, so it gets display type and open space. The portrait is the only surface. ?>
<?php ob_start(); ?>
<div class="grid gap-group sm:grid-cols-5">
  <div class="relative min-h-72 overflow-hidden rounded-container-lg bg-media sm:col-span-2">
    <img class="absolute inset-0 size-full object-cover" src="<?= e(asset('images/avatars/male-05.webp')); ?>" alt="" loading="lazy">
  </div>
  <figure class="grid content-center gap-group max-sm:pb-container-md sm:col-span-3 sm:pr-container-md">
    <?php component('rating', ['value' => 5, 'value_hidden' => true]); ?>
    <blockquote class="text-page-title text-pretty text-strong">
      “We furnished four meeting rooms in a week. Every lamp arrived whole, and the invoice was right the first time.”
    </blockquote>
    <figcaption class="grid">
      <span class="font-medium text-strong">Marcus Boateng</span>
      <span class="text-hint text-muted">Office manager, Northside Studio</span>
    </figcaption>
  </figure>
</div>
<?= $pattern_open(ob_get_clean()); ?>
