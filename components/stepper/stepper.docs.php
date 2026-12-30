<?php

$checkout_steps = [
  ['label' => 'Contact', 'href' => '#usage'],
  ['label' => 'Delivery', 'href' => '#usage'],
  ['label' => 'Payment'],
  ['label' => 'Review'],
];

$contact_fields = component_html('input', [
  'label'      => 'Full name',
  'name'       => 'stepper_name',
  'required'   => true,
  'attributes' => ['autocomplete' => 'name', 'data-error' => 'Enter your full name.'],
]) . component_html('input', [
  'label'      => 'Email',
  'name'       => 'stepper_email',
  'type'       => 'email',
  'required'   => true,
  'attributes' => ['autocomplete' => 'email', 'data-error' => 'Enter an email address, such as mira@example.com.'],
]);

$delivery_fields = component_html('input', [
  'label'      => 'Street address',
  'name'       => 'stepper_street',
  'required'   => true,
  'attributes' => ['autocomplete' => 'street-address', 'data-error' => 'Enter a street address.'],
]) . component_html('input', [
  'label'      => 'Postcode',
  'name'       => 'stepper_postcode',
  'required'   => true,
  'attributes' => ['autocomplete' => 'postal-code', 'data-error' => 'Enter a postcode.'],
]);

$note_fields = component_html('textarea', [
  'label' => 'Note for the courier',
  'name'  => 'stepper_note',
  'hint'  => 'Optional. For example, where to leave the parcel.',
]);

return [
  'title'         => 'Stepper',
  'description'   => 'Shows where someone is in a multi-step form, and what is left.',
  'demo'          => [
    'items' => [['label' => 'Checkout', 'current' => 3, 'steps' => $checkout_steps]],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('stepper', [
  'label'   => 'Checkout',
  'current' => 2,
  'steps'   => [
    ['label' => 'Contact', 'href' => url('checkout/contact')],
    ['label' => 'Delivery'],
    ['label' => 'Payment'],
  ],
]); ?>
CODE,
    'notes' => [
      'Use it when a form has three to six steps in a fixed order. Shorter forms fit on one page.',
      'With a page per step, put it above the form and add href to finished steps. Save answers before people leave a page.',
      'With content, all steps are on one page and the form is sent once, from the last step.',
      'Name each step after what people do there, in one or two words.',
      'Set current to one more than the number of steps when everything is done.',
      'To switch between views in any order, use tabs.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['stepper', 'Wrapper that measures the space for the steps.'],
    'parts' => [
      ['item', 'One step. A link with href, or a button with content.'],
      ['marker', 'Number or icon, check when done, or exclamation mark for an error.'],
      ['text', 'Label, with an optional description or error.'],
      ['line', 'Leads to the next step. Filled once its step is done.'],
      ['summary', 'Number and text of the current step, when the row is narrow.'],
      ['panel', 'Content of one step.'],
      ['actions', 'Next, Back, and the submit button on the last step.'],
    ],
  ],
  'accessibility' => [
    'It is an ordered list with a name, so screen readers announce how many steps there are.',
    'The current step has aria-current="step". Finished steps start with “Completed”, and steps with an error with “Needs attention”.',
    'Each state has its own marker, so it does not depend on color.',
    'When labels are hidden on narrow screens, screen readers still read them.',
    'With content, focus moves to the new step after Next or Back, and to the first field with an error.',
    'Only finished steps can be opened from the row. Enter in a field works as Next.',
    'Without JavaScript every step shows, and the form is sent as one page.',
    'On touch screens each linked marker has a hit area of 44px.',
  ],
  'examples'      => [
    [
      'title'       => 'Stacked',
      'description' => 'Labels under the markers. Finished steps link back. Under 576px only the current step shows its text.',
      'items'       => [['label' => 'Checkout', 'current' => 3, 'steps' => $checkout_steps]],
    ],
    [
      'title'       => 'Inline',
      'description' => 'Labels beside the markers, in one low row. Use short labels without descriptions.',
      'items'       => [['label' => 'Checkout', 'variant' => 'inline', 'current' => 2, 'steps' => $checkout_steps]],
    ],
    [
      'title'       => 'Icons',
      'description' => 'Set icon to replace the number. Finished steps still show a check.',
      'items'       => [
        [
          'label'   => 'Order',
          'current' => 2,
          'steps'   => [
            ['label' => 'Cart', 'icon' => 'shopping-cart', 'href' => '#usage'],
            ['label' => 'Delivery', 'icon' => 'truck'],
            ['label' => 'Confirmation', 'icon' => 'mail'],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Descriptions',
      'description' => 'Say what a step needs, or repeat the answer once it is done.',
      'items'       => [
        [
          'label'   => 'Workshop booking',
          'current' => 2,
          'steps'   => [
            ['label' => 'Workshop', 'description' => 'Bookbinding for beginners', 'href' => '#usage'],
            ['label' => 'Date', 'description' => 'Choose a morning or afternoon'],
            ['label' => 'Your details', 'description' => 'Name and email'],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Vertical',
      'description' => 'For a side column, or steps with longer text. Every label stays visible at any width.',
      'items'       => [
        [
          'label'   => 'Account setup',
          'variant' => 'vertical',
          'current' => 3,
          'class'   => 'max-w-xs',
          'steps'   => [
            ['label' => 'Create an account', 'description' => 'mira@example.com', 'href' => '#usage'],
            ['label' => 'Name your workspace', 'description' => 'Northlight Studio', 'href' => '#usage'],
            ['label' => 'Invite your team', 'description' => 'Up to five people on this plan'],
            ['label' => 'Choose a start page', 'description' => 'You can change it later'],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Error',
      'description' => 'Set error to a message that says how to fix the step. It replaces the description.',
      'items'       => [
        [
          'label'   => 'Checkout',
          'current' => 4,
          'steps'   => [
            ['label' => 'Contact', 'href' => '#usage'],
            ['label' => 'Delivery', 'href' => '#usage', 'error' => 'Add a postcode'],
            ['label' => 'Payment', 'href' => '#usage'],
            ['label' => 'Review'],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Completed',
      'description' => 'With current past the last step, every step is done.',
      'items'       => [
        [
          'label'   => 'Checkout',
          'current' => 4,
          'steps'   => [['label' => 'Contact'], ['label' => 'Delivery'], ['label' => 'Payment']],
        ],
      ],
    ],
    [
      'title'       => 'Form in steps',
      'description' => 'Give each step content, inside a form. Next checks the fields of one step before it opens the following one.',
      'component'   => 'card',
      'items'       => [
        [
          'class'   => 'w-full max-w-reading',
          'padding' => 'lg',
          'content' => component_html('form', [
            'method'  => 'get',
            'content' => component_html('stepper', [
              'label'        => 'Delivery request',
              'submit_label' => 'Send Request',
              'steps'        => [
                ['label' => 'Contact', 'content' => $contact_fields],
                ['label' => 'Delivery', 'content' => $delivery_fields],
                ['label' => 'Note', 'content' => $note_fields],
              ],
            ]),
          ]),
        ],
      ],
      'code'        => <<<'CODE'
<?php component('form', [
  'action'  => url('delivery'),
  'content' => component_html('stepper', [
    'label'        => 'Delivery request',
    'submit_label' => 'Send Request',
    'steps'        => [
      ['label' => 'Contact', 'content' => $contact_fields],
      ['label' => 'Delivery', 'content' => $delivery_fields],
      ['label' => 'Note', 'content' => $note_fields],
    ],
  ]),
]); ?>
CODE,
    ],
  ],
  'related'       => ['form', 'quiz', 'tabs'],
  'props'         => [
    ['steps', 'array', '[]', 'Steps in order: label, description, icon, href, error and content. Only label is required. Content is raw HTML, so escape dynamic values with e() first.'],
    ['current', 'int', '1', 'Number of the current step, from 1. Steps before it are done. Without content, one past the last means all are done.'],
    ['label', 'string', "'Progress'", 'Name of the list for screen readers. Name the task, such as Checkout.'],
    ['variant', 'string', "'stacked'", 'stacked, inline or vertical.'],
    ['submit_label', 'string', "'Submit'", 'Label of the last button. Only with content.'],
    ['class', 'string', "''", 'Extra layout classes, such as margin or width.'],
  ],
];
