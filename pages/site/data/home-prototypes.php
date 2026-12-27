<?php

// Content shared by the home page prototypes, from the Wireland project. Each prototype writes its own headlines.
// Products and treatments come from products.php and treatments.php.
return [
  'proof'      => ['rating' => '4.9', 'reviews' => '500+ Google reviews'],
  'promises'   => [
    'Free online assessment',
    'Reviewed by a doctor within 24 hours',
    'Discreet delivery across Malaysia',
  ],
  'steps'      => [
    [
      'title' => 'Tell us about your hair',
      'text'  => 'Answer a short assessment about your hair, your health and what you want to change.',
    ],
    [
      'title' => 'Get a plan made for you',
      'text'  => 'A doctor reads your answers and recommends treatment that suits you.',
    ],
    [
      'title' => 'Have it delivered',
      'text'  => 'Your treatment arrives at your door in plain packaging, ready for your routine.',
    ],
    [
      'title' => 'Stay supported',
      'text'  => 'Message the same doctor as you go, and adjust the plan when your hair changes.',
    ],
  ],
  // Month => what happens.
  'timeline'   => [
    0  => ['phase' => 'Start', 'text' => 'Your doctor maps where your hair is thinning and sets the plan.'],
    3  => ['phase' => 'Reset', 'text' => 'Some shedding can happen as follicles reset. This is expected.'],
    6  => ['phase' => 'Regrowth', 'text' => 'Fine new hairs start to show in thinning areas.'],
    12 => ['phase' => 'Results', 'text' => 'Hair looks fuller as new hairs grow thicker and longer.'],
  ],
  'treatments' => ['TRT-001', 'TRT-002', 'TRT-003'],
  'products'   => ['PR-001', 'PR-002', 'PR-004', 'PR-023'],
  'doctors'    => [
    [
      'name'  => 'Dr Rujhan Raqibi',
      'role'  => 'Lead Hair Specialist',
      'meta'  => 'MBBS (UM) · Dip. Trichology',
      'photo' => 'images/avatars/dr-rujhan.webp',
      'quote' => 'Most people wait years before they ask. The first answer is usually simpler than they feared.',
    ],
    [
      'name'  => 'Dr Safwan Jamael',
      'role'  => 'Hair and Scalp Doctor',
      'meta'  => 'MD (UKM)',
      'photo' => '',
      'quote' => 'A good plan is one you can still follow in month six.',
    ],
  ],
  'faq'        => [
    [
      'question' => 'Is the assessment really free?',
      'answer'   => 'Yes. You pay nothing to complete it or to have a doctor review it, and you do not have to buy anything.',
    ],
    [
      'question' => 'When will I notice a difference?',
      'answer'   => 'New growth often shows within 4 to 8 months. Hair grows in cycles, so results vary from person to person.',
    ],
    [
      'question' => 'Is it normal to shed more at first?',
      'answer'   => 'Some people do in the first few weeks. If you are unsure about a change, message your doctor.',
    ],
    [
      'question' => 'Do I need an assessment to buy products?',
      'answer'   => 'No. Shampoo, serum and other everyday care can go straight to your cart. Treatment needs a doctor first.',
    ],
    [
      'question' => 'How does my order arrive?',
      'answer'   => 'In 1 to 2 working days, free, in a plain box with nothing on it about hair.',
    ],
  ],
];
