<?php
/**
 * Treatments: every published treatment, from no procedure to surgery, then the assessment for people who are not sure.
 * Records come from data/treatments.php. Prices, facts and photos come from data/treatment-details.php.
 */
require_once __DIR__ . '/data/data.php';
require_once __DIR__ . '/partials/page-shell.php';

$page_title       = 'Treatments | RR HairClinic';
$page_description = 'Hair loss treatments at RR HairClinic, from a doctor-led plan at home to a hair transplant.';
$page_current     = 'treatments';
$page_has_band    = true;

$all_details = require __DIR__ . '/data/treatment-details.php';
$treatments  = array_intersect_key(site_data('treatments'), $all_details);
$of_type     = fn (string $type): array => array_filter(
  $treatments,
  fn (array $treatment): bool => $treatment['type'] === $type
);

// layout: one stacked tile in each row. 'feature' has the intro and a button, 'cards' has the summary and links the whole tile.
$treatment_groups = [
  [
    'id'         => 'at-home',
    'title'      => 'At Home',
    'link'       => 'At Home',
    'icon'       => 'package',
    'text'       => 'A plan from a doctor, without a visit to the clinic.',
    'layout'     => 'feature',
    'treatments' => $of_type('Doctor-led Plan'),
  ],
  [
    'id'         => 'in-clinic',
    'title'      => 'In the Clinic',
    'link'       => 'In the Clinic',
    'icon'       => 'users',
    'text'       => 'Short sessions with our team, without surgery.',
    'layout'     => 'cards',
    'treatments' => $of_type('In-clinic Procedure'),
  ],
  [
    'id'         => 'surgery',
    'title'      => 'Surgery',
    'link'       => 'Surgery',
    'icon'       => 'circle-dot',
    'text'       => 'Your own follicles, moved to where hair is missing.',
    'layout'     => 'cards',
    'treatments' => $of_type('Surgical Procedure'),
  ],
];

// A group without treatments does not show.
$treatment_groups = array_filter($treatment_groups, fn (array $group): bool => $group['treatments'] !== []);

// One-off treatments have no unit.
$price_text = fn (array $details): string => 'From ' . $details['price_from']
  . ($details['price_unit'] !== '' ? ' / ' . $details['price_unit'] : '');

$section_links = [];
foreach ($treatment_groups as $group) {
  $section_links[$group['id']] = ['label' => $group['title'], 'icon' => $group['icon']];
}

$render_feature = function (array $treatment, array $details) use ($price_text): void {
  ?>
  <li class="treatment-feature grid gap-group rounded-container bg-muted p-inset">
    <?php component('image', [
      'src'     => asset($details['photo']['src']),
      'ratio'   => 'square',
      'variant' => 'flush',
      'class'   => 'overflow-hidden rounded-control overlay-border',
    ]); ?>
    <div class="grid content-center justify-items-start gap-item p-related">
      <div class="grid gap-tight">
        <h3 class="text-2xl font-semibold tracking-tight text-balance text-strong"><?= e($treatment['name']); ?></h3>
        <p class="text-pretty"><?= e($details['intro']); ?></p>
      </div>
      <p class="font-semibold text-strong"><?= e($price_text($details)); ?></p>
      <?php component('button', [
        'label'         => 'Learn More',
        'href'          => url('treatments/' . $treatment['slug']),
        'icon'          => 'arrow-right',
        'icon_position' => 'end',
        'attributes'    => ['aria-label' => 'Learn More: ' . $treatment['name']],
      ]); ?>
    </div>
  </li>
  <?php
};

$render_tile = function (array $treatment, array $details) use ($price_text): void {
  ?>
  <li class="treatment-card relative grid min-w-0 content-start gap-item rounded-container bg-muted p-inset">
    <?php component('image', ['src' => asset($details['photo']['src']), 'ratio' => 'photo']); ?>
    <div class="grid gap-tight px-related pb-related">
      <h3 class="text-lg font-semibold text-pretty text-strong">
        <?php component('link', [
          'label'   => $treatment['name'],
          'href'    => url('treatments/' . $treatment['slug']),
          'variant' => 'standalone',
          'class'   => 'after:absolute after:inset-0',
        ]); ?>
      </h3>
      <p class="text-pretty"><?= e($treatment['summary']); ?></p>
      <p class="font-medium text-strong"><?= e($price_text($details)); ?></p>
    </div>
  </li>
  <?php
};

ob_start();
?>
<div class="grid justify-items-start gap-group">
  <div class="flex flex-wrap gap-related">
    <?php component('button', [
      'label'         => 'Start Free Assessment',
      'href'          => url('assessment-quiz'),
      'size'          => 'lg',
      'class'         => 'js-assessment-start',
      'icon'          => 'arrow-right',
      'icon_position' => 'end',
    ]); ?>
    <?php component('button', ['label' => 'Contact Us', 'href' => url('contact?topic=treatment'), 'variant' => 'secondary', 'size' => 'lg']); ?>
  </div>
  <?php // Large screens have the side menu instead. ?>
  <nav class="treatments-types lg:hidden" aria-label="Types of treatment">
    <ul class="flex flex-wrap gap-related" role="list">
      <?php foreach ($treatment_groups as $group): ?>
        <li>
          <?php component('button', [
            'label'   => $group['link'],
            'variant' => 'secondary',
            'shape'   => 'pill',
            'href'    => '#' . $group['id'],
          ]); ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </nav>
</div>
<?php
$header_actions = ob_get_clean();

ob_start();
include __DIR__ . '/partials/sidebar-consultation.php';
$side_content = ob_get_clean();

ob_start();

foreach ($treatment_groups as $group) {
  $is_feature = $group['layout'] === 'feature';
  $render     = $is_feature ? $render_feature : $render_tile;

  page_section_card($group['id'], $group['title'], $group['text'], function () use ($group, $all_details, $render): void {
    ?>
    <ul class="contents" role="list">
      <?php foreach ($group['treatments'] as $id => $treatment): ?>
        <?php $render($treatment, $all_details[$id]); ?>
      <?php endforeach; ?>
    </ul>
    <?php
  });
}

$page_content = ob_get_clean();

ob_start();
include __DIR__ . '/partials/product-assessment.php';

page_shell([
  'header'  => [
    'eyebrow' => 'Treatments',
    'title'   => 'Treatments for Every Stage of Hair Loss',
    'text'    => 'Start at home, visit the clinic or plan a transplant. A doctor helps you choose what suits you.',
    'actions' => $header_actions,
    'media'   => component_html('image', [
      'src'        => asset('images/treatments/treatment-prp.jpg'),
      'alt'        => 'Gloved hand holding a small vial of golden serum',
      'ratio'      => 'square',
      'attributes' => ['loading' => 'eager', 'fetchpriority' => 'high'],
    ]),
  ],
  'menu'    => ['label' => 'Types of treatment', 'links' => $section_links],
  'side'    => ['label' => 'Free consultation', 'content' => $side_content],
  'content' => $page_content,
  'after'   => ob_get_clean(),
]);
