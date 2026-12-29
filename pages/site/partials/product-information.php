<?php
/**
 * Information cards below the gallery: doctor's note, one card with who the product is for and the assessment
 * (help for accessories), and three cards with an accordion: about, before you buy and questions.
 * Parts without content are left out.
 * Data: $product, $details, $shop, $set_products (records in a set, empty for a single product), $is_accessory,
 *       $can_buy, $whatsapp_href, $mark_classes and $accordion_classes.
 */
$is_doctor_note = !empty($details['doctor_note']);
$note           = $is_doctor_note ? $details['doctor_note'] : ($details['note'] ?? '');
$note_author    = $is_doctor_note
  ? $shop['doctor']
  : ['name' => 'RR HairClinic', 'role' => 'Care team', 'photo' => ''];

$fit_groups = array_filter([
  'Suitable For'     => ['lines' => $details['suitable'] ?? [], 'icon' => 'check', 'icon_class' => 'bg-success ring-success/15'],
  'Not Designed For' => ['lines' => $details['not_for'] ?? [], 'icon' => 'x', 'icon_class' => 'bg-inverse-pressed ring-inverse-pressed/15'],
], fn (array $group): bool => $group['lines'] !== []);

// Accessories keep the WhatsApp help, because the assessment is about hair and scalp care.
// A sold-out accessory already has the WhatsApp button in the buy column.
$help = $is_accessory
  ? [
    'title'   => 'Questions Before You Buy?',
    'text'    => $shop['help']['text'],
    'actions' => $can_buy ? [[
      'label'      => 'Ask on WhatsApp',
      'variant'    => 'secondary',
      'href'       => $whatsapp_href,
      'icon'       => 'message-square',
      'attributes' => ['target' => '_blank', 'rel' => 'noopener', 'aria-label' => 'Ask on WhatsApp (opens in a new tab)'],
    ]] : [],
  ]
  : [
    'title'   => 'Free Hair Assessment',
    'text'    => 'Not sure this is right for you? Answer 10 short questions about your hair and scalp, and a doctor will review them.',
    'actions' => [[
      'label'         => 'Start Free Assessment',
      'variant'       => 'secondary',
      'href'          => url('assessment-quiz'),
      'icon'          => 'arrow-up-right',
      'icon_position' => 'end',
    ]],
  ];

$html_items = fn (array $lines): string => implode('', array_map(fn (string $line): string => '<li>' . e($line) . '</li>', $lines));
$html_list  = fn (array $lines): string => $lines === []
  ? ''
  : '<ul class="grid list-square gap-related pl-indent-list marker:text-muted">' . $html_items($lines) . '</ul>';

$description = implode('', array_map(fn (string $text): string => '<p>' . e($text) . '</p>', $details['description'] ?? []));
$steps       = $details['steps'] ?? [];

// A set lists its products, everything else its ingredients or materials.
$inside = $set_products !== []
  ? array_map(fn (array $item): array => ['label' => $item['name'], 'value' => $item['size'] ?? ''], $set_products)
  : array_map(
    fn (string $name, string $purpose): array => ['label' => $name, 'value' => $purpose],
    array_keys($details['ingredients'] ?? []),
    $details['ingredients'] ?? []
  );
$inside_title = $set_products !== [] ? 'In this set' : ($is_accessory ? 'Materials' : 'Ingredients');

// The notification number is for cosmetics, so sets and accessories have none.
$is_cosmetic = !$is_accessory && $set_products === [] && !$product['prescription'];
$set_size    = $set_products === [] ? '' : count($set_products) . ' products';

$facts = array_values(array_filter([
  ['label' => 'Size', 'value' => $product['size'] ?? $set_size],
  ['label' => 'Format', 'value' => $details['format'] ?? ''],
  ['label' => 'Supply', 'value' => $details['supply'] ?? ''],
  ['label' => 'Product code', 'value' => $product['id']],
  ['label' => 'KKM notification no.', 'value' => $is_cosmetic ? $details['registration'] ?? $shop['registration'] : ''],
  ['label' => 'Manufacturer', 'value' => $is_cosmetic ? $details['manufacturer'] ?? $shop['manufacturer'] : ''],
  ['label' => 'Sold and shipped by', 'value' => $shop['seller']],
  ['label' => 'Shipped from', 'value' => $shop['ships_from']],
], fn (array $fact): bool => $fact['value'] !== ''));

// Only the first question starts open.
$questions = array_merge($details['faqs'] ?? [], $shop['faqs']);
$faqs      = array_map(fn (array $faq, int $index): array => [
  'title'   => $faq['question'],
  'content' => '<p class="text-pretty">' . e($faq['answer']) . '</p>',
  'open'    => $index === 0,
], $questions, array_keys($questions));

$faq_link = component_html('link', [
  'label'      => 'Message us on WhatsApp',
  'href'       => $whatsapp_href,
  'class'      => 'font-medium text-strong',
  'attributes' => ['target' => '_blank', 'rel' => 'noopener', 'aria-label' => 'Message us on WhatsApp (opens in a new tab)'],
]);

// `intro` is raw HTML below the title of the card. Items start open unless they set `open`.
$accordion_cards = [
  'about'  => [
    'title' => 'About This Product',
    'items' => [
      [
        'title'   => 'Description',
        'content' => $description === '' ? '' : '<div class="grid gap-inset text-pretty">' . $description . '</div>',
      ],
      [
        'title'   => 'How to use',
        'content' => $steps === []
          ? ''
          : '<ol class="grid list-decimal gap-related pl-indent-list marker:text-muted">' . $html_items($steps) . '</ol>'
            . '<p class="mt-inset text-sm">Follow the product label and any individual instructions from your clinic.</p>',
      ],
      [
        'title'   => $inside_title,
        'content' => $inside === [] ? '' : component_html('data-list', ['items' => $inside, 'divided' => true, 'columns' => 'split']),
      ],
    ],
  ],
  'before' => [
    'title' => 'Before You Buy',
    'items' => [
      ['title' => 'Possible side effects', 'content' => $html_list($details['side_effects'] ?? [])],
      ['title' => 'Safety information', 'content' => $html_list($details['precautions'] ?? [])],
      ['title' => 'Product information', 'content' => component_html('data-list', ['items' => $facts, 'divided' => true, 'columns' => 'split'])],
      ['title' => 'Delivery and returns', 'content' => $html_list($shop['returns'])],
    ],
  ],
  'faq'    => [
    'title' => 'Questions About This Product',
    'intro' => 'Still not sure? ' . $faq_link,
    'items' => $faqs,
  ],
];
?>
<div class="product-cards grid grid-cols-1 gap-inset">
  <?php if ($note !== ''): ?>
    <figure class="product-note grid gap-group rounded-container bg-ink p-container-lg text-on-ink">
      <blockquote class="text-xl text-pretty">
        <p><?= e($note); ?></p>
      </blockquote>
      <figcaption class="flex items-center gap-inset">
        <?php component('avatar', [
          'name'       => $note_author['name'],
          'src'        => $note_author['photo'] === '' ? '' : asset($note_author['photo']),
          'size'       => 'lg',
          'decorative' => true,
        ]); ?>
        <span class="grid min-w-0">
          <span class="font-medium"><?= e($note_author['name']); ?></span>
          <span class="text-sm text-on-ink-body"><?= e($note_author['role']); ?></span>
        </span>
      </figcaption>
    </figure>
  <?php endif; ?>

  <?php ob_start(); ?>
  <div class="product-fit grid gap-container-lg">
    <?php if ($fit_groups !== []): ?>
      <div class="product-fit-groups grid grid-cols-1 divide-y divide-border sm:grid-cols-2 sm:divide-x sm:divide-y-0">
        <?php foreach ($fit_groups as $title => $group): ?>
          <section class="grid content-start gap-container-lg py-container-lg first:pt-0 last:pb-0 sm:py-0 sm:first:pr-container-lg sm:last:pl-container-lg">
            <h2 class="text-lg font-semibold text-strong"><?= e($title); ?></h2>
            <ul class="grid gap-related leading-6">
              <?php foreach ($group['lines'] as $line): ?>
                <li class="flex gap-inset">
                  <?php component('icon', [
                    'name'  => $group['icon'],
                    'size'  => 'sm',
                    'class' => class_names($mark_classes, 'mt-1', $group['icon_class']),
                  ]); ?>
                  <?= e($line); ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </section>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <?php // The negative margins leave 8px around the box, the same as the accordion tiles below. ?>
    <section class="product-help -mx-container -mb-container grid justify-items-start gap-container rounded-container bg-muted p-container">
      <div class="grid gap-tight">
        <h2 class="text-lg font-semibold text-strong"><?= e($help['title']); ?></h2>
        <p class="leading-6"><?= e($help['text']); ?></p>
      </div>
      <?php foreach ($help['actions'] as $action): ?>
        <?php component('button', $action); ?>
      <?php endforeach; ?>
    </section>
  </div>
  <?php component('card', ['padding' => 'lg', 'content' => ob_get_clean()]); ?>

  <?php foreach ($accordion_cards as $key => $accordion_card): ?>
    <?php $accordion_items = array_values(array_filter($accordion_card['items'], fn (array $item): bool => $item['content'] !== '')); ?>
    <?php ob_start(); ?>
    <?php if (isset($accordion_card['intro'])): ?>
      <p class="product-sections-intro -mt-container mb-container"><?= $accordion_card['intro']; ?></p>
    <?php endif; ?>
    <?php // One accordion per section, so each is its own tile. The negative margins leave 8px around them. ?>
    <div class="product-sections -mx-container -mb-container grid gap-related">
      <?php foreach ($accordion_items as $index => $item): ?>
        <?php component('accordion', [
          'id'    => 'product-' . $key . '-' . ($index + 1),
          'items' => [$item + ['open' => true]],
          'class' => class_names(
            'rounded-container bg-muted [&_.accordion-panel]:px-container [&_.accordion-panel]:leading-6',
            '[&_.accordion-trigger]:px-container',
            $accordion_classes
          ),
        ]); ?>
      <?php endforeach; ?>
    </div>
    <?php component('card', [
      'title'         => $accordion_card['title'],
      'heading_level' => 2,
      'padding'       => 'lg',
      'content'       => ob_get_clean(),
    ]); ?>
  <?php endforeach; ?>
</div>
