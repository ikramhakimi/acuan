<?php
/**
 * Pattern wall: small pieces of an interface, built from components. The studio shows this page in its preview.
 * Each pattern is a file in patterns/. All content is fictional, and nothing is saved.
 */
$page_title   = 'Patterns';
$page_current = 'docs/patterns';
$page_surface = 'bg-muted';

// The wall is a stack of bands, and masonry.js packs each one. Three columns hold cards of 1/3 and 2/3, two hold halves.
// A pattern across all three columns is for the top of a page, such as a header.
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
      'cart'          => 1,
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
      'video'       => 1,
      'stats-trend' => 2,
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
      'delivery'      => 1,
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
      'product'       => 2,
      'booking'       => 1,
      'checklist'     => 1,
      'article-inset' => 1,
      'kiln'          => 1,
    ],
  ],
  [
    'columns'  => 3,
    'patterns' => [
      'shop-header'    => 3,
      'orders'         => 2,
      'payment-failed' => 1,
      'also-like'      => 2,
      'questions'      => 1,
    ],
  ],
  [
    'columns'  => 2,
    'patterns' => [
      'checkout-address' => 1,
      'product-gallery'  => 1,
    ],
  ],
  [
    'columns'  => 3,
    'patterns' => [
      'workspace' => 2,
      'find-lamp' => 1,
      'filters'   => 1,
      'embed'     => 1,
      'writing'   => 1,
    ],
  ],
];

// What opens above a page, each shown open. All use the preview of their component.
// They can be used, but not closed: a close or dismiss button is only for show.
$overlay_bands = [
  [
    'columns'  => 3,
    'patterns' => [
      'dialog-news'       => 1,
      'dialog-close-shop' => 1,
      'dialog-unsaved'    => 1,
      'dialog-timeout'    => 1,
    ],
  ],
  [
    'columns'  => 2,
    'patterns' => [
      'dialog-share'  => 1,
      'dialog-refund' => 1,
    ],
  ],
  [
    'columns'  => 3,
    'patterns' => [
      'drawer-order'   => 2,
      'drawer-filters' => 1,
      'drawer-menu'    => 1,
      'drawer-product' => 2,
    ],
  ],
  [
    'columns'  => 3,
    'patterns' => [
      'lightbox' => 2,
      'toast'    => 1,
      'delete'   => 1,
      'tooltip'  => 1,
      'popover'  => 1,
      'menu'     => 1,
    ],
  ],
];

$grids = [
  3 => 'items-start md:grid-cols-2 lg:grid-cols-3 js-masonry',
  2 => 'items-start md:grid-cols-2 js-masonry',
];
$spans = [1 => '', 2 => 'md:col-span-2', 3 => 'md:col-span-2 lg:col-span-3'];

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

// No surface: the pattern sits on the page. Used where pictures, type or the parts inside already hold it together.
// A pattern with pictures or inner cards lines up with the edges of the cards around it. One with only text or controls
// takes the side padding of a card, so its text lines up with the text in those cards.
// Keep a card between two open patterns, on large screens and in one column.
// Muted text is one shade darker here, for 4.5:1 on the gray page.
$pattern_open = fn (string $content, string $class = ''): string => '<div class="'
  . e(class_names(
    'pattern-open min-w-0 text-base text-body [--text-color-muted:var(--text-color-neutral-muted)]',
    $class
  ))
  . '">' . $content . '</div>';

// For several panels under one heading.
$pattern_frame = fn (array $frame): string => component_html('frame', $frame);

// An open dialog in the page. Everything in it works, except the close button. Size full fills the column.
$pattern_dialog = fn (array $dialog): string => component_html('dialog', $dialog + ['preview' => true, 'size' => 'full']);

// An open drawer over a small page, because a drawer needs the page behind it to make sense.
// The drawer works, except its close button. The page is a picture of one: nothing in it works, and it is cut off where the drawer needs more height than the page.
$pattern_drawer = function (string $page, array $drawer): string {
  return '<div class="pattern-scene relative flex min-h-144 overflow-hidden rounded-container-lg bg-background shadow-raised">'
    . '<div class="pattern-scene-page absolute inset-0 overflow-hidden p-container-md" inert>' . $page . '</div>'
    . '<div class="pattern-scene-overlay absolute inset-0 bg-overlay"></div>'
    . component_html('drawer', $drawer + ['preview' => true])
    . '</div>';
};

// The pattern files use these helpers and the sample people.
$render_bands = function (array $bands) use (
  $grids,
  $spans,
  $people,
  $pattern_card,
  $pattern_open,
  $pattern_frame,
  $pattern_dialog,
  $pattern_drawer
): void {
?>
<?php foreach ($bands as $band): ?>
  <div class="<?= e('pattern-band grid gap-item ' . $grids[$band['columns']]); ?>">
    <?php foreach ($band['patterns'] as $pattern => $span): ?>
      <section class="<?= e(class_names('pattern min-w-0 scroll-mt-item', $spans[$span])); ?>" id="<?= e($pattern); ?>-pattern" data-pattern="<?= e($pattern); ?>">
        <?php include __DIR__ . '/patterns/' . $pattern . '.php'; ?>
      </section>
    <?php endforeach; ?>
  </div>
<?php endforeach; ?>
<?php
};

// Component usage, read from the pattern files, so it follows the wall.
$patterns     = array_merge([], ...array_map(fn ($band) => array_keys($band['patterns']), array_merge($bands, $overlay_bands)));
$usage        = pattern_component_usage($patterns);
$pattern_name = fn (string $pattern): string => ucfirst(str_replace('-', ' ', $pattern));
$usage_groups = [];

foreach (grouped_component_docs() as $group => $items) {
  foreach (array_intersect_key($usage, $items) as $name => $used_in) {
    $usage_groups[$group][] = [
      ['label' => $items[$name]['title'], 'href' => url('docs/components/' . $name)],
      (string) count($used_in),
      $used_in !== [] ? implode(', ', array_map($pattern_name, $used_in)) : 'Not used',
    ];
  }
}
?>
<h1 class="sr-only">Patterns</h1>
<div class="patterns grid gap-item">
  <?php $render_bands($bands); ?>
</div>

<section class="pattern-overlays mt-section border-t border-dashed border-border pt-section" aria-labelledby="pattern-overlays-title">
  <h2 class="text-section-title text-strong" id="pattern-overlays-title">Overlays</h2>
  <p class="mt-tight max-w-reading leading-content text-body">
    Dialogs, drawers and other parts that open above the page, shown open.
  </p>
  <div class="patterns mt-item grid gap-item">
    <?php $render_bands($overlay_bands); ?>
  </div>
</section>

<section class="pattern-usage mt-section border-t border-border pt-section" aria-labelledby="pattern-usage-title">
  <h2 class="text-section-title text-strong" id="pattern-usage-title">Component usage</h2>
  <p class="mt-tight max-w-reading leading-content text-body">
    <?= e(count(array_filter($usage)) . ' of ' . count($usage) . ' components build these ' . count($patterns) . ' patterns.'); ?>
    Components that another component adds by itself are not counted.
  </p>
  <?php component('table', [
    'label'   => 'Component usage',
    'columns' => [
      ['label' => 'Component'],
      ['label' => 'Patterns', 'align' => 'end'],
      ['label' => 'Used in', 'wide' => true],
    ],
    'groups'  => $usage_groups,
    'class'   => 'mt-item',
  ]); ?>
</section>
