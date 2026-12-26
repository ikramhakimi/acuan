<?php
// Copy of hero.php with a full-width marquee in place of the testimonial and the comparison.
// Content from the Wireland project. Pictures are placeholders.

// AI-generated pictures for the mockup.
$patient_avatars = [];
foreach (['male-02', 'male-07', 'male-14', 'male-05', 'male-09'] as $index => $file) {
  $patient_avatars[] = ['name' => 'Patient ' . ($index + 1), 'src' => asset('images/avatars/' . $file . '.jpeg')];
}

// The gray fill and the icon hold the place of a picture. Widths differ on purpose.
$highlights = [
  ['title' => 'Free online assessment', 'width' => 'w-48'],
  ['title' => 'Sapphire FUE hair transplant', 'width' => 'w-80'],
  ['title' => 'PRP hair treatment', 'width' => 'w-56'],
  ['title' => 'Doctor-led hair regrowth plans', 'width' => 'w-96'],
  ['title' => 'Low-level laser therapy', 'width' => 'w-64'],
  ['title' => 'Everyday hair and scalp care', 'width' => 'w-72'],
];
?>
<section class="home-hero grid grid-cols-1 gap-section lg:gap-page-y">
  <div class="home-hero-container mx-auto w-full max-w-page px-gutter">
    <div class="home-hero-intro grid justify-items-start gap-group mb-10">
      <div class="home-hero-proof flex flex-wrap items-center gap-item mt-10 mb-5">
        <?php component('avatar-group', ['label' => 'Patients', 'items' => $patient_avatars, 'size' => 'sm']); ?>
        <p class="flex items-center gap-related">
          <?php include __DIR__ . '/../partials/rating-star.php'; ?>
          <span><span class="font-semibold text-strong">4.9</span> · 500+ Google reviews</span>
        </p>
      </div>
      <h1 class="home-hero-title max-w-4xl text-4xl font-medium text-balance text-strong sm:text-5xl lg:text-6xl">
        Hair Transplant &amp; Hair Loss Treatment in Malaysia
      </h1>
      <p class="home-hero-note text-muted">Free Online Assessment · Doctor review within 24 hours</p>
      <div class="home-hero-actions flex flex-wrap gap-related">
        <?php component('button', [
          'label'         => 'Start Free Assessment',
          'icon'          => 'arrow-up-right',
          'icon_position' => 'end',
        ]); ?>
        <?php component('button', [
          'label'   => 'Shop Hair Care',
          'href'    => '#products-compare',
          'variant' => 'secondary',
        ]); ?>
      </div>
    </div>
  </div>

  <div
    class="home-hero-marquee snap-x snap-mandatory overflow-x-auto overscroll-x-contain outline-ring [scrollbar-width:none] focus-visible:outline-2 focus-visible:-outline-offset-2 data-animated:snap-none data-animated:overflow-x-hidden js-marquee"
    role="region"
    aria-label="Treatments and services"
    tabindex="0"
  >
    <div class="home-hero-marquee-track flex w-max js-marquee-track">
      <ul class="home-hero-marquee-list flex shrink-0 gap-related pr-related">
        <?php foreach ($highlights as $highlight): ?>
          <li class="home-hero-highlight relative flex h-85 shrink-0 snap-start items-end rounded-container-lg bg-muted p-container-lg <?= e($highlight['width']); ?>">
            <?php component('icon', ['name' => 'image', 'size' => 'lg', 'class' => 'absolute top-container right-container']); ?>
            <p class="text-lg font-semibold text-strong"><?= e($highlight['title']); ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
