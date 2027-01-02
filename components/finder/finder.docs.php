<?php

$sample_href  = '#examples';
$sample_image = fn (string $name): string => asset('samples/homeware/' . $name . '.webp');

$sample_products = [
  ['label' => 'Dome Table Lamp', 'detail' => 'Lighting, 4 colors', 'meta' => '$129', 'href' => $sample_href, 'image' => $sample_image('dome-table-lamp'), 'keywords' => 'light bedside desk'],
  ['label' => 'Round Stool', 'detail' => 'Furniture, solid oak', 'meta' => '$89', 'href' => $sample_href, 'image' => $sample_image('round-stool'), 'keywords' => 'chair seat wood'],
  ['label' => 'Rounded Vase', 'detail' => 'Tableware, stoneware', 'meta' => '$48', 'href' => $sample_href, 'image' => $sample_image('rounded-vase'), 'keywords' => 'flowers ceramic'],
  ['label' => 'Straight-Sided Mug', 'detail' => 'Tableware, stoneware', 'meta' => '$22', 'href' => $sample_href, 'image' => $sample_image('straight-sided-mug'), 'keywords' => 'cup coffee tea'],
  ['label' => 'Storage Canister', 'detail' => 'Kitchen, with lid', 'meta' => '$34', 'href' => $sample_href, 'image' => $sample_image('storage-canister'), 'keywords' => 'jar box'],
];

$sample_pages = [
  ['label' => 'Delivery and returns', 'icon' => 'truck', 'href' => $sample_href, 'keywords' => 'shipping refund exchange'],
  ['label' => 'Find a showroom', 'icon' => 'map-pin', 'href' => $sample_href, 'keywords' => 'store location address'],
  ['label' => 'Book a repair', 'icon' => 'refresh-cw', 'href' => $sample_href, 'keywords' => 'broken warranty fix'],
];

$sample_groups = [
  ['title' => 'Products', 'items' => $sample_products, 'search_only' => true],
  ['title' => 'Help', 'items' => $sample_pages],
];

return [
  'title'         => 'Finder',
  'description'   => 'Search for a whole site. Results show while people type, in groups such as products and help.',
  'demo'          => [
    'items' => [
      [
        'id'          => 'demo-finder',
        'label'       => 'Search the shop',
        'placeholder' => 'Search lamps, stools, help…',
        'variant'     => 'field',
        'class'       => 'max-w-80',
        'shortcut'    => true,
        'recent'      => true,
        'popular'     => ['Lamp', 'Stoneware'],
        'groups'      => $sample_groups,
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('finder', [
  'id'       => 'site-finder',
  'label'    => 'Search the shop',
  'shortcut' => true,
  'recent'   => true,
  'popular'  => ['Lamp', 'Gift card'],
  'action'   => url('search'),
  'groups'   => [
    [
      'title'       => 'Products',
      'search_only' => true,
      'items'       => [
        ['label' => 'Table Lamp', 'detail' => 'Lighting', 'meta' => '$129', 'image' => $image, 'href' => $href],
      ],
    ],
    ['title' => 'Help', 'items' => [['label' => 'Delivery', 'icon' => 'truck', 'href' => url('delivery')]]],
  ],
]); ?>
CODE,
    'notes' => [
      'Every result is part of the page. Above about 200, list the most visited ones and set action to a results page.',
      'Put other words people use in keywords, such as “cup” for a mug.',
      'Set search_only on a long group, so the start shows only a few useful links.',
      'Use the field variant where search is the main way around, such as a large shop. Use the icon elsewhere.',
      'To choose one value in a form, use Combobox. To filter a list that is already on the page, use an input.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['finder', 'Trigger, then a native <dialog>.'],
    'parts' => [
      ['trigger', 'An icon button, or a button that looks like a field.'],
      ['input', 'Keeps focus while the arrow keys move between results.'],
      ['recent', 'The last five searches. They stay in the browser of the visitor.'],
      ['popular', 'Searches to start from.'],
      ['group', 'A title and its results.'],
      ['option', 'A link with an image or icon, a label, a detail and a short fact such as the price.'],
      ['all', 'Link to the results page. Only with action.'],
      ['footer', 'The keys. Hidden on touch screens.'],
    ],
  ],
  'accessibility' => [
    'Focus starts in the input and stays there. Escape closes the dialog and returns focus to the button.',
    'Up and Down move between results, and continue at the other end. Enter opens the active one.',
    'While people type, the first result is active, so Enter opens it.',
    'The number of results is announced after a short pause.',
    'With shortcut, ⌘K or Ctrl K opens it from anywhere on the page, except over another dialog.',
  ],
  'examples'      => [
    [
      'title'       => 'Open',
      'description' => 'What people see after they open it. Try “lamp”, “cup” or “refund”.',
      'overlay'     => true,
      'items'       => [
        [
          'id'          => 'open-finder',
          'label'       => 'Search the shop',
          'placeholder' => 'Search lamps, stools, help…',
          'preview'     => true,
          'popular'     => ['Lamp', 'Stoneware'],
          'groups'      => $sample_groups,
        ],
      ],
    ],
    [
      'title'       => 'Icon',
      'description' => 'For a navbar. The trigger takes button props, such as a variant or shape.',
      'items'       => [
        ['id' => 'icon-finder', 'label' => 'Search', 'groups' => $sample_groups],
        [
          'id'      => 'pill-finder',
          'label'   => 'Search help',
          'trigger' => ['variant' => 'secondary', 'shape' => 'pill'],
          'groups'  => [['title' => 'Help', 'items' => $sample_pages]],
        ],
      ],
    ],
    [
      'title'       => 'Results page',
      'description' => 'With action, the last result opens a page with every match. Use it when the finder lists only part of the site.',
      'items'       => [
        [
          'id'      => 'action-finder',
          'label'   => 'Search everything',
          'variant' => 'field',
          'class'   => 'max-w-80',
          'action'  => url('docs/components/finder'),
          'groups'  => $sample_groups,
        ],
      ],
    ],
  ],
  'related'       => ['nav-menu', 'combobox', 'dialog', 'input-group'],
  'props'         => [
    ['id', 'string', "''", 'Unique ID. Required. Recent searches are saved under it.'],
    ['label', 'string', "'Search'", 'Name of the button, the dialog and the input.'],
    ['placeholder', 'string', 'label', 'Text in the empty input, and in the field variant.'],
    ['groups', 'array', '[]', 'List of groups: title and items, plus search_only to hide it until people type.'],
    ['groups: items', 'array', '', 'label and href, plus optional detail, meta, image, icon and keywords (extra words to match).'],
    ['popular', 'array', '[]', 'List of searches to show at the start.'],
    ['recent', 'bool', 'false', 'Remembers the last five searches in the browser.'],
    ['limit', 'int', '5', 'Most results per group while people type.'],
    ['action', 'string', "''", 'Address of a results page. Enter opens it when nothing matches.'],
    ['name', 'string', "'q'", 'Name of the search in the address of the results page.'],
    ['empty', 'string', "'No matches. Check the…'", 'Message when nothing matches.'],
    ['variant', 'string', "'icon'", 'icon or field.'],
    ['trigger', 'array', '[]', 'Button props for the icon variant.'],
    ['shortcut', 'bool', 'false', 'Opens it with ⌘K or Ctrl K. Set it on one finder per page.'],
    ['preview', 'bool', 'false', 'Shows the panel in the page. For docs only. Everything in it works, except the close button.'],
    ['class', 'string', "''", 'Extra layout classes on the trigger.'],
  ],
];
