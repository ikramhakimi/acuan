<?php
/**
 * Block:     product-detail
 * Purpose:   Helps people decide on one product, choose a version of it and add it to the cart.
 * Structure: Section > breadcrumb, pictures beside the details, reviews, more products, then a bar for small screens.
 *            Details > name, rating, price, choices, actions, services. standard and bundle have an accordion below.
 *            guide puts the information in sections under the details, with a menu that follows the page.
 * Data:      $view picks one of $products. A price and the stock belong to an option: a size, or a set in bundle. max is
 *            the most people can buy at once. sold_out on an option says when it is back. With every option sold out,
 *            the cart button is disabled. Information takes text, points, steps, specs and parts, in any mix. Parts are
 *            numbered on parts_picture: spot is the place of the number, in percent from the left and the top.
 *            colors is for a product with a picture of each color: the files end in the name, as in lamp-sage.webp.
 * Behavior:  product-detail.js, beside this file, keeps the price, stock, pictures and total in step with the choice,
 *            and shows the bar while the cart button is out of view. Load it in scripts/app.js.
 * Layout:    Use it once on a page, and make the name the h1. The page needs the toast component once.
 */

// standard, bundle or guide.
$view = $view ?? 'standard';

// Sample content. Replace it with your own products, prices, reviews and links.
$product_link  = '#product-detail';
$checkout_link = '#product-detail';
$products      = [
  'standard' => [
    'name'          => 'Dome Table Lamp',
    'category'      => 'Lighting',
    'summary'       => 'A soft, even light for desks and bedside tables. Touch the base to dim it, and hold to turn it off.',
    'pictures'      => [
      ['src' => 'dome-table-lamp-three-quarter', 'alt' => 'Table lamp with a dome shade, from slightly above', 'has_colors' => true],
      ['src' => 'dome-table-lamp', 'alt' => 'The lamp from the side', 'has_colors' => true],
      ['src' => 'dome-table-lamp-pair', 'alt' => 'The large and small lamp side by side', 'has_colors' => true],
      ['src' => 'design-studio', 'alt' => 'The lamp on a worktable, under a shelf'],
      ['src' => 'furnished-room', 'alt' => 'The lamp on a side table beside a sofa'],
    ],
    'colors'        => ['Chalk' => '#ffffff', 'Sage' => '#a9b8a0', 'Clay' => '#d59a7c', 'Slate' => '#8492a6'],
    'option_legend' => 'Size',
    'options'       => [
      ['label' => '24 cm', 'price' => 64, 'stock' => ['label' => 'In stock', 'variant' => 'success'], 'max' => 10],
      ['label' => '32 cm', 'price' => 84, 'stock' => ['label' => 'Only 3 left', 'variant' => 'warning'], 'max' => 3],
      ['label' => '40 cm', 'price' => 112, 'sold_out' => 'Back in February'],
    ],
    'information'   => [
      [
        'title' => 'Details',
        'text'  => 'The shade hides the bulb from every side, so the light never shines in your eyes.',
        'specs' => [
          ['label' => 'Material', 'value' => 'Powder-coated steel'],
          ['label' => 'Bulb', 'value' => 'E14, up to 6 W, included'],
          ['label' => 'Cable', 'value' => '1.8 m, with a plug'],
          ['label' => 'Brightness', 'value' => 'Three steps'],
        ],
      ],
      ['title' => 'Delivery', 'text' => 'We deliver in 2 to 4 working days. Delivery costs $6, and is free for orders over $50.'],
      ['title' => 'Returns', 'text' => 'Send the lamp back within 30 days. Print the label from your account and drop the box at any pickup point.'],
    ],
    'rating'        => ['value' => 4.6, 'count' => 128, 'shares' => [5 => 74, 4 => 16, 3 => 6, 2 => 2, 1 => 2]],
    'reviews'       => [
      ['person' => 'grace', 'rating' => 5, 'date' => '18 December', 'choice' => 'Sage, 32 cm', 'text' => 'The lowest step is dim enough to read beside someone who is asleep. The green is softer than on my screen, and I like it more.'],
      ['person' => 'henry', 'rating' => 4, 'date' => '9 December', 'choice' => 'Chalk, 24 cm', 'text' => 'Heavy base, so it stays where you put it. I would have liked a longer cable.'],
      ['person' => 'abena', 'rating' => 5, 'date' => '27 November', 'choice' => 'Clay, 32 cm', 'text' => 'We bought one for each side of the bed. Two months on there is not a mark on them.'],
    ],
  ],
  'bundle'   => [
    'name'          => 'Everyday Mug',
    'category'      => 'Tableware',
    'summary'       => 'Straight sides and a handle with room for three fingers. It fits under most coffee machines.',
    'pictures'      => [
      ['src' => 'straight-sided-mug', 'alt' => 'Mug with straight sides and a large handle'],
      ['src' => 'desk-flat-lay', 'alt' => 'The mug on a desk with a notebook and a bowl, from above'],
      ['src' => 'wall-shelves', 'alt' => 'The mug on a shelf between a vase and a bowl'],
      ['src' => 'design-studio', 'alt' => 'The mug on a shelf above a worktable'],
    ],
    'option_legend' => 'How many',
    'options'       => [
      ['label' => 'One mug', 'price' => 18, 'stock' => ['label' => 'In stock', 'variant' => 'success']],
      ['label' => 'Set of 4', 'price' => 64, 'old_price' => 72, 'note' => '$16.00 each', 'stock' => ['label' => 'In stock', 'variant' => 'success']],
      ['label' => 'Set of 6', 'price' => 90, 'old_price' => 108, 'note' => '$15.00 each', 'stock' => ['label' => 'Only 5 sets left', 'variant' => 'warning']],
    ],
    'information'   => [
      ['title' => 'About the mug', 'icon' => 'file-text', 'text' => 'Thick walls keep coffee warm, and the flat rim is easy to drink from. The mugs stack two high.'],
      [
        'title' => 'Size',
        'icon'  => 'ruler',
        'specs' => [
          ['label' => 'Holds', 'value' => '350 ml'],
          ['label' => 'Height', 'value' => '9.5 cm'],
          ['label' => 'Width', 'value' => '8 cm, 11.5 cm with the handle'],
          ['label' => 'Weight', 'value' => '380 g'],
        ],
      ],
      ['title' => 'Materials', 'icon' => 'layers', 'text' => 'Stoneware with a matte glaze. The glaze has no lead or cadmium.'],
      ['title' => 'Care', 'icon' => 'shield-check', 'points' => ['Safe in the dishwasher and microwave.', 'Use baking soda on coffee stains, not steel wool.']],
    ],
    'rating'        => ['value' => 4.4, 'count' => 212, 'shares' => [5 => 65, 4 => 19, 3 => 9, 2 => 4, 1 => 3]],
    'reviews'       => [
      ['person' => 'arjun', 'rating' => 5, 'date' => '21 December', 'choice' => 'Set of 6', 'text' => 'These replaced six mugs that did not match. They fit under our machine with a finger to spare.'],
      ['person' => 'emma', 'rating' => 4, 'date' => '14 December', 'choice' => 'One mug', 'text' => 'Good size and a good handle. The matte glaze shows tea stains, but they come off.'],
      ['person' => 'salmah', 'rating' => 5, 'date' => '2 December', 'choice' => 'Set of 4', 'text' => 'One arrived with a chip. I sent a photo and had a new one three days later.'],
    ],
  ],
  'guide'    => [
    'name'          => 'Round Stool',
    'category'      => 'Furniture',
    'summary'       => 'A seat, a side table or a step to the top shelf. The rounded edge is easy to grip when you move it.',
    'pictures'      => [
      ['src' => 'round-stool', 'alt' => 'Stool with a round seat and three thick legs'],
      ['src' => 'stool-stack', 'alt' => 'Stools stacked on top of each other'],
      ['src' => 'design-studio', 'alt' => 'The stool in front of a worktable'],
    ],
    'option_legend' => 'Height',
    'options'       => [
      ['label' => '45 cm', 'price' => 120, 'stock' => ['label' => 'In stock', 'variant' => 'success'], 'max' => 10],
      ['label' => '65 cm', 'price' => 160, 'stock' => ['label' => 'Only 2 left', 'variant' => 'warning'], 'max' => 2],
      ['label' => '75 cm', 'price' => 180, 'sold_out' => 'Back in February'],
    ],
    'information'   => [
      [
        'id'    => 'details',
        'title' => 'Details',
        'icon'  => 'file-text',
        'text'  => 'Three legs never wobble, even on an old floor. The seat curves down slightly in the middle, so you can sit for a whole dinner without a cushion.',
        'specs' => [
          ['label' => 'Seat', 'value' => '34 cm across'],
          ['label' => 'Weight', 'value' => '4.2 kg at 45 cm'],
          ['label' => 'Holds', 'value' => 'Up to 120 kg'],
          ['label' => 'Assembly', 'value' => 'None'],
        ],
      ],
      [
        'id'            => 'materials',
        'title'         => 'Materials',
        'icon'          => 'layers',
        'text'          => 'Three parts, and each one can be repaired or replaced.',
        'parts_picture' => ['src' => 'round-stool', 'alt' => 'The stool with a number on each part'],
        'parts'         => [
          ['title' => 'Oak seat', 'text' => 'Cut from one board, so the grain runs across the whole seat.', 'spot' => [50, 33]],
          ['title' => 'Oak legs', 'text' => 'Glued into the seat with a wedge. There are no screws that can work loose.', 'spot' => [72, 66]],
          ['title' => 'Hard wax oil', 'text' => 'Keeps out water and wine. You can repair a scratch without sanding the whole stool.', 'spot' => [24, 38]],
        ],
      ],
      [
        'id'    => 'care',
        'title' => 'Care',
        'icon'  => 'shield-check',
        'text'  => 'Wipe it with a damp cloth. Once a year, give it new oil:',
        'steps' => [
          'Sand the seat lightly with fine paper, along the grain.',
          'Rub in a spoonful of hard wax oil with a cotton cloth.',
          'Wipe off what is left after 15 minutes.',
          'Let it dry overnight before you sit on it.',
        ],
      ],
    ],
    'rating'        => ['value' => 4.7, 'count' => 91, 'shares' => [5 => 80, 4 => 13, 3 => 4, 2 => 2, 1 => 1]],
    'reviews'       => [
      ['person' => 'callum', 'rating' => 5, 'date' => '19 December', 'choice' => '45 cm', 'text' => 'It is a bedside table most of the year, and a chair when my family visits. Solid in both jobs.'],
      ['person' => 'teresa', 'rating' => 5, 'date' => '11 December', 'choice' => '65 cm', 'text' => 'The right height for our kitchen counter, and light enough for me to carry with one hand.'],
      ['person' => 'irfan', 'rating' => 4, 'date' => '30 November', 'choice' => '45 cm', 'text' => 'Beautiful wood. Put felt under the legs if you have a wooden floor, because none came in the box.'],
    ],
  ],
];
$questions     = [
  ['title' => 'Can I choose the day of the delivery?', 'text' => 'Yes. Pick a day at checkout, or change it from the link in your shipping email.'],
  ['title' => 'What if something arrives broken?', 'text' => 'Send us a photo within 14 days. We replace the piece and collect the old one for free.'],
  ['title' => 'Do you wrap gifts?', 'text' => 'Yes, for $4. Choose it in your cart, and add a card with your own text.'],
];
$also_like     = [
  ['name' => 'Rounded Vase', 'detail' => 'Sand stoneware', 'price' => 30, 'old_price' => 38, 'picture' => 'rounded-vase'],
  ['name' => 'Everyday Mug', 'detail' => 'Holds 350 ml', 'price' => 18, 'picture' => 'straight-sided-mug'],
  ['name' => 'Deep Bowl', 'detail' => 'Holds 1.5 liters', 'price' => 28, 'picture' => 'deep-bowl'],
  ['name' => 'Storage Canister', 'detail' => 'With a tight lid', 'price' => 32, 'picture' => 'storage-canister'],
  ['name' => 'Dome Table Lamp', 'detail' => 'Dims with one touch', 'price' => 64, 'picture' => 'dome-table-lamp'],
  ['name' => 'Round Stool', 'detail' => 'Solid oak', 'price' => 120, 'picture' => 'round-stool'],
];

$product      = $products[$view] ?? $products['standard'];
$options      = $product['options'];
$colors       = $product['colors'] ?? [];
$rating       = $product['rating'];
$is_bundle    = $view === 'bundle';
$is_guide     = $view === 'guide';
$money        = fn (float $amount): string => '$' . number_format($amount, 2);
$picture      = fn (string $name): string => asset('samples/homeware/' . $name . '.webp');
$available    = array_keys(array_filter($options, fn ($option) => !isset($option['sold_out'])));
$is_sold_out  = $available === [];
$first        = $available[0] ?? 0;
$first_choice = implode(', ', array_filter([(string) key($colors), $options[$first]['label']], 'strlen'));
$first_price  = $money($options[$first]['price']);

// The date belongs to the day the page is opened. Ask your delivery service for the real one.
$arrives_from = strtotime('+2 weekdays');
$arrives_to   = strtotime('+4 weekdays');
$arrives      = date(date('n', $arrives_from) === date('n', $arrives_to) ? 'j' : 'j F', $arrives_from) . ' to ' . date('j F', $arrives_to);
$services     = [
  ['icon' => 'truck', 'label' => 'Arrives ' . $arrives, 'detail' => 'Free delivery over $50'],
  ['icon' => 'undo-2', 'label' => 'Free returns for 30 days', 'detail' => 'We pay for the label'],
];

// Each color has the address of its own pictures, by the address of the first one.
$color_pictures = [];
foreach (array_slice(array_keys($colors), 1) as $color) {
  foreach ($product['pictures'] as $item) {
    if ($item['has_colors'] ?? false) {
      $color_pictures[$color][$picture($item['src'])] = $picture($item['src'] . '-' . strtolower($color));
    }
  }
}

$gallery_items = array_map(
  fn ($item) => ['src' => $picture($item['src']), 'alt' => $item['alt']],
  $product['pictures']
);

$section_classes = class_names(
  'product-detail mx-auto grid w-full max-w-page gap-section px-gutter pt-group pb-28 lg:pb-page-y',
  // Keeps a focused control clear of the bar at the bottom, and of the menu at the top. A hidden radio is smaller than
  // the card around it, so it gets more room.
  'max-lg:[&_:is(a,button,summary)]:scroll-my-24 max-lg:[&_input]:scroll-my-40'
);

// Two columns. The shorter one stays in view while the other scrolls.
$top_classes = [
  'standard' => 'gap-group lg:grid-cols-12 lg:gap-section',
  'bundle'   => 'gap-group lg:grid-cols-12',
  'guide'    => 'gap-container-lg rounded-container-lg border border-border bg-surface p-container lg:grid-cols-2 lg:p-container-lg',
];
$media_classes = [
  'standard' => 'lg:sticky lg:top-group lg:col-span-7',
  'bundle'   => 'lg:sticky lg:top-group lg:col-span-7',
  'guide'    => '',
];
$panel_classes = [
  'standard' => 'lg:sticky lg:top-group lg:col-span-5',
  'bundle'   => 'rounded-container-lg border border-border bg-surface p-container-md lg:sticky lg:top-group lg:col-span-5 lg:p-container-lg',
  'guide'    => 'lg:content-center',
];

// The guide has less room beside its menu, so the summary takes one more column there.
$summary_card    = 'self-start rounded-container-lg border border-border bg-surface p-container-md';
$summary_classes = [
  'bundle' => $summary_card . ' lg:col-span-4',
  'guide'  => $summary_card . ' lg:col-span-5',
];

// In bundle each item is an inset. It reaches past the text of the panel by its own padding, so the text in both lines
// up, and 8px of the panel stays visible around it.
$accordion_classes = $is_bundle ? class_names(
  'grid gap-related',
  '*:rounded-container *:border-0 *:bg-muted',
  '[&_.accordion-trigger]:px-inset [&_.accordion-panel]:px-inset',
  'lg:[&_.accordion-trigger]:px-container lg:[&_.accordion-panel]:px-container'
) : 'border-t border-border';

$option_classes = class_names(
  'product-detail-option cursor-pointer rounded-container border border-field bg-surface p-inset hover:border-primary',
  'has-checked:border-primary has-checked:bg-checked has-checked:inset-ring-1 has-checked:inset-ring-primary',
  'has-disabled:cursor-not-allowed has-disabled:border-dashed has-disabled:border-field has-disabled:bg-transparent',
  'transition-colors duration-fast motion-reduce:transition-none',
  'outline-ring has-focus-visible:outline-2 has-focus-visible:outline-offset-2',
  $is_bundle ? 'flex items-center gap-inset' : 'grid content-start gap-tight'
);

$swatch_classes = class_names(
  'product-detail-swatch grid size-control-md cursor-pointer place-items-center rounded-full pointer-coarse:size-control-lg',
  'border-2 border-transparent hover:border-control has-checked:border-inverse',
  'transition-colors duration-fast motion-reduce:transition-none',
  'outline-ring has-focus-visible:outline-2 has-focus-visible:outline-offset-2'
);

$menu_link_classes = class_names(
  'product-detail-menu-link group/menu flex h-control-lg items-center gap-related border-b-2 border-transparent px-row-x text-label whitespace-nowrap',
  'text-body hover:text-strong aria-[current=true]:border-inverse aria-[current=true]:text-strong',
  'lg:h-control-md lg:rounded-r-control lg:border-b-0 lg:border-l-2 lg:hover:bg-hover',
  'outline-ring focus-visible:outline-2 focus-visible:-outline-offset-2 js-product-detail-menu-link'
);

$bar_classes = class_names(
  'product-detail-bar fixed inset-x-0 bottom-0 z-sticky border-t border-border bg-surface lg:hidden',
  'px-gutter pt-inset pb-[max(var(--spacing-inset),env(safe-area-inset-bottom))]',
  'invisible translate-y-full data-shown:visible data-shown:translate-y-0',
  'transition-[translate,visibility] duration-normal ease-move motion-reduce:transition-none js-product-detail-bar'
);

// JavaScript writes the choice into the message. This is the first one.
$added_toast = ['message' => $product['name'] . ', ' . $first_choice . ' added to cart', 'variant' => 'success'];
$add_button  = [
  'label'      => $is_sold_out ? 'Sold Out' : 'Add to Cart',
  'icon'       => $is_sold_out ? '' : 'shopping-cart',
  'size'       => 'lg',
  'disabled'   => $is_sold_out,
  'class'      => 'product-detail-add flex-1 js-toast-open js-product-detail-add',
  'attributes' => ['data-toast' => json_encode($added_toast)],
];

// Its message opens at the top, because at the bottom it would cover the bar.
$bar_button = [
  'class'      => 'product-detail-bar-add js-toast-open js-product-detail-add',
  'attributes' => ['data-toast' => json_encode($added_toast + ['position' => 'top-center'])],
] + $add_button;

$title_classes = 'text-content-title text-pretty text-strong';

// The same number on the picture and in the list.
$number_classes = 'grid size-6 shrink-0 place-items-center rounded-full bg-inverse text-sm font-medium text-on-inverse';

$render_information = function (array $item) use ($picture, $number_classes): string {
  ob_start();
  ?>
  <div class="product-detail-information grid max-w-reading gap-item leading-content">
    <?php if (isset($item['text'])): ?>
      <p class="product-detail-information-text text-pretty"><?= e($item['text']); ?></p>
    <?php endif; ?>
    <?php if (isset($item['points'])): ?>
      <ul class="product-detail-information-points grid list-square gap-related pl-indent-list">
        <?php foreach ($item['points'] as $point): ?>
          <li class="product-detail-information-point"><?= e($point); ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <?php if (isset($item['steps'])): ?>
      <ol class="product-detail-information-steps grid list-decimal gap-related pl-indent-list">
        <?php foreach ($item['steps'] as $step): ?>
          <li class="product-detail-information-step"><?= e($step); ?></li>
        <?php endforeach; ?>
      </ol>
    <?php endif; ?>
    <?php if (isset($item['specs'])): ?>
      <?php component('data-list', ['items' => $item['specs'], 'class' => 'product-detail-information-specs']); ?>
    <?php endif; ?>
    <?php if (isset($item['parts'])): ?>
      <div class="product-detail-parts grid rounded-container-lg border border-border bg-surface sm:grid-cols-2">
        <div class="product-detail-parts-media p-related max-sm:pb-0 sm:pr-0">
          <div class="product-detail-parts-picture relative">
            <?php component('image', [
              'src'   => $picture($item['parts_picture']['src']),
              'alt'   => $item['parts_picture']['alt'],
              'ratio' => 'square',
              'class' => 'product-detail-parts-image',
            ]); ?>
            <?php foreach ($item['parts'] as $index => $part): ?>
              <span
                class="<?= e(class_names('product-detail-parts-spot absolute -translate-1/2', $number_classes)); ?>"
                style="left: <?= e($part['spot'][0]); ?>%; top: <?= e($part['spot'][1]); ?>%"
                aria-hidden="true"
              ><?= $index + 1; ?></span>
            <?php endforeach; ?>
          </div>
        </div>
        <ol class="product-detail-parts-list grid content-center gap-item p-container-md" role="list">
          <?php foreach ($item['parts'] as $index => $part): ?>
            <li class="product-detail-part flex items-start gap-inset">
              <span class="<?= e(class_names('product-detail-part-number', $number_classes)); ?>" aria-hidden="true"><?= $index + 1; ?></span>
              <div class="product-detail-part-content min-w-0">
                <h3 class="product-detail-part-title text-group-title leading-content text-strong"><?= e($part['title']); ?></h3>
                <p class="product-detail-part-text text-pretty"><?= e($part['text']); ?></p>
              </div>
            </li>
          <?php endforeach; ?>
        </ol>
      </div>
    <?php endif; ?>
  </div>
  <?php
  return ob_get_clean();
};
?>

<?php ob_start(); ?>
<div class="product-detail-reviews grid gap-group lg:grid-cols-12 lg:gap-section">
  <div class="<?= e(class_names('product-detail-reviews-summary grid content-start gap-item', $summary_classes[$view] ?? 'lg:col-span-4')); ?>">
    <div class="product-detail-reviews-heading flex items-end justify-between gap-item">
      <div class="product-detail-reviews-heading-text grid gap-related">
        <h2 class="<?= e(class_names('product-detail-reviews-title', $title_classes)); ?>">Customer reviews</h2>
        <?php component('rating', [
          'value'        => $rating['value'],
          'value_hidden' => true,
          'count'        => $rating['count'] . ' reviews',
          'class'        => 'product-detail-reviews-rating',
        ]); ?>
      </div>
      <span class="product-detail-reviews-score text-5xl font-semibold tracking-tight text-strong tabular-nums" aria-hidden="true"><?= e(number_format($rating['value'], 1)); ?></span>
    </div>
    <ul class="product-detail-reviews-shares grid divide-y divide-border border-y border-border" role="list">
      <?php foreach ($rating['shares'] as $stars => $share): ?>
        <li class="product-detail-reviews-share flex items-center gap-inset py-row-y-sm">
          <span class="product-detail-reviews-stars w-3 shrink-0 text-right tabular-nums" aria-hidden="true"><?= e($stars); ?></span>
          <?php component('progress', [
            'label'          => $stars === 1 ? '1 star' : $stars . ' stars',
            'label_hidden'   => true,
            'value'          => $share,
            'value_position' => 'end',
            'class'          => 'product-detail-reviews-progress',
          ]); ?>
        </li>
      <?php endforeach; ?>
    </ul>
    <div class="product-detail-reviews-action">
      <?php component('button', [
        'label'      => 'Write a Review',
        'variant'    => 'secondary',
        'class'      => 'product-detail-reviews-write js-dialog-open',
        'attributes' => ['aria-haspopup' => 'dialog', 'data-dialog' => 'product-detail-review'],
      ]); ?>
    </div>
  </div>
  <ul class="<?= e(class_names('product-detail-reviews-list grid content-start divide-y divide-border', $is_guide ? 'lg:col-span-7' : 'lg:col-span-8')); ?>" role="list">
    <?php foreach ($product['reviews'] as $review): ?>
      <?php $person = sample_person($review['person']); ?>
      <li class="product-detail-review grid gap-related py-group first:pt-0 last:pb-0">
        <div class="product-detail-review-header flex items-center gap-inset">
          <?php component('avatar', $person + ['size' => 'lg', 'decorative' => true, 'class' => 'product-detail-review-avatar']); ?>
          <div class="product-detail-review-person min-w-0">
            <p class="product-detail-review-name font-medium text-strong"><?= e($person['name']); ?></p>
            <p class="product-detail-review-choice text-hint text-muted"><?= e('Bought ' . $review['choice']); ?></p>
          </div>
        </div>
        <p class="product-detail-review-text max-w-reading leading-content text-pretty"><?= e($review['text']); ?></p>
        <div class="product-detail-review-score flex flex-wrap items-center gap-related">
          <?php component('rating', ['value' => $review['rating'], 'value_hidden' => true, 'size' => 'sm', 'class' => 'product-detail-review-rating']); ?>
          <p class="product-detail-review-date text-hint text-muted"><?= e($review['date']); ?></p>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
<?php $reviews_html = ob_get_clean(); ?>

<?php ob_start(); ?>
<div class="<?= e(class_names('product-detail-questions grid', $is_guide ? 'gap-item' : 'max-w-reading gap-related')); ?>">
  <h2 class="<?= e(class_names('product-detail-questions-title', $title_classes)); ?>">Questions and answers</h2>
  <?php if ($is_guide): ?>
    <?php // All answers show at once, because people read this view from top to bottom. ?>
    <dl class="product-detail-questions-list divide-y divide-border rounded-container-lg border border-border bg-surface px-container-md">
      <?php foreach ($questions as $question): ?>
        <div class="product-detail-question grid gap-x-group gap-y-tight py-container-md sm:grid-cols-5">
          <dt class="product-detail-question-title text-group-title leading-content text-pretty text-strong sm:col-span-2"><?= e($question['title']); ?></dt>
          <dd class="product-detail-question-answer leading-content text-pretty sm:col-span-3"><?= e($question['text']); ?></dd>
        </div>
      <?php endforeach; ?>
    </dl>
  <?php else: ?>
    <?php component('accordion', [
      'id'    => 'product-detail-questions-list',
      'items' => array_map(fn ($question, $index) => [
        'title'   => $question['title'],
        'content' => '<p>' . e($question['text']) . '</p>',
        'open'    => $index === 0,
      ], $questions, array_keys($questions)),
      'class' => 'product-detail-questions-list',
    ]); ?>
  <?php endif; ?>
</div>
<?php $questions_html = ob_get_clean(); ?>

<section
  class="<?= e(class_names($section_classes, 'js-product-detail')); ?>"
  id="product-detail"
  aria-labelledby="product-detail-name"
  <?= attributes([
    'data-name'           => $product['name'],
    'data-color-pictures' => $color_pictures === [] ? '' : json_encode($color_pictures),
  ]); ?>
>
  <div class="product-detail-intro grid gap-item">
    <?php component('breadcrumb', [
      'items' => [
        ['label' => 'Shop', 'href' => $product_link],
        ['label' => $product['category'], 'href' => $product_link],
        ['label' => $product['name']],
      ],
      'class' => 'product-detail-breadcrumb',
    ]); ?>

    <div class="<?= e(class_names('product-detail-top grid items-start', variant($top_classes, $view))); ?>">
      <div class="<?= e(class_names('product-detail-media relative min-w-0', variant($media_classes, $view))); ?>">
        <?php // The stock of the chosen option. Clicks go through it to the picture. ?>
        <?php foreach ($options as $index => $option): ?>
          <div class="product-detail-stock pointer-events-none absolute top-inset left-inset z-1 flex js-product-detail-offer"<?= attributes(['hidden' => $index !== $first, 'data-option' => $index]); ?>>
            <?php component('badge', $option['stock'] ?? ['label' => $option['sold_out'] ?? '']); ?>
          </div>
        <?php endforeach; ?>
        <?php if ($is_bundle): ?>
          <?php // A grid from lg. Below it the pictures are one row to swipe, so the price stays near the top. ?>
          <ul
            class="product-detail-pictures relative flex snap-x snap-mandatory gap-related overflow-x-auto overscroll-x-contain rounded-container [scrollbar-width:none] lg:grid lg:grid-cols-2 lg:gap-item lg:overflow-visible"
            role="list"
            aria-label="<?= e('Pictures of the ' . $product['name']); ?>"
          >
            <?php foreach ($gallery_items as $index => $item): ?>
              <?php $is_wide = $index === 0 || $index === count($gallery_items) - 1; ?>
              <li class="<?= e(class_names('product-detail-picture w-5/6 shrink-0 snap-start sm:w-3/5 lg:w-auto', $is_wide ? 'lg:col-span-2' : '')); ?>">
                <button
                  class="product-detail-picture-button block w-full cursor-zoom-in rounded-container outline-ring focus-visible:outline-2 focus-visible:-outline-offset-2 js-dialog-open"
                  type="button"
                  aria-haspopup="dialog"
                  aria-label="<?= e('View larger: ' . $item['alt']); ?>"
                  data-dialog="product-detail-lightbox"
                  data-lightbox-index="<?= $index; ?>"
                >
                  <?php component('image', [
                    'src'        => $item['src'],
                    'ratio'      => 'square',
                    'class'      => class_names('product-detail-picture-image', $is_wide ? 'lg:[&_.image-media]:aspect-4/3' : ''),
                    'attributes' => $index === 0 ? ['loading' => 'eager', 'fetchpriority' => 'high'] : [],
                  ]); ?>
                </button>
              </li>
            <?php endforeach; ?>
          </ul>
          <?php component('lightbox', [
            'id'         => 'product-detail-lightbox',
            'label'      => 'Pictures of the ' . $product['name'],
            'items'      => $gallery_items,
            'thumbnails' => false,
          ]); ?>
        <?php else: ?>
          <?php component('gallery', [
            'id'    => 'product-detail-gallery',
            'label' => 'Pictures of the ' . $product['name'],
            'items' => $gallery_items,
            'class' => 'product-detail-gallery',
          ]); ?>
        <?php endif; ?>
      </div>

      <div class="<?= e(class_names('product-detail-panel grid min-w-0 content-start gap-group', variant($panel_classes, $view))); ?>">
        <div class="product-detail-heading grid justify-items-start gap-related">
          <p class="product-detail-category text-hint text-muted"><?= e($product['category']); ?></p>
          <h2 class="product-detail-name text-public-title text-balance text-strong" id="product-detail-name"><?= e($product['name']); ?></h2>
          <a
            class="product-detail-rating-link -my-tight rounded-item py-tight underline-offset-4 outline-ring hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 pointer-coarse:-my-3 pointer-coarse:py-3 js-product-detail-rating"
            href="#product-detail-reviews"
          >
            <?php component('rating', ['value' => $rating['value'], 'count' => $rating['count'] . ' reviews', 'size' => 'sm', 'class' => 'product-detail-rating']); ?>
          </a>
          <p class="product-detail-summary max-w-reading leading-content text-pretty"><?= e($product['summary']); ?></p>
        </div>

        <div class="product-detail-offer">
          <?php foreach ($options as $index => $option): ?>
            <?php $old_price = $option['old_price'] ?? 0; ?>
            <div class="product-detail-offer-option js-product-detail-offer"<?= attributes(['hidden' => $index !== $first, 'data-option' => $index]); ?>>
              <?php component('price', [
                'current' => $money($option['price']),
                'old'     => $old_price > 0 ? $money($old_price) : '',
                'saving'  => $old_price > 0 ? 'Save $' . ($old_price - $option['price']) : '',
                'size'    => 'xl',
                'tone'    => $is_sold_out ? 'muted' : 'strong',
                'class'   => 'product-detail-price',
              ]); ?>
            </div>
          <?php endforeach; ?>
        </div>

        <?php if ($colors !== []): ?>
          <?php ob_start(); ?>
          <div class="product-detail-swatches -ml-tight flex flex-wrap items-center gap-tight">
            <?php foreach ($colors as $color => $value): ?>
              <label class="<?= e($swatch_classes); ?>">
                <input
                  class="product-detail-swatch-control sr-only js-product-detail-color"
                  type="radio"
                  name="product_detail_color"
                  value="<?= e($color); ?>"
                  aria-label="<?= e($color); ?>"
                  <?= $color === key($colors) ? 'checked' : ''; ?>
                >
                <span
                  class="product-detail-swatch-color size-6 rounded-full overlay-border forced-color-adjust-none pointer-coarse:size-8"
                  style="background-color: <?= e($value); ?>"
                ></span>
              </label>
            <?php endforeach; ?>
            <span class="product-detail-color-name ml-related js-product-detail-color-name" aria-hidden="true"><?= e((string) key($colors)); ?></span>
          </div>
          <?php component('fieldset', [
            'legend'  => 'Color',
            'id'      => 'product-detail-color',
            'content' => ob_get_clean(),
            'class'   => 'product-detail-colors',
          ]); ?>
        <?php endif; ?>

        <?php ob_start(); ?>
        <div class="<?= e(class_names('product-detail-options-list grid gap-related', $is_bundle ? '' : 'grid-cols-3')); ?>">
          <?php foreach ($options as $index => $option): ?>
            <?php
            $option_price = $money($option['price']);
            $option_note  = $option['sold_out'] ?? ($option['note'] ?? '');
            $option_old   = $option['old_price'] ?? 0;
            ?>
            <label class="<?= e($option_classes); ?>">
              <input
                class="<?= e($is_bundle
                  ? 'product-detail-option-control size-5 shrink-0 appearance-none rounded-full border border-field bg-surface outline-none checked:border-6 checked:border-primary forced-colors:appearance-auto'
                  : 'product-detail-option-control sr-only'); ?> js-product-detail-option"
                type="radio"
                name="product_detail_option"
                value="<?= e($option['label']); ?>"
                data-option="<?= $index; ?>"
                data-price="<?= e($option['price']); ?>"
                <?= attributes([
                  'data-max'   => $option['max'] ?? '',
                  'data-stock' => $option['stock']['label'] ?? '',
                  'checked'    => $index === $first && !$is_sold_out,
                  'disabled'   => isset($option['sold_out']),
                ]); ?>
              >
              <?php if ($is_bundle): ?>
                <span class="product-detail-option-text grid min-w-0 flex-1 gap-tight">
                  <span class="product-detail-option-label font-medium text-strong"><?= e($option['label']); ?></span>
                  <?php if ($option_note !== ''): ?>
                    <span class="product-detail-option-note text-hint text-muted"><?= e($option_note); ?></span>
                  <?php endif; ?>
                </span>
                <?php if ($option_old > 0): ?>
                  <?php component('badge', ['label' => 'Save $' . ($option_old - $option['price']), 'variant' => 'success', 'class' => 'product-detail-option-saving']); ?>
                <?php endif; ?>
                <span class="product-detail-option-price font-medium text-strong"><?= e($option_price); ?></span>
              <?php else: ?>
                <span class="<?= e(class_names('product-detail-option-label font-medium', isset($option['sold_out']) ? 'text-muted' : 'text-strong')); ?>"><?= e($option['label']); ?></span>
                <span class="product-detail-option-note text-hint text-muted"><?= e($option_note !== '' ? $option_note : $option_price); ?></span>
              <?php endif; ?>
            </label>
          <?php endforeach; ?>
        </div>
        <?php component('fieldset', [
          'legend'  => $product['option_legend'],
          'id'      => 'product-detail-option',
          'content' => ob_get_clean(),
          'class'   => 'product-detail-options',
        ]); ?>

        <div class="product-detail-actions grid gap-item">
          <?php // A set is already a number of products, so it has no quantity. ?>
          <?php if (!$is_bundle && !$is_sold_out): ?>
            <div class="product-detail-amount flex items-end justify-between gap-item">
              <?php component('input-number', [
                'label' => 'Quantity',
                'name'  => 'product_detail_quantity',
                'id'    => 'product-detail-quantity',
                'value' => 1,
                'min'   => 1,
                'max'   => $options[$first]['max'] ?? '',
                'class' => 'product-detail-quantity max-w-36 js-product-detail-quantity',
              ]); ?>
              <p class="product-detail-total flex items-baseline gap-related">
                Total
                <span class="product-detail-total-amount text-section-title text-strong js-product-detail-total"><?= e($first_price); ?></span>
              </p>
            </div>
          <?php endif; ?>
          <div class="product-detail-buttons grid gap-related js-product-detail-actions">
            <div class="product-detail-buttons-row flex gap-related">
              <?php component('button', $add_button); ?>
              <?php component('button', [
                'label'      => 'Save for Later',
                'icon'       => 'heart',
                'icon_only'  => true,
                'variant'    => 'secondary',
                'size'       => 'lg',
                'class'      => 'product-detail-save aria-pressed:[&_.icon]:fill-current js-product-detail-save',
                'attributes' => ['aria-pressed' => 'false'],
              ]); ?>
            </div>
            <?php if (!$is_sold_out): ?>
              <?php component('button', [
                'label'   => 'Buy Now',
                'href'    => $checkout_link,
                'variant' => 'secondary',
                'size'    => 'lg',
                'class'   => 'product-detail-buy w-full',
              ]); ?>
            <?php endif; ?>
          </div>
        </div>

        <ul class="product-detail-services grid gap-inset sm:grid-cols-2" role="list">
          <?php foreach ($services as $service): ?>
            <li class="product-detail-service flex items-start gap-related">
              <?php component('icon', ['name' => $service['icon'], 'class' => 'product-detail-service-icon text-muted']); ?>
              <div class="product-detail-service-text min-w-0">
                <p class="product-detail-service-label text-strong"><?= e($service['label']); ?></p>
                <p class="product-detail-service-detail text-hint text-muted"><?= e($service['detail']); ?></p>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>

        <?php if (!$is_guide): ?>
          <div class="<?= e(class_names('product-detail-more-details', $is_bundle ? '-mx-inset -mb-inset lg:-mx-container lg:-mb-container' : '')); ?>">
            <?php component('accordion', [
              'id'       => 'product-detail-accordion',
              'multiple' => true,
              'items'    => array_map(fn ($item, $index) => [
                'title'   => $item['title'],
                'start'   => isset($item['icon']) ? component_html('icon', ['name' => $item['icon'], 'class' => 'text-muted']) : '',
                'content' => $render_information($item),
                'open'    => $index === 0,
              ], $product['information'], array_keys($product['information'])),
              'class'    => class_names('product-detail-accordion [&_.accordion-trigger]:gap-inset', $accordion_classes),
            ]); ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <?php if ($is_guide): ?>
    <?php
    $menu = array_merge($product['information'], [
      ['id' => 'reviews', 'title' => 'Reviews', 'icon' => 'star'],
      ['id' => 'questions', 'title' => 'Questions', 'icon' => 'circle-question-mark'],
    ]);
    ?>
    <div class="product-detail-guide grid items-start gap-group lg:grid-cols-12">
      <nav
        class="product-detail-menu sticky top-0 z-sticky -mx-gutter min-w-0 overflow-x-auto border-b border-border bg-muted px-gutter [scrollbar-width:none] lg:top-group lg:col-span-3 lg:mx-0 lg:overflow-visible lg:border-b-0 lg:px-0 js-product-detail-menu"
        aria-label="On this page"
      >
        <ul class="product-detail-menu-list -mx-row-x flex lg:mx-0 lg:grid lg:border-l lg:border-border" role="list">
          <?php // Without icons on small screens, so all links fit in one row. ?>
          <?php foreach ($menu as $index => $item): ?>
            <li class="product-detail-menu-item lg:-ml-px">
              <a class="<?= e($menu_link_classes); ?>" href="#product-detail-<?= e($item['id']); ?>"<?= attributes(['aria-current' => $index === 0 ? 'true' : '']); ?>>
                <?php component('icon', [
                  'name'  => $item['icon'],
                  'size'  => 'sm',
                  'class' => 'product-detail-menu-icon text-muted group-aria-[current=true]/menu:text-strong max-lg:hidden',
                ]); ?>
                <?= e($item['title']); ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>
      <div class="product-detail-sections grid min-w-0 gap-section lg:col-span-9">
        <?php foreach ($product['information'] as $item): ?>
          <section class="product-detail-section grid scroll-mt-20 gap-item border-b border-border pb-section lg:scroll-mt-group" id="product-detail-<?= e($item['id']); ?>">
            <h2 class="<?= e(class_names('product-detail-section-title', $title_classes)); ?>"><?= e($item['title']); ?></h2>
            <?= $render_information($item); ?>
          </section>
        <?php endforeach; ?>
        <div class="product-detail-section scroll-mt-20 border-b border-border pb-section lg:scroll-mt-group" id="product-detail-reviews"><?= $reviews_html; ?></div>
        <div class="product-detail-section scroll-mt-20 lg:scroll-mt-group" id="product-detail-questions"><?= $questions_html; ?></div>
      </div>
    </div>
  <?php elseif ($is_bundle): ?>
    <div class="product-detail-more scroll-mt-group" id="product-detail-reviews">
      <?php component('tabs', [
        'id'    => 'product-detail-tabs',
        'label' => 'Reviews and questions',
        'tabs'  => [
          ['label' => 'Reviews (' . $rating['count'] . ')', 'content' => '<div class="product-detail-tab pt-group">' . $reviews_html . '</div>'],
          ['label' => 'Questions (' . count($questions) . ')', 'content' => '<div class="product-detail-tab pt-group">' . $questions_html . '</div>'],
        ],
        'class' => 'product-detail-tabs',
      ]); ?>
    </div>
  <?php else: ?>
    <div class="product-detail-more scroll-mt-group border-t border-border pt-section" id="product-detail-reviews"><?= $reviews_html; ?></div>
  <?php endif; ?>

  <?php component('carousel', [
    'title'   => 'You may also like',
    'columns' => 4,
    'items'   => array_map(fn ($item) => component_html('card-product', [
      'name'    => $item['name'],
      'href'    => $product_link,
      'image'   => $picture($item['picture']),
      'fit'     => 'contain',
      'detail'  => $item['detail'],
      'price'   => ['current' => $money($item['price']), 'old' => isset($item['old_price']) ? $money($item['old_price']) : ''],
      'variant' => 'plain',
      'class'   => 'product-detail-also-card',
    ]), array_filter($also_like, fn ($item) => $item['name'] !== $product['name'])),
    'class'   => 'product-detail-also border-t border-border pt-section',
  ]); ?>

  <?php ob_start(); ?>
  <div class="product-detail-review-fields grid gap-item">
    <?php component('rating', ['legend' => 'Your rating', 'name' => 'product_detail_rating', 'required' => true, 'attributes' => ['data-error' => 'Choose 1 to 5 stars']]); ?>
    <?php component('textarea', [
      'label'      => 'Your review',
      'name'       => 'product_detail_review',
      'rows'       => 4,
      'hint'       => 'What should other people know before they buy?',
      'required'   => true,
      'attributes' => ['data-error' => 'Write a few words about the product'],
    ]); ?>
  </div>
  <?php $review_fields = ob_get_clean(); ?>
  <?php component('dialog', [
    'id'          => 'product-detail-review',
    'title'       => 'Review the ' . $product['name'],
    'description' => 'We read every review before it shows on this page.',
    'content'     => component_html('form', [
      // Closes the dialog without loading a page. Send it to your server with method post and an action.
      'method'  => 'dialog',
      'content' => $review_fields,
      'actions' => [
        ['label' => 'Send Review', 'type' => 'submit'],
        ['label' => 'Cancel', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
      ],
      'class'   => 'product-detail-review-form js-product-detail-review-form',
    ]),
    'class'       => 'product-detail-review-dialog',
  ]); ?>

  <p class="product-detail-status sr-only js-product-detail-status" role="status"></p>

  <?php if (!$is_sold_out): ?>
    <div class="<?= e($bar_classes); ?>" role="region" aria-label="Your choice">
      <div class="product-detail-bar-content mx-auto flex max-w-page items-center justify-between gap-item">
        <div class="product-detail-bar-text min-w-0">
          <p class="product-detail-bar-price font-medium text-strong js-product-detail-total"><?= e($first_price); ?></p>
          <?php // A long choice is cut off first, so the stock always shows. ?>
          <div class="product-detail-bar-details flex gap-tight text-hint whitespace-nowrap text-muted">
            <p class="product-detail-bar-choice truncate js-product-detail-choice"><?= e($first_choice); ?></p>
            <?php foreach ($options as $index => $option): ?>
              <?php if (isset($option['stock'])): ?>
                <p class="product-detail-bar-stock shrink-0 js-product-detail-offer"<?= attributes(['hidden' => $index !== $first, 'data-option' => $index]); ?>>
                  <span class="product-detail-bar-dot" aria-hidden="true">·</span> <?= e($option['stock']['label']); ?>
                </p>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        </div>
        <?php component('button', $bar_button); ?>
      </div>
    </div>
  <?php endif; ?>
</section>
