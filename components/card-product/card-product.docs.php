<?php

// Sample products. Nothing is saved.
$picture = fn (string $name): string => url('samples/homeware/' . $name . '.webp');
$link    = url('docs/components/card-product') . '#examples';

$lamp  = ['name' => 'Dome Table Lamp', 'href' => $link, 'image' => $picture('dome-table-lamp'), 'label' => 'Lighting', 'price' => ['current' => '$84.00']];
$vase  = ['name' => 'Rounded Vase', 'href' => $link, 'image' => $picture('rounded-vase'), 'label' => 'Decor', 'price' => ['current' => '$30.00', 'old' => '$38.00']];
$stool = ['name' => 'Round Stool', 'href' => $link, 'image' => $picture('round-stool'), 'label' => 'Furniture', 'price' => ['current' => '$120.00']];
$mug   = ['name' => 'Everyday Mug', 'href' => $link, 'image' => $picture('straight-sided-mug'), 'label' => 'Tableware', 'price' => ['current' => '$18.00']];
$set   = [
  'name'  => 'First Home Set',
  'href'  => $link,
  'image' => $picture('stool-stack'),
  'fit'   => 'contain',
  'price' => ['current' => '$165', 'old' => '$198', 'old_label' => 'Bought separately', 'saving' => 'Save $33', 'note' => '$41.25 per product', 'size' => 'xl'],
];

$narrow = ['class' => 'max-w-56'];
$wide   = ['class' => 'max-w-72'];

// Buttons that open a toast, in place of a real cart.
$toast       = fn (string $message): array => ['data-toast' => json_encode(['message' => $message, 'variant' => 'success'])];
$cart_icon   = fn (string $name): array => [
  'label'      => 'Add ' . $name . ' to cart',
  'icon_only'  => true,
  'class'      => 'js-toast-open',
  'attributes' => $toast($name . ' added to cart'),
];
$cart_button = fn (string $name): array => [
  'label'      => 'Add to Cart',
  'class'      => 'w-full js-toast-open',
  'size'       => 'lg',
  'attributes' => ['aria-label' => 'Add to Cart: ' . $name] + $toast($name . ' added to cart'),
];

$size_choice = component_html('radio', [
  'legend'  => 'Size',
  'name'    => 'card_product_size',
  'variant' => 'segmented',
  'options' => ['small' => '24 cm', 'medium' => '32 cm', 'large' => '40 cm'],
  'value'   => 'medium',
]);

return [
  'title'         => 'Card Product',
  'description'   => 'One product to browse or compare: picture, name, price and an optional action. For a cart line, use Item Product.',
  'demo'          => [
    'scene' => 'muted',
    'items' => [
      $lamp + $narrow + ['action' => $cart_icon('Dome Table Lamp')],
      $vase + $narrow + ['action' => $cart_icon('Rounded Vase')],
      $stool + $narrow + ['detail' => 'Back in February', 'sold_out' => true],
    ],
    'code'  => <<<'CODE'
<?php component('card-product', [
  'name'   => 'Rounded Vase',
  'href'   => url('shop/rounded-vase'),
  'image'  => asset('samples/homeware/rounded-vase.webp'),
  'label'  => 'Decor',
  'price'  => ['current' => '$30.00', 'old' => '$38.00'],
  'action' => ['label' => 'Add Rounded Vase to cart', 'icon_only' => true],
]); ?>
CODE,
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<ul class="grid grid-cols-2 gap-item lg:grid-cols-4" role="list">
  <?php foreach ($products as $product): ?>
    <li class="grid">
      <?php component('card-product', [
        'name'  => $product['name'],
        'href'  => $product['url'],
        'image' => $product['picture'],
        'price' => ['current' => $product['price']],
      ]); ?>
    </li>
  <?php endforeach; ?>
</ul>
CODE,
    'notes' => [
      'Choose between Card Product, Item Product and Price on the Products page in Foundations.',
      'Use one variant for all products in a list, and give them the same parts.',
      'Put grid on each list item, so the cards get the same height and their buttons line up.',
      'An action with icon_only sits on the picture. Any other action is a full button at the bottom.',
      'For a sold out product, leave out the action and say in detail when it is back.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['card-product', 'The layout. card and split have a white surface with a border, plain sits on what is behind it.'],
    'parts' => [
      ['media', 'The picture, in media-frame. An icon takes its place when there is none.'],
      ['content', 'Everything beside or under the picture.'],
      ['heading', 'label, name, detail, rating and price.'],
      ['description', 'One or two sentences.'],
      ['contents', 'What is inside a set, one line each.'],
      ['controls', 'Your own fields, such as a size.'],
      ['footer', 'note, then the action or the status. Stays at the bottom.'],
      ['overlay', 'Badges and an icon-only action on the picture, in plain and card.'],
    ],
  ],
  'accessibility' => [
    'The name is a real heading. Set heading_level to one below the heading around it.',
    'The name already says what the picture shows, so alt is empty by default. Set it when the picture adds something.',
    'Name the product in the action: in its label when it is an icon, or in aria-label when it is a button.',
    'With an id, the note is read together with the action.',
    'The link and the action are separate stops for the Tab key.',
  ],
  'examples'      => [
    [
      'title'       => 'Card',
      'description' => 'The default, for a grid. White, so it needs a color behind it, such as bg-background or bg-muted.',
      'scene'       => 'muted',
      'items'       => [
        $lamp + $narrow + ['action' => $cart_icon('Dome Table Lamp')],
        $mug + $narrow + ['action' => $cart_icon('Everyday Mug')],
      ],
      'code'        => <<<'CODE'
<?php component('card-product', [
  'name'   => 'Dome Table Lamp',
  'href'   => $url,
  'image'  => $picture,
  'label'  => 'Lighting',
  'price'  => ['current' => '$84.00'],
  'action' => ['label' => 'Add Dome Table Lamp to cart', 'icon_only' => true],
]); ?>
CODE,
    ],
    [
      'title'       => 'Plain',
      'description' => 'No surface. For a carousel, or a grid where the pictures already hold the page together.',
      'items'       => [
        ['variant' => 'plain'] + $lamp + $narrow,
        ['variant' => 'plain'] + $vase + $narrow,
      ],
      'code'        => <<<'CODE'
<?php component('card-product', [
  'name'    => 'Rounded Vase',
  'href'    => $url,
  'image'   => $picture,
  'label'   => 'Decor',
  'price'   => ['current' => '$30.00', 'old' => '$38.00'],
  'variant' => 'plain',
]); ?>
CODE,
    ],
    [
      'title'       => 'Split',
      'description' => 'One main product, with a description and your own fields. Stacked on phones.',
      'scene'       => 'muted',
      'items'       => [
        [
          'variant'     => 'split',
          'label'       => '',
          'badges'      => [['label' => 'New', 'variant' => 'highlight']],
          'description' => 'A soft, even light for desks and bedside tables. Dims with one touch.',
          'controls'    => $size_choice,
          'action'      => ['icon' => 'shopping-cart'] + $cart_button('Dome Table Lamp'),
        ] + $lamp,
      ],
      'code'        => <<<'CODE'
<?php component('card-product', [
  'name'        => 'Dome Table Lamp',
  'href'        => $url,
  'image'       => $picture,
  'badges'      => [['label' => 'New', 'variant' => 'highlight']],
  'price'       => ['current' => '$84.00'],
  'description' => 'A soft, even light for desks and bedside tables. Dims with one touch.',
  'controls'    => component_html('radio', $size_choice),
  'action'      => ['label' => 'Add to Cart', 'icon' => 'shopping-cart'],
  'variant'     => 'split',
]); ?>
CODE,
    ],
    [
      'title'       => 'Set or offer',
      'description' => 'contents lists what is inside, note explains the action, and status replaces it when there is '
        . 'nothing to do.',
      'scene'       => 'muted',
      'items'       => [
        $wide + ['label' => '', 'price' => ['current' => '$18', 'note' => '1 product', 'size' => 'xl'], 'status' => 'In Your Cart'] + $mug,
        $set + $wide + [
          'id'       => 'card-product-set',
          'badges'   => [['label' => 'Best value']],
          'contents' => [
            ['label' => 'Everyday Mug, in your cart'],
            ['label' => 'Deep Bowl', 'icon' => 'plus'],
            ['label' => 'Storage Canister', 'icon' => 'plus'],
            ['label' => 'Round Stool', 'icon' => 'plus'],
          ],
          'note'     => 'Replaces 1 Everyday Mug in your cart. You pay $147 more.',
          'action'   => ['label' => 'Swap to the Set', 'attributes' => $toast('First Home Set added to cart')]
            + $cart_button('First Home Set'),
        ],
      ],
      'code'        => <<<'CODE'
<?php component('card-product', [
  'id'       => 'offer-first-home',
  'name'     => 'First Home Set',
  'href'     => $url,
  'image'    => $picture,
  'badges'   => [['label' => 'Best value']],
  'price'    => [
    'current'   => '$165',
    'old'       => '$198',
    'old_label' => 'Bought separately',
    'saving'    => 'Save $33',
    'note'      => '$41.25 per product',
    'size'      => 'xl',
  ],
  'contents' => [
    ['label' => 'Everyday Mug, in your cart'],
    ['label' => 'Deep Bowl', 'icon' => 'plus'],
  ],
  'note'     => 'Replaces 1 Everyday Mug in your cart. You pay $147 more.',
  'action'   => ['label' => 'Swap to the Set'],
  'form'     => ['action' => url('cart'), 'fields' => ['action' => 'swap', 'id' => 'first-home-set']],
]); ?>
CODE,
    ],
    [
      'title'       => 'States',
      'description' => 'Sale, sold out, several badges, a rating, and no picture. These work in every variant.',
      'scene'       => 'muted',
      'items'       => [
        $vase + $narrow,
        $stool + $narrow + ['detail' => 'Back in February', 'sold_out' => true],
        $mug + $narrow + [
          'badges' => [['label' => 'New', 'variant' => 'highlight'], ['label' => 'Recommended', 'variant' => 'success']],
          'rating' => ['value' => 4.6, 'count' => '128'],
        ],
        [
          'image' => '',
          'label' => 'Textiles',
          'name'  => 'Linen Table Runner in Natural',
          'price' => ['current' => '$28.00'],
        ] + $lamp + $narrow,
      ],
      'code'        => <<<'CODE'
<?php component('card-product', ['sold_out' => true, 'detail' => 'Back in February'] + $stool); ?>
<?php component('card-product', [
  'badges' => [['label' => 'New', 'variant' => 'highlight'], ['label' => 'Recommended', 'variant' => 'success']],
  'rating' => ['value' => 4.6, 'count' => '128'],
] + $mug); ?>
CODE,
    ],
  ],
  'related'       => ['item-product', 'price', 'card', 'carousel'],
  'props'         => [
    ['name', 'string', "''", 'Name of the product. Required.'],
    ['href', 'string', "''", 'Page of the product. Without it, the name is plain text.'],
    ['image', 'string or array', "''", 'URL of the picture. A list of URLs puts them side by side.'],
    ['alt', 'string', "''", 'Alt text, when the picture shows more than the name says.'],
    ['fit', 'string', "'cover'", 'cover crops the picture to fill its space. contain shows all of it, for cut-out pictures.'],
    ['label', 'string', "''", 'Small text above the name, such as the category.'],
    ['detail', 'string', "''", 'One short line under the name, such as the size or when it is back.'],
    ['rating', 'array', '[]', 'Rating props, such as value and count.'],
    ['price', 'array', '[]', 'Price props, such as current and old.'],
    ['description', 'string', "''", 'One or two sentences.'],
    ['contents', 'array', '[]', 'What is inside: label, and icon (check by default).'],
    ['contents_label', 'string', "'What is inside'", 'Name of that list for screen readers.'],
    ['controls', 'HTML string', "''", 'Your own fields. Escape dynamic values with e() first.'],
    ['badges', 'array', '[]', 'List of badge props. A sale says “Sale” when it has no badges and the price has no saving.'],
    ['sold_out', 'bool', 'false', 'Fades the picture, adds “Sold out” and hides the old price. It does not remove the action.'],
    ['note', 'string', "''", 'One sentence above the action.'],
    ['status', 'string', "''", 'Text in place of the action, such as “In Your Cart”.'],
    ['action', 'array', '[]', 'Button props. icon_only puts it on the picture.'],
    ['form', 'array', '[]', 'Sends the action as a form: action (URL), fields, method, class and attributes.'],
    ['variant', 'string', "'card'", 'card, plain or split.'],
    ['heading_level', 'int', '3', '2, 3 or 4.'],
    ['id', 'string', "''", 'ID of the card. Needed to connect the note to the action.'],
    ['class', 'string', "''", 'Extra layout classes.'],
    ['attributes', 'array', '[]', 'Extra attributes of the card, such as data for a script.'],
    ['link_attributes', 'array', '[]', 'Extra attributes of the link, and class for a JS hook.'],
  ],
];
