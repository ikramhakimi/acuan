<?php
/**
 * Forgot password, with its "check your email" state at ?sent=1. Mockup: no email is sent, and there is no reset link.
 * The email is shown once and not kept. The page never says if an account exists. ?from= goes back to /login.
 */
require_once __DIR__ . '/data/account.php';
cart_start();

$from   = is_string($_GET['from'] ?? null) ? $_GET['from'] : '';
$origin = $from === '' ? [] : ['from' => $from];
$query  = $origin === [] ? '' : '?' . http_build_query($origin);
$email  = '';
$errors = [];

$preview_key = preview_state();
$sent        = $preview_key === 'live' ? isset($_GET['sent']) : $preview_key === 'email-sent';
$email_error = (require __DIR__ . '/data/checkout.php')['contact']['email']['error'];

if ($preview_key === 'form-errors') {
  $errors['email'] = $email_error;
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_same_origin();
  $email = posted_fields()['email'] ?? '';

  if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errors['email'] = $email_error;
  } else {
    cart_start(true);
    $_SESSION['password_reset_email'] = $email;
    redirect_to('forgot-password?' . http_build_query(['sent' => 1] + $origin));
  }
} elseif ($sent) {
  $email = $_SESSION['password_reset_email'] ?? '';
  unset($_SESSION['password_reset_email']);
}

$head_noindex = true;
$page_title   = ($sent ? 'Check Your Email' : 'Forgot Your Password?') . ' | RR HairClinic';
$page_current = 'forgot-password';

if ($sent) {
  $auth = [
    'title'        => 'Check Your Email',
    'intro'        => 'If an account uses ' . ($email === '' ? 'this email' : $email)
      . ', you will get a link to reset your password.',
    'body'         => component_html('button', [
      'label' => 'Back to Log In',
      'href'  => url('login') . $query,
      'size'  => 'lg',
      'class' => 'w-full',
    ]),
    'switch_text'  => 'No email after a few minutes?',
    'switch_label' => 'Try another email',
    'switch_href'  => url('forgot-password') . $query,
  ];
} else {
  $auth = [
    'title'        => 'Forgot Your Password?',
    'intro'        => 'Enter your email and we will send you a link to reset it.',
    'body'         => component_html('form', [
      'action'  => url('forgot-password') . $query,
      'content' => component_html('input', [
        'label'      => 'Email',
        'name'       => 'email',
        'type'       => 'email',
        'value'      => $email,
        'error'      => $errors['email'] ?? '',
        'required'   => true,
        'attributes' => [
          'autocomplete' => 'email',
          'data-error'   => $email_error,
        ],
      ]),
      'errors'  => $errors,
      'actions' => [['label' => 'Send Reset Link', 'type' => 'submit', 'size' => 'lg', 'class' => 'w-full']],
    ]),
    'switch_text'  => 'Remember your password?',
    'switch_label' => 'Log in',
    'switch_href'  => url('login') . $query,
  ];
}

include __DIR__ . '/partials/auth.php';
