<?php // Nothing is saved. The last step reloads the wall and comes back to this card. ?>
<?= $pattern_card([
  'title'       => 'Find your lamp',
  'description' => 'Three questions, and we pick one for you.',
  'content'     => component_html('quiz', [
    'id'           => 'pattern-quiz',
    'action'       => '#find-lamp-pattern',
    'method'       => 'get',
    'progress'     => 'bar',
    'submit_label' => 'See My Lamp',
    'questions'    => [
      [
        'name'     => 'pattern_quiz_place',
        'title'    => 'Where will it go?',
        'options'  => [
          'desk'    => ['label' => 'On a desk', 'description' => 'Bright, and aimed at your work'],
          'bedside' => ['label' => 'Beside the bed', 'description' => 'Small, with a low setting'],
          'living'  => ['label' => 'In the living room', 'description' => 'Wide and soft'],
        ],
        'value'    => 'bedside',
        'required' => true,
      ],
      [
        'name'     => 'pattern_quiz_light',
        'title'    => 'What light do you like?',
        'options'  => [
          'warm'    => ['label' => 'Warm', 'description' => 'Like a candle'],
          'neutral' => ['label' => 'Neutral', 'description' => 'Like the morning'],
          'both'    => ['label' => 'A bit of both', 'description' => 'You change it during the day'],
        ],
        'required' => true,
      ],
      [
        'name'        => 'pattern_quiz_budget',
        'title'       => 'What do you want to spend?',
        'description' => 'Skip this to see every price.',
        'options'     => ['80' => 'Up to $80', '150' => 'Up to $150'],
      ],
    ],
  ]),
]); ?>
