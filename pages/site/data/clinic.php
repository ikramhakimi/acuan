<?php

// The clinic's contact details, used by the footer and the contact page. From the Wireland project: confirm the address,
// phone number, email and opening hours before launch.
// hours: days are ISO numbers, 1 is Monday. open and close are 24-hour times, and '' means closed.
return [
  'name'       => 'RR HairClinic',
  'address'    => ['C-03-03 Blok C, Tamarind Square,', '63000 Cyberjaya, Selangor'],
  'phone'      => '+6011-1674 1858',
  'phone_href' => 'tel:+601116741858',
  'email'      => 'support@rrhairclinic.com',
  'timezone'   => 'Asia/Kuala_Lumpur',
  'hours'      => [
    ['label' => 'Mon–Fri', 'days' => [1, 2, 3, 4, 5], 'open' => '09:00', 'close' => '18:00', 'value' => '9:00 AM–6:00 PM'],
    ['label' => 'Sat', 'days' => [6], 'open' => '09:00', 'close' => '13:00', 'value' => '9:00 AM–1:00 PM'],
    ['label' => 'Sun', 'days' => [7], 'open' => '', 'close' => '', 'value' => 'Closed'],
  ],
];
