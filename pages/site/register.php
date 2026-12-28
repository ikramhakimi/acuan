<?php
/**
 * Register. Mockup: any email and password work, the password is ignored and no email is sent. See data/account.php.
 * ?from=checkout goes back to checkout. ?from=assessment also sends the answers saved in the browser.
 */
require_once __DIR__ . '/data/account.php';
cart_start();

$head_noindex = true;
$page_title   = 'Create Your Account | RR HairClinic';
$page_current = 'register';

$from   = is_string($_GET['from'] ?? null) ? $_GET['from'] : '';
$query  = $from === '' ? '' : '?from=' . rawurlencode($from);
$email  = '';
$errors = [];
$next   = ['checkout' => 'checkout', 'assessment' => 'assessment-quiz-complete'][$from] ?? 'account';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_same_origin();
  $fields   = posted_fields();
  $provider = in_array($fields['provider'] ?? '', ['google', 'apple'], true);
  $email    = $provider ? 'aina.rahman@example.com' : ($fields['email'] ?? '');

  if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errors['email'] = 'Enter an email address, such as name@example.com.';
  } else {
    log_in($email);

    // The Google and Apple buttons are a separate form, so they carry no answers.
    if ($from === 'assessment' && !$provider) {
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
  'attributes' => ['autocomplete' => 'email', 'data-error' => 'Enter an email address, such as name@example.com.'],
]);
component('input-password', [
  'name'         => 'password',
  'autocomplete' => 'new-password',
  'hint'         => 'Use at least 8 characters.',
  'required'     => true,
  'attributes'   => ['minlength' => '8', 'data-error' => 'Enter a password with at least 8 characters.'],
]);
if ($from === 'assessment') {
  echo '<input class="js-assessment-answers" type="hidden" name="answers" value="">';
}

$auth = [
  'action'       => url('register') . $query,
  'title'        => 'Create your account',
  'intro'        => 'Get started with your RR HairClinic account.',
  'errors'       => $errors,
  'fields'       => ob_get_clean(),
  'note'         => '<p class="auth-consent text-center text-sm text-pretty">'
    . 'By creating an account, you agree to our Privacy Policy.</p>',
  'submit'       => 'Create Account',
  'switch_text'  => 'Already have an account?',
  'switch_label' => 'Log in',
  'switch_href'  => url('login') . $query,
];

include __DIR__ . '/partials/auth.php';
