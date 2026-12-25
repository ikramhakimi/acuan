<?php

return [
  'title'         => 'Announcement',
  'description'   => 'One line of news for the whole site, in a strip across the top of the page.',
  'demo'          => [
    'items' => [
      [
        'message'     => 'New Year sale: 10% off everything until 31 January.',
        'link'        => ['label' => 'Shop the sale', 'href' => '#demo'],
        'dismissible' => true,
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php // In the layout, above the navbar. ?>
<?php component('announcement', [
  'message'     => 'New Year sale: 10% off everything until 31 January.',
  'link'        => ['label' => 'Shop the sale', 'href' => url('sale')],
  'dismissible' => true,
]); ?>
CODE,
    'notes' => [
      'Use it for promotions, events and changes to opening hours. Show one at a time.',
      'Keep the message short enough for one line on desktop. On phones it wraps.',
      'For the result of an action or a problem on the page, use Alert.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['announcement', '<section> that colors the full width.'],
    'parts' => [
      ['container', 'As wide as the page, so the text lines up with the content below.'],
      ['message', 'The news, in one sentence.'],
      ['link', 'Optional. Goes to the details.'],
      ['dismiss', 'Optional button that removes the strip.'],
    ],
  ],
  'accessibility' => [
    'Screen readers can jump to it as a region. Set label when “Announcement” is not specific enough.',
    'It is not read out on its own when the page loads.',
    'After Dismiss, focus moves to the next control on the page.',
  ],
  'examples'      => [
    [
      'title'       => 'Message only',
      'description' => 'Without a link or Dismiss, it stays on every page.',
      'items'       => [
        ['message' => 'We are closed on 1 January.', 'label' => 'Opening hours'],
      ],
    ],
    [
      'title'       => 'Dismissible',
      'description' => 'The announcement returns on the next page load.',
      'items'       => [
        ['message' => 'Online booking is now open for February.', 'label' => 'Booking news', 'dismissible' => true],
      ],
    ],
  ],
  'related'       => ['alert', 'link', 'nav-menu'],
  'props'         => [
    ['message', 'string', "''", 'The news. Required.'],
    ['link', 'array', '[]', 'Props of Link, such as label and href.'],
    ['label', 'string', "'Announcement'", 'Names the region for screen readers.'],
    ['dismissible', 'bool', 'false', 'Adds a Dismiss button.'],
    ['class', 'string', "''", 'Extra layout classes.'],
  ],
];
