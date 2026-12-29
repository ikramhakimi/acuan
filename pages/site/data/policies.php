<?php

// The policies at /policies/<slug>, in the order of the footer. Used by the footer and by pages/site/policy.php.
// Mockup copy: the clinic must confirm all of it before launch. Keep delivery and returns in step with data/shop.php.
//
// label:    link text. title is the page heading.
// text:     one or two sentences below the heading.
// sections: title, and text (paragraphs), items (a list below the text) or both.
return [
  'privacy'  => [
    'label'    => 'Privacy policy',
    'title'    => 'Privacy Policy',
    'icon'     => 'lock',
    'text'     => 'What we know about you, who sees it, and how to change or delete it.',
    'sections' => [
      [
        'title' => 'What we collect',
        'text'  => ['We only ask for what we need to care for you and send your orders.'],
        'items' => [
          'Your name, date of birth, email, phone number and delivery address.',
          'Your assessment answers, your messages to our doctor and any photos you send.',
          'Your prescriptions, orders and appointments.',
          'The pages you visit, and what is in your cart.',
        ],
      ],
      [
        'title' => 'How we use it',
        'items' => [
          'A doctor reviews your answers and decides which treatment suits you.',
          'Our team packs your order, sends it and helps when something goes wrong.',
          'We message you about your assessment, your orders and your check-ins.',
          'We send offers and hair care tips only if you choose them. You can unsubscribe any time.',
        ],
      ],
      [
        'title' => 'Who sees it',
        'text'  => [
          'Only our clinical team sees your assessments and prescriptions. We never share or sell them.',
          'Our courier gets your name, phone number and address, but not what is in the box. Our payment partners handle '
            . 'your payment, and we never see your full card number.',
        ],
      ],
      [
        'title' => 'How long we keep it',
        'text'  => [
          'We keep your details for as long as you have an account. When you delete it, your profile, saved answers and '
            . 'preferences are deleted too.',
          'If you order without an account, we keep the details of that order for 7 years.',
          'Medical records we must keep by law are stored securely, and removed when that period ends.',
        ],
      ],
      [
        'title' => 'Your choices',
        'text'  => ['Your details are protected under Malaysia’s Personal Data Protection Act 2010 (PDPA). You can:'],
        'items' => [
          'See and correct your details on your profile page.',
          'Choose which messages you get. Order and delivery updates are always sent.',
          'Download a copy of your data from your profile page.',
          'Delete your account.',
        ],
      ],
      [
        'title' => 'Cookies',
        'text'  => [
          'We use cookies to keep you logged in and to remember your cart. Unfinished assessment answers stay in your own '
            . 'browser until you send them.',
        ],
      ],
    ],
  ],
  'shipping' => [
    'label'    => 'Shipping policy',
    'title'    => 'Shipping Policy',
    'icon'     => 'truck',
    'text'     => 'Free delivery across Malaysia, in a plain box, in 1–2 working days.',
    'sections' => [
      [
        'title' => 'Cost and delivery time',
        'text'  => [
          'Delivery is free on every order. Orders arrive in 1–2 working days.',
          'Working days are Monday to Friday, except public holidays. An order placed on a weekend is packed on the next '
            . 'working day.',
        ],
      ],
      [
        'title' => 'Where we deliver',
        'text'  => [
          'We send orders from our clinic in Cyberjaya to any address in Malaysia. We don’t deliver to other '
            . 'countries yet.',
        ],
      ],
      [
        'title' => 'Discreet packaging',
        'text'  => ['Every order comes in a plain, unmarked box. Nothing on the outside says what is inside.'],
      ],
      [
        'title' => 'Prescription products',
        'text'  => [
          'You can order a prescription product after our doctor has recommended it to you. It then arrives as fast '
            . 'as any other order.',
        ],
      ],
      [
        'title' => 'Track your order',
        'text'  => [
          'The courier and tracking number show with your order in your account as soon as it is on its way.',
          'If you ordered without an account, create one after checkout and your order moves to it.',
        ],
      ],
      [
        'title' => 'Change your address',
        'text'  => [
          'Message us on WhatsApp with your order number before the order is sent. We can’t change the address '
            . 'after that.',
        ],
      ],
      [
        'title' => 'Late, damaged or incorrect',
        'text'  => [
          'If your order has not arrived after 3 working days, message us and we will check with the courier.',
          'If your product arrives damaged or incorrect, contact us within 7 days and we will replace it.',
        ],
      ],
    ],
  ],
  'refund'   => [
    'label'    => 'Cancellation and refund',
    'title'    => 'Cancellation and Refund',
    'icon'     => 'refresh-cw',
    'text'     => 'How to cancel an order, return a product or change a clinic visit.',
    'sections' => [
      [
        'title' => 'Cancel an order',
        'text'  => [
          'You can cancel any order before we send it, and get all of your money back. Message us on WhatsApp with your '
            . 'order number.',
          'If the order is already on its way, you can return it once it arrives.',
        ],
      ],
      [
        'title' => 'Return a product',
        'text'  => ['Unopened products can be returned within 14 days of delivery.'],
        'items' => [
          'Message us on WhatsApp with your order number, and we will arrange the return.',
          'Pack the product with its seal unbroken.',
          'Send it to the address we give you, and keep the receipt from the courier.',
        ],
      ],
      [
        'title' => 'Opened products',
        'text'  => [
          'For your safety and that of other clients, we can’t take back a product that has been opened. If it does not '
            . 'suit you, stop using it and message us. Our team will help you find out why.',
        ],
      ],
      [
        'title' => 'Damaged or incorrect products',
        'text'  => [
          'Contact us within 7 days of delivery and send a photo of what you received. We will replace it at no '
            . 'cost to you.',
        ],
      ],
      [
        'title' => 'When you get your money back',
        'text'  => [
          'We refund you within 7 working days after we cancel the order or receive the return. The money goes back to the '
            . 'card or bank account you paid with.',
          'If you paid with Atome, we tell Atome about the refund. It returns what you have paid so far and cancels the '
            . 'payments that are left.',
        ],
      ],
      [
        'title' => 'Clinic visits',
        'text'  => [
          'Tell us at least 24 hours before your appointment if you need to change or cancel it. There is no charge.',
        ],
      ],
    ],
  ],
  'terms'    => [
    'label'    => 'Terms and conditions',
    'title'    => 'Terms and Conditions',
    'icon'     => 'file-text',
    'text'     => 'What you can expect from us, and what we ask of you, when you use this site.',
    'sections' => [
      [
        'title' => 'About us',
        'text'  => [
          'This site is run by RR Medical Group Sdn Bhd 202401006850 (1552710-H). When you use it or place an '
            . 'order, you agree to these terms.',
        ],
      ],
      [
        'title' => 'Your account',
        'items' => [
          'You must be 18 or older to create an account.',
          'Give us your own details, and keep them up to date.',
          'Keep your password to yourself. Message us if you think someone else has used your account.',
        ],
      ],
      [
        'title' => 'The hair assessment',
        'text'  => [
          'The assessment is free, and you don’t have to buy anything. A doctor reviews your answers and replies '
            . 'within 24 hours.',
          'Answer honestly and completely, because our doctor relies on it. If our doctor asks you a question, please reply '
            . 'within 14 days. After that we close the assessment, and you can start again any time.',
          'The assessment is not for emergencies. If you feel seriously unwell, call 999 or go to the nearest '
            . 'hospital.',
        ],
      ],
      [
        'title' => 'Prescription products',
        'items' => [
          'You can buy one only after our doctor has recommended it to you.',
          'A prescription is valid until the date shown in your account, and you can order one pack at a time.',
          'It is for you alone. Never share it with anyone else.',
          'Tell us if your health changes, or if you start taking another medicine.',
        ],
      ],
      [
        'title' => 'Clinic consultations',
        'text'  => [
          'A consultation at the clinic is a paid service, and we tell you the price before you book. After an assessment '
            . 'and a check-in, our doctor may offer you one for free.',
        ],
      ],
      [
        'title' => 'Prices and payment',
        'text'  => [
          'Prices are in Malaysian ringgit, and delivery is free. You can pay in full by card or online banking, or split '
            . 'the payment with Atome.',
          'If a product sells out or its price was wrong when you ordered, we will contact you before we send '
            . 'anything.',
        ],
      ],
      [
        'title' => 'Results',
        'text'  => [
          'Hair grows in cycles, so results vary from person to person. The photos and reviews on this site don’t '
            . 'promise the same result for you.',
        ],
      ],
      [
        'title' => 'Changes and law',
        'text'  => [
          'We may update these terms, and the date on this page shows when we last did. They follow the laws of '
            . 'Malaysia.',
        ],
      ],
    ],
  ],
];
