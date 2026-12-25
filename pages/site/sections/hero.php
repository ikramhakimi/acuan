<?php
// Content from the Wireland project. Pictures are placeholders.
$highlights = [
  'New growth often shows within 4–8 months',
  'Prescription-strength ingredients',
  'Online assessment, ongoing doctor support',
];

// AI-generated pictures for the mockup.
$patient_avatars = [];
foreach (['male-01', 'male-02', 'male-03'] as $index => $file) {
  $patient_avatars[] = ['name' => 'Patient ' . ($index + 1), 'src' => asset('images/avatars/' . $file . '.jpeg')];
}

$room_controls = [
  ['label' => 'Sound', 'icon' => 'volume-2', 'variant' => 'secondary'],
  ['label' => 'Unmute microphone', 'icon' => 'mic-off', 'variant' => 'secondary'],
  ['label' => 'End call', 'icon' => 'x', 'variant' => 'danger'],
];

// One "after" picture for each month. The placeholders are dark enough for the white tab text.
$month_tabs = [];
foreach ([3, 6, 12] as $month) {
  $month_tabs[] = ['label' => 'Month ' . $month, 'after' => ['content' => '<div class="size-full bg-control"></div>']];
}
?>
<section class="home-hero">
  <div class="home-hero-container mx-auto w-full max-w-page px-gutter grid gap-group">
    <div class="home-hero-proof flex flex-wrap items-center gap-item">
      <?php component('avatar-group', ['label' => 'Patients', 'items' => $patient_avatars]); ?>
      <p class="flex items-center gap-related">
        <?php component('icon', ['name' => 'star', 'size' => 'sm', 'class' => 'fill-current']); ?>
        <span><span class="font-semibold text-strong">4.9</span> · 500+ Google reviews</span>
      </p>
    </div>

    <div class="home-hero-intro grid gap-group lg:grid-cols-[3fr_2fr] lg:gap-section">
      <div class="grid content-start gap-group">
        <h1 class="home-hero-title text-4xl font-bold tracking-tight text-balance text-strong sm:text-5xl lg:text-6xl">
          Hair Transplant &amp; Hair Loss Treatment in Malaysia
        </h1>
        <p class="home-hero-note text-muted">Free Online Assessment · Doctor review within 24 hours</p>
      </div>
      <div class="grid content-start justify-items-start gap-group">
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

    <div class="home-hero-media grid gap-inset lg:grid-cols-[2fr_3fr]">
      <div class="home-room relative min-h-96 rounded-container-lg bg-muted">
        <div class="home-room-self absolute top-inset left-inset h-44 w-32 rounded-container bg-hover"></div>
        <div class="home-room-controls absolute bottom-group left-1/2 flex -translate-x-1/2 gap-related rounded-container-lg bg-surface p-popover">
          <?php foreach ($room_controls as $control): ?>
            <?php component('button', $control + ['icon_only' => true]); ?>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="home-results min-w-0 self-start">
        <?php component('comparison', [
          'id'         => 'home-results',
          'label'      => 'Divider between month 0 and the chosen month',
          'tabs_label' => 'Treatment month',
          'before'     => ['content' => '<div class="size-full bg-pressed"></div>', 'label' => 'Month 0'],
          'tabs'       => $month_tabs,
          'ratio'      => 'photo',
        ]); ?>
      </div>
    </div>
  </div>
</section>
