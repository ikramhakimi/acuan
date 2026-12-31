<?php

return [
  'title'         => 'Alert',
  'description'   => 'Message about the result of an action or the state of a page.',
  'demo'          => [
    'items' => [
      ['title' => 'Request sent', 'message' => 'We will reply by email.', 'variant' => 'success', 'dismissible' => true],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('alert', [
  'title'    => 'Changes not saved',
  'message'  => 'Check your connection and try again.',
  'variant'  => 'danger',
  'announce' => true,
]); ?>
CODE,
    'notes' => [
      'Say what happened in the title, and what to do next in the message.',
      'Put it near the content it is about, or at the top of the page.',
      'For an error on one field, use the error prop of that field.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['alert', 'Colored box. The variant sets the color.'],
    'parts' => [
      ['title', 'Optional. Short summary in bold.'],
      ['message', 'Details or the next step.'],
      ['dismiss', 'Optional button that removes the alert.'],
    ],
  ],
  'accessibility' => [
    'The color is not announced, so the text must say whether it is good or bad news.',
    'Set announce only for urgent messages that appear after an action. It interrupts screen readers.',
    'After Dismiss, focus moves to return_focus if set, otherwise to the next control, otherwise to the page title.',
  ],
  'examples'      => [
    [
      'title' => 'Variants',
      'items' => [
        ['title' => 'New schedule', 'message' => 'The schedule changes next week.', 'variant' => 'info'],
        ['title' => 'Changes saved', 'message' => 'Your profile is up to date.', 'variant' => 'success'],
        ['title' => 'Details missing', 'message' => 'Add a phone number to continue.', 'variant' => 'warning'],
        ['title' => 'This affects everyone', 'message' => 'Other people lose access when you archive this space.', 'variant' => 'caution'],
        ['title' => 'Changes not saved', 'message' => 'Check your connection and try again.', 'variant' => 'danger'],
        ['title' => 'New: shared calendars', 'message' => 'Share a calendar with anyone in your team.', 'variant' => 'highlight'],
        ['title' => 'Draft', 'message' => 'Only you can see this page.', 'variant' => 'neutral'],
      ],
    ],
    [
      'title'       => 'Dismissible',
      'description' => 'The alert returns on the next page load.',
      'items'       => [
        ['message' => 'You can close this message.', 'dismissible' => true],
      ],
    ],
  ],
  'related'       => ['toast', 'announcement', 'badge', 'form', 'dialog'],
  'props'         => [
    ['title', 'string', "''", 'Short summary.'],
    ['message', 'string', "''", 'Details or next step.'],
    ['variant', 'string', "'info'", 'info, success, warning, caution, danger, highlight or neutral.'],
    ['dismissible', 'bool', 'false', 'Adds a Dismiss button.'],
    ['announce', 'bool', 'false', 'Adds role="alert". Use for urgent messages that appear after an action.'],
    ['return_focus', 'string', "''", 'ID of the element that gets focus after Dismiss. Without it, focus moves to the next control.'],
    ['class', 'string', "''", 'Extra layout classes.'],
  ],
];
