<?php
/**
 * Prescriptions of the client. An active one can be ordered, one pack at a time, once the doctor approved it: see
 * data/refill.php. One that ended needs a renewal: see data/renewal.php.
 * A client without prescriptions sees the demo ones, with the empty message below them.
 */
require_once __DIR__ . '/partials/account-page.php';

account_or_login();
$head_noindex  = true;
$page_title    = 'Your Prescriptions | RR HairClinic';
$page_current  = 'account';
$page_has_band = true;

$doctors       = require __DIR__ . '/data/doctors.php';
$prescriptions = account_prescriptions(true);
$review        = assessment_status();

$render_prescription = function (array $item) use ($doctors): void {
  $renewal = $item['renewal'];
  $status  = $item['is_active'] ? rx_refill_status($item['product']['id']) : '';
  $refills = $item['refills'] === 0 ? 'None' : $item['refills'] . ($item['refills'] === 1 ? ' pack' : ' packs');
  ?>
  <ul class="<?= e(ACCOUNT_TILE); ?>" role="list">
    <?php account_product_row(
      $item['product'],
      $item['directions'],
      '<p class="font-medium text-strong tabular-nums">' . e(site_price($item['product']['price'])) . '</p>'
    ); ?>
  </ul>
  <?php account_facts([
    ['label' => 'Prescribed by', 'value' => $doctors[$item['doctor']]['name']],
    ['label' => $item['is_valid'] ? 'Valid until' : 'Expired on', 'value' => $item['until']],
    ['label' => 'Left to order', 'value' => $refills],
    ['label' => 'Assessment', 'value' => $item['assessment']],
  ]); ?>
  <div class="<?= e(ACCOUNT_TILE); ?>">
    <div class="flex flex-wrap items-center gap-item py-row-y-md">
      <?php if ($status === 'open'): ?>
        <?php account_cart_form(['action' => 'add', 'id' => $item['product']['id']], [
          'label'      => 'Add to Cart',
          'attributes' => ['aria-label' => 'Add to Cart: ' . $item['product']['name']],
        ]); ?>
        <p>One pack at a time.</p>
      <?php elseif ($item['is_active']): ?>
        <?php component('button', ['variant' => 'secondary'] + rx_refill_button($item['product'], $status)); ?>
        <p class="min-w-0"><?= e(REFILL_TEXTS[$status]); ?></p>
      <?php elseif ($renewal['state'] === 'plan'): ?>
        <p>
          Renewed as
          <?php component('link', [
            'label' => $renewal['new_number'],
            'href'  => '#' . strtolower($renewal['new_number']),
          ]); ?>.
        </p>
      <?php elseif ($renewal['state'] !== ''): ?>
        <?php
        $is_pending = $renewal['state'] === 'pending';
        $label      = $is_pending ? 'See Renewal' : 'See Doctor’s Advice';
        component('button', [
          'label'      => $label,
          'href'       => preview_account_url(assessment_url($item['assessment'])),
          'variant'    => 'secondary',
          'attributes' => ['aria-label' => $label . ': ' . $item['number']],
        ]);
        ?>
        <p class="min-w-0">
          <?= $is_pending ? 'You will hear from us within 24 hours.' : 'Your doctor would like to talk before you order again.'; ?>
        </p>
      <?php elseif ($item['can_renew'] && open_concern($item['assessment']) !== null): ?>
        <?php component('button', [
          'label'      => 'See Check-in',
          'href'       => check_in_url(open_concern($item['assessment'])['product']),
          'variant'    => 'secondary',
          'attributes' => ['aria-label' => 'See Check-in, before you renew ' . $item['number']],
        ]); ?>
        <p class="min-w-0">Your doctor is looking at a problem first. You can renew after they answer.</p>
      <?php elseif ($item['can_renew']): ?>
        <?php component('button', [
          'label'      => 'Renew Prescription',
          'href'       => renewal_url($item['number']),
          'variant'    => 'secondary',
          'attributes' => ['aria-label' => 'Renew Prescription ' . $item['number']],
        ]); ?>
        <p class="min-w-0">A doctor reviews you again before you can order.</p>
      <?php else: ?>
        <p>You have a newer prescription for this product.</p>
      <?php endif; ?>
    </div>
  </div>
  <?php
};

ob_start();
foreach ($prescriptions as $item) {
  $status = ['label' => 'Expired', 'variant' => 'neutral'];
  if ($item['renewal']['state'] === 'pending') {
    $status = ['label' => 'With our doctor', 'variant' => 'warning'];
  } elseif ($item['is_active']) {
    $status = ['label' => 'Active', 'variant' => 'success'];
  } elseif ($item['is_valid']) {
    $status = ['label' => 'No packs left', 'variant' => 'warning'];
  }

  page_section_card(
    strtolower($item['number']),
    'Prescription ' . $item['number'],
    'Issued ' . $item['issued'],
    fn () => $render_prescription($item),
    '',
    component_html('status', $status)
  );
}
// In Live a client can see demo cards above this link. A preview shows only the client's own prescriptions.
$has_prescriptions = preview_state() === 'live' ? account_prescriptions() !== [] : $prescriptions !== [];
if (!$has_prescriptions) {
  page_section_card('prescriptions-empty', 'No Prescriptions Yet', 'Only a doctor can add one, after an assessment.', function () use ($review): void {
    if ($review === 'none') {
      account_empty('Answer 10 short questions and a doctor will review them for free.', [
        'label' => 'Start Free Assessment',
        'href'  => url('assessment-quiz'),
        'class' => 'js-assessment-start',
      ]);
      return;
    }
    account_empty('If our doctor prescribes something for you, it shows here.', [
      'label' => 'See Assessment',
      'href'  => preview_account_url(url('account/assessments')),
    ]);
  });
}

account_page([
  'current' => 'account/prescriptions',
  'title'   => 'Your Prescriptions',
  'text'    => 'Treatment our doctors prescribed for you. Your doctor approves each pack before you order it.',
  'content' => ob_get_clean(),
]);
