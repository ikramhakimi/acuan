<?php
/**
 * Register. Mockup: any email and password work, the password is ignored and no email is sent. See data/account.php.
 * Google and Apple sign up a sample person, who already has a name and phone number.
 * ?from=checkout goes back to checkout. ?from=assessment also sends the answers saved in the browser.
 */
require_once __DIR__ . '/data/account.php';
cart_start();

$head_noindex = true;
$page_title   = 'Create Your Account | RR HairClinic';
$page_current = 'register';

$from   = is_string($_GET['from'] ?? null) ? $_GET['from'] : '';
$query  = $from === '' ? '' : '?from=' . rawurlencode($from);
$values = [];
$errors = [];
$next   = ['checkout' => 'checkout', 'assessment' => 'assessment-quiz-complete'][$from] ?? 'account';

// The same fields as the checkout, so the saved values fill it in.
$checkout        = require __DIR__ . '/data/checkout.php';
$register_fields = [
  'name'  => $checkout['delivery']['name'],
  'phone' => $checkout['contact']['phone'],
  'email' => $checkout['contact']['email'],
];
$password_error  = 'Enter a password with at least 8 characters.';

if (preview_state() === 'form-errors') {
  $errors             = array_map(fn (array $field): string => $field['error'], $register_fields);
  $errors['password'] = $password_error;
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_same_origin();
  $values   = posted_fields();
  $provider = in_array($values['provider'] ?? '', ['google', 'apple'], true);

  foreach ($provider ? [] : $register_fields as $name => $field) {
    $value    = $values[$name] ?? '';
    $is_valid = $value !== ''
      && (($field['type'] ?? '') !== 'email' || filter_var($value, FILTER_VALIDATE_EMAIL) !== false)
      && (!isset($field['pattern']) || preg_match('/^' . $field['pattern'] . '$/D', $value) === 1);

    if (!$is_valid) {
      $errors[$name] = $field['error'];
    }
  }

  if ($errors === []) {
    cart_start(true);

    if ($provider) {
      save_account(SAMPLE_NAME, SAMPLE_EMAIL);
    } else {
      save_account($values['name'], $values['email'], $values['phone']);
    }

    if ($from === 'assessment') {
      save_assessment($values['answers'] ?? '');
    }
    redirect_to($next);
  }
}

ob_start();
foreach ($register_fields as $name => $field) {
  component('input', [
    'label'      => $field['label'],
    'name'       => $name,
    'type'       => $field['type'] ?? 'text',
    'value'      => $values[$name] ?? '',
    'error'      => $errors[$name] ?? '',
    'required'   => true,
    'attributes' => [
      'autocomplete' => $field['autocomplete'],
      'pattern'      => $field['pattern'] ?? '',
      'data-error'   => $field['error'],
    ],
  ]);
}
component('input-password', [
  'name'         => 'password',
  'autocomplete' => 'new-password',
  'hint'         => 'Use at least 8 characters.',
  'error'        => $errors['password'] ?? '',
  'required'     => true,
  'attributes'   => ['minlength' => '8', 'data-error' => $password_error],
]);

$privacy_link = component_html('link', [
  'label' => 'Privacy Policy',
  'href'  => url('policies/privacy'),
  'class' => 'font-medium text-strong',
]);

$auth = [
  'action'       => url('register') . $query,
  'title'        => 'Create Your Account',
  'intro'        => 'Get started with your RR HairClinic account.',
  'errors'       => $errors,
  'fields'       => ob_get_clean(),
  'hidden'       => $from === 'assessment' ? '<input class="js-assessment-answers" type="hidden" name="answers" value="">' : '',
  'note'         => '<p class="auth-consent text-center text-sm text-pretty">'
    . 'By creating an account, you agree to our ' . $privacy_link . '.</p>',
  'submit'       => 'Create Account',
  'switch_text'  => 'Already have an account?',
  'switch_label' => 'Log in',
  'switch_href'  => url('login') . $query,
];

include __DIR__ . '/partials/auth.php';
