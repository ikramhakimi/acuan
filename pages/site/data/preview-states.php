<?php

/** State names, descriptions and result links for the page selected by the router. */
function preview_states(string $page): array
{
  $excluded = [
    'site/project', 'site/flows', 'site/flow', 'site/home-2', 'site/logout',
    'site/checkout', 'site/checkout-payment', 'site/checkout-complete', 'site/assessment-quiz-complete',
  ];
  if (in_array($page, $excluded, true)) {
    return [];
  }

  $state  = fn (string $name, string $text, string $number = ''): array => compact('name', 'text', 'number');
  $states = ['live' => $state('Live', 'What is saved in this session')];

  if (strpos($page, 'site/account') !== 0) {
    $states += [
      'guest'     => $state('Guest', 'Logged out, with an empty cart'),
      'logged-in' => $state('Logged In', 'A client with an account'),
      'cart'      => $state('Items in Cart', 'Two products ready to buy'),
    ];

    return ['title' => 'General', 'result' => false, 'states' => $states];
  }

  $result  = $page === 'site/account-assessment';
  $profile = $page === 'site/account-profile';
  if (!$result) {
    $states['new'] = $state('New Client', 'No assessment or orders yet');
  }

  $states += [
    'pending'  => $state('With Our Doctor', 'Assessment sent, no answer yet', 'A-1042'),
    'question' => $state('Doctor Has a Question', "Waiting for the client's reply", 'A-1126'),
    'plan'     => $state('Care Plan Ready', 'Products and a prescription, nothing ordered', 'A-1042'),
    'advice'   => $state("Doctor's Advice", 'No products, a clinic visit instead', 'A-0714'),
    'closed'   => $state('Assessment Closed', 'No reply within 14 days', 'A-0562'),
    'ordered'  => $state('Order Placed', 'Paid, not shipped yet', 'A-1042'),
    'shipped'  => $state('On Its Way', 'Shipped, with tracking', 'A-1042'),
    'using'    => $state('On Treatment', 'Delivered, enough left', 'A-1042'),
    'refill'   => $state('Refill Due', '7 days left', 'A-1042'),
    'expired'  => $state('Prescription Expired', 'A new review is needed to order', 'A-1042'),
  ];

  if ($profile) {
    $states['saved']  = $state('Saved', 'Personal Details saved');
    $states['errors'] = $state('With Errors', 'Every field in Personal Details is wrong');
  }

  return ['title' => $profile ? 'Profile' : 'Client journey', 'result' => $result, 'states' => $states];
}

/** A request-local session. Only the chosen assessment and order are visible, even on pages showing demo records. */
function preview_session(string $key, array $state): array
{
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

  if ($key === 'guest' || $key === 'cart') {
    $cart = $key === 'cart' ? ['RR-001' => 1, 'RR-002' => 1] : [];

    return ['cart' => $cart, 'preview_records' => $records];
  }

  $sample      = require __DIR__ . '/account-sample.php';
  $assessments = array_column($sample['assessments'], null, 'number');
  $rx          = array_column($sample['prescriptions'], null, 'number')['RX-2318'];
  if (in_array($key, ['ordered', 'shipped', 'using', 'refill', 'expired', 'saved', 'errors', 'logged-in'], true)) {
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
    }

    return $session;
  }

  // Before the first order the assessment belongs to the session, as it would for a new client in Live.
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
  if ($key !== 'pending') {
    $assessment['outcome'] = $key;
  }

  if ($key === 'question') {
    // The question in SAMPLE_NOTES asks about a recent illness.
    $assessment['answers']['health'] = ['illness'];
  } elseif ($key === 'closed') {
    $assessment['reviewed'] = clinic_date('j F Y', $now - 86400);
  } elseif ($key === 'plan') {
    $rx['issued']                = clinic_date('j F Y', $now);
    $rx['until']                 = clinic_date('j F Y', $now + 180 * 86400);
    $records['prescriptions'][]  = $rx;
    $assessment['prescription']  = $rx['number'];
    $assessment['reviewed']      = $rx['issued'];
  }

  return ['account' => $account, 'assessment' => $assessment, 'preview_records' => $records];
}

/** The order, its care plan and prescription share a timeline. Profile notices and Logged In default to On Treatment. */
function preview_order_records(string $key, array $sample, array $plan, array $rx): array
{
  $age       = ['ordered' => 0, 'shipped' => 1, 'refill' => 25, 'expired' => 200][$key] ?? 12;
  $ordered   = time() - $age * 86400;
  $delivered = $ordered + 2 * 86400;
  $expired   = $key === 'expired';

  $plan['sent']     = clinic_date('j F Y', $ordered - 2 * 86400);
  $plan['reviewed'] = clinic_date('j F Y', $ordered - 86400);
  $rx['issued']     = $plan['reviewed'];
  $rx['until']      = clinic_date('j F Y', $ordered + 179 * 86400);
  $rx['is_valid']   = !$expired;
  $rx['refills']    = $expired ? 0 : $rx['refills'];

  $order = [
    'number'   => 'RR-' . clinic_date('ymd', $ordered) . '-3816',
    'date'     => clinic_date('j F Y', $ordered),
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
  if (!$expired) {
    $left              = 30 - ($age - 2);
    $records['month']  = 1;
    $records['note']   = 'This is your first month, so give it time. Use everything each day, '
      . 'and message us if anything feels wrong.';
    $records['supply'] = ['RR-001' => [$left, 30], 'RR-006' => [$left, 30]];
  }
  if ($key === 'refill') {
    $records['events'][] = $sample['events'][2];
  } elseif ($expired) {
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
