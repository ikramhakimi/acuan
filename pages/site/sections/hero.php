<?php
// Content from the Wireland project. Pictures are placeholders.

$highlights = [
  'New growth often shows within 4–8 months',
  'Prescription-strength ingredients',
  'Online assessment, ongoing doctor support',
];
?>
<section class="home-hero">
  <div class="home-hero-container mx-auto w-full max-w-page px-gutter grid gap-group">
    <div class="home-hero-proof flex flex-wrap items-center gap-item">
      <?php component('avatar-group', ['label' => 'Patients', 'items' => $patient_avatars, 'size' => 'sm']); ?>
      <p class="flex items-center gap-related">
        <?php component('icon', ['name' => 'star', 'size' => 'sm', 'class' => 'fill-current']); ?>
        <span><span class="font-semibold text-strong">4.9</span> · 500+ Google reviews</span>
      </p>
    </div>

    <div class="home-hero-intro grid gap-group lg:grid-cols-5 lg:gap-section">
      <div class="grid content-start gap-group lg:col-span-3">
        <h1 class="home-hero-title text-4xl font-bold tracking-tight text-balance text-strong sm:text-5xl lg:text-6xl">
          Hair Transplant &amp; Hair Loss Treatment in Malaysia
        </h1>
        <p class="home-hero-note text-muted">Free Online Assessment · Doctor review within 24 hours</p>
      </div>
      <div class="grid content-start justify-items-start gap-group lg:col-span-2">
        <ul class="home-hero-highlights grid gap-related">
          <?php foreach ($highlights as $highlight): ?>
            <li class="flex items-start gap-related">
              <?php component('icon', ['name' => 'circle-check']); ?>
              <?= e($highlight); ?>
            </li>
          <?php endforeach; ?>
        </ul>
        <div class="home-hero-actions flex flex-wrap gap-related">
          <?php component('button', [
            'label'         => 'Start Free Assessment',
            'icon'          => 'arrow-right',
            'icon_position' => 'end',
          ]); ?>
          <?php component('button', [
            'label'   => 'Shop Hair Care',
            'href'    => '#products',
            'variant' => 'secondary',
          ]); ?>
        </div>
      </div>
    </div>

    <?php
    $results_id = 'home-results';
    include __DIR__ . '/hero-media.php';
    ?>
  </div>
</section>
