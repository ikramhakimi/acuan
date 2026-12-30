<?php

// Sample client: the person who logs in with Google or Apple. Other clients see the same records as a demo on the
// account pages, except the profile. Dates count from today at the clinic, so they never look old.
// He is a man because every prescription product in the catalogue contains finasteride or dutasteride.
// Fake personal data. A doctor must approve the notes, directions and refill rules before any real use.
//
// orders:        newest first. at is the time of date. lines are product ID => quantity. Prices come from the catalogue.
// supply:        product ID => [days left, days in one pack], for products in use.
// assessments:   outcome is a key of SAMPLE_NOTES in account.php. picks are product IDs. reviewed is the closing date of a closed one.
//                question, asked and reply_by are only for one that waits for a reply. reply_by is 14 days after asked.
// prescriptions: valid for 6 months. issued_at is the time of issued. An order after it uses the first pack: see refill.php.
//                refills is how many packs are left before any order made in this session.
// consultation:  a sample for the previews, and the result text of a real one. In Live a check-in creates the offer: see check-in.php.
//                place, at, result and change are for a booking.
//                result is '', 'done' or 'missed'. See consultation.php.
$clinic  = require __DIR__ . '/clinic.php';
$today   = new DateTimeImmutable('today', new DateTimeZone($clinic['timezone']));
$date    = fn (string $change): string => $today->modify($change)->format('j F Y');
$short   = fn (string $change): string => $today->modify($change)->format('j F');
$number  = fn (string $change, string $end): string => 'RR-' . $today->modify($change)->format('ymd') . '-' . $end;
$time    = fn (string $change): int => $today->modify($change)->getTimestamp();
$address = [
  'address'  => '12, Jalan Datuk Sulaiman, Taman Tun Dr Ismail',
  'postcode' => '60000',
  'city'     => 'Kuala Lumpur',
  'state'    => 'Kuala Lumpur',
];

return [
  'profile'       => ['phone' => '012 345 6789', 'birthday' => '14/02/1994'] + $address,
  'month'         => 3,
  'note'          => 'Your scalp is calmer than at the start, and you’re shedding less. Keep the same routine until month 6.',
  'orders'        => [
    [
      'number'   => $number('-1 day', '3816'),
      'date'     => $date('-1 day'),
      'at'       => $time('-1 day'),
      'state'    => 'shipped',
      'arrival'  => 'Arrives ' . $short('+1 day'),
      'tracking' => 'J&T Express, MY48231907',
      'lines'    => ['RR-006' => 1, 'RR-003' => 2],
      'details'  => $address,
    ],
    [
      'number'         => $number('-25 days', '6142'),
      'date'           => $date('-25 days'),
      'at'             => $time('-25 days'),
      'state'          => 'delivered',
      'arrival'        => 'Delivered ' . $short('-23 days'),
      'delivered_at'   => $time('-23 days'),
      'follow_up_days' => 26,
      'tracking'       => 'J&T Express, MY47119352',
      'lines'          => ['RR-001' => 1, 'RR-002' => 1, 'RR-006' => 1],
      'details'        => $address,
    ],
    [
      'number'       => $number('-52 days', '2075'),
      'date'         => $date('-52 days'),
      'at'           => $time('-52 days'),
      'state'        => 'delivered',
      'arrival'      => 'Delivered ' . $short('-51 days'),
      'delivered_at' => $time('-51 days'),
      'tracking'     => 'J&T Express, MY45903418',
      'lines'        => ['RR-001' => 1, 'RR-006' => 1],
      'details'      => $address,
    ],
    [
      'number'       => $number('-81 days', '9254'),
      'date'         => $date('-81 days'),
      'at'           => $time('-81 days'),
      'state'        => 'delivered',
      'arrival'      => 'Delivered ' . $short('-80 days'),
      'delivered_at' => $time('-80 days'),
      'tracking'     => 'J&T Express, MY44672280',
      'lines'        => ['RR-001' => 1, 'RR-002' => 1, 'RR-006' => 1],
      'details'      => $address,
    ],
  ],
  'supply'        => ['RR-001' => [7, 30], 'RR-006' => [7, 30], 'RR-002' => [37, 60]],
  'events'        => [
    [
      'at'    => $time('+1 day'),
      'label' => 'Tomorrow',
      'title' => 'Your order arrives',
      'text'  => 'Finas Blue and Styling Powder, with J&T Express. It comes in a plain box.',
    ],
    [
      'at'    => $time('+3 days'),
      'label' => $short('+3 days'),
      'title' => 'Dr Rujhan checks in',
      'text'  => 'We’ll message you to ask how your scalp feels.',
    ],
    [
      'at'      => $time('+7 days'),
      'label'   => $short('+7 days'),
      'title'   => 'Volumizing Shampoo runs out',
      'text'    => 'Order by ' . order_by_date(7) . ' so the next bottle arrives in time.',
      // Left out once this product is in an order that is on its way.
      'product' => 'RR-001',
    ],
  ],
  'prescriptions' => [
    [
      'number'     => 'RX-2318',
      'product'    => 'RR-006',
      'doctor'     => 'rujhan',
      'issued'     => $date('-82 days'),
      'issued_at'  => $time('-82 days'),
      'until'      => $date('+98 days'),
      'is_valid'   => true,
      'refills'    => 2,
      'directions' => 'One capsule a day, at the same time each day.',
      'assessment' => 'A-1042',
    ],
    [
      'number'     => 'RX-1187',
      'product'    => 'RR-008',
      'doctor'     => 'safwan',
      'issued'     => $date('-300 days'),
      'issued_at'  => $time('-300 days'),
      'until'      => $date('-118 days'),
      'is_valid'   => false,
      'refills'    => 0,
      'directions' => 'One capsule a day, at the same time each day.',
      'assessment' => 'A-0871',
    ],
  ],
  'consultation'  => [
    'number'      => 'C-0318',
    'doctor'      => 'rujhan',
    'assessment'  => 'A-1042',
    'checked_in'  => $date('-5 days'),
    'offered'     => $date('-4 days'),
    'message'     => 'Thank you for your check-in. You told me you’re not sure the treatment is working at the crown. Let’s look at '
      . 'it together and talk about what comes next. A video call works too.',
    'place'       => '',
    'at'          => null,
    'result'      => '',
    'result_note' => 'We looked at your crown together, and the thinning is not spreading. Keep the same care plan, and message us if '
      . 'anything feels wrong.',
    'change'      => null,
  ],
  'assessments'   => [
    [
      'number'       => 'A-1126',
      'outcome'      => 'question',
      'picks'        => [],
      'sent'         => $date('-2 days'),
      'doctor'       => 'rujhan',
      'reviewed'     => '',
      'note'         => '',
      'question'     => 'You told us your scalp feels dry or tight. Did this start after you changed a product, and where do you feel '
        . 'it most? If you can, add a photo of that area in daylight.',
      'asked'        => $date('-1 day'),
      'reply_by'     => $date('+13 days'),
      'prescription' => '',
      'answers'      => [
        'sex'      => ['male'],
        'age'      => ['25-34'],
        'changes'  => ['crown'],
        'duration' => ['6-12m'],
        'progress' => ['stable'],
        'family'   => ['father'],
        'scalp'    => ['dry'],
        'tried'    => ['shampoo', 'finasteride'],
        'health'   => ['none'],
        'goal'     => ['scalp'],
      ],
    ],
    [
      'number'       => 'A-1042',
      'outcome'      => 'plan',
      'picks'        => ['RR-001', 'RR-002'],
      'sent'         => $date('-83 days'),
      'doctor'       => 'rujhan',
      'reviewed'     => $date('-82 days'),
      'note'         => 'Early thinning at the crown, with an oily scalp. Start Finas Blue with the shampoo and Root Activator, and we’ll '
        . 'look at your photos again in month 6.',
      'prescription' => 'RX-2318',
      'answers'      => [
        'sex'      => ['male'],
        'age'      => ['25-34'],
        'changes'  => ['crown', 'shedding'],
        'duration' => ['6-12m'],
        'progress' => ['slow'],
        'family'   => ['father'],
        'scalp'    => ['oily', 'itchy'],
        'tried'    => ['shampoo', 'finasteride'],
        'health'   => ['none'],
        'goal'     => ['regrow'],
      ],
    ],
    [
      'number'       => 'A-0871',
      'outcome'      => 'plan',
      'picks'        => [],
      'sent'         => $date('-301 days'),
      'doctor'       => 'safwan',
      'reviewed'     => $date('-300 days'),
      'note'         => 'Your hairline has moved back a little. Try Finox Red for 6 months, then send us a new assessment.',
      'prescription' => 'RX-1187',
      'answers'      => [
        'sex'      => ['male'],
        'age'      => ['25-34'],
        'changes'  => ['hairline'],
        'duration' => ['under-6m'],
        'progress' => ['slow'],
        'family'   => ['father'],
        'scalp'    => ['oily'],
        'tried'    => ['shampoo'],
        'health'   => ['none'],
        'goal'     => ['slow'],
      ],
    ],
    [
      'number'       => 'A-0714',
      'outcome'      => 'advice',
      'picks'        => [],
      'sent'         => $date('-421 days'),
      'doctor'       => 'safwan',
      'reviewed'     => $date('-420 days'),
      'note'         => 'You told us about round patches and an itchy, sensitive scalp. I can’t judge that from a form. Please come in so we '
        . 'can look closely, and wait with new hair products until then.',
      'prescription' => '',
      'answers'      => [
        'sex'      => ['male'],
        'age'      => ['25-34'],
        'changes'  => ['patches'],
        'duration' => ['under-6m'],
        'progress' => ['fast'],
        'family'   => ['none'],
        'scalp'    => ['itchy', 'sensitive'],
        'tried'    => ['none'],
        'health'   => ['stress'],
        'goal'     => ['explore'],
      ],
    ],
    [
      'number'       => 'A-0562',
      'outcome'      => 'closed',
      'picks'        => [],
      'sent'         => $date('-540 days'),
      'doctor'       => 'rujhan',
      'reviewed'     => $date('-525 days'),
      'note'         => '',
      'prescription' => '',
      'answers'      => [
        'sex'      => ['male'],
        'age'      => ['25-34'],
        'changes'  => ['shedding'],
        'duration' => ['under-6m'],
        'progress' => ['unsure'],
        'scalp'    => ['oily'],
        'tried'    => ['none'],
        'health'   => ['none'],
        'goal'     => ['explore'],
      ],
    ],
  ],
];
