<?php
/**
 * Last step of the assessment: an account, so a doctor can review the answers.
 * Placeholder: no account is created. Google and the form open /account, and Log in opens /login. Neither exists yet.
 */
$page_title       = 'Create Your Account | RR HairClinic';
$page_description = 'Create a free account to send your hair assessment to our doctor.';
$page_current     = 'assessment-quiz-register';

$assessment = require __DIR__ . '/data/assessment.php';

$assessment_header = [
  'back_href' => url('assessment-quiz'),
  'status'    => 'Assessment complete',
  'percent'   => 100,
  'help_href' => $assessment['help_href'],
];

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
$intro        = 'Create a free account. A doctor will review your answers and reply within 24 hours.';
$privacy_note = 'Your answers stay private, are seen only by our clinical team and are never shared or sold. '
  . 'We’ll only contact you about your assessment, and you can update or delete your details at any time. '
  . 'Protected under Malaysia’s PDPA.';
?>
<section class="assessment-register mx-auto grid w-full max-w-sm gap-group" aria-labelledby="assessment-register-title">
  <div class="assessment-register-header grid gap-related text-center">
    <h1 class="text-3xl font-semibold tracking-tight text-pretty text-strong" id="assessment-register-title">
      Send your answers to our doctor
    </h1>
    <p class="text-pretty"><?= e($intro); ?></p>
  </div>
  <?php component('button', [
    'label'   => 'Continue with Google',
    'variant' => 'secondary',
    'size'    => 'lg',
    'href'    => url('account'),
    'class'   => 'w-full',
  ]); ?>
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
  <?php $form_content = ob_get_clean(); ?>
  <?php component('form', [
    'action'  => url('account'),
    'content' => $form_content,
    'actions' => [['label' => 'Send to Doctor', 'type' => 'submit', 'size' => 'lg', 'class' => 'w-full']],
  ]); ?>
  <p class="assessment-register-login text-center">
    Already have an account?
    <?php component('link', ['label' => 'Log in', 'href' => url('login'), 'class' => 'font-medium text-strong']); ?>
  </p>
  <p class="assessment-register-privacy border-t border-border pt-group text-sm text-pretty"><?= e($privacy_note); ?></p>
</section>
