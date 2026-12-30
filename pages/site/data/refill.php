<?php

// Mockup of who can order a prescription product. Loaded by account.php.
// Three things give permission for one order of one pack: a prescription that nobody ordered from yet, a refill request that the
// pretend doctor approved, and a recommendation after an assessment. The first thing that happens to the product after that
// decides: an order uses the permission, and a problem puts it on hold. An approval is never stored, so it cannot be out of date.
// $_SESSION['rx_talks'] keeps only when a doctor asked to talk, for an assessment that a new one replaced.

// Why a client with an active prescription cannot order now, by rx_refill_status().
const REFILL_TEXTS = [
  'review'   => 'Your doctor is reading your check-in. You can order again after they approve it.',
  'held'     => 'Your doctor answered your check-in. Read their advice before you order again.',
  'pending'  => 'Your refill request is with your doctor. We’ll message you when it’s approved.',
  'ordered'  => 'Check in after your pack arrives to ask for the next one.',
  'talk'     => 'Your doctor would like to talk before you order this.',
  'check_in' => 'Check in with your doctor to ask for your next pack.',
];

/**
 * Times of every order with a product. The dates of demo orders move with today, so $with_demo is only for times that move too:
 * next to something the client did in this session, a demo order would look newer after a day or two.
 */
function product_order_times(string $product_id, bool $with_demo): array
{
  $times = [];
  foreach ($with_demo ? account_orders(true) : session_orders() as $order) {
    foreach ($order['lines'] as $line) {
      if ($line['product']['id'] === $product_id) {
        $times[] = $order['at'];
      }
    }
  }

  return $times;
}

/** Times when a problem with a product was sent, or a doctor asked to talk about it first. */
function product_problem_times(string $product_id): array
{
  $problems = array_filter(
    all_check_ins(),
    fn (array $item): bool => $item['product'] === $product_id && check_in_problem($item) !== ''
  );
  $times    = array_column($problems, 'sent_at');

  // Also while the doctor reads the reply to their question.
  $is_reading = assessment_status() === 'pending' && assessment_reply(own_assessment_number()) !== null;
  if (($_SESSION['assessment']['product'] ?? '') === $product_id && ($is_reading || rx_decision()['state'] === 'talk')) {
    $times[] = $_SESSION['assessment']['sent_at'];
  }

  // A new assessment replaces the last one, but not what the doctor said about its product: see save_assessment().
  if (isset($_SESSION['rx_talks'][$product_id])) {
    $times[] = $_SESSION['rx_talks'][$product_id];
  }

  return $times;
}

/** What became of a permission given at a time: 'open', 'used' (ordered) or 'held' (a problem came first). */
function rx_permission(string $product_id, int $since, bool $with_demo = false): string
{
  $is_later = fn (int $time): bool => $time >= $since;
  $orders   = array_filter(product_order_times($product_id, $with_demo), $is_later);
  $problems = array_filter(product_problem_times($product_id), $is_later);

  if ($orders === [] && $problems === []) {
    return 'open';
  }

  return $problems !== [] && ($orders === [] || min($problems) <= min($orders)) ? 'held' : 'used';
}

/** The active prescription of a product, or null. */
function active_prescription(string $product_id): ?array
{
  foreach (account_prescriptions(true) as $item) {
    if ($item['is_active'] && $item['product']['id'] === $product_id) {
      return $item;
    }
  }

  return null;
}

/** Where a refill request sent at a time stands: 'pending', 'approved', 'used' or 'held'. */
function refill_request_state(string $product_id, int $requested_at): string
{
  $permission = rx_permission($product_id, $requested_at);
  if ($permission !== 'open') {
    return $permission;
  }

  return time() - $requested_at < REVIEW_SECONDS ? 'pending' : 'approved';
}

/** The same for the newest request about a product, whatever order it was about. '' without a request or an active prescription. */
function refill_state(string $product_id): string
{
  $times = [];
  foreach ($_SESSION['follow_ups'] ?? [] as $follow_ups) {
    if (isset($follow_ups[$product_id]['refill_requested_at'])) {
      $times[] = $follow_ups[$product_id]['refill_requested_at'];
    }
  }

  return $times === [] || active_prescription($product_id) === null ? '' : refill_request_state($product_id, max($times));
}

/**
 * Whether a client with an active prescription can order its product now: 'open', or a key of REFILL_TEXTS. '' without an active
 * prescription. Stock is not part of it.
 */
function rx_refill_status(string $product_id): string
{
  $prescription = active_prescription($product_id);
  if ($prescription === null) {
    return '';
  }

  $refill  = refill_state($product_id);
  $is_demo = !in_array($prescription['number'], array_column(renewed_prescriptions(), 'number'), true);
  if ($refill === 'approved' || is_recommendation_open($product_id)
    || rx_permission($product_id, $prescription['issued_at'], $is_demo) === 'open') {
    return 'open';
  }

  $check_ins = array_filter(all_check_ins(), fn (array $item): bool => $item['product'] === $product_id);
  $last      = end($check_ins);
  if ($last !== false && check_in_problem($last) !== '') {
    return is_check_in_read($last) ? 'held' : 'review';
  }

  if ($refill === 'pending') {
    return 'pending';
  }

  if (delivered_order($product_id) !== null) {
    return 'check_in';
  }

  // Without an order, only a doctor who wants to talk first can have closed the first pack.
  return product_order_times($product_id, true) === [] ? 'talk' : 'ordered';
}

/** Whether the doctor recommended the product after the current assessment, and it can still be ordered. */
function is_recommendation_open(string $product_id): bool
{
  return (rx_decision()['product']['id'] ?? '') === $product_id
    && rx_permission($product_id, $_SESSION['assessment']['sent_at']) === 'open'
    && !in_array(newer_renewal($product_id), ['pending', 'advice'], true);
}

/** Why a prescription product cannot be ordered. Only for one that can_order() refuses while it is in stock. */
function rx_refusal(array $product): string
{
  $status = rx_refill_status($product['id']);
  if (isset(REFILL_TEXTS[$status])) {
    return REFILL_TEXTS[$status];
  }

  return (rx_decision()['product']['id'] ?? '') === $product['id'] && rx_ordered($product)
    ? 'You have already ordered this product. Your doctor checks in with you before the next pack.'
    : 'This product needs a prescription. Start with the free assessment.';
}

/** The next step for a key of REFILL_TEXTS, as props of the button component. */
function rx_refill_button(array $product, string $status): array
{
  if ($status === 'talk') {
    $shop = require __DIR__ . '/shop.php';

    return [
      'label'      => 'Message Us',
      'href'       => whatsapp_url($shop['whatsapp'], 'Hi, I have a question about ' . $product['name'] . '.'),
      'attributes' => [
        'target'     => '_blank',
        'rel'        => 'noopener',
        'aria-label' => 'Message Us: ' . $product['name'] . ' (opens WhatsApp in a new tab)',
      ],
    ];
  }

  $id     = $product['id'];
  $result = ['See Check-in', check_in_url($id)];

  [$label, $href] = [
    'review'   => $result,
    'held'     => $result,
    'pending'  => $result,
    'ordered'  => ['See Orders', preview_account_url(url('account/orders'))],
    'check_in' => ['Check In', check_in_url($id, 'choose')],
  ][$status];

  return ['label' => $label, 'href' => $href, 'attributes' => ['aria-label' => $label . ': ' . $product['name']]];
}
