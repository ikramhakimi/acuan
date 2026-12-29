<?php
// Content from the Wireland project. Pictures are placeholders.

// AI-generated pictures for the mockup.
$patient_avatars = [];
foreach (['male-02', 'male-07', 'male-14'] as $index => $file) {
  $patient_avatars[] = ['name' => 'Patient ' . ($index + 1), 'src' => asset('images/avatars/' . $file . '.jpeg')];
}

// Sample copy and an AI-generated picture. Replace with a real, approved patient testimonial before launch.
$testimonial = [
  'quote' => 'I wore a cap for years to hide my hairline. The doctor was honest about what to expect each month, '
    . 'and now I style my hair without thinking twice.',
  'name'  => 'Amir Hakim',
  'meta'  => 'Hair transplant · 12 months on',
  'photo' => asset('images/avatars/male-12.jpeg'),
];

// One "after" picture for each month. The placeholders are dark enough for the white tab text.
$month_tabs = [];
foreach ([3, 6, 12] as $month) {
  $month_tabs[] = ['label' => 'Month ' . $month, 'after' => ['content' => '<div class="size-full bg-control"></div>']];
}
?>
<section class="home-hero">
  <div class="home-hero-container mx-auto w-full max-w-page px-gutter grid gap-section lg:gap-page-y">
    <div class="home-hero-intro grid justify-items-center gap-group text-center">
      <div class="home-hero-proof flex flex-wrap items-center justify-center gap-item">
        <?php component('avatar-group', ['label' => 'Patients', 'items' => $patient_avatars, 'size' => 'sm']); ?>
        <p class="flex items-center gap-related">
          <?php include __DIR__ . '/../partials/rating-star.php'; ?>
          <span><span class="font-semibold text-strong">4.9</span> · 500+ Google reviews</span>
        </p>
      </div>
      <h1 class="home-hero-title max-w-4xl text-4xl font-semibold tracking-tight text-balance text-strong sm:text-5xl lg:text-6xl">
        Hair Transplant &amp; Hair Loss Treatment in Malaysia
      </h1>
      <p class="home-hero-note text-muted">Free Online Assessment · Doctor review within 24 hours</p>
      <div class="home-hero-actions flex flex-wrap justify-center gap-related">
        <?php component('button', [
          'label'         => 'Start Free Assessment',
          'icon'          => 'arrow-up-right',
          'icon_position' => 'end',
          'size'          => 'lg',
          'shape'         => 'pill',
        ]); ?>
        <?php component('button', [
          'label'   => 'Shop Hair Care',
          'href'    => '#products',
          'variant' => 'secondary',
          'size'    => 'lg',
          'shape'   => 'pill',
        ]); ?>
      </div>
    </div>

    <div class="home-hero-media grid gap-inset lg:grid-cols-3">
      <?php // No set height: the grid stretches it to the comparison beside it. ?>
      <figure class="home-testimonial flex flex-col justify-between gap-group rounded-container-lg bg-muted p-container-xl">
        <blockquote class="home-testimonial-quote text-3xl font-normal text-pretty text-strong">
          <p><?= e($testimonial['quote']); ?></p>
        </blockquote>
        <figcaption class="home-testimonial-author flex items-center gap-related">
          <?php component('avatar', ['name' => $testimonial['name'], 'src' => $testimonial['photo'], 'decorative' => true]); ?>
          <div class="min-w-0">
            <p class="font-medium text-strong"><?= e($testimonial['name']); ?></p>
            <p class="text-muted"><?= e($testimonial['meta']); ?></p>
          </div>
        </figcaption>
      </figure>
      <div class="home-results min-w-0 self-start lg:col-span-2">
        <?php component('comparison', [
          'id'            => 'home-results',
          'label'         => 'Divider between month 0 and the chosen month',
          'tabs_label'    => 'Treatment month',
          'before'        => ['content' => '<div class="size-full bg-pressed"></div>', 'label' => 'Month 0'],
          'tabs'          => $month_tabs,
          'ratio'         => 'photo',
          'ratio_desktop' => 'video',
        ]); ?>
      </div>
    </div>
  </div>
</section>
