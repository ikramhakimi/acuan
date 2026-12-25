<?php // Variation of the hero with centered content and no highlights. Uses the data from hero-data.php. ?>
<section class="home-hero home-hero-centered">
  <div class="home-hero-container mx-auto w-full max-w-page px-gutter grid gap-group">
    <div class="home-hero-intro grid justify-items-center gap-group text-center">
      <div class="home-hero-proof flex flex-wrap items-center justify-center gap-item">
        <?php component('avatar-group', ['label' => 'Patients', 'items' => $patient_avatars, 'size' => 'sm']); ?>
        <p class="flex items-center gap-related">
          <?php component('icon', ['name' => 'star', 'size' => 'sm', 'class' => 'fill-current']); ?>
          <span><span class="font-semibold text-strong">4.9</span> · 500+ Google reviews</span>
        </p>
      </div>
      <h1 class="home-hero-title max-w-4xl text-4xl font-bold tracking-tight text-balance text-strong sm:text-5xl lg:text-6xl">
        Hair Transplant &amp; Hair Loss Treatment in Malaysia
      </h1>
      <p class="home-hero-note text-muted">Free Online Assessment · Doctor review within 24 hours</p>
      <div class="home-hero-actions flex flex-wrap justify-center gap-related">
        <?php component('button', [
          'label'         => 'Start Free Assessment',
          'icon'          => 'arrow-right',
          'icon_position' => 'end',
          'size'          => 'lg',
        ]); ?>
        <?php component('button', [
          'label'   => 'Shop Hair Care',
          'href'    => '#products',
          'variant' => 'secondary',
          'size'    => 'lg',
        ]); ?>
      </div>
    </div>

    <?php
    $results_id = 'home-results-centered';
    include __DIR__ . '/hero-media.php';
    ?>
  </div>
</section>
