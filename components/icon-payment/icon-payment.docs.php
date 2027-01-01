<?php

return [
  'title'         => 'Icon Payment',
  'description'   => 'Logo of a card brand or payment method, in its own colors on a small card.',
  'demo'          => [
    'items' => [
      ['name' => 'visa', 'size' => 'lg', 'label' => 'Visa'],
      ['name' => 'mastercard', 'size' => 'lg', 'label' => 'Mastercard'],
      ['name' => 'american-express', 'size' => 'lg', 'label' => 'American Express'],
      ['name' => 'paypal', 'size' => 'lg', 'label' => 'PayPal'],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<p class="flex items-center gap-related">
  <?php component('icon-payment', ['name' => 'visa']); ?>
  Visa ending in 4242
</p>
CODE,
    'notes' => [
      'Show only the methods that people can pay with.',
      'Keep the brand colors. For an icon in the text color, use Icon.',
      'Use one size in a row of logos.',
      'A name that ends in -2 is another version of the same logo. Use one version on a page.',
      'The logos are from Nucleo. Read components/icon-payment/LICENSE before you share them.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['icon-payment', 'A single <svg>, cropped to the edge of the card.'],
    'parts' => [
      ['label', 'Optional name for screen readers. Not visible.'],
    ],
  ],
  'accessibility' => [
    'Without a label, screen readers skip the logo. That is right beside the name of the method.',
    'In a row of logos without text, give each one a label.',
  ],
  'examples'      => [
    [
      'title'       => 'Sizes',
      'description' => 'sm beside text, md in a row of accepted methods, lg on its own.',
      'items'       => [
        ['name' => 'visa', 'size' => 'sm', 'label' => 'Visa'],
        ['name' => 'visa', 'size' => 'md', 'label' => 'Visa'],
        ['name' => 'visa', 'size' => 'lg', 'label' => 'Visa'],
      ],
    ],
    [
      'title'       => 'Accepted methods',
      'description' => 'In a footer or under a checkout button. Each logo has a label, because there is no text.',
      'items'       => [
        ['name' => 'visa', 'size' => 'md', 'label' => 'Visa'],
        ['name' => 'mastercard', 'size' => 'md', 'label' => 'Mastercard'],
        ['name' => 'american-express', 'size' => 'md', 'label' => 'American Express'],
        ['name' => 'apple', 'size' => 'md', 'label' => 'Apple Pay'],
        ['name' => 'google-pay', 'size' => 'md', 'label' => 'Google Pay'],
      ],
    ],
    [
      'title'       => 'Form helpers',
      'description' => 'Not brands: a card, a bank account, and where to find the security code.',
      'items'       => [
        ['name' => 'credit-card-front', 'size' => 'md', 'label' => 'Card'],
        ['name' => 'bank-account', 'size' => 'md', 'label' => 'Bank account'],
        ['name' => 'cvc', 'size' => 'md', 'label' => 'Security code on the back of a card'],
      ],
    ],
  ],
  'related'       => ['icon', 'price', 'radio'],
  'props'         => [
    ['name', 'string', "''", 'File name in components/icon-payment/svg/, without .svg. Foundations shows the full set.'],
    ['size', 'string', "'sm'", 'sm (28 × 18px), md (42 × 27px) or lg (56 × 36px).'],
    ['label', 'string', "''", 'Text for screen readers. Leave empty beside the name of the method.'],
    ['class', 'string', "''", 'Extra classes.'],
  ],
];
