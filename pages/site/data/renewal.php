<?php

// Mockup of coming back to the doctor. A new round belongs to an earlier assessment, so nothing the client sent before is lost.
// Loaded by account.php. Rounds are in $_SESSION['rounds'], by assessment number, oldest first:
//   reason ('renewal' or 'concern'), sent_at, answers, photos (how many), check_in_at (when it reuses a check-in, or null),
//   prescription (the one it renews), product, doctor, directions, and new_number (the prescription after an approval).
//   concerns are the check-ins about a problem that opened or joined it, and joined_at is when the last one joined.
// A round for a concern has no answers, prescription or new_number of its own. An assessment never has two open rounds.
// The questions, the messages and the decision are samples: a doctor must confirm them before launch.

// A renewed prescription: packs that can be ordered, and how long it is valid.
const RENEWAL_PACKS  = 3;
const RENEWAL_MONTHS = 6;

// A check-in this recent is used again, so the client answers the health question only.
const CHECK_IN_DAYS = 14;

const RENEWAL_PHOTOS = [
  'top'   => ['label' => 'Top of your head', 'hint' => 'Looking down at your crown, from above.'],
  'front' => ['label' => 'Front hairline', 'hint' => 'Face the camera with your hair pulled back.'],
  'crown' => ['label' => 'Crown', 'hint' => 'The back of the top of your head. Ask someone to help.'],
];

// What the pretend doctor writes about a renewal.
const RENEWAL_NOTES = [
  'plan'   => 'I looked at your photos and read your answers. You can carry on with the same treatment. Your new prescription is ready to order.',
  'advice' => 'Thank you for telling me. I’d like to talk about your answers before you take more of this treatment. Please don’t start a new '
    . 'pack until we have spoken.',
];

/** Questions of a renewal, in the shape of data/assessment.php. The last one is the health question of the assessment. */
function renewal_questions(bool $only_health = false): array
{
  $health = ['health' => (require __DIR__ . '/assessment.php')['questions']['health']];
  if ($only_health) {
    return $health;
  }

  return [
    'usage'        => [
      'title'       => 'How often have you used your treatment?',
      'description' => 'Be honest. It helps your doctor judge how well it’s working.',
      'options'     => [
        'directed' => 'Every day, as directed',
        'most'     => 'Most days',
        'some'     => 'Some days',
        'stopped'  => 'I’ve stopped using it',
      ],
    ],
    'change'       => [
      'title'       => 'How does your hair look since you started?',
      'description' => 'Most people see changes after 3 to 6 months.',
      'options'     => [
        'better' => 'Better',
        'same'   => 'About the same',
        'worse'  => 'Worse',
        'unsure' => 'Not sure',
      ],
    ],
    'shedding'     => [
      'title'       => 'How is your hair shedding?',
      'description' => 'Some extra shedding in the first weeks can be normal with treatment.',
      'options'     => [
        'less'   => 'Less than before',
        'same'   => 'About the same',
        'more'   => 'More than before',
        'unsure' => 'Not sure',
      ],
    ],
    'side_effects' => [
      'title'       => 'Have you noticed any of these?',
      'description' => 'Select all that apply.',
      'multiple'    => true,
      'exclusive'   => 'none',
      'options'     => [
        'libido'   => 'Lower sex drive',
        'erection' => 'Erection problems',
        'breast'   => 'Breast tenderness or swelling',
        'mood'     => 'Low mood',
        'heart'    => 'Dizziness or a fast heartbeat',
        'swelling' => 'Swollen ankles or face',
        'itch'     => 'Itchy or irritated scalp',
        'none'     => 'None of these',
      ],
    ],
  ] + $health;
}

/**
 * Valid answers of a form post, as question => list of values. A question with a value that is not in its list is left out, as if it
 * had no answer. "None of these" does not count beside another answer.
 */
function renewal_answers(array $post, array $questions): array
{
  $answers = [];

  foreach ($questions as $name => $question) {
    $is_multiple = !empty($question['multiple']);
    $posted      = (array) ($post[$name] ?? []);
    $values      = array_values(array_intersect(
      array_map('strval', array_keys($question['options'])),
      array_filter($posted, 'is_string')
    ));

    if (count($values) !== count($posted) || (!$is_multiple && count($values) > 1)) {
      continue;
    }

    if ($is_multiple && count($values) > 1) {
      $values = array_values(array_diff($values, [$question['exclusive']]));
    }

    if ($values !== []) {
      $answers[$name] = $values;
    }
  }

  return $answers;
}

/**
 * The last check-in about a product when a renewal can use its answers again, or null. A problem that the client sent after it asks
 * for all the questions again.
 */
function recent_check_in(string $assessment, string $product_id): ?array
{
  $check_ins = array_filter(
    $_SESSION['check_ins'][$assessment] ?? [],
    fn (array $item): bool => $item['product'] === $product_id
  );
  $check_in  = end($check_ins);
  if ($check_in === false || $check_in['type'] !== 'progress') {
    return null;
  }

  return time() - $check_in['sent_at'] < CHECK_IN_DAYS * 86400 ? $check_in : null;
}

/** The latest round of an assessment, or null when the client never came back to it. */
function current_round(string $assessment): ?array
{
  $rounds = $_SESSION['rounds'][$assessment] ?? [];

  return $rounds === [] ? null : end($rounds);
}

/**
 * What the pretend doctor decides: '' during the review, 'plan' (renewed) or 'advice'. Sample rule: any side effect or health
 * condition needs a talk first, and so does a concern. A concern that joins starts the review again.
 */
function round_outcome(array $round): string
{
  if (time() - ($round['joined_at'] ?? $round['sent_at']) < REVIEW_SECONDS) {
    return '';
  }

  if (!empty($round['concerns'])) {
    return 'advice';
  }

  $concerns = array_merge($round['answers']['side_effects'] ?? [], $round['answers']['health'] ?? []);

  return array_diff($concerns, ['none']) === [] ? 'plan' : 'advice';
}

/** Every round of every assessment, each with the number of its assessment. */
function all_rounds(): array
{
  $all = [];

  foreach ($_SESSION['rounds'] ?? [] as $assessment => $rounds) {
    foreach ($rounds as $round) {
      $all[] = $round + ['assessment' => $assessment];
    }
  }

  return $all;
}

/** The renewal that is with the doctor now, or null. There is one at a time. */
function open_renewal(): ?array
{
  $open = array_filter(
    all_rounds(),
    fn (array $round): bool => $round['reason'] === 'renewal' && round_outcome($round) === ''
  );

  return reset($open) ?: null;
}

/** The round about a concern that is with the doctor now, or null. A renewal of the same assessment waits for it. */
function open_concern(string $assessment): ?array
{
  $round = current_round($assessment);

  return $round !== null && $round['reason'] === 'concern' && round_outcome($round) === '' ? $round : null;
}

/** Sends a check-in about a problem to the doctor. It joins the open round of the assessment, or opens one. */
function add_concern(array $assessment, array $check_in): void
{
  $number = $assessment['number'];
  $round  = current_round($number);

  if ($round !== null && round_outcome($round) === '') {
    $last = array_key_last($_SESSION['rounds'][$number]);
    $_SESSION['rounds'][$number][$last]['concerns'][] = $check_in;
    $_SESSION['rounds'][$number][$last]['joined_at']  = $check_in['sent_at'];
    return;
  }

  $_SESSION['rounds'][$number][] = [
    'reason'       => 'concern',
    'sent_at'      => $check_in['sent_at'],
    'answers'      => [],
    'photos'       => 0,
    'check_in_at'  => null,
    'prescription' => '',
    'product'      => $check_in['product'],
    'doctor'       => $assessment['doctor'],
    'directions'   => '',
    'new_number'   => '',
    'concerns'     => [$check_in],
  ];
}

/** Sends a renewal: a new round of the assessment that the prescription came from. It takes over the answers of a check-in. */
function start_renewal(array $prescription, array $answers, int $photos, ?array $check_in): void
{
  $_SESSION['rounds'][$prescription['assessment']][] = [
    'reason'       => 'renewal',
    'sent_at'      => time(),
    'answers'      => $answers + ($check_in['answers'] ?? []),
    'photos'       => $photos,
    'check_in_at'  => $check_in['sent_at'] ?? null,
    'prescription' => $prescription['number'],
    'product'      => $prescription['product']['id'],
    'doctor'       => $prescription['doctor'],
    'directions'   => $prescription['directions'],
    'new_number'   => 'RX-' . random_int(3000, 9999),
  ];
}

/** Prescriptions that the doctor renewed in this session, newest first, in the shape of account-sample.php. */
function renewed_prescriptions(): array
{
  $approved = array_filter(all_rounds(), fn (array $round): bool => round_outcome($round) === 'plan');
  usort($approved, fn (array $a, array $b): int => $b['sent_at'] <=> $a['sent_at']);

  return array_map(function (array $round): array {
    $issued = new DateTimeImmutable(clinic_date('Y-m-d e', $round['sent_at']));

    return [
      'number'     => $round['new_number'],
      'product'    => $round['product'],
      'doctor'     => $round['doctor'],
      'issued'     => $issued->format('j F Y'),
      'issued_at'  => $round['sent_at'],
      'until'      => $issued->modify('+' . RENEWAL_MONTHS . ' months')->format('j F Y'),
      'is_valid'   => true,
      'refills'    => RENEWAL_PACKS,
      'directions' => $round['directions'],
      'assessment' => $round['assessment'],
    ];
  }, $approved);
}

/** Where the renewal of a prescription is: [state, new_number]. state is '' (not sent), 'pending', 'plan' or 'advice'. */
function renewal_of(string $prescription): array
{
  $rounds = array_filter(all_rounds(), fn (array $round): bool => $round['prescription'] === $prescription);
  $round  = end($rounds);

  if ($round === false) {
    return ['state' => '', 'new_number' => ''];
  }

  return ['state' => round_outcome($round) ?: 'pending', 'new_number' => $round['new_number']];
}

/**
 * The state of the latest renewal of a product, as in renewal_of(), when it was sent after the current assessment. Otherwise ''.
 * The doctor's newest answer about a product counts.
 */
function newer_renewal(string $product_id): string
{
  $latest = null;
  $since  = $_SESSION['assessment']['sent_at'] ?? PHP_INT_MAX;

  foreach (all_rounds() as $round) {
    $is_match = $round['reason'] === 'renewal' && $round['product'] === $product_id;
    if ($is_match && $round['sent_at'] >= max($since, $latest['sent_at'] ?? 0)) {
      $latest = $round;
    }
  }

  return $latest === null ? '' : (round_outcome($latest) ?: 'pending');
}

/** Address of the renewal of a prescription. A preview opens its first step. */
function renewal_url(string $prescription): string
{
  return url('account/renewal') . '?' . http_build_query(
    preview_state() === 'live' ? ['prescription' => strtolower($prescription)] : ['state' => 'renew-photos']
  );
}

/** What the pretend doctor wrote about a round. Each concern in it gets its own message. */
function round_note(array $round): string
{
  $outcome = round_outcome($round);
  if ($outcome === '') {
    return '';
  }

  $notes = $round['reason'] === 'renewal' ? [RENEWAL_NOTES[$outcome]] : [];

  return implode("\n\n", array_unique(array_merge($notes, array_map('check_in_note', $round['concerns'] ?? []))));
}

/** An assessment as one of its rounds shows it. */
function round_view(array $assessment, array $round): array
{
  $outcome = round_outcome($round);

  return [
    'round'        => $round,
    'outcome'      => $outcome,
    'sent'         => clinic_date('j F Y', $round['sent_at']),
    'reviewed'     => clinic_date('j F Y', $round['joined_at'] ?? $round['sent_at']),
    'doctor'       => $round['doctor'],
    'note'         => round_note($round),
    'prescription' => $outcome === 'plan' ? $round['new_number'] : '',
    'picks'        => $outcome === 'plan' ? $assessment['picks'] : [],
    'question'     => '',
    'reply'        => null,
  ] + $assessment;
}

/**
 * An assessment with its latest round in front. 'earlier' lists the rounds before it, newest first, and then the assessment as it
 * was. Without a round, 'round' is null and 'earlier' is empty.
 */
function with_round(array $assessment): array
{
  $first  = $assessment + ['round' => null];
  $views  = array_map(
    fn (array $round): array => round_view($assessment, $round),
    $_SESSION['rounds'][$assessment['number']] ?? []
  );
  $latest = array_pop($views);

  return $latest === null
    ? $first + ['earlier' => []]
    : $latest + ['earlier' => array_merge(array_reverse($views), [$first])];
}

/** Answers of a round as question and answer, in the shape of answer_items(). */
function round_items(array $round): array
{
  $items = [];
  if ($round['reason'] === 'renewal') {
    $items[] = $round['check_in_at'] !== null
      ? ['label' => 'Photos', 'value' => 'From your check-in on ' . clinic_date('j F Y', $round['check_in_at'])]
      : ['label' => 'Photos', 'value' => $round['photos'] . ' photos'];
  }

  $items = array_merge($items, question_items(renewal_questions(), $round['answers']));

  foreach ($round['concerns'] ?? [] as $concern) {
    $product = shop_products()[$concern['product']];
    $items   = array_merge($items, [['label' => 'Problem with', 'value' => $product['name']]], check_in_items($concern));
  }

  return $items;
}

function question_items(array $questions, array $answers): array
{
  $items = [];
  foreach ($questions as $name => $question) {
    if (isset($answers[$name])) {
      $labels  = array_map(fn (string $value): string => $question['options'][$value], $answers[$name]);
      $items[] = ['label' => $question['title'], 'value' => implode(', ', $labels)];
    }
  }

  return $items;
}
