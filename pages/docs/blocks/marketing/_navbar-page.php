<?php
/** A sample page below the Navbar block: a picture to lie on, then enough to scroll. Not part of the block. */
$rooms = [
  'room-living'  => ['Living room', 'A soft sofa and one warm lamp.'],
  'room-kitchen' => ['Kitchen', 'Mugs within reach of the kettle.'],
  'room-bedroom' => ['Bedroom', 'Nothing on the floor but a rug.'],
];
?>
<div class="navbar-page bg-surface">
  <?php if ($view === 'floating'): ?>
    <section class="navbar-page-hero relative isolate flex min-h-[85vh] items-end bg-ink text-on-ink">
      <img class="navbar-page-picture absolute inset-0 -z-10 size-full object-cover" src="<?= e($sample_image('evening-room')); ?>" alt="">
      <div class="navbar-page-shade absolute inset-x-0 bottom-0 -z-10 h-1/2 bg-linear-to-t from-overlay-strong to-transparent"></div>
      <div class="navbar-page-text mx-auto grid w-full max-w-page gap-item px-gutter pt-40 pb-section">
        <h2 class="navbar-page-title max-w-reading text-5xl font-semibold tracking-tight text-balance">The room gets quiet. The light stays.</h2>
      </div>
    </section>
  <?php else: ?>
    <section class="navbar-page-hero mx-auto grid max-w-wide items-center gap-group px-gutter py-page-y md:grid-cols-2">
      <div class="navbar-page-text grid gap-item">
        <h2 class="navbar-page-title text-5xl font-semibold tracking-tight text-balance text-strong">Quiet things for busy rooms</h2>
        <p class="navbar-page-lead max-w-narrow text-lg">Lamps, stools and tableware, made in small batches and built to be repaired.</p>
      </div>
      <img class="navbar-page-picture aspect-3/2 w-full rounded-container-lg object-cover" src="<?= e($sample_image('furnished-room')); ?>" alt="">
    </section>
  <?php endif; ?>
  <section class="navbar-page-rooms mx-auto grid max-w-wide gap-group px-gutter py-page-y sm:grid-cols-3">
    <?php foreach ($rooms as $picture => [$title, $text]): ?>
      <div class="navbar-page-room">
        <img class="navbar-page-room-picture aspect-3/4 w-full rounded-container-lg object-cover" src="<?= e($sample_image($picture)); ?>" alt="">
        <h3 class="navbar-page-room-title mt-item text-card-title text-strong"><?= e($title); ?></h3>
        <p class="navbar-page-room-text mt-tight"><?= e($text); ?></p>
      </div>
    <?php endforeach; ?>
  </section>
</div>
