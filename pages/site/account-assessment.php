<?php
/**
 * One assessment: /account/assessments/a-1042. What the doctor decided, what to do next, and the answers.
 * Outcomes: none yet, a question, a care plan, advice, or closed. See account_assessments() in data/account.php.
 * After a renewal or a problem it shows that round, with the earlier rounds and the first answers below. See data/renewal.php.
 * A reply to a question posts here. Mockup: the photo is checked and never stored.
 */
require_once __DIR__ . '/partials/account-page.php';

account_or_login();
$assessments = array_column(account_assessments(), null, 'number');
$assessment  = array_change_key_case($assessments)[$route_params['number']] ?? null;

if ($assessment === null) {
  http_response_code(404);
  include APP_ROOT . '/pages/404.php';
  return;
}

$page_path    = 'account/assessments/' . strtolower($assessment['number']);
$reply_text   = '';
$reply_errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_same_origin();

  // One reply per question. A second post only shows the page again.
  if ($assessment['outcome'] !== 'question') {
    redirect_to($page_path);
  }

  $reply_text = str_replace("\r\n", "\n", posted_fields()['reply'] ?? '');

  if ($_POST === [] && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    // Over post_max_size, PHP drops every field.
    $reply_errors['photo'] = 'The photo was too large, so nothing was sent. Choose one under 5 MB and write your reply again.';
  } else {
    if ($reply_text === '') {
      $reply_errors['reply'] = 'Write a reply to the doctor’s question.';
    } elseif (mb_strlen($reply_text) > 1000) {
      $reply_errors['reply'] = 'Keep your reply under 1,000 characters.';
    }

    $reply_errors['photo'] = reply_photo_error($_FILES['photo'] ?? null);
    $reply_errors          = array_filter($reply_errors);
  }

  if ($reply_errors === []) {
    $has_photo = ($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK;
    save_assessment_reply($assessment['number'], $reply_text, $has_photo);
    $_SESSION['reply_sent'] = $assessment['number'];
    redirect_to($page_path);
  }
}

$is_reply_sent = ($_SESSION['reply_sent'] ?? '') === $assessment['number'];
unset($_SESSION['reply_sent']);

$head_noindex  = true;
$page_title    = 'Assessment ' . $assessment['number'] . ' | RR HairClinic';
$page_current  = 'account';
$page_has_band = true;

$titles       = [
  ''         => 'With Our Doctor',
  'question' => 'Your Doctor Has a Question',
  'plan'     => 'Your Care Plan',
  'advice'   => 'Your Doctor’s Advice',
  'closed'   => 'Assessment Closed',
];
$outcome      = $assessment['outcome'];
$ordered_ids  = array_map(fn (array $item): string => $item['product']['id'], account_products());
$prescription = array_column(account_prescriptions(true), null, 'number')[$assessment['prescription']] ?? null;

// A new assessment would replace one that is with the doctor or waits for a reply, so that one opens instead.
$restart_button = ['label' => 'Start Again', 'href' => url('assessment-quiz'), 'class' => 'js-assessment-start'];
if (in_array(assessment_status(), ['pending', 'question'], true)) {
  $restart_button = [
    'label' => 'See Current Assessment',
    'href'  => preview_account_url(assessment_url(own_assessment_number())),
  ];
}

// One tile with buttons. $buttons are props of the button component.
$render_buttons = function (array $buttons): void {
  ?>
  <div class="<?= e(ACCOUNT_TILE); ?>">
    <div class="flex flex-wrap gap-related py-row-y-md">
      <?php foreach ($buttons as $button): ?>
        <?php component('button', $button); ?>
      <?php endforeach; ?>
    </div>
  </div>
  <?php
};

$round           = $assessment['round'];
$earlier         = $assessment['earlier'];
$is_renewal_sent = ($_SESSION['renewal_sent'] ?? '') === $assessment['number'];
unset($_SESSION['renewal_sent']);

if ($round !== null && $outcome === 'plan') {
  $titles['plan'] = 'Your Prescription Is Renewed';
}

// The free consultation, when the doctor wants to talk about a problem in this round.
$consult_button = consultation_button($round['concerns'] ?? []);
$sent_labels    = ['' => ', sent ', 'renewal' => ', renewal sent ', 'concern' => ', problem sent '];

$has_message = in_array($outcome, ['question', 'plan', 'advice'], true);

ob_start();
page_section_card(
  'result',
  $has_message ? 'From Your Doctor' : 'What Happens Now',
  $has_message ? 'What they said about your answers.' : 'Where your assessment is now.',
  function () use ($assessment, $outcome, $restart_button, $render_buttons, $is_reply_sent, $is_renewal_sent): void {
    if ($is_renewal_sent) {
      component('alert', ['message' => 'Your renewal is sent.', 'variant' => 'success', 'announce' => true]);
    }
    if ($is_reply_sent) {
      component('alert', ['message' => 'Your reply is sent.', 'variant' => 'success', 'announce' => true]);
    }
    account_assessment_message($assessment);
    if ($outcome === 'closed') {
      $render_buttons([$restart_button]);
    }
  },
  '',
  component_html('status', ASSESSMENT_STATUSES[$outcome])
);

if ($outcome === 'question') {
  $reply_fields = component_html('textarea', [
    'label'      => 'Your reply',
    'name'       => 'reply',
    'value'      => $reply_text,
    'error'      => $reply_errors['reply'] ?? '',
    'required'   => true,
    // No maxlength: the browser would cut a pasted reply without a word. The server says when it is too long.
    'attributes' => ['data-error' => 'Write a reply to the doctor’s question.'],
  ]) . component_html('input', [
    'label'      => 'Photo (optional)',
    'name'       => 'photo',
    'type'       => 'file',
    'hint'       => 'JPG or PNG, up to 5 MB.',
    'error'      => $reply_errors['photo'] ?? '',
    'attributes' => ['accept' => 'image/jpeg,image/png'],
  ]);

  page_section_card(
    'your-reply',
    'Your Reply',
    'Only our clinical team sees it.',
    function () use ($page_path, $reply_fields, $reply_errors): void {
      ?>
      <div class="<?= e(ACCOUNT_TILE); ?>">
        <?php component('form', [
          'action'     => url($page_path) . '#your-reply',
          'content'    => $reply_fields,
          'errors'     => $reply_errors,
          'actions'    => [['label' => 'Send Reply', 'type' => 'submit']],
          'class'      => 'py-row-y-md',
          'attributes' => ['enctype' => 'multipart/form-data'],
        ]); ?>
      </div>
      <?php
    }
  );
}

if ($assessment['picks'] !== [] || $assessment['rx']['product'] !== null || $prescription !== null) {
  page_section_card(
    'products',
    'Products for You',
    'Your doctor picked these. You decide what to buy.',
    fn () => account_assessment_picks($assessment, $ordered_ids, $prescription)
  );
}

if ($outcome === 'advice') {
  if ($consult_button !== null) {
    page_section_card('contact', 'Talk to Your Doctor', 'About your free consultation.', fn () => $render_buttons([
      $consult_button,
      ['variant' => 'secondary'] + account_message_button($assessment),
    ]));
  } else {
    page_section_card('contact', 'Talk to Us', 'Ask a question on WhatsApp, or arrange a visit.', fn () => $render_buttons([
      account_message_button($assessment),
      ['label' => 'Visit the Clinic', 'href' => url('contact'), 'variant' => 'secondary'],
    ]));
  }
}

if ($assessment['reply'] !== null) {
  page_section_card(
    'messages',
    'Your Messages',
    'What our doctor asked, and your reply.',
    fn () => account_assessment_messages($assessment)
  );
}

page_section_card('answers', 'What You Told Us', 'Sent ' . $assessment['sent'], fn () => account_assessment_answers($assessment));

if ($earlier !== []) {
  $earlier_text = count($earlier) === 1
    ? 'Your first answers, sent ' . $earlier[0]['sent'] . '.'
    : 'What you sent before, newest first.';
  page_section_card('earlier', 'Earlier', $earlier_text, function () use ($earlier): void {
    foreach ($earlier as $index => $item) {
      account_assessment_message($item);
      account_assessment_answers([
        'number'        => $item['number'] . '-earlier-' . $index,
        'answers_title' => count($earlier) === 1 ? 'Your answers' : 'Your answers, sent ' . $item['sent'],
      ] + $item);
    }
  });
}

account_page([
  'current' => 'account/assessments',
  'title'   => $titles[$outcome],
  'text'    => 'Hair Assessment ' . $assessment['number'] . $sent_labels[$round['reason'] ?? ''] . $assessment['sent'] . '.',
  'actions' => component_html('link', [
    'label'   => 'Back to Assessments',
    'href'    => preview_account_url(url('account/assessments')),
    'variant' => 'standalone',
    'icon'    => 'arrow-left',
    'class'   => 'inline-flex items-center gap-related',
  ]),
  'content' => ob_get_clean(),
]);
