<?php

// Mockup of a check-in after delivery: /account/checkin. Loaded by account.php.
// A check-in is about one product of one delivered order. $_SESSION['check_ins'] holds them by assessment number, oldest first:
//   id, type ('progress' or 'concern'), order (its follow_up_key()), product, sent_at, answers, photos (how many),
//   message, and offer (the number of the free consultation that the doctor offers in the answer, or '').
// A concern also opens or joins a round of the assessment: see renewal.php. $_SESSION['follow_ups'] gets the outcome, for
// product_state(). A refill request is kept there too, so no later answer removes it. The answer to it is in refill.php.
// The questions, the messages and the decisions are samples: a doctor must confirm them before launch.

const CHECK_IN_MESSAGE_LENGTH = 1000;

const CHECK_IN_PHOTOS = [
  'progress' => [
    'top'   => RENEWAL_PHOTOS['top'],
    'front' => RENEWAL_PHOTOS['front'],
    'crown' => ['label' => 'Crown (optional)', 'required' => false] + RENEWAL_PHOTOS['crown'],
  ],
  'concern'  => [
    'close' => ['label' => 'The problem, close up', 'hint' => 'In daylight, and in focus.'],
    'area'  => ['label' => 'The same area, from further away', 'hint' => 'So your doctor can see where it is.'],
    'angle' => ['label' => 'Another angle (optional)', 'hint' => 'Anything else that may help.', 'required' => false],
  ],
];

// What the pretend doctor writes about a problem, by check_in_problem(). {product} is a product name.
const CHECK_IN_NOTES = [
  'reaction_rx' => 'Thank you for telling me. Please stop taking {product} until we have spoken. I’d like to go through this with '
    . 'you in a free consultation.',
  'look'        => 'Thank you for telling me about your hair while using {product}. I’d like to look at it with you before we change '
    . 'anything. Pick a time for a free consultation.',
  'reaction'    => 'Thank you for telling me. Please stop using {product} for a week. Then check in again, and tell me if your scalp '
    . 'feels better.',
  'stopped'     => 'Thank you for telling me that you stopped using {product}. Don’t start again yet. Message us and tell us why you '
    . 'stopped, so we can find what suits you.',
  'other'       => 'I read what you wrote about {product}. We’ll message you on WhatsApp to ask a little more.',
];

// Status of the check-in that asked for the next pack, by refill_request_state().
const REFILL_STATUSES = [
  'pending'  => ['label' => 'With your doctor', 'variant' => 'info'],
  'approved' => ['label' => 'Refill approved', 'variant' => 'success'],
  'used'     => ['label' => 'Refill ordered', 'variant' => 'success'],
  'held'     => ['label' => 'Refill on hold', 'variant' => 'warning'],
];

// The problems that the doctor wants to talk about in a free consultation.
const CHECK_IN_OFFERS = ['reaction_rx', 'look'];

/** Questions of a check-in, in the shape of data/assessment.php. */
function check_in_questions(string $type, array $product, bool $asks_refill): array
{
  if ($type === 'concern') {
    return [
      'problem' => [
        'title'       => 'What is wrong?',
        'description' => 'Select all that apply. If you have chest pain, trouble breathing or a swollen face or throat, call 999 now.',
        'multiple'    => true,
        'exclusive'   => '',
        'options'     => [
          'unwell' => 'I feel unwell or have a side effect',
          'scalp'  => 'My scalp is itchy, sore or red',
          'loss'   => 'I’m losing more hair',
          'patch'  => 'I have a bald patch',
          'other'  => 'Something else',
        ],
      ],
      'started' => [
        'title'   => 'When did it start?',
        'options' => [
          'day'    => 'Today or yesterday',
          'week'   => 'In the last week',
          'month'  => 'In the last month',
          'longer' => 'Longer ago',
        ],
      ],
    ];
  }

  $questions    = renewal_questions();
  $side_effects = $questions['side_effects'];
  unset($questions['side_effects'], $questions['health']);

  if ($asks_refill) {
    $questions['refill'] = [
      'title'       => 'Would you like your next pack?',
      'description' => 'Your doctor has to approve it first.',
      'options'     => ['yes' => 'Yes, ask my doctor', 'no' => 'Not now'],
    ];
  }

  if (!$product['prescription']) {
    $side_effects['options'] = [
      'itch'    => 'Itchy or irritated scalp',
      'redness' => 'Redness',
      'flaking' => 'Dry or flaky scalp',
      'oily'    => 'Oilier hair',
      'none'    => 'None of these',
    ];
  }

  return $questions + ['side_effects' => $side_effects];
}

/** The latest delivered order with a product, or null. */
function delivered_order(string $product_id): ?array
{
  foreach (account_orders(true) as $order) {
    $ids = array_map(fn (array $line): string => $line['product']['id'], $order['lines']);
    if ($order['state'] === 'delivered' && in_array($product_id, $ids, true)) {
      return $order;
    }
  }

  return null;
}

/** The assessment that a product came from: the one of its prescription, or else the newest one with it in its picks. Or null. */
function check_in_assessment(string $product_id): ?array
{
  $assessments = demo_records()['assessments'];
  foreach (account_prescriptions(true) as $item) {
    if ($item['product']['id'] === $product_id) {
      return array_column($assessments, null, 'number')[$item['assessment']] ?? null;
    }
  }

  foreach ($assessments as $assessment) {
    if (in_array($product_id, $assessment['picks'], true)) {
      return $assessment;
    }
  }

  return null;
}

/** Whether a check-in can ask for the next pack: the prescription is active, and no request waits or is approved. */
function can_request_refill(array $product): bool
{
  return $product['prescription'] && in_array(rx_refill_status($product['id']), ['check_in', 'held'], true);
}

/** Every check-in, oldest first, each with the number of its assessment. */
function all_check_ins(): array
{
  $all = [];
  foreach ($_SESSION['check_ins'] ?? [] as $assessment => $check_ins) {
    foreach ($check_ins as $check_in) {
      $all[] = $check_in + ['assessment' => (string) $assessment];
    }
  }
  usort($all, fn (array $a, array $b): int => $a['sent_at'] <=> $b['sent_at']);

  return $all;
}

/** Check-ins about one product of one order, oldest first. */
function product_check_ins(string $order_key, string $product_id): array
{
  return array_values(array_filter(
    all_check_ins(),
    fn (array $item): bool => $item['order'] === $order_key && $item['product'] === $product_id
  ));
}

function last_check_in(string $order_key, string $product_id): ?array
{
  $check_ins = product_check_ins($order_key, $product_id);

  return $check_ins === [] ? null : end($check_ins);
}

/** What is wrong, as a key of CHECK_IN_NOTES, or '' when nothing is. The most serious problem decides. */
function check_in_problem(array $check_in): string
{
  $answers  = $check_in['answers'];
  $is_rx    = (bool) shop_products()[$check_in['product']]['prescription'];
  $reaction = $is_rx ? 'reaction_rx' : 'reaction';

  if ($check_in['type'] === 'concern') {
    $problems = $answers['problem'];
    $found    = [
      $reaction => array_intersect($problems, ['unwell', 'scalp']) !== [],
      'look'    => array_intersect($problems, ['loss', 'patch']) !== [],
      'other'   => true,
    ];
  } else {
    $found = [
      $reaction => array_diff($answers['side_effects'], ['none']) !== [],
      'look'    => $answers['change'] === ['worse'],
      'stopped' => $answers['usage'] === ['stopped'],
    ];
  }

  foreach (array_keys(CHECK_IN_NOTES) as $problem) {
    if (!empty($found[$problem])) {
      return $problem;
    }
  }

  return '';
}

/** Whether the pretend doctor has read a check-in. A concern is answered together with its round. */
function is_check_in_read(array $check_in): bool
{
  if ($check_in['type'] === 'concern') {
    foreach ($_SESSION['rounds'][$check_in['assessment']] ?? [] as $round) {
      if (in_array($check_in['id'], array_column($round['concerns'] ?? [], 'id'), true)) {
        return round_outcome($round) !== '';
      }
    }
  }

  return time() - $check_in['sent_at'] >= REVIEW_SECONDS;
}

/**
 * Where a check-in stands: 'doctor' (a problem, not read yet), 'answered', 'refill' (no problem, but the next pack waits for the
 * doctor), 'approved' (the next pack can be ordered), 'little' (little progress with an everyday product) or 'done'.
 */
function check_in_result(array $check_in): string
{
  if (check_in_problem($check_in) !== '') {
    return is_check_in_read($check_in) ? 'answered' : 'doctor';
  }

  $request = ['pending' => 'refill', 'approved' => 'approved'][refill_state($check_in['product'])] ?? '';
  if ($request !== '') {
    return $request;
  }

  $is_little = in_array($check_in['answers']['change'], [['same'], ['unsure']], true);

  return $is_little && !shop_products()[$check_in['product']]['prescription'] ? 'little' : 'done';
}

/** Status of one check-in in a list. A refill request belongs to the check-in that asked for it. */
function check_in_status(array $check_in): array
{
  $state = check_in_problem($check_in) === '' ? null : CHECK_IN_STATES[check_in_result($check_in)];
  if ($state === null && ($check_in['answers']['refill'] ?? []) === ['yes']) {
    $state = REFILL_STATUSES[refill_request_state($check_in['product'], $check_in['sent_at'])];
  }

  return $state === null
    ? ['label' => 'No problems found', 'variant' => 'success']
    : ['label' => $state['label'], 'variant' => $state['variant']];
}

/** Answers of a check-in as question and answer, in the shape of answer_items(). */
function check_in_items(array $check_in): array
{
  $questions = check_in_questions($check_in['type'], shop_products()[$check_in['product']], true);
  $items     = question_items($questions, $check_in['answers']);
  $items[]   = ['label' => 'Photos', 'value' => $check_in['photos'] . ' photos'];
  if ($check_in['message'] !== '') {
    $items[] = ['label' => 'What happened', 'value' => $check_in['message']];
  }

  return $items;
}

/** What the pretend doctor wrote about a check-in with a problem. */
function check_in_note(array $check_in): string
{
  return strtr(CHECK_IN_NOTES[check_in_problem($check_in)], [
    '{product}' => product_base_name(shop_products()[$check_in['product']]),
  ]);
}

/** Problems that the doctor has not read yet. */
function open_check_ins(): array
{
  return array_values(array_filter(all_check_ins(), fn (array $item): bool => check_in_result($item) === 'doctor'));
}

/** Whether a doctor can offer a free consultation now. One that waits, or is not over yet, is never replaced. */
function can_offer_consultation(): bool
{
  $offers = array_filter(array_column(all_check_ins(), 'offer'));

  return $offers === [] || consultation_state(consultation()) === 'done';
}

/** The free consultation from the latest answer that offers one, in the shape of account-sample.php, or null. */
function check_in_offer(): ?array
{
  $offers   = array_filter(all_check_ins(), fn (array $item): bool => $item['offer'] !== '');
  $check_in = end($offers);
  if ($check_in === false || !is_check_in_read($check_in)) {
    return null;
  }

  $assessment = array_column(demo_records()['assessments'], null, 'number')[$check_in['assessment']];
  $date       = clinic_date('j F Y', $check_in['sent_at']);

  return [
    'number'     => $check_in['offer'],
    'doctor'     => $assessment['doctor'],
    'assessment' => $check_in['assessment'],
    'checked_in' => $date,
    'offered'    => $date,
    'message'    => check_in_note($check_in),
    'place'      => '',
    'at'         => null,
    'result'     => '',
    'change'     => null,
  ] + (require __DIR__ . '/account-sample.php')['consultation'];
}

/** Button to the free consultation when one of these check-ins has a problem that the doctor wants to talk about, or null. */
function consultation_button(array $check_ins): ?array
{
  $state = consultation_state(consultation());
  $talks = array_filter($check_ins, fn (array $item): bool => in_array(check_in_problem($item), CHECK_IN_OFFERS, true));
  if ($talks === [] || $state === 'none') {
    return null;
  }

  $labels = ['offered' => 'Pick a Time', 'missed' => 'Pick a Time', 'done' => 'See Result'];

  return [
    'label' => $labels[$state] ?? 'See Booking',
    'href'  => preview_account_url(url('account/consultation')),
  ];
}

/** Keeps a check-in, and sends a problem or a refill request to the doctor. $check_in has type, answers, photos and message. */
function save_check_in(array $order, array $product, array $assessment, array $check_in): void
{
  $check_in += [
    'id'      => bin2hex(random_bytes(6)),
    'order'   => follow_up_key($order),
    'product' => $product['id'],
    'sent_at' => time(),
    'offer'   => '',
  ];

  $problem = check_in_problem($check_in);
  if (in_array($problem, CHECK_IN_OFFERS, true) && can_offer_consultation()) {
    $check_in['offer'] = 'C-' . random_int(1000, 9999);
  }

  $_SESSION['check_ins'][$assessment['number']][] = $check_in;
  if ($check_in['type'] === 'concern') {
    add_concern($assessment, $check_in);
  }

  $wants_refill = ($check_in['answers']['refill'] ?? []) === ['yes'];
  $follow_up    = $_SESSION['follow_ups'][follow_up_key($order)][$product['id']] ?? [];
  if ($wants_refill) {
    $follow_up['refill_requested_at'] = $check_in['sent_at'];
  }
  $follow_up['outcome'] = $problem !== '' || $wants_refill ? 'doctor' : 'done';

  $_SESSION['follow_ups'][follow_up_key($order)][$product['id']] = $follow_up;
}

/**
 * Address of the check-in page for a product. $type is '' (the result, or the choice when there is none), 'choose', 'progress' or
 * 'concern'. A preview opens the matching sample.
 */
function check_in_url(string $product_id, string $type = ''): string
{
  $query = ['product' => strtolower($product_id)];
  if (preview_state() === 'live') {
    return url('account/checkin') . '?' . http_build_query($query + ($type === '' ? [] : ['type' => $type]));
  }

  $href = url('account/checkin') . '?' . http_build_query($query);

  return $type === '' ? preview_account_url($href) : $href . '&state=checkin-' . $type;
}
