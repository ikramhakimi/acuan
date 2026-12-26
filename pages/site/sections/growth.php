<?php
// Sample copy and figures. Confirm the headline, the numbers and the footnote with the clinic before launch.
$growth_stat = [
  'period' => '12 months',
  'value'  => '+46',
  'unit'   => 'hairs/cm²',
  'from'   => '120 hairs/cm²',
];

// Points of the line, left to right, in a 1200 x 640 box that stretches to the section. A smaller y is higher.
$growth_points = [
  [115, 528], [225, 480], [315, 445], [405, 365], [505, 335], [815, 300], [920, 235], [1025, 185], [1165, 120],
];
$growth_line   = 'M0 530 ' . implode(' ', array_map(fn (array $point): string => 'L' . implode(' ', $point), $growth_points))
  . ' L1200 116';
?>
<section class="home-growth relative isolate overflow-hidden bg-inverse text-on-inverse [--color-ring:var(--text-color-on-inverse)]">
  <?php // Strokes keep their width when the box stretches, so each dot is a line of no length with round ends. ?>
  <svg
    class="home-growth-chart absolute inset-0 -z-1 size-full stroke-control"
    viewBox="0 0 1200 640"
    preserveAspectRatio="none"
    fill="none"
    stroke-linecap="round"
    aria-hidden="true"
  >
    <path d="<?= e($growth_line); ?>" stroke-width="1.5" vector-effect="non-scaling-stroke" />
    <?php foreach ($growth_points as [$x, $y]): ?>
      <path d="M<?= e($x); ?> <?= e($y); ?>h0" stroke-width="9" vector-effect="non-scaling-stroke" />
    <?php endforeach; ?>
  </svg>
  <?php // Holds the place of a cut-out picture of a patient. Raised on phones, so the card stays off the face. ?>
  <svg
    class="home-growth-person absolute bottom-20 left-1/2 -z-1 h-115 w-130 -translate-x-1/2 overflow-visible sm:bottom-0"
    viewBox="0 0 520 460"
    aria-hidden="true"
  >
    <path class="fill-inverse-hover" d="M0 560V460c10-120 60-180 150-205 40-11 60-25 60-60h100c0 35 20 49 60 60 90 25 140 85 150 205v100Z" />
    <ellipse class="fill-inverse-pressed" cx="260" cy="118" rx="88" ry="112" />
  </svg>

  <div class="home-growth-container relative mx-auto flex min-h-180 w-full max-w-page flex-col items-center justify-between gap-section px-gutter py-section text-center sm:min-h-160">
    <h2 class="home-growth-title max-w-narrow text-3xl font-semibold tracking-tight text-balance lg:text-5xl">
      See visible hair growth in as few as 6 months*
    </h2>
    <div class="home-growth-stat absolute top-95 right-gutter w-50 rounded-container-lg border border-surface/20 bg-surface/10 p-container text-left backdrop-blur-md sm:top-75 sm:right-auto sm:left-1/2 sm:ml-20">
      <p><?= e($growth_stat['period']); ?></p>
      <div class="mt-item flex items-center justify-between gap-related">
        <p class="flex items-baseline gap-tight">
          <span class="text-5xl font-medium tracking-tight"><?= e($growth_stat['value']); ?></span>
          <span><?= e($growth_stat['unit']); ?></span>
        </p>
        <?php component('icon', ['name' => 'arrow-up-right', 'size' => 'lg']); ?>
      </div>
      <p class="mt-related">from <?= e($growth_stat['from']); ?></p>
    </div>
    <div class="home-growth-footer grid justify-items-center gap-group">
      <div class="home-growth-actions flex flex-wrap justify-center gap-related">
        <?php component('button', [
          'label'   => 'Start Free Assessment',
          'variant' => 'secondary',
          'shape'   => 'pill',
        ]); ?>
        <?php // See-through on the picture, so the fill and border replace those of the dark variant. ?>
        <?php component('button', [
          'label'   => 'See If I’m Eligible',
          'variant' => 'dark',
          'shape'   => 'pill',
          'class'   => 'border-surface/20! bg-surface/10! backdrop-blur-md hover:bg-surface/20! active:bg-surface/30!',
        ]); ?>
      </div>
      <p class="home-growth-note max-w-narrow text-xs text-balance">
        *Individual results vary. Your doctor will explain what to expect for your type of hair loss.
      </p>
    </div>
  </div>
</section>
