<?php

$task_questions = [
  [
    'name'        => 'card_priority',
    'title'       => 'How urgent is this task?',
    'description' => 'This sets its place in the list.',
    'options'     => ['today' => 'Today', 'week' => 'This week', 'later' => 'Later'],
    'required'    => true,
  ],
  [
    'name'     => 'card_updates',
    'title'    => 'Which updates do you want?',
    'options'  => ['start' => 'When work starts', 'comment' => 'New comments', 'done' => 'When it is done'],
    'multiple' => true,
  ],
];

$dialog_questions = [
  [
    'name'     => 'dialog_scope',
    'title'    => 'Which pages should change?',
    'options'  => ['one' => 'Only this page', 'section' => 'Every page in this section', 'all' => 'All pages'],
    'required' => true,
  ],
  [
    'name'        => 'dialog_note',
    'title'       => 'Anything else to know?',
    'placeholder' => 'For example, keep the current title',
  ],
];

return [
  'title'         => 'Quiz',
  'description'   => 'Asks one question at a time, with single, multiple, written and optional answers. It does not score them.',
  'demo'          => [
    'items' => [
      [
        'id'           => 'demo-quiz',
        'method'       => 'get',
        'submit_label' => 'Save Plan',
        'class'        => 'max-w-narrow',
        'questions'    => [
          [
            'name'        => 'demo_goal',
            'title'       => 'What should we build first?',
            'description' => 'Choose the one that helps most right now.',
            'options'     => [
              'search'  => ['label' => 'Search', 'description' => 'Find any page by its title or content.'],
              'reports' => ['label' => 'Reports', 'description' => 'See the numbers for each month.'],
              'sharing' => ['label' => 'Sharing', 'description' => 'Send a page to someone outside the team.'],
            ],
            'other'       => ['label' => 'Something else', 'placeholder' => 'Describe it in a few words'],
            'required'    => true,
          ],
          [
            'name'        => 'demo_updates',
            'title'       => 'What should each update include?',
            'description' => 'Choose all that apply.',
            'options'     => [
              'done'   => 'What was finished',
              'next'   => 'What comes next',
              'issues' => 'Open problems',
              'links'  => 'Links to the work',
            ],
            'multiple'    => true,
          ],
          [
            'name'     => 'demo_start',
            'title'    => 'When should work begin?',
            'options'  => ['now' => 'Right away', 'week' => 'Next week', 'month' => 'Next month'],
            'required' => true,
          ],
        ],
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('quiz', [
  'id'           => 'plan-quiz',
  'action'       => url('plan'),
  'submit_label' => 'Save Plan',
  'questions'    => [
    [
      'name'     => 'goal',
      'title'    => 'What should we build first?',
      'options'  => ['search' => 'Search', 'reports' => 'Reports'],
      'other'    => ['label' => 'Something else'],
      'required' => true,
    ],
    [
      'name'     => 'updates',
      'title'    => 'What should each update include?',
      'options'  => ['done' => 'What was finished', 'next' => 'What comes next'],
      'multiple' => true,
    ],
  ],
]); ?>
CODE,
    'notes' => [
      'Use it for a few short questions that people answer in order. When they need to compare or check answers together, use Form.',
      'One answer is sent as name, several as name[]. A person’s own answer is sent as other, with its text in name_other.',
      'Skipped questions, and questions whose condition is not met, are not sent.',
      'Always check the answers again on the server. Set error on a question to show what is wrong.',
      'A quiz is a form, so do not put it inside another form.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['quiz', 'Native <form>.'],
    'parts' => [
      ['progress', 'The question number, with an optional bar.'],
      ['question', 'One fieldset per question. Only the current one shows.'],
      ['title', 'The question, as the legend.'],
      ['description', 'Optional help under the title.'],
      ['answers', 'Radio buttons, checkboxes or a text field.'],
      ['error', 'Hidden until the answer is missing or wrong.'],
      ['actions', 'Next or submit, then Skip, Previous and your own buttons.'],
    ],
  ],
  'accessibility' => [
    'After Next, Skip or Previous, focus moves to the new question, so screen readers read its title and description.',
    'When an answer is missing, focus moves to the first answer, or to the empty text field.',
    'Arrow keys move between radio buttons, Space chooses, and Enter goes to the next question.',
    'Progress is a progressbar with its value as text. The question number is always visible.',
    'Skip shows only on optional questions, so people can tell them apart from required ones.',
    'Without JavaScript, every question shows on one page. The browser then checks required single and written answers.',
  ],
  'examples'      => [
    [
      'title'       => 'Multiple answers',
      'description' => 'Set multiple to use checkboxes. A required question then needs at least one answer.',
      'items'       => [
        [
          'id'           => 'multiple-quiz',
          'method'       => 'get',
          'submit_label' => 'Share Context',
          'class'        => 'max-w-narrow',
          'questions'    => [
            [
              'name'        => 'multiple_context',
              'title'       => 'What should we read before we start?',
              'description' => 'Choose all that apply.',
              'options'     => [
                'brief'    => ['label' => 'The brief', 'description' => 'Goals, audience and deadline.'],
                'research' => ['label' => 'Research', 'description' => 'Notes from interviews.'],
                'archive'  => ['label' => 'Archive', 'description' => 'Not available yet.', 'disabled' => true],
              ],
              'multiple'    => true,
              'required'    => true,
            ],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Own answer',
      'description' => 'Set other to add a last answer with a text field. The field shows when that answer is chosen.',
      'items'       => [
        [
          'id'           => 'other-quiz',
          'method'       => 'get',
          'submit_label' => 'Use This Approach',
          'class'        => 'max-w-narrow',
          'questions'    => [
            [
              'name'     => 'other_approach',
              'title'    => 'How should we change the page?',
              'options'  => ['small' => 'In small steps', 'once' => 'All at once'],
              'other'    => ['label' => 'Another way', 'placeholder' => 'Describe your approach'],
              'value'    => 'other',
              'required' => true,
            ],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Skip',
      'description' => 'A question without required can be skipped. Without options, it is a text field.',
      'items'       => [
        [
          'id'           => 'skip-quiz',
          'method'       => 'get',
          'submit_label' => 'Send Brief',
          'class'        => 'max-w-narrow',
          'questions'    => [
            [
              'name'        => 'skip_limits',
              'title'       => 'Are there any limits we should know about?',
              'description' => 'Skip this if you are not sure.',
              'placeholder' => 'For example, a fixed deadline',
            ],
            [
              'name'     => 'skip_format',
              'title'    => 'How should we send the result?',
              'options'  => ['document' => 'As a document', 'page' => 'As a web page'],
              'required' => true,
            ],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Conditional questions',
      'description' => 'show_when names an earlier question and the answer that shows this one. Choose Online to get a third question.',
      'items'       => [
        [
          'id'           => 'conditional-quiz',
          'method'       => 'get',
          'submit_label' => 'Save Plan',
          'class'        => 'max-w-narrow',
          'questions'    => [
            [
              'name'     => 'conditional_place',
              'title'    => 'Where will it take place?',
              'options'  => ['office' => 'At the office', 'online' => 'Online'],
              'required' => true,
            ],
            [
              'name'      => 'conditional_tool',
              'title'     => 'How will people join?',
              'options'   => ['video' => 'Video call', 'chat' => 'Chat'],
              'required'  => true,
              'show_when' => ['question' => 'conditional_place', 'value' => 'online'],
            ],
            [
              'name'     => 'conditional_length',
              'title'    => 'How long will it take?',
              'options'  => ['short' => '30 minutes', 'long' => 'One hour'],
              'required' => true,
            ],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Saved answers',
      'description' => 'Set value to fill in answers, and start to open a later question. A reset button brings both back.',
      'items'       => [
        [
          'id'           => 'saved-quiz',
          'method'       => 'get',
          'start'        => 'saved_checks',
          'submit_label' => 'Update Draft',
          'class'        => 'max-w-narrow',
          'questions'    => [
            [
              'name'     => 'saved_size',
              'title'    => 'How large is the change?',
              'options'  => ['small' => 'Small', 'large' => 'Large'],
              'value'    => 'small',
              'required' => true,
            ],
            [
              'name'     => 'saved_checks',
              'title'    => 'What should we check?',
              'options'  => ['text' => 'Text', 'links' => 'Links', 'images' => 'Images'],
              'multiple' => true,
              'value'    => ['text', 'links'],
              'required' => true,
            ],
            [
              'name'  => 'saved_note',
              'title' => 'Do you have a note for the reviewer?',
              'value' => 'Start with the first page.',
            ],
          ],
          'actions'      => [
            ['label' => 'Reset Changes', 'type' => 'reset', 'variant' => 'ghost'],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Progress bar',
      'description' => 'Set progress to bar to add one step per question above the text.',
      'items'       => [
        [
          'id'           => 'progress-quiz',
          'method'       => 'get',
          'progress'     => 'bar',
          'submit_label' => 'Finish Plan',
          'class'        => 'max-w-narrow',
          'questions'    => [
            [
              'name'     => 'progress_audience',
              'title'    => 'Who is it for?',
              'options'  => ['team' => 'The team', 'everyone' => 'Everyone'],
              'required' => true,
            ],
            [
              'name'     => 'progress_detail',
              'title'    => 'How much detail do they need?',
              'options'  => ['summary' => 'A summary', 'full' => 'Everything'],
              'required' => true,
            ],
            [
              'name'     => 'progress_language',
              'title'    => 'Which tone fits best?',
              'options'  => ['formal' => 'Formal', 'casual' => 'Casual'],
              'required' => true,
            ],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Locked until answered',
      'description' => 'Set lock_next to turn off Next until there is an answer. By default Next stays on and explains what is missing.',
      'items'       => [
        [
          'id'           => 'locked-quiz',
          'method'       => 'get',
          'lock_next'    => true,
          'submit_label' => 'Confirm',
          'class'        => 'max-w-narrow',
          'questions'    => [
            [
              'name'     => 'locked_access',
              'title'    => 'Who can open the page?',
              'options'  => ['me' => 'Only me', 'team' => 'My team'],
              'required' => true,
            ],
            [
              'name'     => 'locked_edit',
              'title'    => 'Who can edit it?',
              'options'  => ['me' => 'Only me', 'team' => 'My team'],
              'required' => true,
            ],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Errors from the server',
      'description' => 'Set error on a question. The quiz opens at the first one with an error.',
      'items'       => [
        [
          'id'           => 'error-quiz',
          'method'       => 'get',
          'submit_label' => 'Send Answers',
          'class'        => 'max-w-narrow',
          'questions'    => [
            [
              'name'     => 'error_audience',
              'title'    => 'Who will read the answer?',
              'options'  => ['team' => 'The team', 'public' => 'Everyone'],
              'value'    => 'public',
              'required' => true,
            ],
            [
              'name'     => 'error_detail',
              'title'    => 'How long should it be?',
              'options'  => ['summary' => 'A summary', 'full' => 'A full answer'],
              'value'    => 'summary',
              'required' => true,
              'error'    => 'A public answer needs more context. Choose a full answer.',
            ],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Your own checks',
      'description' => 'Listen for quiz-check to stop a question with your own message, and for quiz-change to follow progress. '
        . 'The preview does not include this script.',
      'items'       => [
        [
          'id'           => 'check-quiz',
          'method'       => 'get',
          'submit_label' => 'Send Answers',
          'class'        => 'max-w-narrow',
          'questions'    => [
            [
              'name'     => 'check_code',
              'title'    => 'What is the project code?',
              'required' => true,
            ],
          ],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('quiz', [
  'id'           => 'check-quiz',
  'method'       => 'get',
  'submit_label' => 'Send Answers',
  'class'        => 'max-w-narrow',
  'questions'    => [
    [
      'name'     => 'check_code',
      'title'    => 'What is the project code?',
      'required' => true,
    ],
  ],
]); ?>

// In your own JavaScript file:
const quiz = document.querySelector("#check-quiz");

quiz.addEventListener("quiz-check", ({ detail }) => {
  if (detail.name === "check_code" && detail.values[0].length !== 6) {
    detail.set_error("Enter all 6 characters of the code.");
  }
});

quiz.addEventListener("quiz-change", ({ detail }) => {
  console.log(detail.name, detail.status, detail.current, detail.total);
});
CODE,
    ],
    [
      'title'       => 'In a card',
      'description' => 'The card title names the task, and each question stays one level below it.',
      'component'   => 'card',
      'items'       => [
        [
          'title'       => 'Set up task',
          'description' => 'Two short questions.',
          'padding'     => 'lg',
          'class'       => 'max-w-narrow',
          'content'     => component_html('quiz', [
            'id'           => 'card-quiz',
            'method'       => 'get',
            'submit_label' => 'Create Task',
            'questions'    => $task_questions,
          ]),
        ],
      ],
      'code'        => <<<'CODE'
<?php component('card', [
  'title'       => 'Set up task',
  'description' => 'Two short questions.',
  'padding'     => 'lg',
  'class'       => 'max-w-narrow',
  'content'     => component_html('quiz', [
    'id'           => 'card-quiz',
    'method'       => 'get',
    'submit_label' => 'Create Task',
    'questions'    => $task_questions,
  ]),
]); ?>
CODE,
    ],
    [
      'title'       => 'In a dialog',
      'description' => 'The dialog closes when the last question is answered or skipped. Cancel closes it without sending.',
      'component'   => 'dialog',
      'items'       => [
        [
          'id'      => 'quiz-dialog',
          'title'   => 'Before we start',
          'trigger' => ['label' => 'Answer Questions', 'variant' => 'secondary'],
          'content' => component_html('quiz', [
            'id'           => 'dialog-quiz',
            'method'       => 'dialog',
            'submit_label' => 'Send Answers',
            'questions'    => $dialog_questions,
            'actions'      => [
              ['label' => 'Cancel', 'variant' => 'ghost', 'class' => 'js-dialog-close'],
            ],
          ]),
        ],
      ],
      'code'        => <<<'CODE'
<?php // The dialog method only closes the dialog. To save, use post and set an action. ?>
<?php component('dialog', [
  'id'      => 'quiz-dialog',
  'title'   => 'Before we start',
  'trigger' => ['label' => 'Answer Questions', 'variant' => 'secondary'],
  'content' => component_html('quiz', [
    'id'           => 'dialog-quiz',
    'method'       => 'dialog',
    'submit_label' => 'Send Answers',
    'questions'    => $dialog_questions,
    'actions'      => [
      ['label' => 'Cancel', 'variant' => 'ghost', 'class' => 'js-dialog-close'],
    ],
  ]),
]); ?>
CODE,
    ],
  ],
  'related'       => ['form', 'radio', 'checkbox', 'dialog'],
  'props'         => [
    ['id', 'string', "''", 'Unique ID. Required, because every question and answer builds its ID from it.'],
    ['questions', 'array', '[]', 'List of questions, in order. The keys of a question are listed below, as questions[].'],
    ['action', 'string', "''", 'URL that receives the answers. Empty sends them to the current page.'],
    ['method', 'string', "'post'", 'post, get, or dialog to only close the dialog around the quiz.'],
    ['start', 'string', "''", 'Name of the question to open first. Empty opens the first one. A question with an error comes before it.'],
    ['progress', 'string', "'text'", 'text or bar.'],
    ['lock_next', 'bool', 'false', 'Turns off Next and the submit button until the question is answered.'],
    ['submit_label', 'string', "'Submit'", 'Text of the button on the last question. Name the action, such as Save Plan.'],
    ['actions', 'array', '[]', 'More buttons after the built-in ones, such as reset or cancel. Same props as Button.'],
    ['class', 'string', "''", 'Extra layout classes, such as margin or width.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the form.'],
    ['questions[].name', 'string', "''", 'Name the answer is sent with. Required, and different for each question.'],
    ['questions[].title', 'string', "''", 'The question.'],
    ['questions[].description', 'string', "''", 'Short help under the question.'],
    ['questions[].options', 'array', '[]', 'value => label, or value => [label, description, disabled]. Leave it out for a text field.'],
    ['questions[].multiple', 'bool', 'false', 'Lets people choose several answers.'],
    ['questions[].other', 'array', '[]', 'Adds a person’s own answer: label, description, placeholder and value. Do not use other as an option value too.'],
    ['questions[].placeholder', 'string', "''", 'Example text in a text field.'],
    ['questions[].value', 'string|array', "''", 'The chosen answer, the text, or a list of answers with multiple.'],
    ['questions[].required', 'bool', 'false', 'Needs an answer, and hides Skip.'],
    ['questions[].show_when', 'array', '[]', 'question is the name of an earlier question, and value the answer or answers that show this one.'],
    ['questions[].error', 'string', "''", 'Error message from the server.'],
  ],
];
