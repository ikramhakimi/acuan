<?php

return [
  'title'         => 'Rating',
  'description'   => 'Shows a score in stars, or lets someone give one.',
  'demo'          => ['items' => [['value' => 4.6, 'count' => '(128 reviews)']]],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('rating', ['value' => 4.6, 'count' => '(128 reviews)']); ?>

<?php component('rating', [
  'legend'     => 'Your rating',
  'name'       => 'rating',
  'required'   => true,
  'attributes' => ['data-error' => 'Choose 1 to 5 stars.'],
]); ?>
CODE,
    'notes' => [
      'Without a name it shows a score. With a name it is a field.',
      'Show the number of reviews. A score from three people means less than one from three hundred.',
      'Stars are cut at the nearest half. The number beside them is exact.',
      'The field takes whole stars, and nobody can clear it. Leave required off when a rating is optional.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['rating', 'Row with the score, or a fieldset with one question.'],
    'parts' => [
      ['stars', 'The score as a picture. Filled stars over empty ones.'],
      ['value', 'The score as a number, with one decimal.'],
      ['count', 'Optional text, such as the number of reviews.'],
      ['option', 'One star of the field. A label with a hidden radio button.'],
    ],
  ],
  'accessibility' => [
    'The stars are one image, read as “4.6 out of 5 stars”.',
    'The field is a group of radio buttons. Tab reaches it once, and arrow keys change the number of stars.',
    'An empty star in the field is an outline and a chosen one is filled, so the score does not depend on color.',
    'On touch screens every star is 44px.',
  ],
  'examples'      => [
    [
      'title' => 'Score',
      'items' => [
        ['value' => 4.6, 'count' => '(128 reviews)'],
        ['value' => 3.5, 'value_hidden' => true],
      ],
    ],
    [
      'title' => 'Sizes',
      'items' => [
        ['value' => 4.2, 'size' => 'sm'],
        ['value' => 4.2],
        ['value' => 4.2, 'size' => 'lg'],
      ],
    ],
    [
      'title'       => 'Field',
      'description' => 'Point at a star to see the score it gives.',
      'items'       => [['legend' => 'Your rating', 'name' => 'your_rating', 'value' => 4, 'class' => 'max-w-narrow']],
    ],
    [
      'title' => 'Error',
      'items' => [
        ['legend' => 'Your rating', 'name' => 'missing_rating', 'required' => true, 'error' => 'Choose 1 to 5 stars.', 'class' => 'max-w-narrow'],
      ],
    ],
  ],
  'related'       => ['radio', 'stat', 'progress'],
  'props'         => [
    ['value', 'int|float', '0', 'The score, or the chosen number of stars.'],
    ['max', 'int', '5', 'Number of stars.'],
    ['count', 'string', "''", 'Text after the score. Without a name only.'],
    ['size', 'string', "'md'", 'sm, md or lg. Without a name only.'],
    ['value_hidden', 'bool', 'false', 'Hides the number. Screen readers still read it.'],
    ['legend', 'string', "''", 'Question or name of the field. Required with a name.'],
    ['name', 'string', "''", 'Field name. Turns the stars into a field.'],
    ['id', 'string', 'name', 'ID of the first star. The others add -2, -3 and so on.'],
    ['hint', 'string', "''", 'Help text below the field.'],
    ['error', 'string', "''", 'Error message. Also sets the invalid state.'],
    ['required', 'bool', 'false', 'Marks the field as required.'],
    ['disabled', 'bool', 'false', 'Disables the field.'],
    ['class', 'string', "''", 'Extra layout classes.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on every star of the field. data-error sets the message form shows.'],
  ],
];
