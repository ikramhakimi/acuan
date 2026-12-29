<?php
/**
 * Assessments of the client, newest first: the status, what the doctor said, and the answers.
 * A client without assessments sees the demo ones, with the empty message below them.
 */
require_once __DIR__ . '/partials/account-page.php';

account_or_login();
$head_noindex  = true;
$page_title    = 'Your Assessments | RR HairClinic';
$page_current  = 'account';
$page_has_band = true;

$doctors     = require __DIR__ . '/data/doctors.php';
$review      = assessment_status();
$assessments = demo_records()['assessments'];
$has_own     = account_sample() !== null || $review !== 'none';
$ordered_ids = array_map(fn (array $item): string => $item['product']['id'], account_products());

// The one sent in this session comes first. Its review is pretend: see REVIEW_SECONDS in data/account.php.
if ($review !== 'none') {
  $sent = $_SESSION['assessment'];
  array_unshift($assessments, [
    'number'       => $sent['number'] ?? '',
    'sent'         => clinic_date('j F Y', $sent['sent_at']),
    'doctor'       => $review === 'reviewed' ? 'rujhan' : '',
    'reviewed'     => clinic_date('j F Y', $sent['sent_at']),
    'note'         => 'I read your answers. These products suit what you told me. Use them every day, and message us if anything feels wrong.',
    'prescription' => '',
    'answers'      => $sent['answers'],
    'picks'        => doctor_picks(),
  ]);
}

$render_assessment = function (array $item) use ($doctors, $ordered_ids): void {
  ?>
  <?php if ($item['doctor'] === ''): ?>
    <div class="<?= e(ACCOUNT_TILE); ?>">
      <p class="py-row-y-md text-pretty">You will hear from us within 24 hours. There is nothing you need to do now.</p>
    </div>
  <?php else: ?>
    <?php account_doctor_note($doctors[$item['doctor']], 'Reviewed ' . $item['reviewed'], $item['note']); ?>
  <?php endif; ?>
  <?php if (($item['picks'] ?? []) !== []): ?>
    <ul class="<?= e(ACCOUNT_TILE . ' ' . ACCOUNT_ROWS); ?>" role="list" aria-label="Doctor’s picks">
      <?php foreach ($item['picks'] as $pick): ?>
        <?php
        $action = '<p>Already ordered</p>';
        if (!in_array($pick['id'], $ordered_ids, true)) {
          ob_start();
          account_cart_form(['action' => 'add', 'id' => $pick['id']], [
            'label'      => 'Add to Cart',
            'variant'    => 'secondary',
            'attributes' => ['aria-label' => 'Add to Cart: ' . $pick['name']],
          ]);
          $action = ob_get_clean();
        }
        account_product_row($pick, $pick['size'] . ', ' . site_price($pick['price']), $action);
        ?>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
  <div class="<?= e(ACCOUNT_TILE); ?>">
    <?php component('accordion', [
      'id'    => 'answers-' . strtolower($item['number'] ?: 'latest'),
      'items' => [[
        'title'   => 'Your answers',
        'content' => component_html('data-list', ['items' => answer_items($item['answers']), 'columns' => 'split', 'divided' => true]),
      ]],
    ]); ?>
  </div>
  <?php if ($item['prescription'] !== ''): ?>
    <div class="<?= e(ACCOUNT_TILE); ?>">
      <div class="py-row-y-md">
        <?php component('button', [
          'label'      => 'See Prescription',
          'href'       => url('account/prescriptions') . '#' . strtolower($item['prescription']),
          'variant'    => 'secondary',
          'attributes' => ['aria-label' => 'See Prescription ' . $item['prescription']],
        ]); ?>
      </div>
    </div>
  <?php endif; ?>
  <?php
};

$start_button = ['label' => 'Start Free Assessment', 'href' => url('assessment-quiz'), 'class' => 'js-assessment-start'];

ob_start();
foreach ($assessments as $item) {
  page_section_card(
    'assessment-' . strtolower($item['number'] ?: 'latest'),
    'Hair Assessment' . ($item['number'] === '' ? '' : ' ' . $item['number']),
    'Sent ' . $item['sent'],
    fn () => $render_assessment($item),
    '',
    component_html('status', $item['doctor'] === ''
      ? ['label' => 'With our doctor', 'variant' => 'warning']
      : ['label' => 'Reviewed', 'variant' => 'success'])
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
