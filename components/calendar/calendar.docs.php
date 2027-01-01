<?php

// Dates near today, so the examples always show the current month.
$today = date('Y-m-d');
$soon  = date('Y-m-d', strtotime('+3 weekdays'));
$last  = date('Y-m-d', strtotime('+3 months'));

$visit = [
  'label'         => 'Visit date',
  'name'          => 'visit_date',
  'value'         => $soon,
  'min'           => $today,
  'max'           => $last,
  'disabled_days' => [0],
  'hint'          => 'We are closed on Sundays.',
  'class'         => 'max-w-80',
];

return [
  'title'         => 'Calendar',
  'description'   => 'Choosing one date, from a month in the page or from a field that opens one.',
  'demo'          => ['items' => [['name' => 'demo_visit_date', 'id' => 'demo-visit-date'] + $visit]],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('calendar', [
  'label'         => 'Visit date',
  'name'          => 'visit_date',
  'variant'       => 'picker',
  'min'           => date('Y-m-d'),
  'disabled_days' => [0],
  'required'      => true,
  'attributes'    => ['data-error' => 'Choose a visit date.'],
]); ?>
CODE,
    'notes' => [
      'Use inline when the date is the main choice on the page, such as a booking. Use picker in a form with other fields.',
      'For a date people know by heart, such as a birthday, use Input with type date. Typing is faster.',
      'Say in the hint why dates are crossed out.',
      'Check the date on the server too. The crossed out dates are only a help.',
      'It takes one date. For a period, use two pickers and set the min of the second one.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['calendar', 'Wrapper that holds the rules for dates.'],
    'parts' => [
      ['input', 'Native date input with the value. Shows with picker only.'],
      ['header', 'Name of the month, and buttons for the one before and after.'],
      ['weekday', 'Short names of the days, in the language of the page.'],
      ['day', 'One button per day. A dot marks today, and a line crosses out a day that cannot be chosen.'],
    ],
  ],
  'accessibility' => [
    'Tab reaches one day. Arrow keys move by day and week, Home and End within the week, Page Up and Page Down by month.',
    'Each day is read in full, such as “Friday, January 1, 2027”, and says when it is chosen or unavailable.',
    'Days that cannot be chosen can still be reached with the arrow keys, so nobody gets stuck between them.',
    'With picker, the date can also be typed. Escape closes the month and focus goes back to its button.',
    'Without JavaScript the native date input shows.',
  ],
  'examples'      => [
    [
      'title'       => 'Inline',
      'description' => 'The month stays open in the page.',
      'items'       => [$visit],
    ],
    [
      'title'       => 'Picker',
      'description' => 'Type the date, or open the month with the button.',
      'items'       => [['name' => 'picker_date', 'variant' => 'picker', 'class' => 'max-w-narrow'] + $visit],
    ],
    [
      'title'       => 'Blocked dates',
      'description' => 'disabled_days repeats every week. disabled_dates blocks single days, such as holidays.',
      'items'       => [
        [
          'label'          => 'Delivery date',
          'name'           => 'delivery_date',
          'min'            => $today,
          'disabled_days'  => [0, 6],
          'disabled_dates' => [$soon],
          'hint'           => 'We deliver Monday to Friday.',
          'class'          => 'max-w-80',
        ],
      ],
    ],
    [
      'title' => 'Error',
      'items' => [
        [
          'label'    => 'Start date',
          'name'     => 'start_date',
          'variant'  => 'picker',
          'required' => true,
          'error'    => 'Choose a start date.',
          'class'    => 'max-w-narrow',
        ],
      ],
    ],
  ],
  'related'       => ['input', 'popover', 'radio', 'form'],
  'props'         => [
    ['label', 'string', "''", 'Visible label. Always set one.'],
    ['name', 'string', "''", 'Field name.'],
    ['id', 'string', 'name', 'Unique ID. Set it when a name appears twice on a page.'],
    ['value', 'string', "''", 'Chosen date, as YYYY-MM-DD. The month of this date shows first.'],
    ['variant', 'string', "'inline'", 'inline or picker.'],
    ['min', 'string', "''", 'First date that can be chosen.'],
    ['max', 'string', "''", 'Last date that can be chosen.'],
    ['disabled_dates', 'array', '[]', 'Single dates that cannot be chosen.'],
    ['disabled_days', 'array', '[]', 'Days of the week that cannot be chosen, from 0 (Sunday) to 6 (Saturday).'],
    ['week_start', 'int', '1', 'First day of the week, from 0 (Sunday) to 6 (Saturday).'],
    ['hint', 'string', "''", 'Help text below the field.'],
    ['error', 'string', "''", 'Error message. Also sets the invalid state.'],
    ['required', 'bool', 'false', 'Marks the field as required.'],
    ['class', 'string', "''", 'Extra layout classes on the wrapper.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the input. data-error sets the message form shows.'],
  ],
];
