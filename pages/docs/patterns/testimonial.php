<div class="grid overflow-hidden rounded-container-lg bg-surface shadow-raised sm:grid-cols-5">
  <div class="relative min-h-64 bg-muted sm:col-span-2">
    <img class="absolute inset-0 size-full object-cover" src="<?= e(asset('images/avatars/male-05.jpeg')); ?>" alt="" loading="lazy">
  </div>
  <figure class="grid content-center gap-group p-container-md sm:col-span-3">
    <?php component('rating', ['value' => 5, 'value_hidden' => true]); ?>
    <blockquote class="text-section-title text-balance text-strong">
      “We furnished four meeting rooms in a week. Every lamp arrived whole, and the invoice was right the first time.”
    </blockquote>
    <figcaption class="grid">
      <span class="font-medium text-strong">Marcus Boateng</span>
      <span class="text-hint text-muted">Office manager, Northside Studio</span>
    </figcaption>
  </figure>
</div>
