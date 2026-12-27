<?php

// Fields of the checkout form, by section. `error` shows when a field is empty or does not match its pattern.
$states = [
  'Johor', 'Kedah', 'Kelantan', 'Kuala Lumpur', 'Labuan', 'Melaka', 'Negeri Sembilan', 'Pahang', 'Penang', 'Perak',
  'Perlis', 'Putrajaya', 'Sabah', 'Sarawak', 'Selangor', 'Terengganu',
];

return [
  'contact'  => [
    'email' => [
      'label'        => 'Email',
      'type'         => 'email',
      'autocomplete' => 'email',
      'error'        => 'Enter an email address, such as name@example.com.',
    ],
    'phone' => [
      'label'        => 'Phone number',
      'type'         => 'tel',
      'autocomplete' => 'tel',
      'pattern'      => '[0-9+ \-]{9,16}',
      'error'        => 'Enter a phone number, such as 012 345 6789.',
    ],
  ],
  'delivery' => [
    'name'     => ['label' => 'Full name', 'autocomplete' => 'name', 'error' => 'Enter your full name.'],
    'address'  => ['label' => 'Address', 'autocomplete' => 'street-address', 'error' => 'Enter your address.'],
    'postcode' => [
      'label'        => 'Postcode',
      'autocomplete' => 'postal-code',
      'pattern'      => '[0-9]{5}',
      'error'        => 'Enter a postcode with 5 digits.',
    ],
    'city'     => ['label' => 'City', 'autocomplete' => 'address-level2', 'error' => 'Enter your city.'],
    'state'    => [
      'label'        => 'State',
      'autocomplete' => 'address-level1',
      'options'      => array_combine($states, $states),
      'error'        => 'Choose your state.',
    ],
  ],
];
