<?php

/**
 * State names, descriptions and result links for the page selected by the router.
 * A long list also has groups, title => state keys. A state without a group stays above them, such as Live.
 */
function preview_states(string $page): array
{
  $excluded = [
    'site/project', 'site/flows', 'site/flow', 'site/home-2', 'site/logout',
  ];
  if (in_array($page, $excluded, true)) {
    return [];
  }

  $state  = fn (string $name, string $text, string $number = ''): array => compact('name', 'text', 'number');
  $states = ['live' => $state('Live', 'What is saved in this session')];

  if (in_array($page, ['site/cart', 'site/checkout', 'site/checkout-payment', 'site/checkout-complete'], true)) {
    $order = fn (string $path, string $name, string $text, string $account = 'guest'): array =>
      compact('path', 'name', 'text', 'account');
    $states += [
      'cart-empty'       => $order('cart', 'Empty Cart', 'A guest without an assessment'),
      'cart-picks'       => $order('cart', "Empty Cart, Doctor's Picks", 'Care plan ready, nothing added yet', 'plan'),
      'cart-products'    => $order('cart', 'Cart with Products', 'Two products, as a guest'),
      'cart-rx'          => $order(
        'cart', 'Cart with a Prescription', 'A prescription product, one pack at most', 'checkin-approved'
      ),
      'cart-rx-refused'  => $order(
        'cart', 'Prescription Not Approved', 'Taken out of the cart, with the reason', 'checkin-held'
      ),
      'cart-removed'     => $order('cart', 'Product Removed', 'With the option to undo'),
      'cart-error'       => $order('cart', 'Cart with an Error', 'More than we have in stock'),
      'checkout-guest'   => $order('checkout', 'Checkout, Guest', 'Empty form'),
      'checkout-account' => $order('checkout', 'Checkout, Logged In', 'Details filled in', 'checkin-approved'),
      'checkout-errors'  => $order('checkout', 'Checkout with Errors', 'Every field is wrong'),
      'payment-atome'    => $order('checkout/payment', 'Pay with Atome', 'Payment schedule'),
      'payment-card'     => $order('checkout/payment', 'Pay by Card or Bank', 'Full amount today'),
      'complete-guest'   => $order('checkout/complete', 'Order Placed, Guest', 'Can create an account'),
      'complete-account' => $order('checkout/complete', 'Order Placed, Logged In', 'Can open their orders', 'ordered'),
    ];

    $groups = [
      'Cart'                 => ['cart-empty', 'cart-picks', 'cart-products', 'cart-rx', 'cart-rx-refused', 'cart-removed', 'cart-error'],
      'Checkout and Payment' => ['checkout-guest', 'checkout-account', 'checkout-errors', 'payment-atome', 'payment-card'],
      'Order Placed'         => ['complete-guest', 'complete-account'],
    ];

    return ['title' => 'Cart and checkout', 'result' => false, 'states' => $states, 'groups' => $groups];
  }

  if (in_array($page, ['site/assessment-quiz', 'site/assessment-quiz-register', 'site/assessment-quiz-complete'], true)) {
    $step = fn (string $path, string $name, string $text, string $account = 'guest'): array =>
      compact('path', 'name', 'text', 'account') + ['assessment' => true];
    $states += [
      'quiz-first'    => $step('assessment-quiz', 'First Question', 'Nothing answered yet') + ['question' => 1],
      'quiz-half'     => $step('assessment-quiz', 'Halfway', 'Question 6 of 10') + ['question' => 6],
      'quiz-last'     => $step('assessment-quiz', 'Last Question', 'Question 10 of 10') + ['question' => 10],
      'quiz-product'  => $step(
        'assessment-quiz', 'Last Question, for a Product', 'Asked about Finox Pro'
      ) + ['question' => 10, 'product' => 'RR-012'],
      'quiz-sent'     => $step('assessment-quiz', 'Already Sent', 'Answers are with our doctor', 'pending'),
      'quiz-reviewed' => $step('assessment-quiz', 'Already Reviewed', 'Asks before starting again', 'plan'),
      'send-guest'    => $step('assessment-quiz-register', 'Send Answers, Guest', 'Creates an account first'),
      'send-account'  => $step('assessment-quiz-register', 'Send Answers, Logged In', 'Only confirms', 'new'),
      'send-product'  => $step(
        'assessment-quiz-register', 'Send Answers, for a Product', 'Asked about Finox Pro, as a guest'
      ) + ['product' => 'RR-012'],
      'sent'          => $step('assessment-quiz-complete', 'Assessment Sent', 'What happens next', 'pending'),
    ];

    return ['title' => 'Assessment', 'result' => false, 'states' => $states];
  }

  $form   = fn (string $name, string $text): array => compact('name', 'text') + ['account' => 'guest'];
  $titles = [
    'site/login'           => 'Log in',
    'site/register'        => 'Register',
    'site/forgot-password' => 'Forgot password',
  ];
  if (isset($titles[$page])) {
    $reset = $page === 'site/forgot-password';
    $states += [
      'form-empty'  => $form('Empty Form', 'Nothing filled in'),
      'form-errors' => $form('With Errors', $reset ? 'The email is wrong' : 'Every field is wrong'),
    ];
    if ($reset) {
      $states['email-sent'] = $form('Email Sent', 'Check your email');
    }

    return ['title' => $titles[$page], 'result' => false, 'states' => $states];
  }

  if (strpos($page, 'site/account') !== 0) {
    $states += [
      'guest'     => $state('Guest', 'Logged out, with an empty cart'),
      'logged-in' => $state('Logged In', 'A client with an account'),
      'cart'      => $state('Items in Cart', 'Two products ready to buy'),
    ];

    if ($page === 'site/contact') {
      $states += [
        'contact-doctor' => $form('Doctor Chosen', 'From Ask Dr on the doctors page') + ['doctor' => 'rujhan'],
        'contact-errors' => $form('With Errors', 'Every required field is wrong'),
        'contact-sent'   => $form('Message Sent', 'Confirmation in place of the form'),
      ];

      return ['title' => 'Contact', 'result' => false, 'states' => $states];
    }

    if ($page === 'site/shop' || $page === 'site/product') {
      $is_product = $page === 'site/product';
      if ($is_product) {
        $product = fn (string $id, string $name, string $text): array =>
          compact('id', 'name', 'text') + ['account' => 'guest'];
        $states += [
          'in-stock' => $product('RR-001', 'In Stock', 'Ready to buy'),
          'sold-out' => $product('RR-001', 'Sold Out', 'None left'),
          'rx'       => $product('RR-006', 'Needs a Prescription', 'A doctor must review first'),
        ];
      }

      $target = $is_product ? ['id' => 'RR-012'] : [];
      $states += [
        'pending'        => $state('With Our Doctor', 'Answers sent, no decision yet', 'A-1042') + $target,
        'question'       => $state('Doctor Has a Question', "Waiting for the client's reply", 'A-1126') + $target,
        'rx-recommended' => $state('Rx Recommended', 'The product they asked about', 'A-1042') + $target,
        'rx-ordered'     => $state('Rx Ordered', 'The recommended pack is paid', 'A-1042') + $target,
        'rx-alternative' => $state('Another Rx Fits Better', 'Finox Red instead of Finox Pro', 'A-1042') + $target,
        'rx-talk'        => $state('Rx Needs a Talk', 'The doctor asks more first', 'A-1042') + $target,
      ];
      if ($is_product) {
        $refill  = ['id' => 'RR-006'];
        $states += [
          'using'            => $state('Active Prescription', 'Check in before the next pack', 'A-1042') + $refill,
          'checkin-refill'   => $state('Refill Requested', 'No problems, waiting for approval', 'A-1042') + $refill,
          'checkin-approved' => $state('Refill Approved', 'Can order one pack now', 'A-1042') + $refill,
          'checkin-held'     => $state('Refill on Hold', 'A side effect after the request', 'A-1042') + $refill,
        ];
        $states['rx-sold-out'] = $product('RR-012', 'Rx Sold Out', 'None left');
      }

      $groups = $is_product ? [
        'Visitor'           => ['guest', 'logged-in', 'cart'],
        'Availability'      => ['in-stock', 'sold-out', 'rx', 'rx-sold-out'],
        'Assessment and Rx' => [
          'pending', 'question', 'rx-recommended', 'rx-ordered', 'rx-alternative', 'rx-talk', 'using',
          'checkin-refill', 'checkin-approved', 'checkin-held',
        ],
      ] : [];

      return [
        'title'  => $is_product ? 'Product' : 'Shop',
        'result' => false,
        'states' => $states,
        'groups' => $groups,
      ];
    }

    return ['title' => 'General', 'result' => false, 'states' => $states];
  }

  $consultations = [
    'consult-offer'  => $state('Consultation Offered', 'Free, no time chosen yet', 'A-1042'),
    'consult-booked' => $state('Consultation Booked', 'At the clinic', 'A-1042'),
    'consult-video'  => $state('Video Call Booked', 'The link comes on WhatsApp', 'A-1042'),
    'consult-change' => $state('Change Requested', 'Waiting for our clinic team', 'A-1042'),
    'consult-done'   => $state('Consultation Done', "With the doctor's result", 'A-1042'),
    'consult-missed' => $state('Consultation Missed', 'Can book again, still free', 'A-1042'),
  ];
  // The results of a check-in. The page of the check-in lists them too, after its forms.
  $check_ins = [
    'checkin-doctor'         => $state('Check-in with Doctor', 'A side effect, refill request kept', 'A-1042'),
    'checkin-answer'         => $state('Doctor Answered', 'Stop for now, free consultation offered', 'A-1042'),
    'checkin-stopped'        => $state('Doctor Answered, No Offer', 'The client stopped using it', 'A-1042'),
    'checkin-refill'         => $state('Refill Requested', 'No problems, waiting for approval', 'A-1042'),
    'checkin-approved'       => $state('Refill Approved', 'Can order one pack now', 'A-1042'),
    'checkin-ordered'        => $state('Refill Ordered', 'The approval is used, a new check-in comes next', 'A-1042'),
    'checkin-held'           => $state('Refill on Hold', 'A side effect after the request', 'A-1042'),
    'checkin-done'           => $state('Check-in Done', 'Shampoo, going well', 'A-1042'),
    'checkin-little'         => $state('Little Progress', 'Shampoo, free assessment offered', 'A-1042'),
    'checkin-concern-sent'   => $state('Problem Sent', 'A new round, with our doctor', 'A-1042'),
    'checkin-concern-answer' => $state('Problem Answered', 'Shown on the assessment too', 'A-1042'),
  ];
  if ($page === 'site/account-consultation') {
    $states += ['new' => $state('New Client', 'No consultation offered yet')] + $consultations + [
      'checkin-answer'         => $check_ins['checkin-answer'],
      'checkin-held'           => $check_ins['checkin-held'],
      'checkin-concern-answer' => $check_ins['checkin-concern-answer'],
      'consult-errors'         => $state('With Errors', 'Nothing chosen') + ['account' => 'consult-offer'],
    ];

    return ['title' => 'Consultation', 'result' => false, 'states' => $states];
  }

  if ($page === 'site/account-checkin') {
    $step   = fn (string $name, string $text): array => compact('name', 'text') + ['account' => 'refill'];
    $states += [
      'new'                  => $state('Nothing to Check In', 'No delivered products yet'),
      'checkin-choose'       => $step('Choose a Check-in', 'Progress or a problem'),
      'checkin-progress'     => $step('Progress, Photos', 'Step 1 of 6'),
      'checkin-last'         => $step('Progress, Last Step', 'Step 6 of 6'),
      'checkin-concern'      => $step('Problem, First Step', 'Step 1 of 4'),
      'checkin-concern-last' => $step('Problem, Last Step', 'Step 4 of 4'),
      'checkin-errors'       => $step('With Errors', 'A wrong photo and a missing answer'),
    ] + $check_ins;

    $groups = [
      'Form'   => [
        'new', 'checkin-choose', 'checkin-progress', 'checkin-last', 'checkin-concern', 'checkin-concern-last', 'checkin-errors',
      ],
      'Result' => array_keys($check_ins),
    ];

    return ['title' => 'Check-in', 'result' => false, 'states' => $states, 'groups' => $groups];
  }

  if ($page === 'site/account-renewal') {
    $step   = fn (string $name, string $text): array => compact('name', 'text') + ['account' => 'expired'];
    $states += [
      'new'             => $state('Nothing to Renew', 'No prescription that ended'),
      'renew-photos'    => $step('Photos', 'Step 1 of 6'),
      'renew-questions' => $step('Questions', 'Step 2 of 6'),
      'renew-last'      => $step('Last Step', 'Step 6 of 6'),
      'renew-check-in'  => $step('After a Check-in', 'Only the health question'),
      'renew-errors'    => $step('With Errors', 'A wrong photo and a missing answer'),
      'renew-sent'      => $state('Renewal Sent', 'With our doctor'),
    ];

    return ['title' => 'Renewal', 'result' => false, 'states' => $states];
  }

  $renewals = [
    'renew-sent'   => $state('Renewal Sent', 'With our doctor', 'A-1042'),
    'renew-done'   => $state('Prescription Renewed', 'Can order again', 'A-1042'),
    'renew-advice' => $state('Renewal, Doctor’s Advice', 'Not renewed, talk to us instead', 'A-1042'),
  ];

  $follow_ups = [
    'follow-retry'   => $state('Follow-up, No Reply Yet', 'We messaged, and will try again', 'A-1042'),
    'follow-doctor'  => $state('Follow-up with Doctor', 'A problem from the check-in', 'A-1042'),
    'follow-done'    => $state('Follow-up Done', 'Going well, can order again', 'A-1042'),
    'follow-closed'  => $state('Follow-up Closed', 'No reply after three messages', 'A-1042'),
    'follow-stopped' => $state('Treatment Stopped', 'The client chose to stop', 'A-1042'),
  ];

  $result  = $page === 'site/account-assessment';
  $profile = $page === 'site/account-profile';
  if (!$result) {
    $states['new'] = $state('New Client', 'No assessment or orders yet');
  }

  $states += [
    'pending'        => $state('With Our Doctor', 'Assessment sent, no answer yet', 'A-1042'),
    'question'       => $state('Doctor Has a Question', "Waiting for the client's reply", 'A-1126'),
    'plan'           => $state('Care Plan Ready', 'Products and a prescription, nothing ordered', 'A-1042'),
    'advice'         => $state("Doctor's Advice", 'No products, a clinic visit instead', 'A-0714'),
    'rx-recommended' => $state('Rx Recommended', 'The product they asked about', 'A-1042'),
    'rx-ordered'     => $state('Rx Ordered', 'The recommended pack is paid', 'A-1042'),
    'rx-alternative' => $state('Another Rx Fits Better', 'Finox Red instead of Finox Pro', 'A-1042'),
    'rx-talk'        => $state('Rx Needs a Talk', "Doctor's advice, no products", 'A-1042'),
    'closed'         => $state('Assessment Closed', 'No reply within 14 days', 'A-0562'),
    'ordered'        => $state('Order Placed', 'Paid, not shipped yet', 'A-1042'),
    'shipped'        => $state('On Its Way', 'Shipped, with tracking', 'A-1042'),
    'using'          => $state('On Treatment', 'Delivered, follow-up soon', 'A-1042'),
    'refill'         => $state('Refill Due', '7 days left, follow-up today', 'A-1042'),
  ] + $follow_ups + $check_ins + [
    'expired'        => $state('Prescription Expired', 'A new review is needed to order', 'A-1042'),
  ] + $renewals + $consultations;

  if ($profile) {
    $states['saved']  = $state('Saved', 'Personal Details saved');
    $states['errors'] = $state('With Errors', 'Every field in Personal Details is wrong');
  }

  $groups = [
    'Assessment'           => ['new', 'pending', 'question', 'plan', 'advice', 'closed'],
    'Rx'                   => ['rx-recommended', 'rx-ordered', 'rx-alternative', 'rx-talk'],
    'Orders and Treatment' => array_merge(
      ['ordered', 'shipped', 'using', 'refill', 'expired'],
      array_keys($renewals)
    ),
    'Follow-up'            => array_keys($follow_ups),
    'Check-in'             => array_keys($check_ins),
    'Consultation'         => array_keys($consultations),
  ];

  return [
    'title'  => $profile ? 'Profile' : 'Client journey',
    'result' => $result,
    'states' => $states,
    'groups' => $groups,
  ];
}

/** A request-local session. Only the chosen assessment and order are visible, even on pages showing demo records. */
function preview_session(string $key, array $state): array
{
  if (!empty($state['assessment'])) {
    $account = $state['account'];
    $client  = $account === 'guest' ? [] : preview_states('site/account')['states'][$account];
    return preview_session($account, $client) + ['cart' => []];
  }

  if (isset($state['path'])) {
    return preview_order_session($key, $state['account']);
  }

  $records = [
    'profile'       => [],
    'month'         => null,
    'note'          => '',
    'orders'        => [],
    'supply'        => [],
    'events'        => [],
    'prescriptions' => [],
    'assessments'   => [],
  ];

  if ($key === 'guest' || $key === 'cart' || ($state['account'] ?? '') === 'guest') {
    $cart    = $key === 'cart' ? ['RR-001' => 1, 'RR-002' => 1] : [];
    $session = ['cart' => $cart, 'preview_records' => $records];
    if ($key === 'sold-out' || $key === 'rx-sold-out') {
      $session['preview_stock'] = [$state['id'] => 0];
    } elseif ($key === 'email-sent') {
      $session['password_reset_email'] = SAMPLE_EMAIL;
    } elseif ($key === 'contact-sent') {
      $session['contact'] = ['name' => SAMPLE_NAME, 'email' => SAMPLE_EMAIL];
    }

    return $session;
  }

  $sample      = require __DIR__ . '/account-sample.php';
  $assessments = array_column($sample['assessments'], null, 'number');
  $rx          = array_column($sample['prescriptions'], null, 'number')['RX-2318'];

  $has_consultation = strpos($key, 'consult-') === 0;
  $has_follow_up    = strpos($key, 'follow-') === 0;
  $has_check_in     = strpos($key, 'checkin-') === 0;
  $has_ended        = $key === 'expired' || strpos($key, 'renew-') === 0;
  $treatment_keys   = ['ordered', 'shipped', 'using', 'refill', 'expired', 'saved', 'errors', 'logged-in'];
  if ($has_consultation || $has_follow_up || $has_check_in || $has_ended || in_array($key, $treatment_keys, true)) {
    $session = [
      'account'         => $sample['profile'] + [
        'id'            => SAMPLE_EMAIL,
        'name'          => SAMPLE_NAME,
        'email'         => SAMPLE_EMAIL,
        'notifications' => NOTIFICATION_DEFAULTS,
      ],
      'preview_records' => preview_order_records($key, $sample, $assessments['A-1042'], $rx) + $records,
    ];
    if ($key === 'saved') {
      $session['profile_saved'] = 'details';
    } elseif ($has_consultation) {
      $session['preview_records']['consultation'] = preview_consultation($key, $sample['consultation']);
    } elseif ($has_check_in) {
      $session += preview_check_in($key, $session['preview_records']);
    } elseif ($has_follow_up || $has_ended) {
      $order    = $session['preview_records']['orders'][0];
      $outcomes = $has_ended
        ? ['RR-001' => 'closed', 'RR-006' => 'renew']
        : array_fill_keys(array_keys($order['lines']), substr($key, strlen('follow-')));

      $session['follow_ups'][follow_up_key($order)] = array_map(
        fn (string $outcome): array => ['outcome' => $outcome],
        $outcomes
      );
      $session += $has_ended ? preview_renewal($key, $rx) : [];
    }

    return $session;
  }

  // The assessment belongs to the session, as it would for a new client in Live.
  $account = [
    'id'            => 'danial.lee@example.com',
    'name'          => 'Danial Lee',
    'email'         => 'danial.lee@example.com',
    'phone'         => '012 000 1234',
    'birthday'      => '',
    'address'       => '',
    'postcode'      => '',
    'city'          => '',
    'state'         => '',
    'notifications' => NOTIFICATION_DEFAULTS,
  ];

  if ($key === 'new') {
    return ['account' => $account, 'preview_records' => $records];
  }

  $now        = time();
  $days_ago   = ['pending' => 0, 'closed' => REPLY_DAYS + 2][$key] ?? 1;
  $assessment = [
    'number'  => $state['number'],
    'answers' => $assessments[$state['number']]['answers'],
    'sent_at' => $now - $days_ago * 86400,
  ];
  if (strpos($key, 'rx-') === 0) {
    // Without an outcome, rx_decision() decides from these answers, as in Live.
    $assessment['product'] = 'RR-012';
  } elseif ($key !== 'pending') {
    $assessment['outcome'] = $key;
  }

  if ($key === 'question') {
    // The question in SAMPLE_NOTES asks about a recent illness.
    $assessment['answers']['health'] = ['illness'];
  } elseif ($key === 'rx-alternative') {
    $assessment['answers']['tried'] = ['shampoo'];
  } elseif ($key === 'rx-talk') {
    $assessment['answers']['health'] = ['pressure'];
  } elseif ($key === 'closed') {
    $assessment['reviewed'] = clinic_date('j F Y', $now - 86400);
  } elseif ($key === 'plan') {
    $rx['issued_at']             = $now;
    $rx['issued']                = clinic_date('j F Y', $now);
    $rx['until']                 = clinic_date('j F Y', $now + 180 * 86400);
    $records['prescriptions'][]  = $rx;
    $assessment['prescription']  = $rx['number'];
    $assessment['reviewed']      = $rx['issued'];
  }

  $session = ['account' => $account, 'assessment' => $assessment, 'preview_records' => $records];
  if ($key === 'rx-ordered') {
    $order = [
      'number'   => 'RR-' . clinic_date('ymd', $now) . '-6142',
      'date'     => clinic_date('j F Y', $now),
      'state'    => 'ordered',
      'arrival'  => 'Arrives in 1–2 working days',
      'tracking' => '',
      'lines'    => [$assessment['product'] => 1],
      'details'  => $sample['orders'][0]['details'] + [
        'name'    => $account['name'],
        'email'   => $account['email'],
        'phone'   => $account['phone'],
        'payment' => 'card',
      ],
    ];
    $session['order']  = preview_confirmation_order($order, $account['id']);
    $session['orders'] = [$session['order']];
  }

  return $session;
}

/** The renewal of the expired prescription in one state, or the check-in before it. */
function preview_renewal(string $key, array $rx): array
{
  if ($key === 'renew-check-in') {
    $answers = ['usage' => ['directed'], 'change' => ['better'], 'shedding' => ['less'], 'side_effects' => ['none']];

    return ['check_ins' => [$rx['assessment'] => [preview_check_in_record($rx['product'], '', $answers, 5 * 86400)]]];
  }

  if (!in_array($key, ['renew-sent', 'renew-done', 'renew-advice'], true)) {
    return [];
  }

  $round = [
    'reason'       => 'renewal',
    'sent_at'      => $key === 'renew-sent' ? time() : time() - 86400,
    'answers'      => [
      'usage'        => ['directed'],
      'change'       => ['better'],
      'shedding'     => ['less'],
      'side_effects' => [$key === 'renew-advice' ? 'mood' : 'none'],
      'health'       => ['none'],
    ],
    'photos'       => count(RENEWAL_PHOTOS),
    'check_in_at'  => null,
    'prescription' => $rx['number'],
    'product'      => $rx['product'],
    'doctor'       => $rx['doctor'],
    'directions'   => $rx['directions'],
    'new_number'   => 'RX-4176',
  ];

  return ['rounds' => [$rx['assessment'] => [$round]]];
}

/** One check-in, sent some seconds ago, in the shape of data/check-in.php. */
function preview_check_in_record(string $product_id, string $order, array $answers, int $age, string $message = ''): array
{
  return [
    'id'      => 'preview',
    'type'    => $message === '' ? 'progress' : 'concern',
    'order'   => $order,
    'product' => $product_id,
    'sent_at' => time() - $age,
    'answers' => $answers,
    'photos'  => 3,
    'message' => $message,
    'offer'   => '',
  ];
}

/** The result of a check-in, or nothing for the states of its form. */
function preview_check_in(string $key, array $records): array
{
  $good    = ['usage' => ['directed'], 'change' => ['better'], 'shedding' => ['less'], 'side_effects' => ['none']];
  $samples = [
    'checkin-doctor'         => ['RR-006', ['refill' => ['yes'], 'side_effects' => ['mood']] + $good],
    'checkin-answer'         => ['RR-006', ['refill' => ['no'], 'side_effects' => ['mood']] + $good],
    'checkin-stopped'        => ['RR-006', ['usage' => ['stopped'], 'refill' => ['no']] + $good],
    'checkin-refill'         => ['RR-006', ['refill' => ['yes']] + $good],
    'checkin-approved'       => ['RR-006', ['refill' => ['yes']] + $good],
    'checkin-ordered'        => ['RR-006', ['refill' => ['yes']] + $good],
    'checkin-held'           => ['RR-006', ['refill' => ['yes']] + $good],
    'checkin-done'           => ['RR-001', $good],
    'checkin-little'         => ['RR-001', ['change' => ['same']] + $good],
    'checkin-concern-sent'   => ['RR-006', ['problem' => ['scalp'], 'started' => ['week']]],
    'checkin-concern-answer' => ['RR-006', ['problem' => ['scalp'], 'started' => ['week']]],
  ];
  if (!isset($samples[$key])) {
    return [];
  }

  [$product_id, $answers] = $samples[$key];

  $order      = follow_up_key($records['orders'][0]);
  $assessment = $records['assessments'][0];
  $is_new     = in_array($key, ['checkin-doctor', 'checkin-refill', 'checkin-concern-sent'], true);
  $message    = strpos($key, 'checkin-concern-') === 0 ? 'My scalp has been red and itchy for three days, mostly at the crown.' : '';
  $check_in   = preview_check_in_record($product_id, $order, $answers, $is_new ? 0 : 3600, $message);
  $follow_up  = ['outcome' => in_array($key, ['checkin-done', 'checkin-little'], true) ? 'done' : 'doctor'];

  if (in_array($key, ['checkin-answer', 'checkin-concern-answer'], true)) {
    $check_in['offer'] = 'C-0318';
  }
  if (($answers['refill'] ?? []) === ['yes']) {
    $follow_up['refill_requested_at'] = $check_in['sent_at'];
  }

  $check_ins = [$check_in];
  if ($key === 'checkin-held') {
    // The client asked first, and reported a side effect later.
    $check_ins[0]['sent_at']         -= 86400;
    $follow_up['refill_requested_at'] = $check_ins[0]['sent_at'];
    $check_ins[]                      = preview_check_in_record(
      $product_id,
      $order,
      ['refill' => ['no'], 'side_effects' => ['mood']] + $good,
      3600
    );
    $check_ins[1]['id']               = 'preview-problem';
    $check_ins[1]['offer']            = 'C-0318';
  }

  $orders = [];
  if ($key === 'checkin-ordered') {
    $orders[] = preview_confirmation_order([
      'number'   => 'RR-' . clinic_date('ymd', time()) . '-6142',
      'date'     => clinic_date('j F Y', time()),
      'state'    => 'ordered',
      'arrival'  => 'Arrives in 1–2 working days',
      'tracking' => '',
      'lines'    => [$product_id => 1],
      'details'  => $records['orders'][0]['details'],
    ], SAMPLE_EMAIL);
  }

  return [
    'orders'     => $orders,
    'check_ins'  => [$assessment['number'] => $check_ins],
    'follow_ups' => [$order => [$product_id => $follow_up]],
    'rounds'     => $message === '' ? [] : [$assessment['number'] => [[
      'reason'       => 'concern',
      'sent_at'      => $check_in['sent_at'],
      'answers'      => [],
      'photos'       => 0,
      'check_in_at'  => null,
      'prescription' => '',
      'product'      => $product_id,
      'doctor'       => $assessment['doctor'],
      'directions'   => '',
      'new_number'   => '',
      'concerns'     => [$check_in],
    ]]],
  ];
}

/** The sample offer in one state. The check-in and the offer are always earlier than a consultation in the past. */
function preview_consultation(string $key, array $offer): array
{
  $doctor  = (require __DIR__ . '/doctors.php')[$offer['doctor']];
  $days    = consultation_days($doctor, 2);
  $is_over = $key === 'consult-done' || $key === 'consult-missed';

  if ($key === 'consult-offer' || $key === 'consult-errors') {
    return $offer;
  }

  $offer['place'] = $key === 'consult-video' ? 'video' : 'clinic';
  $offer['at']    = consultation_at($is_over ? consultation_days($doctor, 1, '-1 day')[0] : $days[0], '10:00');
  if ($is_over) {
    $offer['result'] = $key === 'consult-done' ? 'done' : 'missed';
  } elseif ($key === 'consult-change') {
    $offer['change'] = ['place' => 'clinic', 'at' => consultation_at($days[1], '14:30'), 'sent_at' => time()];
  }

  return $offer;
}

/** Use the same client and records as the account links, without opening or changing a live cart. */
function preview_order_session(string $key, string $account): array
{
  if ($account !== 'guest') {
    $session         = preview_session($account, preview_states('site/account')['states'][$account]);
    $session['cart'] = [];

    if (in_array($account, ['checkin-approved', 'checkin-held'], true)) {
      $session['cart'] = ['RR-001' => 1, 'RR-006' => 1];
    } elseif ($account === 'ordered') {
      $order = $session['preview_records']['orders'][0];
      $order['details'] += [
        'name'    => $session['account']['name'],
        'email'   => $session['account']['email'],
        'phone'   => $session['account']['phone'],
        'payment' => 'atome',
      ];
      $session['order'] = preview_confirmation_order($order, $session['account']['id']);
    }

    return $session;
  }

  $session = preview_session($key === 'cart-empty' ? 'guest' : 'cart', []);
  if ($key === 'cart-removed' || $key === 'cart-error') {
    $session['cart'] = ['RR-001' => 1];
    if ($key === 'cart-removed') {
      $session['cart_removed'] = ['id' => 'RR-002', 'quantity' => 1];
    }
  }

  if (!in_array($key, ['payment-atome', 'payment-card', 'complete-guest'], true)) {
    return $session;
  }

  $details = [
    'email'    => 'danial.lee@example.com',
    'phone'    => '012 000 1234',
    'name'     => 'Danial Lee',
    'address'  => '18, Jalan Contoh 3',
    'postcode' => '47301',
    'city'     => 'Petaling Jaya',
    'state'    => 'Selangor',
    'payment'  => $key === 'payment-card' ? 'card' : 'atome',
  ];
  if ($key === 'complete-guest') {
    $now   = time();
    $order = [
      'number'   => 'RR-' . clinic_date('ymd', $now) . '-6142',
      'date'     => clinic_date('j F Y', $now),
      'state'    => 'ordered',
      'arrival'  => 'Arrives in 1–2 working days',
      'tracking' => '',
      'lines'    => $session['cart'],
      'details'  => $details,
    ];
    $session['order'] = preview_confirmation_order($order, '');
    $session['cart']  = [];
  } else {
    $session['checkout'] = $details;
  }

  return $session;
}

/** Expand the sample quantities into the priced lines and total that place_order() stores for confirmation. */
function preview_confirmation_order(array $order, string $account_id): array
{
  $products = shop_products();
  $lines    = [];
  foreach ($order['lines'] as $id => $quantity) {
    $product = $products[$id];
    $lines[] = ['product' => $product, 'quantity' => $quantity, 'amount' => $product['price'] * $quantity];
  }

  $order['at']         = time();
  $order['lines']      = $lines;
  $order['total']      = array_sum(array_column($lines, 'amount'));
  $order['account_id'] = $account_id;

  return $order;
}

/** The order, its care plan and prescription share a timeline. Profile notices and Logged In default to On Treatment. */
function preview_order_records(string $key, array $sample, array $plan, array $rx): array
{
  // Every state of a renewal starts from the expired prescription. Once it is sent, there is no reminder to renew.
  $is_sent = in_array($key, ['renew-sent', 'renew-done', 'renew-advice'], true);
  $key     = strpos($key, 'renew-') === 0 ? 'expired' : $key;

  // Days since the order, which arrives on day 2. The first follow-up is due 23 days after that.
  $ages      = [
    'ordered'        => 0,
    'shipped'        => 1,
    'refill'         => 25,
    'follow-doctor'  => 26,
    'follow-done'    => 26,
    'follow-retry'   => 27,
    'follow-closed'  => 32,
    'follow-stopped' => 32,
    'expired'        => 200,
  ];
  $age       = $ages[$key] ?? (strpos($key, 'checkin-') === 0 ? 25 : 12);
  $ordered   = time() - $age * 86400;
  $delivered = $ordered + 2 * 86400;
  $expired   = $key === 'expired';

  $plan['sent']     = clinic_date('j F Y', $ordered - 2 * 86400);
  $plan['reviewed'] = clinic_date('j F Y', $ordered - 86400);
  $rx['issued']     = $plan['reviewed'];
  $rx['issued_at']  = $ordered - 86400;
  $rx['until']      = clinic_date('j F Y', $ordered + 179 * 86400);
  $rx['is_valid']   = !$expired;
  $rx['refills']    = $expired ? 0 : $rx['refills'];

  $order = [
    'number'   => 'RR-' . clinic_date('ymd', $ordered) . '-3816',
    'date'     => clinic_date('j F Y', $ordered),
    'at'       => $ordered,
    'state'    => $age < 2 ? $key : 'delivered',
    'arrival'  => 'Arrives ' . clinic_date('j F', $delivered),
    'tracking' => $key === 'ordered' ? '' : $sample['orders'][0]['tracking'],
    'lines'    => ['RR-001' => 1, 'RR-006' => 1],
    'details'  => $sample['orders'][0]['details'],
  ];

  $records = [
    'profile'       => $sample['profile'],
    'assessments'   => [$plan],
    'prescriptions' => [$rx],
    'orders'        => [$order],
  ];
  if ($order['state'] !== 'delivered') {
    $records['events'][] = [
      'at'    => $delivered,
      'label' => clinic_date('j F', $delivered),
      'title' => 'Your order arrives',
      'text'  => 'It comes in a plain box.',
    ];

    return $records;
  }

  $records['orders'][0]['arrival']      = 'Delivered ' . clinic_date('j F', $delivered);
  $records['orders'][0]['delivered_at'] = $delivered;
  // Someone who stopped has no month of treatment, supply or advice to keep going.
  if (!$expired && $key !== 'follow-stopped') {
    $left              = 30 - ($age - 2);
    $records['month']  = 1;
    $records['note']   = 'This is your first month, so give it time. Use everything each day, '
      . 'and message us if anything feels wrong.';
    $records['supply'] = ['RR-001' => [$left, 30], 'RR-006' => [$left, 30]];
  }
  if ($key === 'refill') {
    $records['events'][] = $sample['events'][2];
  } elseif ($expired && !$is_sent) {
    $records['events'][] = [
      'at'    => time(),
      'label' => 'Now',
      'title' => 'Renew your prescription',
      'text'  => 'Your Finas Blue prescription expired on ' . $rx['until'] . '. '
        . 'Renew it in Prescriptions before you order again.',
    ];
  }

  return $records;
}
