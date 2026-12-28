<?php
/**
 * Treatment page: /treatments/sapphire-fue-hair-transplant. One template for every treatment.
 * Order: title and picture, information between a section menu and a summary card, client results,
 *        other treatments.
 * Records come from data/treatments.php, and the content from data/treatment-details.php. Parts without content are left out.
 */
require_once __DIR__ . '/data/data.php';

$treatments   = site_data('treatments');
$all_details  = require __DIR__ . '/data/treatment-details.php';
$treatment_id = array_column($treatments, 'id', 'slug')[$route_params['slug']] ?? '';
$details      = $all_details[$treatment_id] ?? null;

if ($details === null) {
  http_response_code(404);
  include APP_ROOT . '/pages/404.php';
  return;
}

$treatment        = $treatments[$treatment_id];
$page_title       = $treatment['name'] . ' | RR HairClinic';
$page_description = $details['intro'];
$page_current     = 'treatment';

$shop          = require __DIR__ . '/data/shop.php';
$all_doctors   = require __DIR__ . '/data/doctors.php';
$doctors       = array_map(fn (string $id): array => $all_doctors[$id], $details['doctors']['ids']);
$whatsapp_href = whatsapp_url($shop['whatsapp'], 'Hi, I have a question about ' . $treatment['name'] . '.');
$highlight     = $details['highlight'] ?? null;
$related       = array_filter(array_map(fn (string $id): array => $treatments[$id] ?? [], $details['related']));

$assessment_action = ['label' => 'Start Free Assessment', 'href' => url('assessment-quiz')];
$pricing_action    = ['label' => 'See Pricing', 'href' => '#pricing', 'variant' => 'secondary'];

$section_links = array_filter([
  'suitability'  => 'Suitability',
  'benefits'     => 'Benefits',
  'highlight'    => $highlight['link'] ?? '',
  'procedure'    => 'Procedure',
  'recovery'     => 'Recovery',
  'side-effects' => 'Side effects',
  'doctors'      => 'Doctors',
  'pricing'      => 'Pricing',
]);
$section_icons = [
  'suitability'  => 'circle-check',
  'benefits'     => 'thumbs-up',
  'highlight'    => 'star',
  'procedure'    => 'clipboard-list',
  'recovery'     => 'calendar',
  'side-effects' => 'triangle-alert',
  'doctors'      => 'users',
  'pricing'      => 'tag',
];

// Sections made of rows: a label, then a title and text. Steps are numbered.
$numbered = fn (array $items): array => array_map(
  fn (array $item, int $index): array => ['label' => 'Step ' . ($index + 1)] + $item,
  $items,
  array_keys($items)
);
$row_sections = array_filter([
  'highlight' => $highlight,
  'procedure' => ['title' => 'Procedure', 'items' => $numbered($details['procedure']['items'])] + $details['procedure'],
  'recovery'  => [
    'title' => 'Recovery',
    'items' => array_map(fn (array $item): array => ['label' => $item['time']] + $item, $details['recovery']['items']),
  ] + $details['recovery'],
]);

$suitability_groups = [
  ['title' => 'Recommended for', 'lines' => $details['suitability']['suitable'], 'icon' => 'circle-check', 'icon_class' => 'text-success'],
  ['title' => 'Talk to a doctor first', 'lines' => $details['suitability']['assessment'], 'icon' => 'clock', 'icon_class' => 'text-muted'],
];
$side_effect_groups = [
  ['title' => 'Common', 'lines' => $details['side_effects']['common'], 'icon' => 'info', 'icon_class' => 'text-muted'],
  ['title' => 'Less common', 'lines' => $details['side_effects']['less_common'], 'icon' => 'circle-alert', 'icon_class' => 'text-muted'],
];

$faqs = array_map(
  fn (array $faq): array => [
    'title'   => $faq['question'],
    'content' => '<p class="max-w-reading text-pretty">' . e($faq['answer']) . '</p>',
  ],
  $details['concerns']['items']
);

// Clients of this treatment who have all their pictures.
$results = array_filter(site_data('results'), function (array $result) use ($treatment_id): bool {
  $missing = array_filter($result['photos'], fn (string $path): bool => !is_file(APP_ROOT . '/public/' . $path));

  return $result['treatment'] === $treatment_id && $missing === [];
});

$render_result = function (array $result) use ($treatment): string {
  $layer = fn (int $month): array => [
    'label' => 'Month ' . $month,
    'src'   => asset($result['photos'][$month]),
    'alt'   => $result['title'] . ', month ' . $month,
  ];

  return component_html('comparison', [
    'id'         => 'treatment-result-' . $result['slug'],
    'before'     => $layer(0),
    'tabs'       => array_map(fn (int $month): array => ['label' => 'Month ' . $month, 'after' => $layer($month)], [3, 6, 12]),
    'tabs_label' => 'Treatment progress: ' . $result['title'],
    'label'      => 'Divider between month 0 and the chosen month: ' . $result['title'],
    'ratio'      => 'square',
  ]);
};

// The negative margins leave 8px around the tiles, the same as the cards on the product page.
$tiles_classes    = 'treatment-tiles -mx-container -mb-container grid grid-cols-1 gap-related';
$tile_classes     = 'treatment-tile rounded-container bg-muted px-container py-row-y-xs';
$rows_classes     = 'divide-y divide-dashed divide-border';
// Rows with an icon: the line starts at the text, not under the icon.
$icon_row_classes = 'group/row flex gap-inset';
$icon_row_content = 'min-w-0 flex-1 border-b border-dashed border-border py-row-y-md group-last/row:border-b-0';

// One card for each section. The content is made of tiles.
$render_card = function (string $id, string $title, string $text, callable $render_tiles) use ($tiles_classes): void {
  ob_start();
  ?>
  <div class="<?= e($tiles_classes); ?>"><?php $render_tiles(); ?></div>
  <?php
  $content = ob_get_clean();
  ?>
  <section class="treatment-section scroll-mt-group" id="<?= e($id); ?>" aria-label="<?= e($title); ?>">
    <?php component('card', [
      'title'         => $title,
      'heading_level' => 2,
      'description'   => $text,
      'padding'       => 'lg',
      'content'       => $content,
    ]); ?>
  </section>
  <?php
};

// Checked rows with a title and text.
$render_checks = function (array $items) use ($icon_row_classes, $icon_row_content): void {
  ?>
  <ul role="list">
    <?php foreach ($items as $item): ?>
      <li class="<?= e($icon_row_classes); ?>">
        <?php component('icon', ['name' => 'circle-check', 'class' => 'mt-row-y-md text-success']); ?>
        <div class="<?= e($icon_row_content); ?>">
          <p class="font-semibold text-strong"><?= e($item['title']); ?></p>
          <p class="text-pretty"><?= e($item['text']); ?></p>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php
};

$render_groups = function (array $groups) use ($tile_classes, $icon_row_classes, $icon_row_content): void {
  ?>
  <?php foreach ($groups as $group): ?>
    <div class="<?= e($tile_classes); ?>">
      <h3 class="pt-row-y-md font-semibold text-strong"><?= e($group['title']); ?></h3>
      <ul role="list">
        <?php foreach ($group['lines'] as $line): ?>
          <li class="<?= e($icon_row_classes); ?>">
            <?php component('icon', ['name' => $group['icon'], 'class' => 'mt-row-y-md ' . $group['icon_class']]); ?>
            <span class="<?= e($icon_row_content); ?> text-pretty"><?= e($line); ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endforeach; ?>
  <?php
};
?>
<div class="treatment grid grid-cols-1 gap-page-y text-base">
  <?php // The negative margin brings the title closer to the navbar, as on the product page. ?>
  <div class="treatment-top -mt-section border-b border-border pb-section">
    <header class="treatment-hero mx-auto grid w-full max-w-page grid-cols-1 gap-section px-gutter lg:grid-cols-2">
      <div class="treatment-hero-content grid content-end justify-items-start gap-group">
        <div class="grid gap-item">
          <p class="text-xs text-muted uppercase"><?= e($details['category']); ?></p>
          <h1 class="text-5xl font-semibold tracking-tight text-balance text-strong lg:text-6xl"><?= e($treatment['name']); ?></h1>
          <p class="max-w-medium text-lg text-pretty"><?= e($details['intro']); ?></p>
        </div>
        <div class="flex flex-wrap gap-related">
          <?php component('button', $assessment_action + ['size' => 'lg', 'icon' => 'arrow-right', 'icon_position' => 'end']); ?>
          <?php component('button', $pricing_action + ['size' => 'lg']); ?>
        </div>
      </div>
      <?php component('image', [
        'src'        => asset($details['photo']['src']),
        'alt'        => $details['photo']['alt'],
        'ratio'      => 'square',
        'attributes' => ['loading' => 'eager', 'fetchpriority' => 'high'],
      ]); ?>

    </header>
  </div>

  <?php // The negative margin leaves the same space below the line as above it. ?>
  <div class="treatment-body mx-auto -mt-group grid w-full max-w-page grid-cols-1 gap-section px-gutter lg:flex lg:gap-item">
    <?php // Large screens only. The browser marks the current section, as in the docs. ?>
    <nav class="treatment-menu hidden w-36 shrink-0 [scroll-target-group:auto] lg:block" aria-label="Sections">
      <ul class="<?= e($rows_classes); ?> lg:sticky lg:top-group" role="list">
        <?php foreach ($section_links as $id => $label): ?>
          <li>
            <?php component('link', [
              'label'   => $label,
              'href'    => '#' . $id,
              'variant' => 'nav',
              'icon'    => $section_icons[$id],
              'class'   => '[&>.icon]:size-4! [&>.icon]:opacity-60 [&:target-current>.icon]:opacity-100 gap-3! border-l-0! px-0! py-row-y-sm! pointer-coarse:py-row-y-md! hover:bg-transparent! hover:text-strong [&:target-current]:font-medium [&:target-current]:text-primary',
            ]); ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <?php // First in the markup, so small screens show the price before the details. ?>
    <aside class="treatment-side min-w-0 lg:order-last lg:w-80 lg:shrink-0" aria-labelledby="summary-title">
      <div class="treatment-summary grid gap-group rounded-container bg-muted p-container-lg lg:sticky lg:top-group">
        <h2 class="sr-only" id="summary-title">Price and key facts</h2>
        <p class="grid">
          <span>From</span>
          <span class="text-4xl font-semibold tracking-tight text-strong">
            <?= e($details['price_from']); ?>
            <?php if ($details['price_unit'] !== ''): ?>
              <span class="text-base font-normal tracking-normal text-body">/ <?= e($details['price_unit']); ?></span>
            <?php endif; ?>
          </span>
        </p>
        <dl class="<?= e($rows_classes); ?>">
          <?php foreach ($details['facts'] as $fact): ?>
            <div class="flex items-baseline justify-between gap-item py-row-y-md first:pt-0 last:pb-0">
              <dt><?= e($fact['label']); ?></dt>
              <dd class="text-right font-medium text-strong"><?= e($fact['value']); ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>
        <div class="grid gap-related">
          <?php component('button', $assessment_action + ['class' => 'w-full']); ?>
          <?php component('button', $pricing_action + ['class' => 'w-full']); ?>
        </div>
        <p class="text-pretty">A doctor reviews your photos and replies within 24 hours. No obligation.</p>
      </div>
    </aside>

    <div class="treatment-information grid min-w-0 grid-cols-1 content-start gap-inset lg:flex-1">
      <?php
      $render_card('suitability', 'Suitability', $details['suitability']['text'], fn () => $render_groups($suitability_groups));
      ?>

      <?php $render_card('benefits', 'Benefits', $details['benefits']['text'], function () use ($details, $tile_classes, $render_checks): void { ?>
        <div class="<?= e($tile_classes); ?>">
          <?php $render_checks($details['benefits']['items']); ?>
        </div>
      <?php }); ?>

      <?php foreach ($row_sections as $id => $section): ?>
        <?php $render_card($id, $section['title'], $section['text'], function () use ($section, $tile_classes, $rows_classes): void { ?>
          <ol class="<?= e($tile_classes . ' ' . $rows_classes); ?>" role="list">
            <?php foreach ($section['items'] as $item): ?>
              <li class="grid gap-x-item py-row-y-md sm:grid-cols-4">
                <p><?= e($item['label']); ?></p>
                <div class="min-w-0 sm:col-span-3">
                  <h3 class="font-semibold text-strong"><?= e($item['title']); ?></h3>
                  <p class="text-pretty"><?= e($item['text']); ?></p>
                </div>
              </li>
            <?php endforeach; ?>
          </ol>
        <?php }); ?>
      <?php endforeach; ?>

      <?php
      $render_card('side-effects', 'Side effects', $details['side_effects']['text'], fn () => $render_groups($side_effect_groups));
      ?>

      <?php $render_card('doctors', 'Doctors', $details['doctors']['text'], function () use ($doctors, $tile_classes, $rows_classes): void { ?>
        <ul class="<?= e($tile_classes . ' ' . $rows_classes); ?>" role="list">
          <?php foreach ($doctors as $doctor): ?>
            <li class="flex items-center gap-item py-row-y-md">
              <?php component('avatar', [
                'name'       => str_replace('Dr ', '', $doctor['name']),
                'src'        => $doctor['photo'] === '' ? '' : asset($doctor['photo']),
                'size'       => 'lg',
                'decorative' => true,
                'class'      => 'size-16!',
              ]); ?>
              <div class="min-w-0">
                <h3 class="font-semibold text-strong"><?= e($doctor['name']); ?></h3>
                <p><?= e($doctor['role']); ?></p>
                <p><?= e($doctor['credential']); ?></p>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php }); ?>

      <?php
      $render_pricing = function () use ($details, $tile_classes, $rows_classes, $render_checks, $assessment_action, $whatsapp_href): void {
        ?>
        <dl class="<?= e($tile_classes . ' ' . $rows_classes); ?>">
          <?php foreach ($details['pricing']['tiers'] as $tier): ?>
            <div class="flex flex-wrap items-baseline justify-between gap-x-item py-row-y-md">
              <dt><?= e($tier['label']); ?></dt>
              <dd class="font-semibold text-strong"><?= e($tier['value']); ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>
        <div class="<?= e($tile_classes); ?>">
          <h3 class="pt-row-y-md font-semibold text-strong">What’s included</h3>
          <?php $render_checks($details['pricing']['included']); ?>
        </div>
        <div class="<?= e($tile_classes); ?>">
          <div class="grid gap-item py-row-y-md">
            <p class="text-pretty">Your doctor confirms the final price in a written quote before you decide.</p>
            <div class="flex flex-wrap gap-related">
              <?php component('button', $assessment_action); ?>
              <?php component('button', [
                'label'      => 'Chat With Us',
                'href'       => $whatsapp_href,
                'variant'    => 'secondary',
                'attributes' => ['target' => '_blank', 'rel' => 'noopener', 'aria-label' => 'Chat With Us on WhatsApp (opens in a new tab)'],
              ]); ?>
            </div>
          </div>
        </div>
        <?php
      };
      $render_card('pricing', 'Pricing', $details['pricing']['text'], $render_pricing);
      ?>

      <?php $render_card('concerns', 'Common concerns', $details['concerns']['text'], function () use ($faqs, $tile_classes): void { ?>
        <div class="<?= e($tile_classes); ?>">
          <?php component('accordion', ['id' => 'treatment-faq', 'items' => $faqs]); ?>
        </div>
      <?php }); ?>
    </div>
  </div>

  <?php if ($results !== []): ?>
    <section class="treatment-results mx-auto grid w-full max-w-page grid-cols-1 gap-section px-gutter py-section" aria-labelledby="results-title">
      <div class="grid gap-item sm:justify-items-center sm:text-center">
        <p class="text-xs text-muted uppercase">Results</p>
        <h2 class="text-3xl font-semibold tracking-tight text-balance text-strong lg:text-5xl" id="results-title">Twelve months, side by side</h2>
        <p class="text-pretty">Drag to compare. Results vary from person to person.</p>
      </div>
      <ul class="<?= count($results) > 1 ? 'grid gap-inset lg:grid-cols-2' : 'mx-auto w-full max-w-reading'; ?>" role="list">
        <?php foreach ($results as $result): ?>
          <li class="grid content-start gap-inset">
            <?= $render_result($result); ?>
            <div>
              <h3 class="font-semibold text-strong"><?= e($result['title']); ?></h3>
              <p><?= e($result['area'] . ' · Age ' . $result['age']); ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
  <?php endif; ?>

  <section class="treatment-related mx-auto grid w-full max-w-page gap-section px-gutter" aria-labelledby="related-title">
    <div class="grid gap-item">
      <h2 class="text-3xl font-semibold tracking-tight text-balance text-strong lg:text-5xl" id="related-title">Other treatments</h2>
      <p class="max-w-reading text-pretty">Each treatment works differently. Explore other options that may suit your hair concern.</p>
    </div>
    <ul class="grid gap-x-inset gap-y-group sm:grid-cols-3" role="list">
      <?php foreach ($related as $item): ?>
        <li class="treatment-card relative grid min-w-0 content-start gap-item">
          <?php component('image', ['src' => asset($all_details[$item['id']]['photo']['src']), 'ratio' => 'square']); ?>
          <div>
            <p class="mb-1 text-xs text-muted"><?= e($item['type']); ?></p>
            <h3 class="font-bold text-lg text-pretty text-strong">
              <?php component('link', [
                'label'   => $item['name'],
                'href'    => url('treatments/' . $item['slug']),
                'variant' => 'standalone',
                'class'   => 'after:absolute after:inset-0',
              ]); ?>
            </h3>
            <p class="text-pretty"><?= e($item['summary']); ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
</div>
