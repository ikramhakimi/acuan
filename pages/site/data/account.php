<?php

// Mockup of the account, the assessment and orders. Everything lives in the visitor's own session: there is no database,
// no payment, no email, and any email and password log in. Passwords are never read or kept.
require_once __DIR__ . '/cart.php';
require_once __DIR__ . '/product-state.php';

// How long the pretend doctor takes, so both states can be shown in a demo.
const REVIEW_SECONDS = 60;

// What the pretend doctor writes for each outcome of an assessment. A closed one has no message.
const SAMPLE_NOTES = [
  'plan'   => 'I read your answers. These products suit what you told me. Use them every day, and message us if anything feels wrong.',
  'advice' => 'Thank you for your answers. I’d like to see your scalp in person before you start any treatment.',
  'closed' => '',
];

// The person who logs in with Google or Apple. Everything they have is in account-sample.php.
const SAMPLE_NAME  = 'Amir Rahman';
const SAMPLE_EMAIL = 'amir.rahman@example.com';

// Contact choices on the profile, as key => on from the start.
const NOTIFICATION_DEFAULTS = ['doctor_whatsapp' => true, 'doctor_email' => true, 'reminders' => true, 'offers' => false];

/**
 * The person who is logged in, or null: id, name, email, phone, birthday, address, postcode, city, state, notifications.
 * The id is the email of the log in. It stays the same when the profile gets another email.
 */
function site_account(): ?array
{
  return $_SESSION['account'] ?? null;
}

/** The sample records. The account pages, except the profile, show them to every client as a demo. */
function demo_records(): array
{
  static $records = null;

  return $records = $records ?? require __DIR__ . '/account-sample.php';
}

/** Records of the sample client, or null for everyone else. See account-sample.php. */
function account_sample(): ?array
{
  return (site_account()['id'] ?? '') === SAMPLE_EMAIL ? demo_records() : null;
}

/** Date at the clinic, whatever time zone the server uses. */
function clinic_date(string $format, int $time): string
{
  $clinic = require __DIR__ . '/clinic.php';

  return (new DateTimeImmutable('@' . $time))->setTimezone(new DateTimeZone($clinic['timezone']))->format($format);
}

/** Starts the account of a person. What a guest did moves to them. What another client did is removed first. */
function save_account(string $name, string $email, string $phone = ''): void
{
  session_regenerate_id(true);
  $id       = strtolower($email);
  $previous = site_account();

  if ($previous !== null && ($previous['id'] ?? strtolower($previous['email'])) !== $id) {
    log_out();
  }

  foreach ($_SESSION['orders'] ?? [] as $index => $order) {
    $_SESSION['orders'][$index]['account_id'] = $order['account_id'] ?: $id;
  }

  $_SESSION['account'] = ['id' => $id, 'name' => $name, 'email' => $email, 'phone' => $phone];

  $_SESSION['account'] += ['birthday' => '', 'address' => '', 'postcode' => '', 'city' => '', 'state' => ''];
  $_SESSION['account'] += ['notifications' => NOTIFICATION_DEFAULTS];

  if ($id === SAMPLE_EMAIL) {
    $_SESSION['account'] = account_sample()['profile'] + $_SESSION['account'];
  }
}

/** Logs in with an email address alone. There is no list of accounts, so the name comes from the email. */
function log_in(string $email): void
{
  cart_start(true);
  // amir.rahman@... => Amir Rahman.
  save_account(ucwords(trim(preg_replace('/[^a-z]+/i', ' ', strstr($email, '@', true)))) ?: 'Guest', $email);
}

/** Logs out. Also removes the client's records, for shared computers. The cart stays, without prescription products. */
function log_out(): void
{
  $products         = shop_products();
  $_SESSION['cart'] = array_filter(
    $_SESSION['cart'] ?? [],
    fn (string $id): bool => !($products[$id]['prescription'] ?? false),
    ARRAY_FILTER_USE_KEY
  );

  unset(
    $_SESSION['account'],
    $_SESSION['assessment'],
    $_SESSION['order'],
    $_SESSION['orders'],
    $_SESSION['follow_ups'],
    $_SESSION['checkout'],
    $_SESSION['cart_removed'],
    $_SESSION['profile_saved']
  );
}

/** Orders made in this session that belong to the person. */
function session_orders(): array
{
  $account_id = site_account()['id'] ?? '';

  return array_values(array_filter(
    $_SESSION['orders'] ?? [],
    fn (array $order): bool => $order['account_id'] === $account_id
  ));
}

/**
 * Orders of the person, newest first: [number, date, state, arrival, tracking, lines, total, details].
 * $with_demo adds the sample orders for every client.
 */
function account_orders(bool $with_demo = false): array
{
  if (site_account() === null) {
    return [];
  }

  $products = shop_products();
  $orders   = session_orders();
  $records  = $with_demo ? demo_records() : account_sample();

  foreach ($records['orders'] ?? [] as $order) {
    $ids            = array_intersect_key($order['lines'], $products);
    $order['lines'] = array_map(fn (string $id, int $quantity): array => [
      'product'  => $products[$id],
      'quantity' => $quantity,
      'amount'   => $products[$id]['price'] * $quantity,
    ], array_keys($ids), $ids);
    $order['total'] = array_sum(array_column($order['lines'], 'amount'));
    $orders[]       = $order;
  }

  return $orders;
}

/** Number of items in an order: "3 items". */
function order_count_label(array $order): string
{
  $count = array_sum(array_column($order['lines'], 'quantity'));

  return $count . ($count === 1 ? ' item' : ' items');
}

/**
 * Every product the person ordered, once each: [product, state of its latest order, days_left, days_total, follow_up].
 * $with_demo adds the sample orders for every client.
 */
function account_products(bool $with_demo = false): array
{
  $supply = ($with_demo ? demo_records() : account_sample())['supply'] ?? [];
  $items  = [];

  foreach (account_orders($with_demo) as $order) {
    foreach ($order['lines'] as $line) {
      $id         = $line['product']['id'];
      $days       = $supply[$id] ?? [null, null];
      $items[$id] = $items[$id] ?? [
        'product'    => $line['product'],
        'state'      => $order['state'],
        'days_left'  => $days[0],
        'days_total' => $days[1],
        'follow_up'  => product_state($order, $id),
      ];
    }
  }

  return array_values($items);
}

/** What happens next, soonest first: [label, title, text]. $with_demo adds the sample dates for every client. */
function account_events(bool $with_demo = false): array
{
  $records = $with_demo ? demo_records() : account_sample();
  $pending = array_filter(account_products($with_demo), fn (array $item): bool => $item['state'] !== 'delivered');
  $ids     = array_map(fn (array $item): string => $item['product']['id'], $pending);
  $events  = array_filter(
    $records['events'] ?? [],
    fn (array $event): bool => !in_array($event['product'] ?? '', $ids, true)
  );

  foreach (session_orders() as $order) {
    $events[] = [
      'at'    => $order['at'] + 2 * 86400,
      'label' => '1–2 working days',
      'title' => 'Order ' . $order['number'] . ' arrives',
      'text'  => 'We’ll message you when it leaves the clinic. It comes in a plain box.',
    ];
  }

  usort($events, fn (array $a, array $b): int => $a['at'] <=> $b['at']);

  return $events;
}

/**
 * Prescriptions of the person, newest first. is_active means it is valid and has a pack left to order.
 * $with_demo adds the sample prescriptions for every client.
 */
function account_prescriptions(bool $with_demo = false): array
{
  if (site_account() === null) {
    return [];
  }

  $products      = shop_products();
  $records       = $with_demo ? demo_records() : account_sample();
  $prescriptions = [];

  foreach ($records['prescriptions'] ?? [] as $item) {
    $id = $item['product'];
    if (!isset($products[$id])) {
      continue;
    }

    foreach (session_orders() as $order) {
      foreach ($order['lines'] as $line) {
        $item['refills'] -= $line['product']['id'] === $id ? $line['quantity'] : 0;
      }
    }

    $item['refills']   = max(0, $item['refills']);
    $item['is_active'] = $item['is_valid'] && $item['refills'] > 0;
    $prescriptions[]   = ['product' => $products[$id]] + $item;
  }

  return $prescriptions;
}

/** Whether the person can order a product now. A prescription product needs an active prescription. */
function can_order(array $product): bool
{
  if (!$product['prescription']) {
    return can_add_to_cart($product);
  }

  $active = array_filter(
    account_prescriptions(true),
    fn (array $item): bool => $item['is_active'] && $item['product']['id'] === $product['id']
  );

  return $product['stock'] > 0 && $active !== [];
}

/** Puts everything from an earlier order in the cart again. Returns the same as cart_change(). */
function order_again(string $number): array
{
  $order = array_column(account_orders(true), null, 'number')[$number] ?? null;

  if ($order === null) {
    return ['ok' => false, 'message' => 'This order was not found. Add the products from the shop instead.'];
  }

  $added = 0;
  $left  = [];

  foreach ($order['lines'] as $line) {
    if (cart_change('add', $line['product']['id'], $line['quantity'])['ok']) {
      $added++;
    } else {
      $left[] = $line['product']['name'];
    }
  }

  $note = $left === [] ? '' : ' Not added: ' . implode('; ', $left) . '.';
  if ($added === 0) {
    return ['ok' => false, 'message' => 'These products can’t be added again right now.'];
  }

  return ['ok' => true, 'message' => $added . ($added === 1 ? ' product' : ' products') . ' added to your cart.' . $note];
}

/** Assessment answers from a form, as question => list of values. Leaves out anything that is not a real answer. */
function clean_answers(array $answers): array
{
  $clean = [];

  foreach ((require __DIR__ . '/assessment.php')['questions'] as $name => $question) {
    $values = array_filter((array) ($answers[$name] ?? []), 'is_string');
    $values = array_values(array_intersect($values, array_map('strval', array_keys($question['options']))));

    if ($values !== []) {
      $clean[$name] = $values;
    }
  }

  return $clean;
}

/**
 * Whether the client may answer the questions now. A new assessment replaces the last one, so not while a doctor is reading
 * it, and after a review only once they choose Start New Assessment. That choice ends when the new one is saved.
 */
function can_start_assessment(): bool
{
  return assessment_status() === 'none'
    || assessment_outcome() === 'closed'
    || (assessment_status() === 'reviewed' && !empty($_SESSION['assessment']['restart']));
}

/** Keeps the answers of a form post, unless they would replace an assessment. The field holds JSON, written by assessment.js. */
function save_assessment(string $json): void
{
  if (!can_start_assessment()) {
    return;
  }

  $answers = json_decode($json, true);

  $_SESSION['assessment'] = [
    'number'  => 'A-' . random_int(2000, 9999),
    'answers' => clean_answers(is_array($answers) ? $answers : []),
    'sent_at' => time(),
  ];
}

/** Answers as question and answer: [['label' => 'How old are you?', 'value' => '25–34']]. */
function answer_items(array $answers): array
{
  $questions = (require __DIR__ . '/assessment.php')['questions'];
  $items     = [];

  foreach ($answers as $name => $values) {
    $labels  = array_map(fn (string $value): string => $questions[$name]['options'][$value], $values);
    $items[] = ['label' => $questions[$name]['title'], 'value' => implode(', ', $labels)];
  }

  return $items;
}

/** 'none', 'pending' (with the doctor) or 'reviewed', for the assessment sent in this session. */
function assessment_status(): string
{
  if (!isset($_SESSION['assessment'])) {
    return 'none';
  }

  return time() - $_SESSION['assessment']['sent_at'] < REVIEW_SECONDS ? 'pending' : 'reviewed';
}

/** What the doctor decided about the assessment sent in this session: a key of SAMPLE_NOTES, or '' before the review is done. */
function assessment_outcome(): string
{
  if (assessment_status() !== 'reviewed') {
    return '';
  }

  $outcome = $_SESSION['assessment']['outcome'] ?? '';

  return is_string($outcome) && isset(SAMPLE_NOTES[$outcome]) ? $outcome : 'plan';
}

/**
 * Assessments of the person, newest first, then the demo ones that every client sees:
 * [number, outcome, sent, doctor, reviewed, note, prescription, answers, picks]. picks are products.
 */
function account_assessments(): array
{
  $products    = shop_products();
  $assessments = array_map(fn (array $item): array => [
    'picks' => array_values(array_intersect_key($products, array_flip($item['picks']))),
  ] + $item, demo_records()['assessments']);

  // The review of the one sent in this session is pretend: see REVIEW_SECONDS.
  if (assessment_status() !== 'none') {
    $sent    = $_SESSION['assessment'];
    $outcome = assessment_outcome();
    array_unshift($assessments, [
      'number'       => $sent['number'] ?? 'Latest',
      'outcome'      => $outcome,
      'sent'         => clinic_date('j F Y', $sent['sent_at']),
      'doctor'       => 'rujhan',
      'reviewed'     => clinic_date('j F Y', $sent['sent_at']),
      'note'         => SAMPLE_NOTES[$outcome] ?? '',
      'prescription' => '',
      'answers'      => $sent['answers'],
      'picks'        => doctor_picks(),
    ]);
  }

  return $assessments;
}

/** Products the doctor picked, once the review is done. Sample rule: scalp concerns get no styling powder. */
function doctor_picks(): array
{
  if (assessment_outcome() !== 'plan') {
    return [];
  }

  $answers   = $_SESSION['assessment']['answers'];
  $has_scalp = ($answers['goal'] ?? []) === ['scalp'] || array_diff($answers['scalp'] ?? [], ['normal']) !== [];
  $ids       = $has_scalp ? ['RR-001', 'RR-002'] : ['RR-001', 'RR-002', 'RR-003'];

  return array_values(array_intersect_key(shop_products(), array_flip($ids)));
}

/**
 * Up to three products to suggest with the cart: [title, items]. First the rest of the first routine with a product of
 * the cart in it, then other single products. After the review, an empty cart gets what the doctor picked.
 * $offer is the set shown beside the suggestions, if any. Its products are left out, because the offer lists them.
 */
function cart_suggestions(array $lines, ?array $offer = null): array
{
  $products = shop_products();
  $in_cart  = array_column(array_column($lines, 'product'), 'id');
  $picks    = $lines === [] ? doctor_picks() : [];

  if ($picks !== []) {
    return ['title' => 'Picked for you by our doctor', 'items' => array_slice($picks, 0, 3)];
  }

  // What the person already has, counting the products inside a set.
  $owned = array_merge($in_cart, $offer['set']['items'] ?? []);
  foreach ($lines as $line) {
    $owned = array_merge($owned, $line['product']['items'] ?? []);
  }

  $can_buy  = fn (array $item): bool => can_add_to_cart($item) && !in_array($item['id'], $owned, true);
  $routines = array_filter(
    (require __DIR__ . '/shop.php')['routines'],
    fn (array $ids): bool => array_intersect($ids, $in_cart) !== []
  );
  $items    = array_filter(
    array_map(fn (string $id): ?array => $products[$id] ?? null, reset($routines) ?: []),
    fn (?array $item): bool => $item !== null && $can_buy($item)
  );

  if ($items !== [] || $offer !== null) {
    return ['title' => 'You may also like', 'items' => array_slice($items, 0, 3)];
  }

  return [
    'title' => $lines === [] ? 'Everyday hair care' : 'You may also like',
    'items' => array_slice(array_filter(
      $products,
      fn (array $item): bool => $item['type'] !== 'set' && $can_buy($item)
    ), 0, 3),
  ];
}

/** Delivery address of an order on one line. $details are the fields of the checkout form. */
function order_address(array $details): string
{
  // Kuala Lumpur and Putrajaya are a city and a state, so the name shows once.
  $state = $details['state'] === $details['city'] ? '' : ', ' . $details['state'];

  return $details['address'] . ', ' . $details['postcode'] . ' ' . $details['city'] . $state;
}

/** Turns the cart into an order and empties the cart. $details are the fields of the checkout form. */
function place_order(array $details): void
{
  $lines = cart_lines();

  $_SESSION['order'] = [
    'number'     => 'RR-' . clinic_date('ymd', time()) . '-' . random_int(1000, 9999),
    'date'       => clinic_date('j F Y', time()),
    'at'         => time(),
    'state'      => 'ordered',
    'arrival'    => 'Arrives in 1–2 working days',
    'tracking'   => '',
    'lines'      => $lines,
    'total'      => array_sum(array_column($lines, 'amount')),
    'details'    => $details,
    'account_id' => site_account()['id'] ?? '',
  ];
  // The account lists every order. The confirmation page shows only the last one.
  $_SESSION['orders'] = array_merge([$_SESSION['order']], $_SESSION['orders'] ?? []);

  unset($_SESSION['cart'], $_SESSION['checkout'], $_SESSION['cart_removed']);
}
