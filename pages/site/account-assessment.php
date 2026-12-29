<?php
/**
 * One assessment: /account/assessments/a-1042. What the doctor decided, what to do next, and the answers.
 * Outcomes: none yet, a care plan, advice, or closed. See account_assessments() in data/account.php.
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

$head_noindex  = true;
$page_title    = 'Assessment ' . $assessment['number'] . ' | RR HairClinic';
$page_current  = 'account';
$page_has_band = true;

$titles       = [
  ''       => 'With Our Doctor',
  'plan'   => 'Your Care Plan',
  'advice' => 'Your Doctor’s Advice',
  'closed' => 'Assessment Closed',
];
$outcome      = $assessment['outcome'];
$shop         = require __DIR__ . '/data/shop.php';
$ordered_ids  = array_map(fn (array $item): string => $item['product']['id'], account_products());
$prescription = array_column(account_prescriptions(true), null, 'number')[$assessment['prescription']] ?? null;

// A new assessment would replace one that a doctor is still reading, so that one opens instead.
$restart_button = ['label' => 'Start Again', 'href' => url('assessment-quiz'), 'class' => 'js-assessment-start'];
if (assessment_status() === 'pending') {
  $restart_button = ['label' => 'See Current Assessment', 'href' => assessment_url(reset($assessments))];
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

$has_message = in_array($outcome, ['plan', 'advice'], true);

ob_start();
page_section_card(
  'result',
  $has_message ? 'From Your Doctor' : 'What Happens Now',
  $has_message ? 'What they said about your answers.' : 'Where your assessment is now.',
  function () use ($assessment, $outcome, $restart_button, $render_buttons): void {
    account_assessment_message($assessment);
    if ($outcome === 'closed') {
      $render_buttons([$restart_button]);
    }
  },
  '',
  component_html('status', ASSESSMENT_STATUSES[$outcome])
);

if ($assessment['picks'] !== [] || $prescription !== null) {
  page_section_card(
    'products',
    'Products for You',
    'Your doctor picked these. You decide what to buy.',
    fn () => account_assessment_picks($assessment['picks'], $ordered_ids, $prescription)
  );
}

if ($outcome === 'advice') {
  $question = 'Hi, I have a question about my assessment ' . $assessment['number'] . '.';
  page_section_card('contact', 'Talk to Us', 'Ask a question on WhatsApp, or arrange a visit.', fn () => $render_buttons([
    [
      'label'      => 'Message Us',
      'href'       => whatsapp_url($shop['whatsapp'], $question),
      'attributes' => ['target' => '_blank', 'rel' => 'noopener', 'aria-label' => 'Message Us on WhatsApp (opens in a new tab)'],
    ],
    ['label' => 'Visit the Clinic', 'href' => url('contact'), 'variant' => 'secondary'],
  ]));
}

page_section_card('answers', 'What You Told Us', 'Sent ' . $assessment['sent'], fn () => account_assessment_answers($assessment));

account_page([
  'current' => 'account/assessments',
  'title'   => $titles[$outcome],
  'text'    => 'Hair Assessment ' . $assessment['number'] . ', sent ' . $assessment['sent'] . '.',
  'actions' => component_html('link', [
    'label'   => 'Back to Assessments',
    'href'    => url('account/assessments'),
    'variant' => 'standalone',
    'icon'    => 'arrow-left',
    'class'   => 'inline-flex items-center gap-related',
  ]),
  'content' => ob_get_clean(),
]);
