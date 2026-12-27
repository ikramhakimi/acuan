<?php
/**
 * Log in. Mockup: any email and password work, and the password is ignored. See data/account.php.
 * ?from=checkout goes back to checkout. ?from=assessment also sends the answers saved in the browser.
 */
require_once __DIR__ . '/data/account.php';
cart_start();

$head_noindex = true;
$page_title   = 'Log In | RR HairClinic';
$page_current = 'login';

$from   = is_string($_GET['from'] ?? null) ? $_GET['from'] : '';
$email  = '';
$errors = [];
$next   = ['checkout' => 'checkout', 'assessment' => 'assessment-quiz-complete'][$from] ?? 'account';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_same_origin();
  $fields = posted_fields();
  $email  = $fields['email'] ?? '';

  if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errors['email'] = 'Enter an email address, such as name@example.com.';
  } else {
    cart_start(true);
    // The name comes from the email, as there is no list of accounts: aina.rahman@... => Aina Rahman.
    save_account(ucwords(trim(preg_replace('/[^a-z]+/i', ' ', strstr($email, '@', true)))) ?: 'Guest', $email);

    if ($from === 'assessment') {
      save_assessment($fields['answers'] ?? '');
    }
    redirect_to($next);
  }
}

ob_start();
?>
<div class="login-fields grid gap-item">
  <?php component('input', [
    'label'      => 'Email',
    'name'       => 'email',
    'type'       => 'email',
    'value'      => $email,
    'error'      => $errors['email'] ?? '',
    'required'   => true,
    'attributes' => ['autocomplete' => 'email', 'data-error' => 'Enter an email address, such as name@example.com.'],
  ]); ?>
  <?php component('input-password', [
    'name'       => 'password',
    'required'   => true,
    'attributes' => ['data-error' => 'Enter your password.'],
  ]); ?>
  <?php if ($from === 'assessment'): ?>
    <input class="js-assessment-answers" type="hidden" name="answers" value="">
  <?php endif; ?>
</div>
<?php $form_content = ob_get_clean(); ?>
<section class="login mx-auto grid w-full max-w-sm gap-group px-gutter" aria-labelledby="login-title">
  <div class="grid gap-related text-center">
    <h1 class="text-3xl font-semibold tracking-tight text-strong" id="login-title">Log in</h1>
    <p class="text-pretty">See your assessment and your latest order.</p>
  </div>
  <?php component('form', [
    'action'  => url('login') . ($from === '' ? '' : '?from=' . rawurlencode($from)),
    'content' => $form_content,
    'errors'  => $errors,
    'actions' => [['label' => 'Log In', 'type' => 'submit', 'size' => 'lg', 'class' => 'w-full']],
  ]); ?>
  <?php if ($from === ''): ?>
    <p class="text-center text-pretty">
      New here?
      <?php component('link', ['label' => 'Start with the free assessment', 'href' => url('assessment-quiz'), 'class' => 'font-medium text-strong']); ?>
    </p>
  <?php endif; ?>
</section>
