<?php
return [
  'title'         => 'Input Phone',
  'description'   => 'Choose a country or region and enter a national number, including any leading zero.',
  'demo'          => [
    'items' => [[
      'name'       => 'demo_phone',
      'required'   => true,
      'hint'       => 'Enter the number without the country code.',
      'attributes' => ['placeholder' => '012 345 6789'],
      'class'      => 'max-w-narrow',
    ]],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('input-phone', [
  'name'     => 'phone',
  'country'  => 'MY',
  'required' => true,
]); ?>
CODE,
    'notes' => [
      'The example submits phone_country as MY and phone as typed. A region distinguishes countries that share a dial code.',
      'Pass the countries you serve. If the initial country is missing, the first option is selected.',
      'The default check accepts 4 to 15 digits, spaces, periods, parentheses and hyphens.',
      'Validate and format the number for the selected region on the server. This field does not verify ownership.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['input-phone', 'One Field with a country select and a telephone input.'],
    'parts' => [
      ['country', 'Native list of country names and dial codes. The closed caption shows the region and dial code.'],
      ['control', 'A tel input with tel-national autocomplete.'],
    ],
  ],
  'accessibility' => [
    'Tab reaches the country selector first. Use the arrow keys or type a country name, then Tab to the number.',
    'The visible label, hint and error describe the number. Give repeated country selectors distinct country labels.',
    'Both controls stay usable without JavaScript.',
  ],
  'examples'      => [
    [
      'title'       => 'Supported countries',
      'description' => 'Limit the list to the regions where the service is available.',
      'items'       => [[
        'name'          => 'delivery_phone',
        'label'         => 'Delivery phone',
        'country_label' => 'Delivery country',
        'country'       => 'SG',
        'countries'     => ['MY' => ['Malaysia', '+60'], 'SG' => ['Singapore', '+65']],
        'class'         => 'max-w-narrow',
      ]],
    ],
    [
      'title'       => 'Shared dial code',
      'description' => 'Canada and the United States both use +1. Changing the region keeps the number intact.',
      'items'       => [[
        'name'          => 'office_phone',
        'label'         => 'Office phone',
        'country_label' => 'Office country',
        'country'       => 'CA',
        'countries'     => ['CA' => ['Canada', '+1'], 'US' => ['United States', '+1']],
        'value'         => '416 555 0142',
        'class'         => 'max-w-narrow',
      ]],
    ],
    [
      'title'       => 'Error',
      'description' => 'Explain how to correct the number.',
      'items'       => [[
        'name'          => 'contact_phone',
        'country_label' => 'Contact country',
        'value'         => '+60 12 345 6789',
        'error'         => 'Remove +60. The country code is already selected.',
        'class'         => 'max-w-narrow',
      ]],
    ],
    [
      'title'       => 'Disabled',
      'description' => 'Disable both controls while the number is locked.',
      'items'       => [[
        'name'          => 'locked_phone',
        'country_label' => 'Registered country',
        'disabled'      => true,
        'hint'          => 'Contact support to change your registered number.',
        'class'         => 'max-w-narrow',
      ]],
    ],
  ],
  'related'       => ['input', 'select', 'field', 'form'],
  'props'         => [
    ['name', 'string', 'required', 'National number field name.'],
    ['id', 'string', 'name', 'Unique ID. The select adds -country.'],
    ['label', 'string', "'Phone number'", 'Visible label for the number.'],
    ['country', 'string', "'MY'", 'Initial region key.'],
    ['countries', 'array', 'countries.php', 'Nonempty map of region keys to [country name, dial code].'],
    ['country_name', 'string', 'name + _country', 'Field name for the region.'],
    ['country_label', 'string', "'Country or region'", 'Accessible name for the select.'],
    ['value', 'string', "''", 'National number as entered.'],
    ['required', 'bool', 'false', 'Require a number.'],
    ['disabled', 'bool', 'false', 'Disable both controls.'],
    ['hint, error', 'string', "''", 'Help text or validation message.'],
    ['orientation', 'string', "'vertical'", 'vertical, horizontal or responsive inside a Field Group.'],
    ['class', 'string', "''", 'Extra classes on the field.'],
    ['attributes', 'array', '[]', 'Extra tel attributes. Override pattern and data-error together.'],
  ],
];
