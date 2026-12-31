<?php
/**
 * Check-ins and assessments of the client, newest first: the status, what the doctor said, and the answers.
 * A client without assessments sees the demo ones, with the empty message below them.
 */
require_once __DIR__ . '/partials/account-page.php';

account_or_login();
$head_noindex  = true;
$page_title    = 'Your Assessments | RR HairClinic';
$page_current  = 'account';
$page_has_band = true;

$review      = assessment_status();
$assessments = account_assessments();
$has_own     = account_sample() !== null || $review !== 'none' || all_rounds() !== [];
$ordered_ids = array_map(fn (array $item): string => $item['product']['id'], account_products());

$render_assessment = function (array $item) use ($ordered_ids): void {
  account_assessment_message($item);
  // With a prescription, the products are on the result page only.
  if (($item['picks'] !== [] || $item['rx']['product'] !== null) && $item['prescription'] === '') {
    account_assessment_picks($item, $ordered_ids);
  }
  account_assessment_answers($item);
  $labels = ['' => 'See Assessment', 'question' => 'Answer the Question'];
  $label  = $labels[$item['outcome']] ?? 'See Result';
  ?>
  <div class="<?= e(ACCOUNT_TILE); ?>">
    <div class="py-row-y-md">
      <?php component('button', [
        'label'      => $label,
        'href'       => preview_account_url(assessment_url($item['number'])),
        'variant'    => $item['outcome'] === 'question' ? 'primary' : 'secondary',
        'attributes' => ['aria-label' => $label . ': ' . $item['number']],
      ]); ?>
    </div>
  </div>
  <?php
};

$check_ins = array_reverse(all_check_ins());
$doctors   = require __DIR__ . '/data/doctors.php';
$doctor_of = array_column($assessments, 'doctor', 'number');

$render_check_in = function (array $item) use ($doctors, $doctor_of): void {
  $sent = clinic_date('j F Y', $item['sent_at']);
  ?>
  <ul class="<?= e(ACCOUNT_TILE); ?>" role="list">
    <?php account_product_row(
      shop_products()[$item['product']],
      ($item['type'] === 'concern' ? 'Problem' : 'Progress') . ', sent ' . $sent,
      component_html('status', check_in_status($item))
    ); ?>
  </ul>
  <?php
  if (check_in_result($item) === 'answered') {
    account_doctor_note($doctors[$doctor_of[$item['assessment']]], 'Your check-in on ' . $sent, check_in_note($item));
  }
  account_answers('check-in-' . $item['id'], check_in_items($item));
};

$start_button = ['label' => 'Start Free Assessment', 'href' => url('assessment-quiz'), 'class' => 'js-assessment-start'];

ob_start();
if ($check_ins !== []) {
  page_section_card(
    'check-ins',
    'Your Check-ins',
    'How your treatment is going, newest first.',
    fn () => array_map($render_check_in, $check_ins)
  );
}
foreach ($assessments as $item) {
  page_section_card(
    'assessment-' . strtolower($item['number']),
    'Hair Assessment ' . $item['number'],
    'Sent ' . $item['sent'],
    fn () => $render_assessment($item),
    '',
    component_html('status', ASSESSMENT_STATUSES[$item['outcome']])
  );
}
if (!$has_own) {
  page_section_card('assessments-empty', 'No Assessments Yet', 'It takes about 3 minutes.', function () use ($start_button): void {
    account_empty('Answer 10 short questions and a doctor will review them for free.', $start_button);
  });
}

// A new assessment would replace the one sent in this session, so the button only shows when there is none.
account_page([
  'current' => 'account/assessments',
  'title'   => 'Your Assessments',
  'text'    => 'What you told us, and what our doctor said about it.',
  'actions' => $review === 'none' && $has_own
    ? component_html('button', ['label' => 'Start New Assessment', 'variant' => 'secondary'] + $start_button)
    : '',
  'content' => ob_get_clean(),
]);
