<?php
/**
 * Last step of the assessment: an account, so a doctor can review the answers.
 * Mockup: the form and Google both open /assessment-quiz-complete, which keeps the answers in the session.
 * People who are logged in only confirm.
 */
require_once __DIR__ . '/data/account.php';
cart_start();

// Asks first when the answers would replace an assessment. See assessment-quiz.php.
if (!can_start_assessment()) {
  redirect_to('assessment-quiz');
}

$page_title       = 'Create Your Account | RR HairClinic';
$page_description = 'Create a free account to send your hair assessment to our doctor.';
$page_current     = 'assessment-quiz-register';

$assessment   = require __DIR__ . '/data/assessment.php';
$quiz_product = requested_assessment_product();
$preview_key  = preview_state();
$back_href    = $preview_key === 'live'
  ? url(assessment_quiz_path($quiz_product['id'] ?? ''))
  : preview_url($preview_key === 'send-product' ? 'quiz-product' : 'quiz-last');

$assessment_header = [
  'back_href' => $back_href,
  'status'    => 'Assessment complete',
  'percent'   => 100,
  'help_href' => $assessment['help_href'],
];

// Without JavaScript the answers arrive as a form post. With it, assessment.js fills in the hidden field.
$account = site_account();
$answers = clean_answers($_POST);
if ($answers !== [] && $quiz_product !== null) {
  $answers['product'] = $quiz_product['id'];
}

$answers_html = '<input class="js-assessment-answers" type="hidden" name="answers"'
  . attributes(['value' => $answers === [] ? '' : json_encode($answers)]) . '>';

$fields = [
  [
    'label'      => 'Full name',
    'name'       => 'name',
    'required'   => true,
    'attributes' => ['autocomplete' => 'name', 'data-error' => 'Enter your full name.'],
  ],
  [
    'label'      => 'Phone number',
    'name'       => 'phone',
    'type'       => 'tel',
    'required'   => true,
    'attributes' => [
      'autocomplete' => 'tel',
      'placeholder'  => '012 345 6789',
      'data-error'   => 'Enter your phone number.',
    ],
  ],
  [
    'label'      => 'Email',
    'name'       => 'email',
    'type'       => 'email',
    'required'   => true,
    'attributes' => ['autocomplete' => 'email', 'data-error' => 'Enter an email address, such as name@example.com.'],
  ],
];

// Confirm with the clinic before launch: the 24-hour reply, who sees the answers, no sharing, deletion and PDPA.
$intro        = ($account === null ? 'Create a free account. ' : '') . 'A doctor will review your answers and reply within 24 hours.';
$privacy_note = 'Your answers stay private, are seen only by our clinical team and are never shared or sold. '
  . 'We’ll contact you about your assessment, orders and check-ins, and you can update or delete your details at any time. '
  . 'Protected under Malaysia’s PDPA.';
?>
<section class="assessment-register mx-auto grid w-full max-w-sm gap-group" aria-labelledby="assessment-register-title">
  <div class="assessment-register-header grid gap-related text-center">
    <h1 class="text-3xl font-display font-semibold text-pretty text-strong" id="assessment-register-title">
      Send Your Answers to Our Doctor
    </h1>
    <p class="text-pretty js-assessment-intro"<?= attributes(['hidden' => $quiz_product !== null]); ?>>
      <?= e($intro); ?>
    </p>
    <p
      class="text-pretty js-assessment-product"
      <?= attributes(['data-id' => $quiz_product['id'] ?? '', 'hidden' => $quiz_product === null]); ?>
    >
      <?php if ($account === null): ?>
        Create a free account to get the doctor's answer about
        <span class="js-assessment-product-name"><?= e($quiz_product['name'] ?? ''); ?></span>.
        You will hear from us within 24 hours.
      <?php else: ?>
        Our doctor will review your answers and reply about
        <span class="js-assessment-product-name"><?= e($quiz_product['name'] ?? ''); ?></span> within 24 hours.
      <?php endif; ?>
    </p>
  </div>
  <?php if ($account !== null): ?>
    <?php component('form', [
      'action'  => url('assessment-quiz-complete'),
      'content' => $answers_html . '<p class="text-center">Logged in as <span class="font-medium text-strong">'
        . e($account['email']) . '</span></p>',
      'actions' => [['label' => 'Send to Doctor', 'type' => 'submit', 'size' => 'lg', 'class' => 'w-full']],
    ]); ?>
  <?php else: ?>
    <form method="post" action="<?= e(url('assessment-quiz-complete')); ?>">
      <?= $answers_html; ?>
      <input type="hidden" name="provider" value="google">
      <?php component('button', [
        'label'   => 'Continue with Google',
        'type'    => 'submit',
        'variant' => 'secondary',
        'size'    => 'lg',
        'class'   => 'w-full',
      ]); ?>
    </form>
    <?php component('separator', ['label' => 'or sign up with email']); ?>
    <?php ob_start(); ?>
    <div class="assessment-register-fields grid gap-item">
      <?php foreach ($fields as $field): ?>
        <?php component('input', $field); ?>
      <?php endforeach; ?>
      <?php component('input-password', [
        'name'         => 'password',
        'autocomplete' => 'new-password',
        'hint'         => 'Use at least 8 characters.',
        'required'     => true,
        'attributes'   => ['minlength' => '8', 'data-error' => 'Enter a password with at least 8 characters.'],
      ]); ?>
    </div>
    <?= $answers_html; ?>
    <?php $form_content = ob_get_clean(); ?>
    <?php component('form', [
      'action'  => url('assessment-quiz-complete'),
      'content' => $form_content,
      'actions' => [['label' => 'Send to Doctor', 'type' => 'submit', 'size' => 'lg', 'class' => 'w-full']],
    ]); ?>
    <p class="assessment-register-login text-center">
      Already have an account?
      <?php component('link', ['label' => 'Log in', 'href' => url('login?from=assessment'), 'class' => 'font-medium text-strong']); ?>
    </p>
  <?php endif; ?>
  <p class="assessment-register-privacy border-t border-border pt-group text-sm text-pretty"><?= e($privacy_note); ?></p>
</section>
