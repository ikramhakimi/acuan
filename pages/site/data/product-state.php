<?php

const FOLLOW_UP_DAYS = 23;

// Before delivery, each product shows the same status as the whole order.
const ORDER_STATUSES = [
  'ordered'   => ['label' => 'Order placed', 'variant' => 'info'],
  'shipped'   => ['label' => 'On its way', 'variant' => 'info'],
  'delivered' => ['label' => 'Delivered', 'variant' => 'success'],
];

const FOLLOW_UP_OUTCOMES = [
  'retry'   => [
    'label'   => 'Waiting for your reply',
    'variant' => 'warning',
    'text'    => 'If you missed our message, you can check in here.',
    'action'  => 'check_in',
  ],
  'doctor'  => [
    'label'   => 'With your doctor',
    'variant' => 'info',
    'text'    => 'Your doctor will message you after reviewing your check-in.',
    'action'  => 'none',
  ],
  'done'    => [
    'label'   => 'Follow-up done',
    'variant' => 'success',
    'text'    => 'You can order a refill whenever you’re ready.',
    'action'  => 'refill',
  ],
  'closed'  => [
    'label'   => 'Follow-up closed',
    'variant' => 'neutral',
    'text'    => 'You can check in again at any time.',
    'action'  => 'check_in',
  ],
  'stopped' => [
    'label'   => 'Stopped',
    'variant' => 'neutral',
    'text'    => 'Message us on WhatsApp if you’d like to start again.',
    'action'  => 'whatsapp',
  ],
  'renew'   => [
    'label'   => 'Renew your prescription',
    'variant' => 'warning',
    'text'    => 'Your prescription ended. Send photos and a few answers, so your doctor can renew it.',
    'action'  => 'renew',
  ],
];

// Once the client sent a renewal, it takes the place of Renew your prescription. The keys are those of renewal_of().
const RENEWAL_STATES = [
  'pending' => [
    'label'   => 'With your doctor',
    'variant' => 'info',
    'text'    => 'Your doctor is reviewing your renewal.',
    'action'  => 'none',
  ],
  'plan'    => [
    'label'   => 'Prescription renewed',
    'variant' => 'success',
    'text'    => 'You can order your next pack now.',
    'action'  => 'refill',
  ],
  'advice'  => [
    'label'   => 'Doctor’s advice',
    'variant' => 'info',
    'text'    => 'Your doctor would like to talk before you order again.',
    'action'  => 'advice',
  ],
];

/** The latest prescription of a product that has a renewal or can get one, or null. */
function ended_prescription(string $product_id): ?array
{
  foreach (account_prescriptions(true) as $item) {
    if ($item['product']['id'] === $product_id && ($item['can_renew'] || $item['renewal']['state'] !== '')) {
      return $item;
    }
  }

  return null;
}

/** The status and next step for one product in one order, as of the given time at the clinic. */
function product_state(array $order, string $product_id, ?int $now = null): array
{
  $state = $order['state'];
  if ($state !== 'delivered') {
    return ['key' => $state] + ORDER_STATUSES[$state] + [
      'text'   => $state === 'ordered'
        ? 'We’ll message you when your order leaves the clinic.'
        : 'You can track your delivery on the orders page.',
      'action' => 'none',
    ];
  }

  $follow_up = $_SESSION['follow_ups'][$order['number']][$product_id] ?? [];
  $outcome   = $follow_up['outcome'] ?? null;
  if (is_string($outcome) && isset(FOLLOW_UP_OUTCOMES[$outcome])) {
    $result = FOLLOW_UP_OUTCOMES[$outcome];
    if ($outcome === 'done' && shop_products()[$product_id]['prescription']) {
      $result['text']   = 'Check in with your doctor before ordering a refill.';
      $result['action'] = 'check_in';
    } elseif ($outcome === 'renew') {
      $result = RENEWAL_STATES[ended_prescription($product_id)['renewal']['state'] ?? ''] ?? $result;
    }

    return ['key' => $outcome] + $result;
  }

  if ($outcome === 'later' && isset($follow_up['due_at'])) {
    $due_at = $follow_up['due_at'];
  } else {
    $days      = $order['follow_up_days'] ?? FOLLOW_UP_DAYS;
    $delivered = new DateTimeImmutable(clinic_date('Y-m-d e', $order['delivered_at']));
    $due_at    = $delivered->modify("+$days days")->getTimestamp();
  }

  if (clinic_date('Y-m-d', $due_at) > clinic_date('Y-m-d', $now ?? time())) {
    return [
      'key'     => 'upcoming',
      'label'   => 'Follow-up soon',
      'variant' => 'info',
      'text'    => 'We’ll message you on ' . clinic_date('j F', $due_at) . ' to see how you’re getting on.',
      'action'  => 'none',
    ];
  }

  return [
    'key'     => 'due',
    'label'   => 'Follow-up today',
    'variant' => 'warning',
    'text'    => 'We’ll message you today, or you can check in now.',
    'action'  => 'check_in',
  ];
}
