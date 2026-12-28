<?php
/**
 * Treatments: every published treatment, from no procedure to surgery, then the assessment for people who are not sure.
 * Records come from data/treatments.php. Prices, facts and photos come from data/treatment-details.php.
 */
require_once __DIR__ . '/data/data.php';

$page_title       = 'Treatments | RR HairClinic';
$page_description = 'Hair loss treatments at RR HairClinic, from a doctor-led plan at home to a hair transplant.';
$page_current     = 'treatments';

$all_details = require __DIR__ . '/data/treatment-details.php';
$treatments  = array_intersect_key(site_data('treatments'), $all_details);
$of_type     = fn (string $type): array => array_filter(
  $treatments,
  fn (array $treatment): bool => $treatment['type'] === $type
);

// layout: 'feature' is one wide row for each treatment, 'large' is two cards in a row and 'small' is four.
$treatment_groups = [
  [
    'id'         => 'at-home',
    'title'      => 'At home',
    'text'       => 'A plan from a doctor, without a visit to the clinic.',
    'layout'     => 'feature',
    'treatments' => $of_type('Doctor-led Plan'),
  ],
  [
    'id'         => 'in-clinic',
    'title'      => 'In the clinic',
    'text'       => 'Short sessions with our team, without surgery.',
    'layout'     => 'small',
    'treatments' => $of_type('In-clinic Procedure'),
  ],
  [
    'id'         => 'surgery',
    'title'      => 'Surgery',
    'text'       => 'Your own follicles, moved to where hair is missing.',
    'layout'     => 'large',
    'treatments' => $of_type('Surgical Procedure'),
  ],
];

// A group without treatments does not show.
$treatment_groups = array_filter($treatment_groups, fn (array $group): bool => $group['treatments'] !== []);

$list_classes = [
  'feature' => 'grid gap-section',
  'large'   => 'grid gap-x-inset gap-y-group sm:grid-cols-2',
  'small'   => 'grid grid-cols-2 gap-x-inset gap-y-group lg:grid-cols-4',
];

// One-off treatments have no unit.
$price_text = fn (array $details): string => 'From ' . $details['price_from']
  . ($details['price_unit'] !== '' ? ' / ' . $details['price_unit'] : '');
?>
<div class="treatments grid grid-cols-1 gap-page-y">
  <header class="treatments-header mx-auto grid w-full max-w-page gap-group px-gutter">
    <div class="grid gap-item">
      <h1 class="max-w-reading text-4xl font-semibold tracking-tight text-balance text-strong sm:text-5xl">
        Treatments for every stage of hair loss
      </h1>
      <p class="max-w-reading text-lg text-pretty">
        Start at home, visit the clinic or plan a transplant. A doctor helps you choose what suits you.
      </p>
    </div>
    <nav class="treatments-types" aria-label="Types of treatment">
      <ul class="flex flex-wrap gap-related" role="list">
        <?php foreach ($treatment_groups as $group): ?>
          <li>
            <?php component('button', [
              'label'   => $group['id'] === 'in-clinic' ? 'In the Clinic' : ucwords($group['title']),
              'variant' => 'secondary',
              'shape'   => 'pill',
              'href'    => '#' . $group['id'],
            ]); ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </header>

  <?php foreach ($treatment_groups as $group): ?>
    <?php
    $is_feature    = $group['layout'] === 'feature';
    $group_classes = class_names(
      'treatments-group scroll-mt-section',
      $is_feature ? 'bg-mist py-page-y md:mx-inset md:rounded-scene' : ''
    );
    ?>
    <section class="<?= e($group_classes); ?>" id="<?= e($group['id']); ?>" aria-labelledby="<?= e($group['id']); ?>-title">
      <div class="mx-auto grid w-full max-w-page gap-group px-gutter">
        <div class="treatments-group-heading grid gap-tight">
          <h2 class="text-3xl font-semibold tracking-tight text-strong" id="<?= e($group['id']); ?>-title"><?= e($group['title']); ?></h2>
          <p class="text-lg text-pretty"><?= e($group['text']); ?></p>
        </div>
        <ul class="<?= e($list_classes[$group['layout']]); ?>" role="list">
          <?php foreach ($group['treatments'] as $id => $treatment): ?>
            <?php
            $details        = $all_details[$id];
            $treatment_href = url('treatments/' . $treatment['slug']);
            ?>
            <?php if ($is_feature): ?>
              <li class="treatment-feature grid items-center gap-group md:grid-cols-2 md:gap-section">
                <?php component('image', [
                  'src'     => asset($details['photo']['src']),
                  'ratio'   => 'photo',
                  'variant' => 'flush',
                  'class'   => 'overflow-hidden rounded-tile',
                ]); ?>
                <div class="grid justify-items-start gap-group">
                  <div class="grid gap-related">
                    <h3 class="text-2xl font-semibold tracking-tight text-balance text-strong"><?= e($treatment['name']); ?></h3>
                    <p class="text-lg text-pretty"><?= e($details['intro']); ?></p>
                  </div>
                  <dl class="grid w-full grid-cols-2 gap-item">
                    <div>
                      <dt>Price</dt>
                      <dd class="text-lg font-semibold text-strong"><?= e($price_text($details)); ?></dd>
                    </div>
                    <?php foreach (array_slice($details['facts'], -3) as $fact): ?>
                      <div>
                        <dt><?= e($fact['label']); ?></dt>
                        <dd class="text-lg font-semibold text-strong"><?= e($fact['value']); ?></dd>
                      </div>
                    <?php endforeach; ?>
                  </dl>
                  <?php component('button', [
                    'label'         => 'Learn More',
                    'size'          => 'lg',
                    'href'          => $treatment_href,
                    'icon'          => 'arrow-right',
                    'icon_position' => 'end',
                    'attributes'    => ['aria-label' => 'Learn More: ' . $treatment['name']],
                  ]); ?>
                </div>
              </li>
            <?php else: ?>
              <li class="treatment-card relative grid min-w-0 content-start gap-item">
                <?php component('image', [
                  'src'   => asset($details['photo']['src']),
                  'ratio' => $group['layout'] === 'large' ? 'photo' : 'square',
                ]); ?>
                <div class="grid gap-tight">
                  <h3 class="text-lg font-bold text-pretty text-strong">
                    <?php component('link', [
                      'label'   => $treatment['name'],
                      'href'    => $treatment_href,
                      'variant' => 'standalone',
                      'class'   => 'after:absolute after:inset-0',
                    ]); ?>
                  </h3>
                  <p class="text-pretty"><?= e($treatment['summary']); ?></p>
                  <p class="font-medium text-strong"><?= e($price_text($details)); ?></p>
                </div>
              </li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>
  <?php endforeach; ?>

  <?php include __DIR__ . '/partials/product-assessment.php'; ?>
</div>
