<?php
// How hair grows: the three phases of a cycle, then client results month by month.
// The list is public, so results name the treatment and never a prescription medicine.
$hair_cycle_phases = [
  [
    'title' => 'Reset',
    'meta'  => 'Month 1 – 3',
    'text'  => 'Some shedding can happen as follicles reset. This is expected.',
    'icon'  => 'refresh-cw',
  ],
  [
    'title' => 'Regrowth',
    'meta'  => 'Month 4 – 8',
    'text'  => 'Fine new hairs may start to show in thinning areas by now.',
    'icon'  => 'arrow-up-right',
  ],
  [
    'title' => 'Results',
    'meta'  => 'Month 9 – 12',
    'text'  => 'Hair often looks fuller as new hairs grow thicker and longer.',
    'icon'  => 'circle-dot',
  ],
];

$hair_cycle_results    = site_data('results');
$hair_cycle_treatments = site_data('treatments');

// Until a client has all their own pictures, the card shows the pictures of RST-001.
$hair_cycle_photos = function (array $result) use ($hair_cycle_results): array {
  $missing = array_filter($result['photos'], fn (string $path): bool => !is_file(APP_ROOT . '/public/' . $path));

  return $missing === [] ? $result['photos'] : $hair_cycle_results['RST-001']['photos'];
};

$hair_cycle_items = array_map(function (array $result) use ($hair_cycle_photos, $hair_cycle_treatments): string {
  $photos = $hair_cycle_photos($result);
  $layer  = fn (int $month): array => [
    'label' => 'Month ' . $month,
    'src'   => asset($photos[$month]),
    'alt'   => $result['title'] . ', month ' . $month,
  ];

  return component_html('comparison', [
    'id'            => 'hair-cycle-' . $result['slug'],
    'before'        => $layer(0),
    'tabs'          => array_map(fn (int $month): array => [
      'label' => 'Month ' . $month,
      'after' => $layer($month),
    ], [3, 6, 12]),
    'tabs_label'    => 'Treatment progress: ' . $result['title'],
    'info'          => [
      'title'  => $result['title'],
      'meta'   => $hair_cycle_treatments[$result['treatment']]['name'],
      'avatar' => ['name' => ''],
    ],
    'label'         => 'Divider between month 0 and the chosen month: ' . $result['title'],
    'ratio'         => 'portrait',
    'ratio_desktop' => 'photo',
  ]);
}, array_values($hair_cycle_results));
?>
<section class="home-hair-cycle py-section md:py-page-y" aria-labelledby="home-hair-cycle-title">
  <div class="home-hair-cycle-container mx-auto grid w-full max-w-page grid-cols-1 gap-section px-gutter">
    <div class="home-hair-cycle-heading grid gap-item sm:justify-items-center sm:text-center">
      <p class="text-xs text-muted uppercase">How Hair Grows</p>
      <h2
        class="max-w-reading text-3xl font-semibold tracking-tight text-balance text-strong lg:text-5xl"
        id="home-hair-cycle-title"
      >
        In cycles. That’s why it takes months.
      </h2>
      <p>Here’s what a few cycles look like for real clients.</p>
    </div>

    <?php // A dashed line joins each phase to the next: down the side on small screens, across from lg. ?>
    <ol class="home-hair-cycle-phases mx-auto grid w-full max-w-content gap-container-xl lg:grid-cols-3">
      <?php foreach ($hair_cycle_phases as $index => $phase): ?>
        <li
          class="home-hair-cycle-phase relative flex gap-item not-last:after:absolute not-last:after:top-12 not-last:after:-bottom-8 not-last:after:left-6 not-last:after:border-l not-last:after:border-dashed not-last:after:border-control lg:flex-col lg:items-center lg:text-center lg:not-last:after:top-6 lg:not-last:after:-right-1/2 lg:not-last:after:bottom-auto lg:not-last:after:left-1/2 lg:not-last:after:border-t lg:not-last:after:border-l-0"
        >
          <span class="relative z-1 grid size-12 shrink-0 place-items-center rounded-container-lg bg-muted text-strong">
            <?php component('icon', ['name' => $phase['icon']]); ?>
          </span>
          <div class="min-w-0">
            <p class="text-xs text-muted"><?= e($phase['meta']); ?></p>
            <h3 class="mt-tight text-xl font-semibold text-strong">
              <span class="sr-only">Phase <?= e($index + 1); ?>: </span><?= e($phase['title']); ?>
            </h3>
            <p class="mt-related max-w-64 text-pretty"><?= e($phase['text']); ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>

    <div class="home-hair-cycle-results grid min-w-0 grid-cols-1 gap-item">
      <?php component('carousel', [
        'title'         => 'Client results',
        'heading_level' => 3,
        'columns'       => 2,
        'items'         => $hair_cycle_items,
      ]); ?>
      <p class="home-hair-cycle-note flex items-center justify-center gap-related">
        <?php component('icon', ['name' => 'info', 'class' => 'text-muted']); ?>
        Real clients. Results vary from person to person.
      </p>
    </div>
  </div>
</section>
