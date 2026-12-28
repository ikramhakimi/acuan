<?php

// Facts every product page shares. From the Wireland project: confirm all of them with the clinic before launch.
return [
  'whatsapp'     => '601116741858',
  'seller'       => 'RR Medical Group Sdn Bhd 202401006850 (1552710-H)',
  'ships_from'   => 'RR Hair Clinic, Cyberjaya',
  // Placeholders, not real facts: both are required on the label. Fill them in per product before launch.
  'registration' => 'NOT000000000K',
  'manufacturer' => 'To be confirmed',
  'assurances'   => [
    ['icon' => 'truck', 'title' => 'Free delivery', 'text' => 'Arrives in 1–2 working days'],
    ['icon' => 'package', 'title' => 'Discreet packaging', 'text' => 'Plain, unmarked box'],
    ['icon' => 'refresh-cw', 'title' => '14-day returns', 'text' => 'On unopened products'],
    ['icon' => 'lock', 'title' => 'Secure checkout', 'text' => 'Pay in full or with Atome'],
  ],
  'returns'      => [
    'Free delivery. Orders arrive in 1–2 working days.',
    'Packed in discreet, unmarked packaging.',
    'Unopened products can be returned within 14 days of delivery. Message us on WhatsApp to arrange a return.',
    'If your product arrives damaged or incorrect, contact us within 7 days and we will replace it.',
  ],
  // Payments without interest through Atome. Set to 0 to hide the line under the price.
  'installments' => 3,
  // Stock at or below this number shows as "Only 4 left".
  'low_stock'    => 5,
  'follow_up'    => [
    'title' => 'Free doctor follow-up',
    'text'  => 'Our doctor and operations team check in on WhatsApp to see how you are getting on. Clinic visits available on request.',
  ],
  'help'         => [
    'title' => 'Questions before you buy?',
    'text'  => 'Message our clinic team on WhatsApp. We can help you choose.',
  ],
  // The MMC number is a placeholder.
  'doctor'       => [
    'name'  => 'Dr Rujhan Raqibi',
    'role'  => 'Lead Hair Specialist · MMC No. 00000',
    'photo' => 'images/avatars/dr-rujhan.webp',
  ],
  // Products that go together, in order of use. A product page shows the first routine with that product in it.
  'routines'     => [
    ['PR-001', 'PR-003', 'PR-010'],
    ['PR-015', 'PR-002', 'PR-004'],
    ['PR-002', 'PR-004', 'PR-005'],
    ['PR-009', 'PR-004', 'PR-015'],
    ['PR-001', 'PR-003', 'PR-011'],
    ['PR-013', 'PR-014', 'PR-016'],
    ['PR-001', 'PR-003', 'PR-017'],
    ['RR-001', 'RR-002', 'RR-003'],
  ],
  // What each ingredient or material is for, by its name in product-details.php.
  'ingredients'  => [
    'Aqua'                    => 'Water, the base of the formula',
    'Cleansing base'          => 'Lifts away oil and dirt',
    'Mild cleansing base'     => 'A softer cleanser for the scalp',
    'Conditioning base'       => 'Smooths and helps detangle',
    'Glycerin'                => 'Helps hold moisture',
    'Panthenol'               => 'Provitamin B5, for softness',
    'Plant oils'              => 'Soften dry lengths',
    'Fragrance'               => 'A light scent',
    'Botanical fragrance'     => 'A light plant-based scent',
    'Silicone bristles'       => 'Soft on the scalp',
    'Polymer handle'          => 'Easy to grip when wet',
    'Polymer'                 => 'Smooth, with rounded teeth',
    'Polyester and polyamide' => 'Microfibre that takes up water quickly',
  ],
  'faqs'         => [
    [
      'question' => 'Can I use it alongside my clinic treatment?',
      'answer'   => 'If you are on a treatment plan, check with your doctor first. They may suggest a specific product to use with it.',
    ],
    [
      'question' => 'How long does delivery take?',
      'answer'   => 'Orders arrive in 1–2 working days. Delivery is free.',
    ],
    [
      'question' => 'Will the parcel show what is inside?',
      'answer'   => 'No. We pack every order in plain, unmarked packaging.',
    ],
    [
      'question' => 'Can I return it if it does not suit me?',
      'answer'   => 'Unopened products can be returned within 14 days of delivery. Message us on WhatsApp to arrange a return.',
    ],
  ],
];
