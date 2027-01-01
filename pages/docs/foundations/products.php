<?php
$sample_picture = asset('samples/homeware/rounded-vase.webp');
$sample_price   = ['current' => '$30.00', 'old' => '$38.00'];

// Component => [what it is for, where, sample].
$choices = [
  'card-product' => [
    'title'  => 'Card Product',
    'for'    => 'A product to choose',
    'text'   => 'People browse and compare. The picture leads.',
    'places' => 'Shop, category, “You may also like”, offers and sets',
    'html'   => component_html('card-product', [
      'name'    => 'Rounded Vase',
      'label'   => 'Decor',
      'image'   => $sample_picture,
      'price'   => $sample_price,
      'variant' => 'plain',
      'class'   => 'max-w-48',
    ]),
  ],
  'item-product' => [
    'title'  => 'Item Product',
    'for'    => 'A product that is chosen',
    'text'   => 'People check or change it. The name and the amount lead.',
    'places' => 'Cart, checkout, order, a suggestion, and the list view of a shop',
    'html'   => component_html('item-product', [
      'name'   => 'Rounded Vase',
      'detail' => 'Quantity 1',
      'image'  => $sample_picture,
      'price'  => $sample_price,
    ]),
  ],
  'price'        => [
    'title'  => 'Price',
    'for'    => 'Only what it costs',
    'text'   => 'The picture and name are somewhere else.',
    'places' => 'Product page, and inside the two above',
    'html'   => component_html('price', $sample_price + ['saving' => 'Save $8', 'size' => 'xl']),
  ],
];

$variant_rows = [
  ['Card Product', 'card', 'Grid of products on a gray page. The default.'],
  ['Card Product', 'plain', 'Carousel, or a grid where pictures already hold the page together.'],
  ['Card Product', 'split', 'One main product.'],
  ['Item Product', 'plain', 'Lines with a gap or divider between them, such as an order or a list view.'],
  ['Item Product', 'outline', 'Separate lines on a gray surface, such as a cart or a list view.'],
  ['Item Product', 'muted', 'Lines inside a white card.'],
];

$text_rows = [
  ['label', 'text-hint text-muted', 'Above the name: category or type'],
  ['name', 'text-card-title font-medium, 16px. In split 20px, in a small row 14px', 'Two lines at most. Starts with what makes it different'],
  ['detail', 'text-hint text-muted', 'Under the name: size, color, quantity or when it is back'],
  ['price', 'md 14px, lg 18px, xl 24px', 'Always below the name in a card'],
  ['note', 'text-hint', 'Above the action: what happens when people press it'],
];

$price_rows = [
  ['In a card', 'text-body', 'The name leads'],
  ['In a row, or alone', 'text-strong', 'The amount leads, as in a cart'],
  ['Old price', 'text-muted font-normal', 'Smaller: 12px beside 14px, 14px beside 18px and 24px'],
  ['Saving', 'text-success font-medium', 'Only where people compare offers'],
  ['Sold out', 'text-muted', 'No old price and no saving'],
];

$state_rows = [
  ['Sale', 'old in price', 'A “Sale” badge, or your own such as “Save $8”. No badge when the price shows the saving'],
  ['Sold out', 'sold_out, and no cart action', 'Faded picture, badge and quiet price. Say when it is back in detail'],
  ['In the cart', 'status', 'Text with a check in place of the button'],
  ['Few left', 'badges with the warning variant', '“Only 3 left”'],
  ['No picture', 'image left empty', 'An icon holds the space'],
];

$rules = [
  'Use one variant for every product in a list, and show the same parts on each.',
  'Give a product one action. An icon on the picture is for a quick add in a grid. A full button is for an offer or a main product.',
  'Keep the action in view. Do not show it only on hover.',
  'Pass prices as finished text. Write them the same way in one list, with or without cents.',
  'Crop photos with cover. Show cut-out pictures, and several pictures in one card, whole with contain.',
  'Build sections such as a cart drawer, an order summary or “Complete the set” as blocks from these parts. Do not add a variant for them.',
  'Ask for a new prop only when two or more products pages need it. Until then, use controls.',
];
$table = fn (string $label, array $columns, array $rows): string => component_html('table', [
  'label'   => $label,
  'columns' => array_map(fn ($column) => ['label' => $column], $columns),
  'rows'    => $rows,
  'class'   => 'mt-item',
]);
?>
<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Which component</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Ask if people are still choosing the product, or have chosen it.</p>
  <ul class="docs-products-choices mt-item divide-y divide-border">
    <?php foreach ($choices as $name => $choice): ?>
      <li class="docs-products-choice grid gap-item py-group sm:grid-cols-2">
        <div class="docs-products-choice-text grid min-w-0 content-start gap-tight">
          <h3 class="docs-products-choice-title text-group-title text-strong"><?= e($choice['for']); ?></h3>
          <p class="docs-products-choice-component">
            Use <?php component('link', ['label' => $choice['title'], 'href' => url('docs/components/' . $name)]); ?>.
            <?= e($choice['text']); ?>
          </p>
          <p class="docs-products-choice-places text-hint text-muted"><?= e($choice['places']); ?></p>
        </div>
        <div class="docs-products-choice-sample min-w-0"><?= $choice['html']; ?></div>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Variants</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Choose by what is behind and around the product.</p>
  <?= $table('Variants', ['Component', 'Variant', 'Use'], $variant_rows); ?>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Text</h2>
  <p class="docs-section-description mt-tight leading-content text-body">In this order, from top to bottom.</p>
  <?= $table('Text', ['Part', 'Look', 'Content'], $text_rows); ?>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Prices</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    The Price component sets these. Do not add tabular-nums to a price on its own. Add it where
    amounts stand above each other, such as in an order summary.
  </p>
  <?= $table('Prices', ['Part', 'Look', 'Why'], $price_rows); ?>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">States</h2>
  <p class="docs-section-description mt-tight leading-content text-body">A state is a prop, never a component or variant of its own.</p>
  <?= $table('States', ['State', 'Set', 'What people see'], $state_rows); ?>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Names</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Every element has the name of its component in front. Both components use the same names for the same parts.
  </p>
  <div class="docs-products-names mt-item grid gap-item sm:grid-cols-2">
    <?php foreach (['card-product', 'item-product'] as $name): ?>
      <?php component('code-block', [
        'label'    => $name . ' names',
        'language' => 'text',
        'code'     => $name . "\n- " . implode("\n- ", array_map(
          fn ($part) => $name . '-' . $part,
          ['media', 'content', 'heading', 'label', 'name', 'detail', 'price', 'badges', 'controls', 'action', 'status']
        )),
      ]); ?>
    <?php endforeach; ?>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Rules</h2>
  <ul class="docs-products-rules mt-item grid max-w-reading list-square gap-related pl-indent-list leading-content">
    <?php foreach ($rules as $rule): ?>
      <li class="docs-products-rule"><?= e($rule); ?></li>
    <?php endforeach; ?>
  </ul>
</section>
