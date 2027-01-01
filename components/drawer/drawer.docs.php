<?php

$close_actions = [
  ['label' => 'Done', 'class' => 'js-dialog-close'],
  ['label' => 'Cancel', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
];

$side_texts = [
  'right'  => ['Right', 'The default, for details and forms.'],
  'left'   => ['Left', 'For navigation, on the side where menus sit.'],
  'top'    => ['Top', 'As tall as its content. For search or a short notice.'],
  'bottom' => ['Bottom', 'As tall as its content. Easy to reach with a thumb on a phone.'],
];

$side_items = [];
foreach ($side_texts as $side => [$side_title, $side_description]) {
  $side_items[] = [
    'id'          => 'side-' . $side . '-drawer',
    'title'       => $side_title,
    'description' => $side_description,
    'side'        => $side,
    'trigger'     => ['label' => $side_title, 'variant' => 'secondary'],
    'content'     => '<p>Sample content.</p>',
    'actions'     => $close_actions,
  ];
}

$size_texts = [
  'sm' => ['Small', '448px wide. The default, for details and short forms.'],
  'md' => ['Medium', '512px wide. For a form with fields side by side.'],
  'lg' => ['Large', '672px wide. For a table or longer reading.'],
];

$size_items = [];
foreach ($size_texts as $size => [$size_title, $size_description]) {
  $size_items[] = [
    'id'          => 'size-' . $size . '-drawer',
    'title'       => $size_title,
    'description' => $size_description,
    'size'        => $size,
    'trigger'     => ['label' => $size_title, 'variant' => 'secondary'],
    'content'     => '<p>Sample content.</p>',
    'actions'     => $close_actions,
  ];
}

$inset_items = [];
foreach ($side_texts as $side => [$side_title]) {
  $inset_items[] = [
    'id'          => 'inset-' . $side . '-drawer',
    'title'       => $side_title,
    'description' => 'Floats with a gap on every side.',
    'side'        => $side,
    'inset'       => true,
    'trigger'     => ['label' => $side_title, 'variant' => 'secondary'],
    'content'     => '<p>Sample content.</p>',
    'actions'     => $close_actions,
  ];
}

$profile_form = component_html('form', [
  'method'     => 'dialog',
  'attributes' => ['id' => 'drawer-profile-form'],
  'content'    => component_html('input', [
    'label'      => 'Full name',
    'name'       => 'drawer_name',
    'required'   => true,
    'attributes' => ['autofocus' => true, 'autocomplete' => 'off', 'data-error' => 'Enter your full name.'],
  ]) . component_html('input', [
    'label'      => 'Email',
    'name'       => 'drawer_email',
    'type'       => 'email',
    'required'   => true,
    'attributes' => ['autocomplete' => 'off', 'data-error' => 'Enter an email address, such as name@example.com.'],
  ]),
]);

$long_content = '';
for ($number = 1; $number <= 12; $number++) {
  $long_content .= '<div class="grid gap-tight"><h3 class="text-group-title text-strong">Section ' . $number . '</h3>'
    . '<p>Sample text. It is here to make the content taller than the screen, so you can see what scrolls.</p></div>';
}
$long_content = '<div class="grid gap-item">' . $long_content . '</div>';

$footer_total = '<p class="flex justify-between gap-item pb-related font-medium text-strong">'
  . '<span>Subtotal</span><span>$102.00</span></p>';

return [
  'title'         => 'Drawer',
  'description'   => 'Panel that slides in from an edge of the screen, for details or a task that belongs to the page behind it.',
  'demo'          => [
    'items' => [
      [
        'id'          => 'demo-drawer',
        'title'       => 'Edit profile',
        'description' => 'Fill in your details, then save them.',
        'trigger'     => ['label' => 'Edit Profile', 'variant' => 'secondary'],
        'content'     => $profile_form,
        'actions'     => [
          ['label' => 'Save Profile', 'type' => 'submit', 'attributes' => ['form' => 'drawer-profile-form']],
          ['label' => 'Cancel', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
        ],
      ],
    ],
    'code'  => <<<'CODE'
<?php // The dialog method only closes the drawer. To save, use post and set an action. ?>
<?php component('drawer', [
  'id'          => 'demo-drawer',
  'title'       => 'Edit profile',
  'description' => 'Fill in your details, then save them.',
  'trigger'     => ['label' => 'Edit Profile', 'variant' => 'secondary'],
  'content'     => component_html('form', [
    'method'     => 'dialog',
    'attributes' => ['id' => 'profile-form'],
    'content'    => component_html('input', [
      'label'      => 'Full name',
      'name'       => 'name',
      'required'   => true,
      'attributes' => ['autofocus' => true, 'data-error' => 'Enter your full name.'],
    ]),
  ]),
  'actions'     => [
    ['label' => 'Save Profile', 'type' => 'submit', 'attributes' => ['form' => 'profile-form']],
    ['label' => 'Cancel', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
  ],
]); ?>
CODE,
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php // Opens from a button elsewhere on the page. ?>
<?php component('button', [
  'label'      => 'View details',
  'variant'    => 'secondary',
  'class'      => 'js-dialog-open',
  'attributes' => ['aria-haspopup' => 'dialog', 'data-dialog' => 'details-drawer'],
]); ?>

<?php component('drawer', [
  'id'      => 'details-drawer',
  'title'   => 'Request details',
  'content' => '<p>Sample details.</p>',
]); ?>
CODE,
    'notes' => [
      'Use it for details, filters or a form that belongs to the page behind it.',
      'For a question that needs an answer first, use dialog.',
      'Use the same side for the same kind of content across the site.',
      'Put the main action first, as in a form.',
      'Do not open one when the page loads, or from inside another drawer.',
      'If people need to use the page at the same time, put the content on the page instead.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['drawer', 'Native <dialog>, with an optional trigger button before it.'],
    'parts' => [
      ['header', 'Title, description and close button. Always in view.'],
      ['content', 'Optional raw HTML. The only part that scrolls.'],
      ['footer', 'Optional raw HTML above the buttons, such as a total. Always in view.'],
      ['actions', 'Row of buttons at the bottom. Always in view.'],
    ],
  ],
  'accessibility' => [
    'Focus stays inside while it is open, and returns to the opener when it closes.',
    'Focus starts on the first control. Add autofocus to a field or button to start there instead.',
    'Escape closes it. A click outside does not, unless you set close_on_backdrop.',
    'The title names the drawer, and the description is read with it.',
    'Content that scrolls can be focused, so the arrow keys scroll it.',
    'Movement is off when the device asks for reduced motion.',
  ],
  'examples'      => [
    [
      'title'       => 'Sides',
      'description' => 'Left and right are as tall as the screen. Top and bottom are as wide as the screen.',
      'items'       => $side_items,
      'code'        => <<<'CODE'
<?php // side is right, left, top or bottom. ?>
<?php component('drawer', [
  'id'      => 'left-drawer',
  'title'   => 'Left',
  'side'    => 'left',
  'trigger' => ['label' => 'Left', 'variant' => 'secondary'],
  'content' => '<p>Sample content.</p>',
  'actions' => [
    ['label' => 'Done', 'class' => 'js-dialog-close'],
    ['label' => 'Cancel', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
  ],
]); ?>
CODE,
    ],
    [
      'title'       => 'Sizes',
      'description' => 'Each size is a maximum width, for left and right only. On a phone they all look the same.',
      'items'       => $size_items,
      'code'        => <<<'CODE'
<?php // size is sm, md or lg. ?>
<?php component('drawer', [
  'id'      => 'large-drawer',
  'title'   => 'Large',
  'size'    => 'lg',
  'trigger' => ['label' => 'Large', 'variant' => 'secondary'],
  'content' => '<p>Sample content.</p>',
]); ?>
CODE,
    ],
    [
      'title'       => 'Inset',
      'description' => 'Rounded corners, with a gap on every side: 8px on a phone, 16px on wider screens.',
      'items'       => $inset_items,
      'code'        => <<<'CODE'
<?php component('drawer', [
  'id'      => 'inset-drawer',
  'title'   => 'Right',
  'inset'   => true,
  'trigger' => ['label' => 'Right', 'variant' => 'secondary'],
  'content' => '<p>Sample content.</p>',
]); ?>
CODE,
    ],
    [
      'title'       => 'Long content',
      'description' => 'The content scrolls between the title and the buttons. Lines appear when there is more to see.',
      'items'       => [
        [
          'id'      => 'long-drawer',
          'title'   => 'Request history',
          'trigger' => ['label' => 'Open Long Content', 'variant' => 'secondary'],
          'content' => $long_content,
          'actions' => $close_actions,
        ],
      ],
      'code'        => <<<'CODE'
<?php component('drawer', [
  'id'      => 'long-drawer',
  'title'   => 'Request history',
  'trigger' => ['label' => 'Open Long Content', 'variant' => 'secondary'],
  'content' => $long_content,
  'actions' => [
    ['label' => 'Done', 'class' => 'js-dialog-close'],
    ['label' => 'Cancel', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
  ],
]); ?>
CODE,
    ],
    [
      'title'       => 'Footer',
      'description' => 'For what people need to see before they press the button, such as a total. Keep it to a few lines.',
      'items'       => [
        [
          'id'      => 'footer-drawer',
          'title'   => 'Your order',
          'trigger' => ['label' => 'Open With Footer', 'variant' => 'secondary'],
          'content' => $long_content,
          'footer'  => $footer_total,
          'actions' => $close_actions,
        ],
      ],
      'code'        => <<<'CODE'
<?php component('drawer', [
  'id'      => 'footer-drawer',
  'title'   => 'Your order',
  'trigger' => ['label' => 'Open With Footer', 'variant' => 'secondary'],
  'content' => $long_content,
  'footer'  => '<p class="flex justify-between gap-item pb-related font-medium text-strong">'
    . '<span>Subtotal</span><span>$102.00</span></p>',
  'actions' => [
    ['label' => 'Done', 'class' => 'js-dialog-close'],
    ['label' => 'Cancel', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
  ],
]); ?>
CODE,
    ],
    [
      'title'       => 'No close button',
      'description' => 'Always add an action that closes it. People on a phone have no Escape key.',
      'items'       => [
        [
          'id'           => 'no-close-drawer',
          'title'        => 'Request received',
          'close_button' => false,
          'trigger'      => ['label' => 'Open Without Close Button', 'variant' => 'secondary'],
          'content'      => '<p>Sample content.</p>',
          'actions'      => [
            ['label' => 'Done', 'class' => 'js-dialog-close'],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Close on an outside click',
      'description' => 'Only when there is nothing to lose. Leave it off for forms.',
      'items'       => [
        [
          'id'                => 'outside-drawer',
          'title'             => 'About this request',
          'close_on_backdrop' => true,
          'trigger'           => ['label' => 'About This Request', 'variant' => 'secondary'],
          'content'           => '<p>Sample information. Click outside to close it.</p>',
        ],
      ],
    ],
  ],
  'related'       => ['dialog', 'form', 'menu', 'button'],
  'props'         => [
    ['id', 'string', "''", 'Unique ID. Required.'],
    ['title', 'string', "''", 'Heading. Also names the drawer for screen readers.'],
    ['description', 'string', "''", 'Short text under the title.'],
    ['content', 'HTML string', "''", 'Raw HTML body. Escape dynamic values with e() first.'],
    ['footer', 'HTML string', "''", 'Raw HTML above the buttons. Escape dynamic values with e() first.'],
    ['actions', 'array', '[]', 'List of button props. Add the class js-dialog-close to close the drawer.'],
    ['trigger', 'array', '[]', 'Button props. To open it from elsewhere, use js-dialog-open and data-dialog.'],
    ['side', 'string', "'right'", 'right, left, top or bottom.'],
    ['size', 'string', "'sm'", 'sm (448px), md (512px) or lg (672px). For left and right only.'],
    ['padding', 'string', "'md'", 'sm (16px), md (20px) or lg (24px). The same steps as card. Also sets the gaps between the parts.'],
    ['inset', 'bool', 'false', 'Rounded corners and a gap on every side.'],
    ['close_button', 'bool', 'true', 'Shows the close button. Without it, add an action that closes the drawer.'],
    ['close_on_backdrop', 'bool', 'false', 'Closes the drawer on a click outside it.'],
    ['preview', 'bool', 'false', 'Shows the panel in the page, on its side of a flex row. For docs only. Everything in it works, except the close button.'],
    ['class', 'string', "''", 'Extra classes on the drawer.'],
  ],
];
