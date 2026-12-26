<?php

// Short quiz that suggests products and leads to the assessment. Used by partials/product-quiz.php.
// Sample copy and product choices from the Wireland project: confirm them with the clinic before launch.
//
// questions: answer value => label. Each title is one screen.
//   concern:  `reply` is the start of a key in `replies`, and `products` lists the product IDs to suggest.
//             `skip` goes straight to the result, for answers where the next question makes no sense.
//   duration: completes the key in `replies`.
// replies:   title and text of the result, as `<reply>-<duration>`, or only `<reply>` when the question was skipped.
// questions_left: how many assessment questions remain. The full assessment has 10.
$timing = [
  'under-6m' => 'Recent changes are worth showing a doctor.',
  '6-12m'    => 'Changes over the past year are worth showing a doctor.',
  '1-3y'     => 'After a year or more, it helps to see a doctor.',
  'over-3y'  => 'After a few years, it helps to see a doctor.',
];

$replies = [
  'care' => [
    'title' => 'A simple place to start',
    'text'  => 'A doctor is here if you notice changes later.',
  ],
];

foreach ($timing as $duration => $text) {
  $replies['doctor-' . $duration] = [
    'title' => 'Let a doctor take a look',
    'text'  => $text,
  ];
  $replies['everyday-' . $duration] = [
    'title' => 'Start with everyday care',
    'text'  => $text,
  ];
}

return [
  'questions' => [
    'concern'  => [
      'title'   => 'What is changing with your hair?',
      'options' => [
        'receding' => [
          'label'          => 'Hairline and temples',
          'reply'          => 'doctor',
          'products'       => ['PR-001', 'PR-009', 'PR-016'],
          'questions_left' => 8,
        ],
        'crown'    => [
          'label'          => 'Top of the head',
          'reply'          => 'doctor',
          'products'       => ['PR-004', 'PR-002', 'PR-015'],
          'questions_left' => 8,
        ],
        'thinning' => [
          'label'          => 'Thinning all over',
          'reply'          => 'doctor',
          'products'       => ['PR-004', 'PR-009', 'PR-015'],
          'questions_left' => 8,
        ],
        'shedding' => [
          'label'          => 'More shedding',
          'reply'          => 'everyday',
          'products'       => ['PR-002', 'PR-010', 'PR-016'],
          'questions_left' => 8,
        ],
        'scalp'    => [
          'label'          => 'Dry or itchy scalp',
          'reply'          => 'everyday',
          'products'       => ['PR-009', 'PR-002', 'PR-004'],
          'questions_left' => 8,
        ],
        'care'     => [
          'label'          => 'Nothing yet, just care',
          'reply'          => 'care',
          'products'       => ['PR-001', 'PR-003', 'PR-011'],
          'questions_left' => 10,
          'skip'           => true,
        ],
      ],
    ],
    'duration' => [
      'title'   => 'When did you first notice these changes?',
      'options' => [
        'under-6m' => ['label' => 'Less than 6 months ago'],
        '6-12m'    => ['label' => '6 to 12 months ago'],
        '1-3y'     => ['label' => '1 to 3 years ago'],
        'over-3y'  => ['label' => 'More than 3 years ago'],
      ],
    ],
  ],
  'replies'   => $replies,
];
