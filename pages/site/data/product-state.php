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

// Once the client sent a check-in, by check_in_result(). 'done' and 'little' use the texts of FOLLOW_UP_OUTCOMES.
const CHECK_IN_STATES = [
  'doctor'   => [
    'key'     => 'doctor',
    'label'   => 'With your doctor',
    'variant' => 'info',
    'text'    => 'Your doctor reads your check-in today.',
    'action'  => 'result',
  ],
  'refill'   => [
    'key'     => 'doctor',
    'label'   => 'With your doctor',
    'variant' => 'info',
    'text'    => 'Your refill request is with your doctor.',
    'action'  => 'result',
  ],
  'approved' => [
    'key'     => 'approved',
    'label'   => 'Refill approved',
    'variant' => 'success',
    'text'    => 'Your doctor approved your next pack. You can order one now.',
    'action'  => 'refill',
  ],
  'answered' => [
    'key'     => 'answered',
    'label'   => 'Doctor’s advice',
    'variant' => 'info',
    'text'    => 'Your doctor answered your check-in.',
    'action'  => 'result',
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

/**
 * Key of an order in $_SESSION['follow_ups'] and in a check-in. The number of a demo order has the date of today in it, so it
 * changes every day. Its last four digits never do.
 */
function follow_up_key(array $order): string
{
  return isset($order['account_id']) ? $order['number'] : substr($order['number'], -4);
}

/** The state after a check-in, or null when it follows from the outcome: no problem, or a later outcome than the check-in. */
function check_in_state(string $order_key, string $product_id, string $outcome): ?array
{
  $check_in = in_array($outcome, ['doctor', 'done'], true) ? last_check_in($order_key, $product_id) : null;
  $result   = $check_in === null ? '' : check_in_result($check_in);
  $state    = CHECK_IN_STATES[$result] ?? null;

  if (in_array($result, ['doctor', 'answered'], true) && refill_state($product_id) === 'held') {
    $state['text'] .= $result === 'doctor' ? ' Your refill request is kept.' : ' Your refill request is on hold.';
  }

  return $state;
}

/**
 * What changes for a pack in use, while a new one is ordered or on its way. $order is the delivered one, $new_state the
 * state of the new one. The status stays that of the new one, but names it as a refill once it is on its way.
 */
function earlier_pack_state(array $order, string $product_id, string $new_state): array
{
  $outcome = $_SESSION['follow_ups'][follow_up_key($order)][$product_id]['outcome'] ?? '';
  $state   = check_in_state(follow_up_key($order), $product_id, $outcome);

  $label   = $new_state === 'shipped' ? ['label' => 'Refill on its way'] : [];

  return $label + ($state === null
    ? ['text' => 'How is it going so far? Check in any time.', 'action' => 'check_in']
    : ['text' => $state['text'], 'action' => $state['action']]);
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

  $follow_up = $_SESSION['follow_ups'][follow_up_key($order)][$product_id] ?? [];
  $outcome   = $follow_up['outcome'] ?? null;
  if (is_string($outcome) && isset(FOLLOW_UP_OUTCOMES[$outcome])) {
    $checked = check_in_state(follow_up_key($order), $product_id, $outcome);
    if ($checked !== null) {
      return $checked;
    }

    // Nothing waits for the doctor any more: the refill they approved is ordered.
    $has_check_in = last_check_in(follow_up_key($order), $product_id) !== null;
    if ($outcome === 'doctor' && $has_check_in) {
      $outcome = 'done';
    }

    // A check-in without a problem does not take away the renewal that a client still needs.
    $ended = ended_prescription($product_id);
    if ($outcome === 'done' && $has_check_in && $ended !== null) {
      $outcome = 'renew';
    }

    // Prescription renewed shows only until its first pack is ordered.
    if ($outcome === 'renew' && ($ended['renewal']['state'] ?? '') === 'plan' && rx_refill_status($product_id) !== 'open') {
      $outcome = 'done';
    }

    $result = FOLLOW_UP_OUTCOMES[$outcome];
    if ($outcome === 'done' && shop_products()[$product_id]['prescription']) {
      $result['text']   = 'Check in with your doctor before ordering a refill.';
      $result['action'] = 'check_in';
    } elseif ($outcome === 'renew') {
      $result = RENEWAL_STATES[$ended['renewal']['state'] ?? ''] ?? $result;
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
      'text'    => 'We’ll message you on ' . clinic_date('j F', $due_at) . ', or you can check in now.',
      'action'  => 'check_in',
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
