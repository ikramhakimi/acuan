<?php

return [
  'title'         => 'Button',
  'description'   => 'Triggers an action, or links to a page when href is set.',
  'demo'          => [
    'items' => [
      ['label' => 'Save Changes'],
      ['label' => 'Cancel', 'variant' => 'secondary'],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('button', [
  'label' => 'Save Changes',
  'type'  => 'submit',
]); ?>

<?php // Inside another component, component_html() returns the button as HTML. ?>
<?php component('card', [
  'title'         => 'Visit details',
  'header_action' => component_html('button', ['label' => 'Edit', 'variant' => 'secondary', 'size' => 'sm']),
]); ?>
CODE,
    'notes' => [
      'Name the action, such as “Save Changes”, not “OK”.',
      'Write the label in Title Case: “Save Changes”, not “Save changes”. Keep short words such as a, the and to in lowercase, unless they come first or last.',
      'Set type to submit inside a form. The default does not send it.',
      'For a link inside a sentence, use the link component.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['button', 'Renders as <button>, or as <a> when href is set.'],
    'parts' => [
      ['spinner', 'Shown while loading. It replaces the icon.'],
      ['icon', 'Optional. Before the label, or after it with icon_position.'],
      ['label', 'Always required. With icon_only, only screen readers get it.'],
      ['count', 'Optional. A quieter number after the label, or a badge on the corner with icon_only.'],
    ],
  ],
  'accessibility' => [
    'Enter and Space press a button. When href is set it is a link, so only Enter works.',
    'With icon_only, the label becomes the aria-label.',
    'The label replaces the count on an icon, so put the number in the label too: “Cart, 3 items”.',
    'While loading, the button keeps focus and is marked aria-busy and aria-disabled. Clicks do nothing.',
    'Links cannot be disabled, so a disabled button with href renders as a disabled <button>.',
    'On touch screens every size has a touch area at least 44px high.',
  ],
  'examples'      => [
    [
      'title'       => 'Variants',
      'description' => 'Use one primary button per section. Keep danger for destructive actions. Use dark for a strong action that should not compete with primary, such as Log In in a navbar. Secondary also works on colors and pictures.',
      'items'       => [
        ['label' => 'Save Changes', 'variant' => 'primary'],
        ['label' => 'Cancel', 'variant' => 'secondary'],
        ['label' => 'Log In', 'variant' => 'dark'],
        ['label' => 'Skip', 'variant' => 'ghost'],
        ['label' => 'Delete', 'variant' => 'danger'],
      ],
    ],
    [
      'title'       => 'Sizes',
      'description' => '28, 32, 36 and 44px high. Compact, medium and large share the same text size.',
      'items'       => [
        ['label' => 'Small', 'size' => 'sm'],
        ['label' => 'Compact', 'size' => 'compact'],
        ['label' => 'Medium', 'size' => 'md'],
        ['label' => 'Large', 'size' => 'lg'],
      ],
    ],
    [
      'title'       => 'Shape',
      'description' => 'Pill rounds the ends fully, and turns an icon_only button into a circle. Use it for calls to action on public pages. Keep one shape for buttons that sit side by side.',
      'items'       => [
        ['label' => 'Default'],
        ['label' => 'Get Started', 'shape' => 'pill'],
        ['label' => 'Learn More', 'shape' => 'pill', 'variant' => 'secondary'],
        ['label' => 'Next', 'shape' => 'pill', 'variant' => 'secondary', 'icon' => 'arrow-right', 'icon_only' => true],
      ],
    ],
    [
      'title'       => 'Link',
      'description' => 'Set href to render an anchor with the same styling.',
      'items'       => [
        ['label' => 'View Details', 'href' => '#details', 'variant' => 'secondary'],
      ],
    ],
    [
      'title'       => 'Icon',
      'description' => 'Beside a label, the icon is 16px. With icon_only it is larger, except in a small button, and the label is read by screen readers but not shown.',
      'items'       => [
        ['label' => 'Add', 'icon' => 'plus'],
        ['label' => 'Next', 'icon' => 'arrow-right', 'icon_position' => 'end', 'variant' => 'secondary'],
        ['label' => 'Edit', 'icon' => 'pencil', 'icon_only' => true, 'variant' => 'secondary'],
      ],
    ],
    [
      'title'       => 'Count',
      'description' => 'Shows how many items a filter or view holds. Zero is shown too. The color follows the variant.',
      'items'       => [
        ['label' => 'All', 'count' => 7, 'variant' => 'dark', 'size' => 'sm'],
        ['label' => 'Planned', 'count' => 5, 'variant' => 'secondary', 'size' => 'sm'],
        ['label' => 'Blocked', 'count' => 0, 'variant' => 'secondary', 'size' => 'sm'],
      ],
    ],
    [
      'title'       => 'Count on an icon',
      'description' => 'A badge on the corner, such as for a cart or a wishlist. It hides at 0 and stops at 99+. Say the number in the label too.',
      'items'       => [
        ['label' => 'Cart, 3 items', 'count' => 3, 'icon' => 'shopping-bag', 'icon_only' => true, 'variant' => 'ghost'],
        ['label' => 'Wishlist, 12 items', 'count' => 12, 'icon' => 'heart', 'icon_only' => true, 'variant' => 'secondary'],
        ['label' => 'Notifications, 128 new', 'count' => 128, 'icon' => 'bell', 'icon_only' => true, 'variant' => 'secondary', 'shape' => 'pill'],
        ['label' => 'Cart, empty', 'count' => 0, 'icon' => 'shopping-bag', 'icon_only' => true, 'variant' => 'ghost'],
      ],
    ],
    [
      'title'       => 'Loading',
      'description' => 'Keeps focus and ignores clicks. A submit button starts loading by itself when its form is sent.',
      'items'       => [
        ['label' => 'Save Changes', 'loading' => true],
        ['label' => 'Export', 'loading' => true, 'icon' => 'download', 'variant' => 'secondary'],
      ],
    ],
    [
      'title'       => 'Disabled',
      'description' => 'Explain nearby why the action is unavailable.',
      'items'       => [
        ['label' => 'Save Changes', 'disabled' => true],
        ['label' => 'Cancel', 'disabled' => true, 'variant' => 'secondary'],
      ],
    ],
  ],
  'related'       => ['button-group', 'link', 'menu', 'form'],
  'props'         => [
    ['label', 'string', "''", 'Button text. Required, also with icon_only.'],
    ['count', 'int|string', "''", 'Number after the label. 0 is shown, an empty string is not. With icon_only it is a badge, which hides at 0 and stops at 99+.'],
    ['variant', 'string', "'primary'", 'primary, secondary, dark, ghost or danger.'],
    ['size', 'string', "'md'", 'sm, compact, md or lg.'],
    ['shape', 'string', "'default'", 'default or pill.'],
    ['type', 'string', "'button'", 'button, submit or reset.'],
    ['href', 'string', "''", 'Renders a link to this URL.'],
    ['icon', 'string', "''", 'Icon name.'],
    ['icon_type', 'string', "'icon'", 'Use icon-brand for a provider logo. See Button Social for sign-in actions.'],
    ['icon_position', 'string', "'start'", 'start or end.'],
    ['icon_only', 'bool', 'false', 'Hides the label visually. Always set a label too.'],
    ['loading', 'bool', 'false', 'Shows a spinner and blocks clicks.'],
    ['disabled', 'bool', 'false', 'Disables the button.'],
    ['class', 'string', "''", 'Extra layout classes, such as margin or width.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes.'],
  ],
];
