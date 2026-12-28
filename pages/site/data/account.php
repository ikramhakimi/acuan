<?php

// Mockup of the account, the assessment and orders. Everything lives in the visitor's own session: there is no database,
// no payment, no email, and any email and password log in. Passwords are never read or kept.
require_once __DIR__ . '/cart.php';

// How long the pretend doctor takes, so both states can be shown in a demo.
const REVIEW_SECONDS = 60;

/** The person who is logged in: [name, email, phone], or null. */
function site_account(): ?array
{
  return $_SESSION['account'] ?? null;
}

function save_account(string $name, string $email, string $phone = ''): void
{
  session_regenerate_id(true);
  $_SESSION['account'] = ['name' => $name, 'email' => $email, 'phone' => $phone];
}

/** Logs in with an email address alone. There is no list of accounts, so the name comes from the email. */
function log_in(string $email): void
{
  cart_start(true);
  // aina.rahman@... => Aina Rahman.
  save_account(ucwords(trim(preg_replace('/[^a-z]+/i', ' ', strstr($email, '@', true)))) ?: 'Guest', $email);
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

/** Keeps the answers of a form post. The field holds JSON, written by assessment.js. */
function save_assessment(string $json): void
{
  $answers = json_decode($json, true);

  $_SESSION['assessment'] = [
    'answers' => clean_answers(is_array($answers) ? $answers : []),
    'sent_at' => time(),
  ];
}

/** 'none', 'pending' (with the doctor) or 'reviewed'. */
function assessment_status(): string
{
  if (!isset($_SESSION['assessment'])) {
    return 'none';
  }

  return time() - $_SESSION['assessment']['sent_at'] < REVIEW_SECONDS ? 'pending' : 'reviewed';
}

/** Products the doctor picked, once the review is done. Sample rule: scalp concerns get no styling powder. */
function doctor_picks(): array
{
  if (assessment_status() !== 'reviewed') {
    return [];
  }

  $answers   = $_SESSION['assessment']['answers'];
  $has_scalp = ($answers['goal'] ?? []) === ['scalp'] || array_diff($answers['scalp'] ?? [], ['normal']) !== [];
  $ids       = $has_scalp ? ['RR-001', 'RR-002'] : ['RR-001', 'RR-002', 'RR-003'];

  return array_values(array_intersect_key(shop_products(), array_flip($ids)));
}

/** Turns the cart into an order and empties the cart. $details are the fields of the checkout form. */
function place_order(array $details): void
{
  $lines = cart_lines();

  $_SESSION['order'] = [
    'number'  => 'RR-' . date('ymd') . '-' . random_int(1000, 9999),
    'date'    => date('j F Y'),
    'lines'   => $lines,
    'total'   => array_sum(array_column($lines, 'amount')),
    'details' => $details,
  ];

  unset($_SESSION['cart'], $_SESSION['checkout'], $_SESSION['cart_removed']);
}
