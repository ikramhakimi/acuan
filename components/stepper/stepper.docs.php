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

$workspace_field = component_html('input', [
  'label'      => 'Workspace name',
  'name'       => 'stepper_workspace',
  'hint'       => 'Your team sees this name.',
  'required'   => true,
  'attributes' => ['data-error' => 'Enter a workspace name.'],
]);

$invite_field = component_html('input', [
  'label'      => 'Email of a teammate',
  'name'       => 'stepper_invite',
  'type'       => 'email',
  'attributes' => ['data-error' => 'Enter an email address, or skip this step.'],
]);

$page_field = component_html('select', [
  'label'   => 'Start page',
  'name'    => 'stepper_start_page',
  'options' => ['projects' => 'Projects', 'calendar' => 'Calendar', 'inbox' => 'Inbox'],
]);

$setup_content = fn (string $text, string $command) => '<p class="leading-content">' . e($text) . '</p>'
  . component_html('code-block', ['code' => $command, 'label' => 'Command: ' . $command, 'language' => 'text']);

$goal_field = component_html('radio', [
  'legend'     => 'Choose the closest answer',
  'name'       => 'stepper_goal',
  'variant'    => 'card',
  'required'   => true,
  'options'    => ['client' => 'Client work', 'product' => 'Building a product', 'learning' => 'Learning', 'browsing' => 'Just looking'],
  'attributes' => ['data-error' => 'Choose an answer to continue.'],
]);

$team_field = component_html('radio', [
  'legend'  => 'You can invite people later',
  'name'    => 'stepper_team',
  'variant' => 'card',
  'options' => ['solo' => 'Only me', 'small' => '2 to 10 people', 'large' => 'More than 10 people'],
]);

$name_field = component_html('input', [
  'label'      => 'First name',
  'name'       => 'stepper_first_name',
  'required'   => true,
  'attributes' => ['autocomplete' => 'given-name', 'data-error' => 'Enter your first name.'],
]);

ob_start();
include __DIR__ . '/pipeline.php';
$pipeline_html = ob_get_clean();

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
      'Use segmented for a low bar, guide for setup instructions, and compact for one question per screen on a phone.',
      'Make a step optional only when people can finish without it. Fields of a skipped step are not checked or sent.',
      'Leave required off the fields of an optional step, so the form can be sent without JavaScript too.',
      'To switch between views in any order, use tabs.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['stepper', 'Wrapper that measures the space for the steps.'],
    'parts' => [
      ['item', 'One step. A link with href, or a button with content.'],
      ['marker', 'Number or icon. Check when done, dash when skipped, spinner while loading, or exclamation mark for an error.'],
      ['segment', 'Part of the bar for one step. Only with segmented.'],
      ['text', 'Label, with an optional description or error.'],
      ['line', 'Leads to the next step. Filled once its step is done.'],
      ['summary', 'Number and text of the current step, when the row is narrow.'],
      ['panel', 'Content of one step.'],
      ['error-action', 'Button under an error, such as Retry. Only with vertical and guide.'],
      ['actions', 'Next, Skip, Back, and the submit button on the last step.'],
    ],
  ],
  'accessibility' => [
    'It is an ordered list with a name, so screen readers announce how many steps there are.',
    'The current step has aria-current="step". Finished steps start with “Completed”, steps with an error with “Needs attention”, and a loading step with “In progress”. A skipped step ends with “(skipped)”.',
    'Each state has its own marker, so it does not depend on color.',
    'When labels are hidden on narrow screens, screen readers still read them.',
    'With content, focus moves to the new step after Next or Back, and to the first field with an error.',
    'Only finished steps can be opened from the row. Enter in a field works as Next.',
    'A stepper-set event is announced without moving focus. If Retry had focus, focus moves to its step.',
    'With reduced motion, lines and panels change at once and the spinner stands still.',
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
      'title'       => 'Square markers',
      'description' => 'Set marker to square to match controls and cards with small corners. Works with stacked, inline, vertical and guide.',
      'items'       => [['label' => 'Checkout', 'marker' => 'square', 'current' => 2, 'steps' => $checkout_steps]],
    ],
    [
      'title'       => 'Segmented',
      'description' => 'One low bar with the current step and total. Under 576px the labels leave the bar, and the current one shows above it. '
        . 'Keep labels to one or two words.',
      'items'       => [['label' => 'Checkout', 'variant' => 'segmented', 'current' => 3, 'steps' => $checkout_steps]],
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
    [
      'title'       => 'Optional steps',
      'description' => 'Set optional to add a Skip button. A skipped step can still be opened from the row.',
      'component'   => 'card',
      'items'       => [
        [
          'class'   => 'w-full max-w-reading',
          'padding' => 'lg',
          'content' => component_html('form', [
            'method'  => 'get',
            'content' => component_html('stepper', [
              'label'        => 'New workspace',
              'submit_label' => 'Create Workspace',
              'steps'        => [
                ['label' => 'Workspace', 'content' => $workspace_field],
                ['label' => 'Invite', 'optional' => true, 'content' => $invite_field],
                ['label' => 'Start page', 'content' => $page_field],
              ],
            ]),
          ]),
        ],
      ],
      'code'        => <<<'CODE'
<?php component('form', [
  'action'  => url('workspaces'),
  'content' => component_html('stepper', [
    'label'        => 'New workspace',
    'submit_label' => 'Create Workspace',
    'steps'        => [
      ['label' => 'Workspace', 'content' => $workspace_field],
      ['label' => 'Invite', 'optional' => true, 'content' => $invite_field],
      ['label' => 'Start page', 'content' => $page_field],
    ],
  ]),
]); ?>
CODE,
    ],
    [
      'title'       => 'Setup guide',
      'description' => 'With guide, the open step shows its content inside the list. Without a form, the last button marks every step as done.',
      'component'   => 'card',
      'items'       => [
        [
          'title'   => 'Get started',
          'class'   => 'w-full max-w-reading',
          'padding' => 'lg',
          'content' => component_html('stepper', [
            'label'        => 'Get started',
            'variant'      => 'guide',
            'current'      => 2,
            'submit_label' => 'Finish',
            'steps'        => [
              ['label' => 'Install the tool', 'content' => $setup_content('Add it to your computer once. It works in every project.', 'npm install --global northlight')],
              ['label' => 'Sign in', 'content' => $setup_content('A browser window opens to link this computer to your account.', 'northlight login')],
              ['label' => 'Connect a project', 'content' => $setup_content('Run this in the folder of your project.', 'northlight link')],
              ['label' => 'Publish', 'content' => $setup_content('Your site is online after about a minute.', 'northlight publish')],
            ],
          ]),
        ],
      ],
      'code'        => <<<'CODE'
<?php component('stepper', [
  'label'        => 'Get started',
  'variant'      => 'guide',
  'current'      => 2,
  'submit_label' => 'Finish',
  'steps'        => [
    ['label' => 'Install the tool', 'content' => $install_html],
    ['label' => 'Sign in', 'content' => $sign_in_html],
    ['label' => 'Connect a project', 'content' => $connect_html],
    ['label' => 'Publish', 'content' => $publish_html],
  ],
]); ?>
CODE,
    ],
    [
      'title'       => 'Phone onboarding',
      'description' => 'With compact, the label is the question. Back, the count and Skip stay above it, and the main button fills the width.',
      'component'   => 'card',
      'items'       => [
        [
          'class'   => 'w-full max-w-sm',
          'content' => component_html('form', [
            'method'  => 'get',
            'content' => component_html('stepper', [
              'label'        => 'Onboarding',
              'variant'      => 'compact',
              'submit_label' => 'Get Started',
              'steps'        => [
                ['label' => 'What brings you here?', 'content' => $goal_field],
                ['label' => 'How big is your team?', 'optional' => true, 'content' => $team_field],
                ['label' => 'What should we call you?', 'content' => $name_field],
              ],
            ]),
          ]),
        ],
      ],
      'code'        => <<<'CODE'
<?php component('form', [
  'action'  => url('welcome'),
  'content' => component_html('stepper', [
    'label'        => 'Onboarding',
    'variant'      => 'compact',
    'submit_label' => 'Get Started',
    'steps'        => [
      ['label' => 'What brings you here?', 'content' => $goal_field],
      ['label' => 'How big is your team?', 'optional' => true, 'content' => $team_field],
      ['label' => 'What should we call you?', 'content' => $name_field],
    ],
  ]),
]); ?>
CODE,
    ],
    [
      'title'       => 'Pipeline',
      'description' => 'For a task that runs by itself, send a stepper-set event as each step starts, fails or ends. '
        . 'error_action shows only with an error. In this preview, the tests pass on the second try.',
      'component'   => 'card',
      'items'       => [['class' => 'w-full max-w-narrow', 'padding' => 'lg', 'content' => $pipeline_html]],
      'code'        => <<<'CODE'
<?php component('stepper', [
  'label'      => 'Deploy to production',
  'variant'    => 'vertical',
  'current'    => 3,
  'attributes' => ['id' => 'deploy-steps'],
  'steps'      => [
    ['label' => 'Install packages'],
    ['label' => 'Build'],
    [
      'label'        => 'Run tests',
      'error'        => '2 of 148 tests failed',
      'error_action' => ['label' => 'Retry', 'class' => 'js-deploy-retry'],
    ],
    ['label' => 'Deploy'],
  ],
]); ?>

// In your own JavaScript file:
const stepper = document.querySelector("#deploy-steps");

function set_step(detail) {
  stepper.dispatchEvent(new CustomEvent("stepper-set", { bubbles: true, detail }));
}

set_step({ current: 3, loading: true });
set_step({ current: 3, error: "2 of 148 tests failed" });
set_step({ current: 5 }); // One past the last step: all done.
CODE,
    ],
  ],
  'related'       => ['form', 'progress', 'quiz', 'tabs'],
  'props'         => [
    ['steps', 'array', '[]', 'Steps in order: label, description, icon, href, content, optional, skipped, loading, error and error_action (button props). '
      . 'Only label is required. Content is raw HTML, so escape dynamic values with e() first.'],
    ['current', 'int', '1', 'Number of the current step, from 1. Steps before it are done. Without content, one past the last means all are done.'],
    ['label', 'string', "'Progress'", 'Name of the list for screen readers. Name the task, such as Checkout.'],
    ['variant', 'string', "'stacked'", 'stacked, inline, vertical, segmented, guide or compact.'],
    ['marker', 'string', "'circle'", 'circle or square. Not used by segmented and compact.'],
    ['submit_label', 'string', "'Submit'", 'Label of the last button. Only with content.'],
    ['class', 'string', "''", 'Extra layout classes, such as margin or width.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the root element, such as an id for scripts.'],
  ],
];
