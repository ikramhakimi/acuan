<?php
/**
 * Log in. Mockup: any email and password work, and the password is ignored. Google and Apple log in a sample person.
 * ?from=checkout goes back to checkout. ?from=assessment also sends the answers saved in the browser.
 */
require_once __DIR__ . '/data/account.php';
cart_start();

$head_noindex = true;
$page_title   = 'Log In | RR HairClinic';
$page_current = 'login';

$from   = is_string($_GET['from'] ?? null) ? $_GET['from'] : '';
$query  = $from === '' ? '' : '?from=' . rawurlencode($from);
$email  = '';
$errors = [];
$next   = ['checkout' => 'checkout', 'assessment' => 'assessment-quiz-complete'][$from] ?? 'account';

$messages = [
  'email'    => (require __DIR__ . '/data/checkout.php')['contact']['email']['error'],
  'password' => 'Enter your password.',
];

if (preview_state() === 'form-errors') {
  $errors = $messages;
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_same_origin();
  $fields   = posted_fields();
  $provider = in_array($fields['provider'] ?? '', ['google', 'apple'], true);
  $email    = $provider ? SAMPLE_EMAIL : ($fields['email'] ?? '');

  if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errors['email'] = $messages['email'];
  } else {
    log_in($email);

    if ($from === 'assessment') {
      save_assessment($fields['answers'] ?? '');
    }
    redirect_to($next);
  }
}

ob_start();
component('input', [
  'label'      => 'Email',
  'name'       => 'email',
  'type'       => 'email',
  'value'      => $email,
  'error'      => $errors['email'] ?? '',
  'required'   => true,
  'attributes' => ['autocomplete' => 'email', 'data-error' => $messages['email']],
]);
component('input-password', [
  'name'       => 'password',
  'error'      => $errors['password'] ?? '',
  'required'   => true,
  'attributes' => ['data-error' => $messages['password']],
]);
component('link', [
  'label' => 'Forgot password?',
  'href'  => url('forgot-password') . $query,
  'class' => 'justify-self-end',
]);

$auth = [
  'action'       => url('login') . $query,
  'title'        => 'Welcome Back',
  'intro'        => 'Log in to your RR HairClinic account.',
  'errors'       => $errors,
  'fields'       => ob_get_clean(),
  'hidden'       => $from === 'assessment' ? '<input class="js-assessment-answers" type="hidden" name="answers" value="">' : '',
  'note'         => '',
  'submit'       => 'Log In',
  'switch_text'  => 'New to RR HairClinic?',
  'switch_label' => 'Create an account',
  'switch_href'  => url('register') . $query,
];

include __DIR__ . '/partials/auth.php';
