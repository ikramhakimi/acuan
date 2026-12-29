<?php
/**
 * Shown after the account step of the assessment. assessment.js clears the answers saved in the browser.
 * Mockup: the account and the answers stay in the session, and no doctor receives them. See data/account.php.
 * Confirm the 24-hour reply and the steps below with the clinic before launch.
 */
require_once __DIR__ . '/data/account.php';
cart_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_same_origin();
  cart_start(true);
  $fields = posted_fields();

  if (($fields['provider'] ?? '') === 'google') {
    // Sample person, in place of the one Google would return.
    save_account(SAMPLE_NAME, SAMPLE_EMAIL);
  } elseif (site_account() === null) {
    if (($fields['name'] ?? '') === '' || filter_var($fields['email'] ?? '', FILTER_VALIDATE_EMAIL) === false) {
      redirect_to('assessment-quiz-register');
    }
    save_account($fields['name'], $fields['email'], $fields['phone'] ?? '');
  }

  // A form sent twice only shows this page again. Answers that would replace a review are asked about first.
  if (assessment_status() === 'reviewed' && !can_start_assessment()) {
    redirect_to('assessment-quiz');
  }

  save_assessment($fields['answers'] ?? '');
  redirect_to('assessment-quiz-complete');
}

// Only for answers that are with the doctor. /login and /register also come here when the answers were not saved.
if (assessment_status() !== 'pending') {
  redirect_to('assessment-quiz');
}

$head_noindex = true;
$page_title   = 'Assessment Sent | RR HairClinic';
$page_current = 'assessment-quiz-complete';

$assessment = require __DIR__ . '/data/assessment.php';

$next_steps = [
  ['title' => 'A doctor reviews your answers', 'text' => 'This takes up to 24 hours.'],
  ['title' => 'We contact you', 'text' => 'We use the details on your account.'],
  ['title' => 'You decide what to do next', 'text' => 'There is no need to buy anything.'],
];
?>
<section
  class="assessment-complete mx-auto grid w-full max-w-medium gap-section px-gutter js-assessment-complete"
  aria-labelledby="assessment-complete-title"
>
  <div class="grid gap-item">
    <h1 class="text-4xl font-display font-semibold text-pretty text-strong" id="assessment-complete-title">
      Your Answers Are with Our Doctor
    </h1>
    <p class="text-base text-pretty">Thank you. You will hear from us within 24 hours.</p>
  </div>
  <div class="grid gap-group rounded-container bg-mist p-container-xl">
    <h2 class="text-lg font-semibold text-strong">What Happens Next</h2>
    <ol class="grid gap-item" role="list">
      <?php foreach ($next_steps as $index => $step): ?>
        <li class="flex gap-item">
          <span class="text-lg font-semibold text-primary tabular-nums" aria-hidden="true"><?= $index + 1; ?></span>
          <div class="grid gap-tight">
            <h3 class="text-base font-semibold text-strong"><?= e($step['title']); ?></h3>
            <p><?= e($step['text']); ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
  <div class="flex flex-wrap gap-related">
    <?php component('button', [
      'label' => 'Go to Your Account',
      'size'  => 'lg',
      'href'  => preview_account_url(url('account')),
    ]); ?>
    <?php component('button', [
      'label'   => 'Browse Products',
      'variant' => 'secondary',
      'size'    => 'lg',
      'href'    => url('shop'),
    ]); ?>
    <?php component('button', [
      'label'      => 'Ask on WhatsApp',
      'variant'    => 'secondary',
      'size'       => 'lg',
      'href'       => $assessment['help_href'],
      'attributes' => ['target' => '_blank', 'rel' => 'noopener', 'aria-label' => 'Ask on WhatsApp (opens in a new tab)'],
    ]); ?>
  </div>
</section>
