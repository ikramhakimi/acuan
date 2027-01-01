<?php
/**
 * Pattern wall: small pieces of an interface, built from components. The studio shows this page in its preview.
 * Each pattern is a file in patterns/. All content is fictional, and nothing is saved.
 */
$page_title   = 'Patterns';
$page_current = 'docs/patterns';
$page_surface = 'bg-muted';

// The wall is a stack of bands, and masonry.js packs each one. Three columns hold cards of 1/3 and 2/3, two hold halves.
// Every card keeps its own height. In each band: pattern => columns it takes. The cards of a band were chosen to end at
// about the same height, so check the bottom edge of a band after changing it.
$bands = [
  [
    'columns'  => 3,
    'patterns' => [
      'sign-in' => 1,
      'stats'   => 2,
      'team'    => 2,
      'chat'    => 1,
      'verify'  => 1,
      'plan'    => 1,
    ],
  ],
  [
    'columns'  => 2,
    'patterns' => [
      'revenue'  => 1,
      'visitors' => 1,
    ],
  ],
  [
    'columns'  => 3,
    'patterns' => [
      'testimonial'   => 2,
      'article-inset' => 1,
      'voice-note'    => 1,
      'music'         => 1,
      'review-form'   => 1,
      'empty'         => 1,
    ],
  ],
  [
    'columns'  => 2,
    'patterns' => [
      'profile' => 1,
      'reviews' => 1,
    ],
  ],
  [
    'columns'  => 3,
    'patterns' => [
      'board'      => 2,
      'activity'   => 1,
      'storage'    => 1,
      'showroom'   => 1,
      'navigation' => 1,
    ],
  ],
  [
    'columns'  => 3,
    'patterns' => [
      'article'       => 1,
      'shop-health'   => 1,
      'notifications' => 1,
      'checklist'     => 1,
      'listing'       => 2,
    ],
  ],
  [
    'columns'  => 2,
    'patterns' => [
      'upload'     => 1,
      'invoice'    => 1,
      'comparison' => 1,
      'channels'   => 1,
    ],
  ],
  [
    'columns'  => 3,
    'patterns' => [
      'booking'  => 1,
      'product'  => 2,
      'delete'   => 1,
      'cart'     => 1,
      'delivery' => 1,
      'kiln'     => 1,
    ],
  ],
];

$grids = [
  3 => 'items-start md:grid-cols-2 lg:grid-cols-3 js-masonry',
  2 => 'items-start md:grid-cols-2 js-masonry',
];
$spans = [1 => '', 2 => 'md:col-span-2'];

$people = [
  'aisyah'   => sample_person('aisyah'),
  'oliver'   => sample_person('oliver'),
  'mei_ling' => sample_person('mei_ling'),
  'arjun'    => sample_person('arjun'),
];

// White cards without a border: the gray page behind them draws the edge. All have the default padding.
$pattern_card = fn (array $card): string => component_html('card', $card + [
  'heading_level' => 2,
  'tone'          => 'plain',
  'class'         => 'shadow-raised',
]);

// For several panels under one heading.
$pattern_frame = fn (array $frame): string => component_html('frame', $frame);
?>
<h1 class="sr-only">Patterns</h1>
<div class="patterns grid gap-item">
  <?php foreach ($bands as $band): ?>
    <div class="<?= e('pattern-band grid gap-item ' . $grids[$band['columns']]); ?>">
      <?php foreach ($band['patterns'] as $pattern => $span): ?>
        <section class="<?= e(class_names('pattern min-w-0', $spans[$span])); ?>" data-pattern="<?= e($pattern); ?>">
          <?php include __DIR__ . '/patterns/' . $pattern . '.php'; ?>
        </section>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
</div>
