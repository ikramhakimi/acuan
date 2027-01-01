<?php

return [
  'title'         => 'Price',
  'description'   => 'What something costs, with the old price, the saving and a note when there are any.',
  'demo'          => [
    'items' => [
      ['current' => '$165.00', 'old' => '$198.00', 'saving' => 'Save $33', 'note' => '$41.25 per product', 'size' => 'xl'],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('price', [
  'current' => '$30.00',
  'old'     => '$38.00',
]); ?>
CODE,
    'notes' => [
      'Pass finished text with the currency. Work out savings before you call the component.',
      'Write prices the same way in one list: all with cents, or all without.',
      'Card Product and Item Product have a price prop that takes these props, so you rarely need this component beside them.',
      'Do not add tabular-nums to a price on its own. Add it to a list of amounts above each other, such as an order summary.',
      'The name leads in a card, so the price there uses tone body. Card Product sets it for you.',
      'The old price is always muted and normal weight. At md it is one size down: 12px beside 14px.',
      'In a table or a total, plain text is enough.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['price', 'Wrapper.'],
    'parts' => [
      ['line', 'Holds the prices and the saving.'],
      ['current', 'What people pay now.'],
      ['old', 'Price before the sale: crossed out, muted and smaller.'],
      ['saving', 'What people save, in the success color.'],
      ['note', 'One short line below.'],
    ],
  ],
  'accessibility' => [
    'A crossed out price is not announced, so screen readers hear old_label before it.',
    'The saving is words, not only a color.',
  ],
  'examples'      => [
    [
      'title'       => 'Sizes',
      'description' => 'md in cards and lists, lg for a main product or a cart line, xl for a product page or an offer.',
      'items'       => [
        ['current' => '$84.00'],
        ['current' => '$84.00', 'size' => 'lg'],
        ['current' => '$84.00', 'size' => 'xl'],
      ],
    ],
    [
      'title'       => 'Old price and saving',
      'description' => 'Use old on its own in a tight card. Add saving where people compare offers.',
      'items'       => [
        ['current' => '$30.00', 'old' => '$38.00'],
        ['current' => '$165.00', 'old' => '$198.00', 'old_label' => 'Bought separately', 'saving' => 'Save $33', 'size' => 'lg'],
      ],
    ],
    [
      'title'       => 'Tone',
      'description' => 'strong where the amount leads, body in a card where the name leads, muted when sold out.',
      'items'       => [
        ['current' => '$84.00'],
        ['current' => '$84.00', 'tone' => 'body'],
        ['current' => '$84.00', 'tone' => 'muted'],
      ],
    ],
    [
      'title'       => 'Note',
      'description' => 'For a price per item, or how it compares.',
      'items'       => [
        ['current' => '$36.00', 'note' => '$18.00 each'],
        ['current' => '$32.00', 'note' => 'On its own'],
      ],
    ],
    [
      'title'       => 'Aligned to the end',
      'description' => 'For the right side of a row. The old price goes below, so the row stays narrow.',
      'items'       => [
        ['current' => '$30.00', 'old' => '$38.00', 'align' => 'end'],
      ],
    ],
  ],
  'related'       => ['card-product', 'item-product', 'stat'],
  'props'         => [
    ['current', 'string', "''", 'Price now, such as $30.00. Required.'],
    ['old', 'string', "''", 'Price before the sale.'],
    ['old_label', 'string', "'Original price'", 'What screen readers hear before the old price.'],
    ['saving', 'string', "''", 'Such as “Save $8”.'],
    ['note', 'string', "''", 'One short line, such as “$18.00 each”.'],
    ['size', 'string', "'md'", 'md (14px), lg (18px) or xl (24px).'],
    ['align', 'string', "'start'", 'start, or end for the right side of a row.'],
    ['tone', 'string', "'strong'", 'strong, body for a price below a product name in a card, or muted for something that is sold out.'],
    ['class', 'string', "''", 'Extra layout classes.'],
  ],
];
