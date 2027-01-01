<?php

// Sample products. Nothing is saved.
$picture = fn (string $name): string => url('samples/homeware/' . $name . '.webp');
$link    = url('docs/components/item-product') . '#examples';

$mug   = ['name' => 'Everyday Mug', 'href' => $link, 'image' => $picture('straight-sided-mug'), 'price' => ['current' => '$36.00']];
$vase  = ['name' => 'Rounded Vase', 'href' => $link, 'image' => $picture('rounded-vase'), 'price' => ['current' => '$30.00', 'old' => '$38.00']];
$bowl  = ['name' => 'Deep Bowl', 'href' => $link, 'image' => $picture('deep-bowl'), 'price' => ['current' => '$28.00']];
$stool = ['name' => 'Round Stool', 'href' => $link, 'image' => $picture('round-stool'), 'price' => ['current' => '$120.00']];

$medium = ['class' => 'max-w-medium'];

$toast    = fn (string $message): array => ['data-toast' => json_encode(['message' => $message, 'variant' => 'success'])];
$remove   = fn (string $name): array => [
  'label'      => 'Remove ' . $name,
  'icon'       => 'x',
  'icon_only'  => true,
  'variant'    => 'ghost',
  'class'      => 'js-toast-open',
  'attributes' => $toast($name . ' removed'),
];
$quantity = fn (string $name, string $id, int $value): string => '<div class="item-product-quantity w-32">'
  . component_html('input-number', [
    'label' => 'Quantity of ' . $name,
    'name'  => $id,
    'value' => $value,
    'min'   => 1,
    'max'   => 9,
    'class' => '[&_.field-label]:sr-only',
  ]) . '</div>';

return [
  'title'         => 'Item Product',
  'description'   => 'One row for a product that is chosen already: a cart line, an order line or a small suggestion. Also the list view of a shop.',
  'demo'          => [
    'items' => [
      $mug + $medium + [
        'variant'  => 'outline',
        'controls' => $quantity('Everyday Mug', 'item_product_demo', 2),
        'action'   => $remove('Everyday Mug'),
      ],
    ],
    'code'  => <<<'CODE'
<?php component('item-product', [
  'name'     => 'Everyday Mug',
  'href'     => $url,
  'image'    => $picture,
  'price'    => ['current' => '$36.00'],
  'controls' => component_html('input-number', $quantity),
  'action'   => ['label' => 'Remove Everyday Mug', 'icon' => 'x', 'icon_only' => true, 'variant' => 'ghost'],
  'variant'  => 'outline',
]); ?>
CODE,
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<ul class="grid gap-item" role="list">
  <?php foreach ($lines as $line): ?>
    <li>
      <?php component('item-product', [
        'name'   => $line['name'],
        'image'  => $line['picture'],
        'detail' => 'Quantity ' . $line['quantity'],
        'price'  => ['current' => $line['total']],
      ]); ?>
    </li>
  <?php endforeach; ?>
</ul>
CODE,
    'notes' => [
      'Choose between Card Product, Item Product and Price on the Products page in Foundations.',
      'Show the total of the line as the price. Put the price of one in its note, such as “$18.00 each”.',
      'The component places the price and action itself, from what else is in the row.',
      'Use sm inside another group, md in a drawer or order, and lg on a cart page.',
      'For a list of stock in a dashboard, use a Table.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['item-product', 'The row. plain has no surface, outline and muted do.'],
    'parts' => [
      ['media', 'Square picture, in media-frame. An icon takes its place when there is none.'],
      ['content', 'Everything beside the picture, except an action that stands alone.'],
      ['heading', 'label, name, detail, badges, description and status.'],
      ['price', 'The Price component.'],
      ['controls', 'Your own fields, such as a quantity.'],
      ['action', 'One button, such as Add or Remove.'],
    ],
  ],
  'accessibility' => [
    'The name is a paragraph by default. Set heading_level when the row stands under a heading, as on a cart page.',
    'Only the name is a link, so a tap beside the quantity does not open another page.',
    'Name the product in the labels of the quantity and the action.',
    'A status has an icon and words, not only a color.',
  ],
  'examples'      => [
    [
      'title'       => 'Order line',
      'description' => 'Nothing to change, so there is only a price at the end.',
      'items'       => [
        ['href' => '', 'detail' => 'Quantity 2', 'price' => ['current' => '$36.00', 'note' => '$18.00 each']] + $mug + $medium,
        ['href' => '', 'detail' => 'Quantity 1'] + $vase + $medium,
      ],
      'code'        => <<<'CODE'
<?php component('item-product', [
  'name'   => 'Everyday Mug',
  'image'  => $picture,
  'detail' => 'Quantity 2',
  'price'  => ['current' => '$36.00', 'note' => '$18.00 each'],
]); ?>
CODE,
    ],
    [
      'title'       => 'Cart line',
      'description' => 'In a drawer. The quantity and the remove button share the second line.',
      'items'       => [
        $mug + $medium + [
          'variant'  => 'outline',
          'controls' => $quantity('Everyday Mug', 'item_product_cart_1', 2),
          'action'   => $remove('Everyday Mug'),
        ],
        $vase + $medium + [
          'variant'  => 'outline',
          'controls' => $quantity('Rounded Vase', 'item_product_cart_2', 1),
          'action'   => $remove('Rounded Vase'),
        ],
      ],
      'code'        => <<<'CODE'
<?php component('item-product', [
  'name'     => 'Everyday Mug',
  'href'     => $url,
  'image'    => $picture,
  'price'    => ['current' => '$36.00'],
  'controls' => component_html('input-number', $quantity),
  'action'   => ['label' => 'Remove Everyday Mug', 'icon' => 'x', 'icon_only' => true, 'variant' => 'ghost'],
  'form'     => ['action' => url('cart'), 'fields' => ['action' => 'remove', 'id' => 'everyday-mug']],
  'variant'  => 'outline',
]); ?>
CODE,
    ],
    [
      'title'       => 'Cart page line',
      'description' => 'Size lg has a larger picture, and the price beside the quantity.',
      'items'       => [
        [
          'size'          => 'lg',
          'variant'       => 'muted',
          'heading_level' => 4,
          'badges'        => [['label' => 'White'], ['label' => '350 ml'], ['label' => 'Only 3 left', 'variant' => 'warning']],
          'price'         => ['current' => '$36.00', 'note' => '$18.00 each'],
          'controls'      => $quantity('Everyday Mug', 'item_product_page', 2),
          'action'        => $remove('Everyday Mug'),
        ] + $mug,
      ],
      'code'        => <<<'CODE'
<?php component('item-product', [
  'name'          => 'Everyday Mug',
  'href'          => $url,
  'image'         => $picture,
  'badges'        => [['label' => 'White'], ['label' => '350 ml']],
  'price'         => ['current' => '$36.00', 'note' => '$18.00 each'],
  'controls'      => component_html('input-number', $quantity),
  'action'        => ['label' => 'Remove Everyday Mug', 'icon' => 'x', 'icon_only' => true, 'variant' => 'ghost'],
  'size'          => 'lg',
  'variant'       => 'muted',
  'heading_level' => 3,
]); ?>
CODE,
    ],
    [
      'title'       => 'Suggestion',
      'description' => 'An action without controls stands at the end, and the price moves under the name.',
      'items'       => [
        $bowl + $medium + [
          'action' => [
            'label'      => 'Add',
            'class'      => 'js-toast-open',
            'attributes' => ['aria-label' => 'Add Deep Bowl to cart'] + $toast('Deep Bowl added to cart'),
          ],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('item-product', [
  'name'   => 'Deep Bowl',
  'href'   => $url,
  'image'  => $picture,
  'price'  => ['current' => '$28.00'],
  'action' => ['label' => 'Add', 'attributes' => ['aria-label' => 'Add Deep Bowl to cart']],
]); ?>
CODE,
    ],
    [
      'title'       => 'States and small size',
      'description' => 'A status, sold out, and no picture. sm is for products listed inside another group.',
      'items'       => [
        ['size' => 'sm', 'price' => [], 'status' => ['label' => 'In your cart']] + $mug + $medium,
        ['size' => 'sm', 'sold_out' => true, 'detail' => 'Back in February'] + $stool + $medium,
        ['size' => 'sm', 'image' => '', 'name' => 'Linen Table Runner in Natural'] + $bowl + $medium,
      ],
      'code'        => <<<'CODE'
<?php component('item-product', [
  'name'   => 'Everyday Mug',
  'image'  => $picture,
  'status' => ['label' => 'In your cart'],
  'size'   => 'sm',
]); ?>
CODE,
    ],
  ],
  'related'       => ['card-product', 'price', 'input-number'],
  'props'         => [
    ['name', 'string', "''", 'Name of the product. Required.'],
    ['href', 'string', "''", 'Page of the product. Without it, the name is plain text.'],
    ['image', 'string', "''", 'URL of the picture.'],
    ['alt', 'string', "''", 'Alt text, when the picture shows more than the name says.'],
    ['fit', 'string', "'cover'", 'cover or contain.'],
    ['label', 'string', "''", 'Small text above the name.'],
    ['detail', 'string', "''", 'One short line under the name, such as the quantity or color.'],
    ['description', 'string', "''", 'One sentence, for a wide row.'],
    ['price', 'array', '[]', 'Price props, such as current, old and note.'],
    ['badges', 'array', '[]', 'List of badge props, for facts such as the size.'],
    ['status', 'array', '[]', 'label, icon (check by default) and variant: success, neutral, warning or danger.'],
    ['sold_out', 'bool', 'false', 'Fades the picture and adds “Sold out”.'],
    ['controls', 'HTML string', "''", 'Your own fields. Escape dynamic values with e() first.'],
    ['action', 'array', '[]', 'Button props.'],
    ['form', 'array', '[]', 'Sends the action as a form: action (URL), fields, method, class and attributes.'],
    ['size', 'string', "'md'", 'sm (48px picture), md (64px) or lg (128px, and 80px on phones).'],
    ['variant', 'string', "'plain'", 'plain, outline or muted.'],
    ['heading_level', 'int', '0', '2, 3 or 4. 0 makes the name a paragraph.'],
    ['id', 'string', "''", 'ID of the row.'],
    ['class', 'string', "''", 'Extra layout classes.'],
    ['attributes', 'array', '[]', 'Extra attributes of the row.'],
    ['link_attributes', 'array', '[]', 'Extra attributes of the link, and class for a JS hook.'],
  ],
];
