<?php

$countries = [
  'au' => 'Australia',
  'bd' => 'Bangladesh',
  'bn' => 'Brunei',
  'kh' => 'Cambodia',
  'cn' => 'China',
  'ci' => 'Côte d’Ivoire',
  'fr' => 'France',
  'de' => 'Germany',
  'in' => 'India',
  'id' => 'Indonesia',
  'jp' => 'Japan',
  'my' => 'Malaysia',
  'nl' => 'Netherlands',
  'nz' => 'New Zealand',
  'ph' => 'Philippines',
  'sg' => 'Singapore',
  'kr' => 'South Korea',
  'th' => 'Thailand',
  'tr' => 'Türkiye',
  'ae' => 'United Arab Emirates',
  'gb' => 'United Kingdom',
  'us' => 'United States',
  'vn' => 'Vietnam',
];

// More than 400 options, from PHP. "Asia/Kuala_Lumpur" becomes "Kuala Lumpur, Asia".
$time_zones = [];
foreach (DateTimeZone::listIdentifiers() as $zone) {
  $time_zones[$zone] = implode(', ', array_reverse(explode('/', str_replace('_', ' ', $zone))));
}
asort($time_zones);

$workshops = [
  'binding'  => 'Bookbinding for beginners: folding, sewing and covering a first notebook by hand',
  'ceramics' => 'Ceramics: wheel throwing, trimming and glazing over three Saturday mornings',
  'letters'  => 'Letterpress printing with wood and metal type, including a set of ten printed cards',
  'natural'  => 'Natural dyeing with indigo, onion skin and madder root on cotton and silk',
  'weaving'  => 'Weaving on a table loom: planning a pattern, warping and finishing a small wall hanging',
];

// Shows what the form sent. Only a known option counts, as on a real server.
$sent_country   = is_string($_GET['shipping_country'] ?? null) ? $_GET['shipping_country'] : '';
$is_known       = isset($countries[$sent_country]);
$sent_message   = $is_known
  ? component_html('alert', [
    'title'   => 'Form sent',
    'message' => 'shipping_country = ' . $sent_country . ' (' . $countries[$sent_country] . ')',
    'variant' => 'success',
  ])
  : '';

$country_field = [
  'label'      => 'Country',
  'name'       => 'shipping_country',
  'options'    => $countries,
  'value'      => $is_known ? $sent_country : '',
  'required'   => true,
  'attributes' => ['data-error' => 'Choose a country from the list.'],
];

$dialog_form = component_html('form', [
  'method'     => 'dialog',
  'attributes' => ['id' => 'combobox-dialog-form'],
  'content'    => component_html('combobox', [
    'label'      => 'Country',
    'name'       => 'dialog_country',
    'options'    => $countries,
    'value'      => 'my',
    'required'   => true,
    'attributes' => ['autofocus' => true, 'data-error' => 'Choose a country from the list.'],
  ]),
]);

return [
  'title'         => 'Combobox',
  'description'   => 'Form field for finding and choosing one option from a long list by typing.',
  'demo'          => [
    'items' => [
      [
        'label'   => 'Time zone',
        'name'    => 'demo_zone',
        'class'   => 'max-w-narrow',
        'options' => $time_zones,
        'hint'    => 'Type a city or region.',
      ],
    ],
    'code'  => <<<'CODE'
<?php component('combobox', [
  'label'   => 'Time zone',
  'name'    => 'demo_zone',
  'class'   => 'max-w-narrow',
  'options' => $time_zones, // More than 400, such as 'Asia/Kuala_Lumpur' => 'Kuala Lumpur, Asia'
  'hint'    => 'Type a city or region.',
]); ?>
CODE,
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('combobox', [
  'label'      => 'Country',
  'name'       => 'country',
  'options'    => $countries, // value => label
  'value'      => $selected_country,
  'required'   => true,
  'attributes' => ['data-error' => 'Choose a country from the list.'],
]); ?>
CODE,
    'notes' => [
      'Use it for about 15 options or more, when people know the name of what they want.',
      'For a shorter list, or options people need to compare, use select. For five or fewer, use radio.',
      'It takes the same props as select. The form sends the value of the option, never the typed text.',
      'Typing ignores case and accents, and finds words anywhere in a label. Labels that start with the text come first.',
      'Text that matches no option is never sent. When people leave the field, it goes back to the last choice.',
      'A full label counts as a choice, even without Enter. An emptied field clears the choice.',
      'To set the choice from a script, change the select with the field name, then send a change event on it.',
      'Check on the server that the value is one of your options.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['combobox', 'A field with one control.'],
    'parts' => [
      ['label', 'Shows “(required)” when the field is required.'],
      ['select', 'Native <select> with the value. Hidden once the script is ready.'],
      ['control', 'Text input that shows the choice and takes the search text.'],
      ['clear', 'Button that removes the choice. Shows only when there is one.'],
      ['toggle', 'Chevron that opens and closes the list.'],
      ['popover', 'The list, or a message when nothing matches. Above the field when there is more room.'],
      ['hint', 'Optional help text.'],
      ['error', 'Hidden until there is an error.'],
    ],
  ],
  'accessibility' => [
    'Focus stays in the input. Screen readers announce the highlighted option, and the number of options after a pause.',
    'Up and Down open the list and move through it. Enter chooses the highlighted option.',
    'Escape closes the list and brings back the last choice. Inside a dialog, a second Escape closes the dialog.',
    'Tab chooses an option you moved to with the arrow keys, or the only match. It never picks one of several matches.',
    'Home, End, Left and Right move the text cursor, as in any text field.',
    'The clear button is not a Tab stop. With the keyboard, delete the text and leave the field.',
    'The choice has a check and heavier text, so it does not depend on color.',
    'On touch screens the field, its buttons and each option are at least 44px high.',
    'The list fades in and out, and changes at once with reduced motion.',
    'Without JavaScript it is a native select.',
  ],
  'examples'      => [
    [
      'title'       => 'Default',
      'description' => 'Try “united”, or “turkiye” without the accent. Try “atlantis” to see the message for no matches.',
      'items'       => [
        ['label' => 'Country', 'name' => 'country', 'class' => 'max-w-narrow', 'options' => $countries],
      ],
      'code'        => <<<'CODE'
<?php component('combobox', [
  'label'   => 'Country',
  'name'    => 'country',
  'class'   => 'max-w-narrow',
  'options' => $countries,
]); ?>
CODE,
    ],
    [
      'title'       => 'With a choice',
      'description' => 'The cross clears it. Opening the list shows every option, with the choice in view.',
      'items'       => [
        [
          'label'   => 'Office time zone',
          'name'    => 'office_zone',
          'class'   => 'max-w-narrow',
          'options' => $time_zones,
          'value'   => 'Asia/Kuala_Lumpur',
        ],
      ],
      'code'        => <<<'CODE'
<?php component('combobox', [
  'label'   => 'Office time zone',
  'name'    => 'office_zone',
  'class'   => 'max-w-narrow',
  'options' => $time_zones,
  'value'   => 'Asia/Kuala_Lumpur',
]); ?>
CODE,
    ],
    [
      'title'       => 'In a form',
      'description' => 'Send it empty to see the error. A valid form reloads this page and shows the value it sent.',
      'component'   => 'form',
      'items'       => [
        [
          'method'  => 'get',
          'action'  => '#example-in-a-form',
          'class'   => 'max-w-narrow',
          'content' => $sent_message . component_html('combobox', $country_field),
          'actions' => [
            ['label' => 'Save Address', 'type' => 'submit'],
            ['label' => 'Reset', 'type' => 'reset', 'variant' => 'secondary'],
          ],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('form', [
  'method'  => 'get',
  'class'   => 'max-w-narrow',
  'content' => component_html('combobox', [
    'label'      => 'Country',
    'name'       => 'shipping_country',
    'options'    => $countries,
    'value'      => $country,
    'required'   => true,
    'attributes' => ['data-error' => 'Choose a country from the list.'],
  ]),
  'actions' => [
    ['label' => 'Save Address', 'type' => 'submit'],
    ['label' => 'Reset', 'type' => 'reset', 'variant' => 'secondary'],
  ],
]); ?>
CODE,
    ],
    [
      'title'       => 'In a dialog',
      'description' => 'The list is not cut off by the dialog. The first Escape closes the list, the second the dialog.',
      'component'   => 'dialog',
      'items'       => [
        [
          'id'      => 'combobox-dialog',
          'title'   => 'Edit delivery address',
          'trigger' => ['label' => 'Edit Address', 'variant' => 'secondary'],
          'content' => $dialog_form,
          'actions' => [
            ['label' => 'Save Address', 'type' => 'submit', 'attributes' => ['form' => 'combobox-dialog-form']],
            ['label' => 'Cancel', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
          ],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('dialog', [
  'id'      => 'combobox-dialog',
  'title'   => 'Edit delivery address',
  'trigger' => ['label' => 'Edit Address', 'variant' => 'secondary'],
  'content' => component_html('form', [
    'method'     => 'dialog',
    'attributes' => ['id' => 'combobox-dialog-form'],
    'content'    => component_html('combobox', [
      'label'      => 'Country',
      'name'       => 'dialog_country',
      'options'    => $countries,
      'value'      => 'my',
      'required'   => true,
      'attributes' => ['autofocus' => true, 'data-error' => 'Choose a country from the list.'],
    ]),
  ]),
  'actions' => [
    ['label' => 'Save Address', 'type' => 'submit', 'attributes' => ['form' => 'combobox-dialog-form']],
    ['label' => 'Cancel', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
  ],
]); ?>
CODE,
    ],
    [
      'title'       => 'Long labels',
      'description' => 'Labels wrap in the list. In the closed field, a long label ends with an ellipsis.',
      'items'       => [
        [
          'label'   => 'Workshop',
          'name'    => 'workshop',
          'class'   => 'max-w-narrow',
          'options' => $workshops,
          'value'   => 'letters',
          'empty'   => 'No workshop with this name. Try a material, such as cotton.',
        ],
      ],
    ],
    [
      'title' => 'Error',
      'items' => [
        [
          'label'   => 'Country',
          'name'    => 'error_country',
          'class'   => 'max-w-narrow',
          'options' => $countries,
          'error'   => 'Choose a country from the list.',
        ],
      ],
      'code'  => <<<'CODE'
<?php component('combobox', [
  'label'   => 'Country',
  'name'    => 'error_country',
  'class'   => 'max-w-narrow',
  'options' => $countries,
  'error'   => 'Choose a country from the list.',
]); ?>
CODE,
    ],
    [
      'title' => 'Disabled',
      'items' => [
        [
          'label'    => 'Country',
          'name'     => 'disabled_country',
          'class'    => 'max-w-narrow',
          'options'  => ['my' => 'Malaysia', 'sg' => 'Singapore'],
          'value'    => 'my',
          'hint'     => 'Set by your billing address.',
          'disabled' => true,
        ],
      ],
    ],
  ],
  'related'       => ['select', 'radio', 'input', 'form'],
  'props'         => [
    ['label', 'string', "''", 'Visible label. Also names the list. Always set one.'],
    ['name', 'string', "''", 'Field name.'],
    ['id', 'string', 'name', 'Unique ID. Set it when a name appears twice on a page.'],
    ['options', 'array', '[]', 'List of value => label. A value cannot be empty.'],
    ['value', 'string', "''", 'Selected value.'],
    ['placeholder', 'string', "'Choose an option'", 'Shows while there is no choice.'],
    ['empty', 'string', "'No matches. Try another word.'", 'Message when no option matches the text.'],
    ['hint', 'string', "''", 'Help text below the field.'],
    ['error', 'string', "''", 'Error message. Also sets the invalid state.'],
    ['required', 'bool', 'false', 'Marks the field as required.'],
    ['disabled', 'bool', 'false', 'Disables the field.'],
    ['orientation', 'string', "'vertical'", 'vertical, horizontal or responsive. Responsive needs a field group around it.'],
    ['class', 'string', "''", 'Extra layout classes on the wrapper.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the control. data-error sets the message form shows.'],
  ],
];
