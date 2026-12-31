<?php

// Mockup of the account, the assessment and orders. Everything lives in the visitor's own session: there is no database,
// no payment, no email, and any email and password log in. Passwords are never read or kept.
require_once __DIR__ . '/cart.php';
require_once __DIR__ . '/product-state.php';
require_once __DIR__ . '/consultation.php';
require_once __DIR__ . '/renewal.php';
require_once __DIR__ . '/check-in.php';
require_once __DIR__ . '/refill.php';

// How long the pretend doctor takes, so both states can be shown in a demo.
const REVIEW_SECONDS = 60;

// How long a client has to reply to a question before the clinic closes the assessment. Nothing closes by itself here.
const REPLY_DAYS = 14;

// The photo a client can add to a reply.
const REPLY_PHOTO_BYTES = 5 * 1024 * 1024;

// A profile photo is kept in the session as a small square. A larger source would need too much memory to open.
const PROFILE_PHOTO_SIDE   = 192;
const PROFILE_PHOTO_PIXELS = 16 * 1000 * 1000;

// What the pretend doctor writes for each outcome of an assessment. A closed one has no message.
const SAMPLE_NOTES = [
  'question' => 'You told us about a recent illness or surgery. What was it, when did it happen, and which medicines do you take now?',
  'plan'     => 'I read your answers. These products suit what you told me. Use them every day, and message us if anything feels wrong.',
  'advice'   => 'Thank you for your answers. I’d like to see your scalp in person before you start any treatment.',
  'closed'   => '',
];

// The same for a client who asked about an Rx product, by the state of rx_decision().
// {asked} and {product} are product names.
const SAMPLE_RX_NOTES = [
  'recommended' => 'I read your answers, and {product} suits what you told me. Read about the side effects before you start, '
    . 'and message us if anything feels wrong.',
  'alternative' => 'You asked about {asked}. You haven’t tried finasteride before, so I’d start with {product} instead. '
    . 'Read about the side effects before you start, and message us if anything feels wrong.',
  'talk'        => 'Thank you for your answers. I’d like to ask you more before I can say if {asked} is right for you. '
    . 'Message us, or come and see us at the clinic.',
];

// Requested Pro product => alternative for a client who has not tried finasteride.
const SAMPLE_RX_ALTERNATIVES = [
  'RR-012' => 'RR-008',
  'RR-013' => 'RR-009',
  'RR-016' => 'RR-014',
  'RR-017' => 'RR-015',
];

// The person who logs in with Google or Apple. Everything they have is in account-sample.php.
const SAMPLE_NAME  = 'Amir Rahman';
const SAMPLE_EMAIL = 'amir.rahman@example.com';

// Contact choices on the profile, as key => on from the start.
const NOTIFICATION_DEFAULTS = ['doctor_whatsapp' => true, 'doctor_email' => true, 'reminders' => true, 'offers' => false];

/**
 * The person who is logged in, or null: id, name, email, phone, birthday, address, postcode, city, state, notifications,
 * and photo when they added one, as a data URI.
 * The id is the email of the log in. It stays the same when the profile gets another email.
 */
function site_account(): ?array
{
  return $_SESSION['account'] ?? null;
}

/** In Live the account pages, except the profile, show every client the same demo records. */
function demo_records(): array
{
  static $records = null;

  if (isset($_SESSION['preview_records'])) {
    return $_SESSION['preview_records'];
  }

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

// An order takes up to this many working days to arrive.
const DELIVERY_DAYS = 2;

/**
 * Last day to order a pack that must arrive before $days_left days have passed, or '' when that is today or earlier.
 * Counts back over working days, Monday to Friday. Public holidays are not taken into account.
 */
function order_by_date(int $days_left): string
{
  $clinic     = require __DIR__ . '/clinic.php';
  $today      = new DateTimeImmutable('today', new DateTimeZone($clinic['timezone']));
  $is_weekend = fn (DateTimeImmutable $day): bool => $day->format('N') > 5;
  $date       = $today->modify('+' . $days_left . ' days');

  while ($is_weekend($date)) {
    $date = $date->modify('-1 day');
  }

  for ($step = 0; $step < DELIVERY_DAYS; $step++) {
    do {
      $date = $date->modify('-1 day');
    } while ($is_weekend($date));
  }

  return $date > $today ? $date->format('j F') : '';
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
    $_SESSION['assessment_replies'],
    $_SESSION['rx_talks'],
    $_SESSION['reply_sent'],
    $_SESSION['consultation'],
    $_SESSION['consultation_notice'],
    $_SESSION['rounds'],
    $_SESSION['check_ins'],
    $_SESSION['renewal_sent'],
    $_SESSION['order'],
    $_SESSION['orders'],
    $_SESSION['follow_ups'],
    $_SESSION['checkout'],
    $_SESSION['checkout_draft'],
    $_SESSION['cart_removed'],
    $_SESSION['cart_swapped'],
    $_SESSION['profile_saved'],
    $_SESSION['profile_photo_removed']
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
 * Every product the person ordered, once each: [product, state of its latest order, days_left, days_total, follow_up, delivered].
 * delivered is whether a pack ever arrived, so the client can check in about it.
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
        'delivered'  => $order['state'] === 'delivered',
      ];

      // A new pack is on its way, but the client already uses an earlier one.
      if (!$items[$id]['delivered'] && $order['state'] === 'delivered') {
        $items[$id]['delivered'] = true;
        $items[$id]['follow_up'] = earlier_pack_state($order, $id, $items[$id]['state']) + $items[$id]['follow_up'];
      }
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

  $consultation = consultation_event();
  if ($consultation !== null) {
    $events[] = $consultation;
  }

  $check_ins = open_check_ins();
  if ($check_ins !== []) {
    $events[] = [
      'at'    => $check_ins[0]['sent_at'],
      'label' => 'Today',
      'title' => 'Your doctor reads your check-in',
      'text'  => 'We’ll message you when there is an answer.',
    ];
  }

  $renewal = open_renewal();
  if ($renewal !== null) {
    $events[] = [
      'at'    => $renewal['sent_at'],
      'label' => 'Within 24 hours',
      'title' => 'Our doctor reviews your renewal',
      'text'  => 'We’ll message you when your prescription is ready to order.',
    ];
  }

  usort($events, fn (array $a, array $b): int => $a['at'] <=> $b['at']);

  return $events;
}

/**
 * Prescriptions of the person, newest first. is_active means it is valid and has a pack left to order.
 * renewal is that of renewal_of(). can_renew means it ended, and nothing took its place yet.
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

  // An order counts against the prescription that was the latest for its product at that time.
  $items      = array_merge(renewed_prescriptions(), $records['prescriptions'] ?? []);
  $order_used = [];
  foreach (session_orders() as $order) {
    foreach ($order['lines'] as $line) {
      foreach ($items as $item) {
        if ($item['product'] === $line['product']['id'] && ($item['issued_at'] ?? 0) <= $order['at']) {
          $order_used[$item['number']] = ($order_used[$item['number']] ?? 0) + $line['quantity'];
          break;
        }
      }
    }
  }

  foreach ($items as $item) {
    $id = $item['product'];
    if (!isset($products[$id])) {
      continue;
    }

    $item['refills']   = max(0, $item['refills'] - ($order_used[$item['number']] ?? 0));
    $item['is_active'] = $item['is_valid'] && $item['refills'] > 0;
    $item['renewal']   = renewal_of($item['number']);
    $prescriptions[]   = ['product' => $products[$id]] + $item;
  }

  $active_ids = array_map(
    fn (array $item): string => $item['product']['id'],
    array_filter($prescriptions, fn (array $item): bool => $item['is_active'])
  );

  return array_map(fn (array $item): array => $item + [
    'can_renew' => $item['renewal']['state'] === '' && !in_array($item['product']['id'], $active_ids, true),
  ], $prescriptions);
}

/** Whether this client ordered the product since sending the current assessment. */
function rx_ordered(array $product): bool
{
  $sent_at = $_SESSION['assessment']['sent_at'] ?? null;
  if ($sent_at === null || site_account() === null) {
    return false;
  }

  foreach (session_orders() as $order) {
    if ($order['at'] < $sent_at) {
      continue;
    }

    foreach ($order['lines'] as $line) {
      if ($line['product']['id'] === $product['id']) {
        return true;
      }
    }
  }

  return false;
}

/** Every pack of a prescription product needs a doctor's permission: see refill.php. */
function can_order(array $product): bool
{
  if (!$product['prescription']) {
    return can_add_to_cart($product);
  }

  if ($product['stock'] <= 0 || site_account() === null) {
    return false;
  }

  return rx_refill_status($product['id']) === 'open' || is_recommendation_open($product['id']);
}

/** Puts everything from an earlier order in the cart again. Returns the same as cart_change(). */
function order_again(string $number): array
{
  $order = array_column(account_orders(true), null, 'number')[$number] ?? null;

  if ($order === null) {
    return ['ok' => false, 'message' => 'This order was not found. Add the products from the shop instead.'];
  }

  $added   = 0;
  $left    = [];
  $reasons = [];

  foreach ($order['lines'] as $line) {
    $product = $line['product'];
    if (cart_change('add', $product['id'], $line['quantity'])['ok']) {
      $added++;
      continue;
    }

    $left[] = $product['name'];
    if ($product['prescription'] && $product['stock'] > 0 && !can_order($product)) {
      $reasons[] = ' ' . rx_refusal($product);
    }
  }

  $reason = implode('', array_unique($reasons));
  $note   = $left === [] ? '' : ' Not added: ' . implode('; ', $left) . '.' . $reason;
  if ($added === 0) {
    return ['ok' => false, 'message' => 'These products can’t be added again right now.' . $reason];
  }

  return ['ok' => true, 'message' => $added . ($added === 1 ? ' product' : ' products') . ' added to your cart.' . $note];
}

/** Only a published prescription product can accompany an assessment. */
function assessment_product($id): ?array
{
  $product = is_string($id) ? shop_products()[$id] ?? null : null;

  return ($product['prescription'] ?? false) === true ? $product : null;
}

/** A preview takes its product only from the selected state. */
function requested_assessment_product(): ?array
{
  $key = preview_state();
  $id  = $key === 'live'
    ? $_POST['product'] ?? $_GET['product'] ?? null
    : preview_group()['states'][$key]['product'] ?? null;

  return assessment_product($id);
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

  $payload = json_decode($json, true);
  $answers = clean_answers(is_array($payload) ? $payload : []);
  $product = $answers === [] ? null : assessment_product($payload['product'] ?? null);

  // What the doctor said about the last product still counts: see product_problem_times().
  if (rx_decision()['state'] === 'talk') {
    $_SESSION['rx_talks'][$_SESSION['assessment']['product']] = $_SESSION['assessment']['sent_at'];
  }

  $_SESSION['assessment'] = [
    'number'  => 'A-' . random_int(2000, 9999),
    'answers' => $answers,
    'product' => $product['id'] ?? '',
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

/** Number of the assessment sent in this session. */
function own_assessment_number(): string
{
  return $_SESSION['assessment']['number'] ?? 'Latest';
}

function assessment_url(string $number): string
{
  return url('account/assessments/' . strtolower($number));
}

/** The client's reply to the doctor's question, or null: [text, has_photo, at]. */
function assessment_reply(string $number): ?array
{
  return $_SESSION['assessment_replies'][$number] ?? null;
}

/** Keeps a reply. Mockup: the photo itself and its file name are not kept. */
function save_assessment_reply(string $number, string $text, bool $has_photo): void
{
  $_SESSION['assessment_replies'][$number] = ['text' => $text, 'has_photo' => $has_photo, 'at' => time()];
}

/**
 * Checks a posted reply, and keeps it when nothing is wrong. Returns [text, errors], with errors as field => message.
 * After a redirect, take_reply_sent() says that it was sent.
 */
function read_assessment_reply(string $number): array
{
  if ($_POST === [] && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    // Over post_max_size, PHP drops every field.
    return ['', ['photo' => 'The photo was too large, so nothing was sent. Choose one under 5 MB and write your reply again.']];
  }

  $text   = str_replace("\r\n", "\n", posted_fields()['reply'] ?? '');
  $errors = ['reply' => '', 'photo' => reply_photo_error($_FILES['photo'] ?? null)];

  if ($text === '') {
    $errors['reply'] = 'Write a reply to the doctor’s question.';
  } elseif (mb_strlen($text) > 1000) {
    $errors['reply'] = 'Keep your reply under 1,000 characters.';
  }

  $errors = array_filter($errors);
  if ($errors === []) {
    save_assessment_reply($number, $text, ($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK);
    $_SESSION['reply_sent'] = $number;
  }

  return [$text, $errors];
}

/** The number of the assessment that just got a reply, or ''. Only the first page after the reply gets it. */
function take_reply_sent(): string
{
  $number = $_SESSION['reply_sent'] ?? '';
  unset($_SESSION['reply_sent']);

  return $number;
}

/** What is wrong with an optional photo, or ''. $file is an entry of $_FILES. The type comes from the content, not the name. */
function reply_photo_error(?array $file): string
{
  if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
    return '';
  }

  // The form takes one photo. A list of files only comes from a form sent by hand.
  if (!is_int($file['error'])) {
    return 'Choose a JPG or PNG photo.';
  }

  if (in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $file['size'] > REPLY_PHOTO_BYTES) {
    return 'Choose a photo smaller than 5 MB.';
  }

  if ($file['error'] !== UPLOAD_ERR_OK) {
    return 'The photo didn’t upload. Choose it again.';
  }

  // Silent, because a damaged file is an expected answer here.
  $type = @getimagesize($file['tmp_name'])[2] ?? 0;

  return in_array($type, [IMAGETYPE_JPEG, IMAGETYPE_PNG], true) ? '' : 'Choose a JPG or PNG photo.';
}

/**
 * A checked photo as a small square JPEG in a data URI, or '' when it cannot be opened. Cut to the middle.
 * Writing it again also removes hidden details, such as where a phone took it.
 */
function profile_photo(string $path): string
{
  [$width, $height] = @getimagesize($path) ?: [0, 0];
  $source           = $width * $height > PROFILE_PHOTO_PIXELS ? false : @imagecreatefromstring(file_get_contents($path));
  if ($source === false) {
    return '';
  }

  // Phones store a photo on its side with a note about how to turn it. The square makes the order of the steps free.
  $turn   = [3 => 180, 6 => -90, 8 => 90][@exif_read_data($path)['Orientation'] ?? 1] ?? 0;
  $side   = min($width, $height);
  $square = imagecreatetruecolor(PROFILE_PHOTO_SIDE, PROFILE_PHOTO_SIDE);
  imagefill($square, 0, 0, imagecolorallocate($square, 255, 255, 255));
  imagecopyresampled(
    $square,
    $source,
    0,
    0,
    intdiv($width - $side, 2),
    intdiv($height - $side, 2),
    PROFILE_PHOTO_SIDE,
    PROFILE_PHOTO_SIDE,
    $side,
    $side
  );

  ob_start();
  imagejpeg($turn === 0 ? $square : imagerotate($square, $turn, 0), null, 85);

  return 'data:image/jpeg;base64,' . base64_encode(ob_get_clean());
}

/** The approved Rx product ID, or '' if the answers do not fit. This sample rule is not medical advice. */
function approved_rx_id(array $answers, string $requested_id): string
{
  if (($answers['sex'] ?? []) !== ['male']
    || array_intersect($answers['changes'] ?? [], ['hairline', 'crown', 'overall']) === []
    || ($answers['health'] ?? []) !== ['none']) {
    return '';
  }

  if (in_array('finasteride', $answers['tried'] ?? [], true)) {
    return $requested_id;
  }

  return SAMPLE_RX_ALTERNATIVES[$requested_id] ?? $requested_id;
}

/**
 * A saved outcome takes priority. Otherwise the pretend doctor asks about illness or surgery once, then gives
 * advice if no Rx product fits the request. Assessments without a product still lead to a care plan.
 */
function assessment_decision(): string
{
  $assessment = $_SESSION['assessment'] ?? [];
  $outcome    = $assessment['outcome'] ?? '';

  if (is_string($outcome) && isset(SAMPLE_NOTES[$outcome])) {
    return $outcome === 'question' && assessment_reply(own_assessment_number()) !== null ? 'plan' : $outcome;
  }

  $answers = $assessment['answers'] ?? [];
  if (in_array('illness', $answers['health'] ?? [], true) && assessment_reply(own_assessment_number()) === null) {
    return 'question';
  }

  $requested = assessment_product($assessment['product'] ?? null);

  return $requested !== null && approved_rx_id($answers, $requested['id']) === '' ? 'advice' : 'plan';
}

/**
 * 'none', 'pending' (with the doctor), 'question' (the doctor waits for a reply) or 'reviewed', for the assessment sent in
 * this session. A reply starts the review again.
 */
function assessment_status(): string
{
  if (!isset($_SESSION['assessment'])) {
    return 'none';
  }

  $since = assessment_reply(own_assessment_number())['at'] ?? $_SESSION['assessment']['sent_at'];
  if (time() - $since < REVIEW_SECONDS) {
    return 'pending';
  }

  return assessment_decision() === 'question' ? 'question' : 'reviewed';
}

/** What the doctor decided about the assessment sent in this session: a key of SAMPLE_NOTES, or '' before the review is done. */
function assessment_outcome(): string
{
  return in_array(assessment_status(), ['question', 'reviewed'], true) ? assessment_decision() : '';
}

/**
 * The sample Rx decision for this session. Only 'recommended' and 'alternative' include a shop product.
 * A question or advice means 'talk'. An empty state means there is no Rx decision to show.
 */
function rx_decision(): array
{
  $none       = ['state' => '', 'product' => null];
  $assessment = $_SESSION['assessment'] ?? [];
  $requested  = assessment_product($assessment['product'] ?? null);
  if ($requested === null) {
    return $none;
  }

  $outcome = assessment_outcome();
  if ($outcome === 'question' || $outcome === 'advice') {
    return ['state' => 'talk', 'product' => null];
  }

  if ($outcome !== 'plan') {
    return $none;
  }

  $approved = assessment_product(approved_rx_id($assessment['answers'] ?? [], $requested['id']));
  if ($approved === null) {
    return $none;
  }

  return [
    'state'   => $approved['id'] === $requested['id'] ? 'recommended' : 'alternative',
    'product' => $approved,
  ];
}

/** The shop state for one prescription product. A question is still open even though rx_decision() returns talk. */
function rx_state(array $product): string
{
  if ($product['stock'] <= 0) {
    return 'sold_out';
  }

  $decision     = rx_decision();
  $chosen_id    = $decision['product']['id'] ?? '';
  $is_requested = ($_SESSION['assessment']['product'] ?? '') === $product['id'];

  // A newer renewal of the chosen product, open or ended in advice, takes the place of the decision.
  if ($chosen_id !== '' && ($chosen_id === $product['id'] || $is_requested)) {
    $renewal_state = ['pending' => 'review', 'advice' => 'talk'][newer_renewal($chosen_id)] ?? '';
    if ($renewal_state !== '') {
      return $renewal_state;
    }
  }

  // A permission that is newer than the decision takes its place.
  $status    = assessment_status();
  $can_order = can_order($product);
  if ($is_requested && !$can_order && $status === 'question') {
    return 'question';
  }
  if ($is_requested && !$can_order && $status === 'reviewed' && newer_renewal($product['id']) !== 'plan'
    && in_array($decision['state'], ['alternative', 'talk'], true)) {
    return $decision['state'];
  }

  if (isset(REFILL_TEXTS[rx_refill_status($product['id'])])) {
    return 'refill';
  }

  if ($can_order || $chosen_id === $product['id']) {
    return 'recommended';
  }

  return ['pending' => 'review', 'question' => 'question'][$status] ?? 'start';
}

/** Copy for the card, buy column and dialog, only for states that open the dialog. */
function rx_dialog_copy(array $product, string $state): array
{
  if ($state === 'review') {
    return [
      'label'       => 'In Review',
      'text'        => 'Our doctor has your answers. You will hear within 24 hours.',
      'title'       => 'Your Answers Are with Our Doctor',
      'description' => 'You will hear within 24 hours.',
    ];
  }

  if ($state === 'question') {
    $sent         = $_SESSION['assessment'];
    $is_requested = ($sent['product'] ?? '') === $product['id'];

    return [
      'label'       => 'Answer the Question',
      'text'        => 'Our doctor has a question before they can say if this product suits you.',
      'title'       => 'Our Doctor Has a Question About Your Assessment',
      'description' => 'You sent us your answers on ' . clinic_date('j F', $sent['sent_at']) . '. Our doctor needs one '
        . 'more detail before they can say which treatment is safe for you.'
        . ($is_requested ? '' : ' Your assessment also covers this product, so you don’t need a new one.'),
    ];
  }

  $name = product_base_name($product);
  if ($state === 'alternative') {
    $chosen = product_base_name(rx_decision()['product']);

    return [
      'label'       => 'Talk to Our Doctor',
      'text'        => 'Our doctor thinks ' . $chosen . ' fits you better.',
      'title'       => 'Your Doctor Chose ' . $chosen,
      'description' => 'You asked about ' . $name . '. Our doctor thinks this fits you better.',
    ];
  }

  if ($state === 'talk') {
    return [
      'label'       => 'Talk to Our Doctor',
      'text'        => 'Our doctor would like to ask you more before they can say if this product suits you.',
      'title'       => 'Your Doctor Wants to Talk First',
      'description' => 'You asked about ' . $name . '. Our doctor would like to ask you more.',
    ];
  }

  return [
    'label'       => 'Start Assessment',
    'text'        => 'This product needs a prescription. Answer 10 short questions for free, '
      . 'and a doctor will tell you if it suits you.',
    'title'       => 'Is ' . $name . ' right for you?',
    'description' => 'It needs a prescription, so a doctor checks first.',
  ];
}

/** The doctor's message for an outcome. It names the products when the client asked about an Rx product. */
function assessment_note(string $outcome, array $rx, ?array $requested): string
{
  if ($outcome === 'question') {
    return '';
  }

  if ($rx['state'] === '' || $requested === null) {
    return SAMPLE_NOTES[$outcome] ?? '';
  }

  return strtr(SAMPLE_RX_NOTES[$rx['state']], [
    '{asked}'   => product_base_name($requested),
    '{product}' => $rx['product'] === null ? '' : product_base_name($rx['product']),
  ]);
}

/**
 * Assessments of the person, newest first, then the demo ones that every client sees:
 * [number, outcome, sent, doctor, reviewed, note, prescription, answers, picks, rx, requested, asked, reply_by, question,
 * reply].
 * With a round in this session, these are those of the round, and round and earlier are set: see with_round().
 * picks are everyday products, without those inside a kit in rx. rx is that of rx_decision(), and requested the Rx product
 * the client asked about, or null. question is '' when the doctor asked nothing. reply is that of assessment_reply().
 */
function account_assessments(): array
{
  $products    = shop_products();
  $assessments = array_map(function (array $item) use ($products): array {
    $reply = assessment_reply($item['number']);

    return [
      'picks'   => array_values(array_intersect_key($products, array_flip($item['picks']))),
      'reply'   => $reply,
      // A demo assessment stays with the doctor after the reply, until Log Out.
      'outcome' => $reply === null ? $item['outcome'] : '',
    ] + $item + [
      'question'  => '',
      'asked'     => '',
      'reply_by'  => '',
      'rx'        => ['state' => '', 'product' => null],
      'requested' => null,
    ];
  }, demo_records()['assessments']);

  // What the client sent in this session comes first, newest first.
  $assessments = array_map('with_round', $assessments);
  $recent      = array_filter($assessments, fn (array $item): bool => $item['round'] !== null);
  $others      = array_filter($assessments, fn (array $item): bool => $item['round'] === null);

  // The review of the one sent in this session is pretend: see REVIEW_SECONDS.
  if (assessment_status() !== 'none') {
    $sent      = $_SESSION['assessment'];
    $number    = own_assessment_number();
    $reply     = assessment_reply($number);
    $outcome   = assessment_outcome();
    $asked     = $sent['sent_at'] + REVIEW_SECONDS;
    $rx        = rx_decision();
    $requested = assessment_product($sent['product'] ?? null);
    $in_kit    = $rx['product']['items'] ?? [];
    $recent[]  = [
      'round'        => null,
      'earlier'      => [],
      'number'       => $number,
      'outcome'      => $outcome,
      'sent'         => clinic_date('j F Y', $sent['sent_at']),
      'doctor'       => 'rujhan',
      'reviewed'     => $sent['reviewed'] ?? clinic_date('j F Y', $reply['at'] ?? $sent['sent_at']),
      'note'         => assessment_note($outcome, $rx, $requested),
      'prescription' => $sent['prescription'] ?? '',
      'answers'      => $sent['answers'],
      'picks'        => array_values(array_filter(
        doctor_picks(),
        fn (array $pick): bool => !in_array($pick['id'], $in_kit, true)
      )),
      'rx'           => $rx,
      'requested'    => $requested,
      'question'     => $outcome === 'question' || $reply !== null ? SAMPLE_NOTES['question'] : '',
      'asked'        => clinic_date('j F Y', $asked),
      'reply_by'     => clinic_date('j F Y', $asked + REPLY_DAYS * 86400),
      'reply'        => $reply,
    ];
  }

  $sent_at = fn (array $item): int => $item['round']['sent_at'] ?? $_SESSION['assessment']['sent_at'] ?? 0;
  usort($recent, fn (array $a, array $b): int => $sent_at($b) <=> $sent_at($a));

  return array_merge($recent, array_values($others));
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

  unset(
    $_SESSION['cart'],
    $_SESSION['checkout'],
    $_SESSION['checkout_draft'],
    $_SESSION['cart_removed'],
    $_SESSION['cart_swapped']
  );
}
