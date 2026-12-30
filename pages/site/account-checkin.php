<?php
/**
 * Check-in about a delivered product: /account/checkin?product=rr-001. The choice between how it is going and a problem, then photos
 * and a few questions, one per screen, and the result. See data/check-in.php for the rules.
 * type in the address is choose, progress or concern. Without it, the result shows when this delivery has a check-in.
 * Behaviour is in partials/assessment.js. The form posts here. Mockup: photos are checked and never stored.
 */
require_once __DIR__ . '/partials/account-page.php';
require_once __DIR__ . '/partials/assessment-step.php';

// First, because a post from another site comes without the session cookie and would only look like a guest.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_same_origin();
}

account_or_login();

$preview_key   = preview_state();
$preview_types = [
  'checkin-choose'       => 'choose',
  'checkin-progress'     => 'progress',
  'checkin-last'         => 'progress',
  'checkin-errors'       => 'progress',
  'checkin-concern'      => 'concern',
  'checkin-concern-last' => 'concern',
];
$wanted        = $_GET['product'] ?? '';
$type          = $_GET['type'] ?? '';
if ($preview_key !== 'live') {
  $type      = $preview_types[$preview_key] ?? '';
  $check_ins = all_check_ins();
  $wanted    = $wanted === '' || $type === '' ? strtolower(end($check_ins)['product'] ?? 'RR-006') : $wanted;
}

$product    = is_string($wanted) ? shop_products()[strtoupper($wanted)] ?? null : null;
$order      = $product === null ? null : delivered_order($product['id']);
$assessment = $order === null ? null : check_in_assessment($product['id']);
$can_check  = $assessment !== null;
$previous   = $can_check ? last_check_in(follow_up_key($order), $product['id']) : null;
$result     = $previous === null ? '' : check_in_result($previous);

if (!in_array($type, ['choose', 'progress', 'concern'], true)) {
  $type = $result === '' ? 'choose' : '';
} elseif ($type === 'progress' && in_array($result, ['doctor', 'refill'], true)) {
  // The doctor has the latest one, so only a problem can be added.
  $type = '';
}

$is_concern   = $type === 'concern';
$has_form     = $can_check && in_array($type, ['progress', 'concern'], true);
$asks_refill  = $has_form && can_request_refill($product);
$questions    = $has_form ? check_in_questions($type, $product, $asks_refill) : [];
$photos       = CHECK_IN_PHOTOS[$type] ?? [];
$result_path  = $can_check ? 'account/checkin?product=' . strtolower($product['id']) : 'account/checkin';
$photos_again = 'Nothing was sent. Choose your photos again.';

$answers      = [];
$message      = '';
$errors       = [];
$photo_errors = [];

$answer_error = fn (string $name): string => empty($questions[$name]['multiple'])
  ? 'Choose an answer.'
  : 'Choose at least one answer.';

if ($preview_key === 'checkin-errors') {
  $photo_errors = ['front' => 'Choose a JPG or PNG photo.'];
  $errors       = ['photos' => $photos_again, 'usage' => $answer_error('usage')];
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $is_dropped = $_POST === [] && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0;

  // An old or repeated form only shows the result: another check-in was sent after it was opened.
  if (!$has_form || (!$is_dropped && ($_POST['previous'] ?? null) !== ($previous['id'] ?? ''))) {
    redirect_to($result_path);
  }

  if ($is_dropped) {
    // Over post_max_size, PHP drops every field, so every answer is missing too.
    $errors           = array_map($answer_error, array_combine(array_keys($questions), array_keys($questions)));
    $errors['photos'] = 'The photos were too large, so nothing was sent. Choose smaller ones and answer the questions again.';
  } else {
    $answers = renewal_answers($_POST, $questions);
    foreach (array_keys(array_diff_key($questions, $answers)) as $name) {
      $errors[$name] = $answer_error($name);
    }

    $photo_count = 0;
    foreach ($photos as $name => $photo) {
      $file       = $_FILES[$name] ?? null;
      $is_missing = $file === null || $file['error'] === UPLOAD_ERR_NO_FILE;
      if ($is_missing) {
        $photo_errors[$name] = ($photo['required'] ?? true) ? 'Choose a photo.' : '';
        continue;
      }
      $photo_errors[$name] = reply_photo_error($file);
      $photo_count++;
    }
    $photo_errors = array_filter($photo_errors);

    if ($is_concern) {
      $message = str_replace("\r\n", "\n", posted_fields()['message'] ?? '');
      if ($message === '') {
        $errors['message'] = 'Tell your doctor what happened.';
      } elseif (mb_strlen($message) > CHECK_IN_MESSAGE_LENGTH) {
        $errors['message'] = 'Keep it under ' . number_format(CHECK_IN_MESSAGE_LENGTH) . ' characters.';
      }
    }

    // A browser never sends the photos back, so any error means that they must be chosen again.
    if ($errors !== [] || $photo_errors !== []) {
      $errors['photos'] = $photos_again;
    }
  }

  if ($errors === []) {
    save_check_in($order, $product, $assessment, [
      'type'    => $type,
      'answers' => $answers,
      'photos'  => $photo_count,
      'message' => $message,
    ]);
    redirect_to($result_path);
  }
}

// A problem starts with what is wrong, and progress with the photos.
$step_names = $is_concern
  ? array_merge(array_keys($questions), ['photos', 'message'])
  : array_merge(['photos'], array_keys($questions));
$start      = 0;
foreach ($step_names as $index => $name) {
  if (isset($errors[$name])) {
    $start = $index;
    break;
  }
}

$shop         = require __DIR__ . '/data/shop.php';
$name         = $product === null ? '' : product_base_name($product);
$account_href = preview_account_url(url('account'));
$help_text    = $name === '' ? 'Hi, I have a question about checking in.' : 'Hi, I have a question about my check-in for ' . $name . '.';
$help_href    = whatsapp_url($shop['whatsapp'], $help_text);
$new_tab      = ['target' => '_blank', 'rel' => 'noopener', 'aria-label' => 'Message Us on WhatsApp (opens in a new tab)'];

$head_noindex      = true;
$page_title        = 'Check In | RR HairClinic';
$page_description  = 'Tell your doctor how your treatment is going.';
$page_current      = 'account';
$assessment_header = [
  'back_href'      => $has_form ? check_in_url($product['id'], 'choose') : $account_href,
  'status'         => $has_form ? 'Step ' . ($start + 1) . ' of ' . count($step_names) : 'Check-in',
  'percent'        => $has_form ? (int) round($start / count($step_names) * 100) : 0,
  'help_href'      => $help_href,
  'progress_label' => 'Check-in progress',
  'exit_label'     => 'Exit Check-in',
  'exit_href'      => $account_href,
  'exit_class'     => '',
];

if (!$can_check) {
  $page_title = 'Nothing to Check In Yet | RR HairClinic';
  ?>
  <section class="checkin-empty mx-auto grid w-full max-w-sm gap-group" aria-labelledby="checkin-title">
    <div class="grid gap-related text-center">
      <h1 class="text-3xl font-display font-semibold text-pretty text-strong" id="checkin-title">Nothing to Check In Yet</h1>
      <p class="text-pretty">You can check in about a product once it has arrived.</p>
    </div>
    <?php component('button', ['label' => 'Back to Account', 'href' => $account_href, 'size' => 'lg', 'class' => 'w-full']); ?>
  </section>
  <?php
  return;
}

if ($type === 'choose') {
  $choices = [
    'progress' => ['How It’s Going', 'Photos and a few questions. It takes about 3 minutes.'],
    'concern'  => ['Something Is Wrong', 'A side effect, a sore scalp or more hair loss. Your doctor reads it today.'],
  ];
  if (in_array($result, ['doctor', 'refill'], true)) {
    unset($choices['progress']);
  }
  ?>
  <section class="checkin-choice mx-auto grid w-full max-w-medium gap-group" aria-labelledby="checkin-title">
    <div class="grid gap-related">
      <h1 class="text-3xl font-semibold tracking-tight text-pretty text-strong" id="checkin-title">Check In</h1>
      <p class="text-pretty">What would you like to tell your doctor about <?= e($name); ?>?</p>
    </div>
    <ul class="grid gap-inset" role="list">
      <?php foreach ($choices as $choice => [$label, $text]): ?>
        <li>
          <a
            class="checkin-option flex items-center justify-between gap-item rounded-container border border-field bg-surface p-container
              outline-ring hover:border-primary focus-visible:outline-2 focus-visible:outline-offset-2"
            href="<?= e(check_in_url($product['id'], $choice)); ?>"
          >
            <span class="grid gap-tight">
              <span class="font-medium text-strong"><?= e($label); ?></span>
              <span class="text-pretty"><?= e($text); ?></span>
            </span>
            <?php component('icon', ['name' => 'chevron-right']); ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
  <?php
  return;
}

if ($type === '') {
  $is_rx           = (bool) $product['prescription'];
  $is_held         = in_array($result, ['doctor', 'answered'], true) && refill_state($product['id']) === 'held';
  $consult_button  = $result === 'answered' ? consultation_button([$previous]) : null;
  $is_assessing    = in_array(assessment_status(), ['pending', 'question'], true);
  $can_refill      = ($result === 'approved' || (in_array($result, ['little', 'done'], true) && !$is_rx)) && can_order($product);
  $back_button     = ['label' => 'Back to Account', 'href' => $account_href];
  $buttons         = [];

  $titles = [
    'doctor'   => ['Your Check-in Is with Your Doctor', 'Your doctor reads it today, and we’ll message you when there is an answer.'],
    'refill'   => ['Your Refill Request Is with Your Doctor', 'No problems found. We’ll message you when your next pack is approved.'],
    'approved' => ['Your Doctor Approved Your Next Pack', 'You can order one pack of ' . $name . '.'],
    'answered' => ['Your Doctor Answered', 'About your check-in for ' . $name . '.'],
    'little'   => [
      'Thank You, No Problems Found',
      'Most people see changes after 3 to 6 months, so keep going. If you’d like more advice, a doctor can look at your hair again '
        . 'for free.',
    ],
    'done'     => ['Thank You, No Problems Found', 'Keep using ' . $name . ' the same way. Check in again if anything changes.'],
  ];
  [$title, $text] = $titles[$result];

  if ($consult_button !== null) {
    $buttons[] = $consult_button;
  } elseif ($result === 'answered') {
    $buttons[] = ['label' => 'Message Us', 'href' => $help_href, 'attributes' => $new_tab];
  } elseif ($result === 'little') {
    $buttons[] = $is_assessing
      ? ['label' => 'See Assessment', 'href' => preview_account_url(assessment_url(own_assessment_number()))]
      : ['label' => 'Start Free Assessment', 'href' => url('assessment-quiz'), 'class' => 'js-assessment-start'];
  }

  // Earlier answers about this delivery, newest first, so a new check-in never hides one.
  $answered = array_filter(
    array_reverse(product_check_ins(follow_up_key($order), $product['id'])),
    fn (array $item): bool => check_in_result($item) === 'answered'
  );

  $page_title        = $title . ' | RR HairClinic';
  $assessment_header = ['status' => 'Check-in sent', 'percent' => 100] + $assessment_header;
  ?>
  <section class="checkin-result mx-auto grid w-full max-w-medium gap-group" aria-labelledby="checkin-title">
    <div class="grid gap-related">
      <h1 class="text-3xl font-semibold tracking-tight text-pretty text-strong" id="checkin-title"><?= e($title); ?></h1>
      <p class="text-pretty"><?= e($text); ?></p>
      <?php if ($is_held && $result === 'doctor'): ?>
        <p class="text-pretty">Your refill request for <?= e($name); ?> is kept. Your doctor decides about it after this.</p>
      <?php elseif ($is_held): ?>
        <p class="text-pretty">
          Your refill request for <?= e($name); ?> is on hold. Check in again when your doctor says you can continue.
        </p>
      <?php endif; ?>
    </div>
    <?php
    if ($answered !== []) {
      ?>
      <div class="grid gap-inset">
        <?php
        $doctor = (require __DIR__ . '/data/doctors.php')[$assessment['doctor']];
        foreach ($answered as $item) {
          account_doctor_note($doctor, 'Your check-in on ' . clinic_date('j F Y', $item['sent_at']), check_in_note($item));
        }
        ?>
      </div>
      <?php
    }
    ?>
    <div class="grid gap-inset">
      <?php foreach ($buttons as $button): ?>
        <?php component('button', $button + ['size' => 'lg', 'class' => 'w-full']); ?>
      <?php endforeach; ?>
      <?php if ($can_refill): ?>
        <?php // Not account_cart_form(): this layout has no cart drawer, so the form opens the cart page. ?>
        <form method="post" action="<?= e(url('cart')); ?>">
          <input type="hidden" name="action" value="add">
          <input type="hidden" name="id" value="<?= e($product['id']); ?>">
          <?php component('button', [
            'label'      => 'Order Refill, ' . site_price($product['price']),
            'type'       => 'submit',
            'size'       => 'lg',
            'variant'    => $buttons === [] ? 'primary' : 'secondary',
            'class'      => 'w-full',
            'attributes' => ['aria-label' => 'Order Refill, ' . site_price($product['price']) . ': ' . $product['name']],
          ]); ?>
        </form>
      <?php endif; ?>
      <?php component('button', $back_button + [
        'variant' => $buttons === [] && !$can_refill ? 'primary' : 'secondary',
        'size'    => 'lg',
        'class'   => 'w-full',
      ]); ?>
    </div>
    <p class="text-center">
      <?php component('link', in_array($result, ['doctor', 'refill'], true)
        ? ['label' => 'Report a Problem', 'href' => check_in_url($product['id'], 'concern')]
        : ['label' => 'Check In Again', 'href' => check_in_url($product['id'], 'choose')]); ?>
    </p>
  </section>
  <?php
  return;
}

$preview_quiz = '';
if ($preview_key !== 'live') {
  $is_last      = in_array($preview_key, ['checkin-last', 'checkin-concern-last'], true);
  $sample       = $is_concern
    ? ['problem' => ['scalp'], 'started' => ['week']]
    : ['usage' => ['directed'], 'change' => ['better'], 'shedding' => ['less'], 'refill' => ['yes'], 'side_effects' => ['none']];
  $message      = $is_concern && $is_last ? 'My scalp has been red and itchy for three days, mostly at the crown.' : $message;
  $sent_state   = $is_concern ? 'checkin-concern-sent' : ($product['prescription'] ? 'checkin-refill' : 'checkin-done');
  $preview_quiz = json_encode([
    'question' => $is_last ? count($step_names) : 1,
    'answers'  => $is_last ? $sample : (object) [],
    'next'     => url('account/checkin') . '?state=' . $sent_state,
  ]);
}

$photo_title = $is_concern ? 'Show Your Doctor' : 'Add Photos of Your Hair';
$photo_text  = $is_concern
  ? 'Add at least 2 photos. If you can’t see the problem, add photos of your scalp.'
  : 'Add at least 2. Use good light and the same angles each time, so your doctor can compare them.';
$send_label  = $is_concern ? 'Send to My Doctor' : 'Send Check-in';
?>
<div class="checkin mx-auto w-full max-w-medium">
  <h1 class="sr-only"><?= $is_concern ? 'Report a Problem' : 'Check In'; ?></h1>
  <form
    class="assessment-form grid gap-section js-assessment"
    method="post"
    action="<?= e(url($result_path) . '&type=' . $type); ?>"
    enctype="multipart/form-data"
    autocomplete="off"
    data-send
    <?= attributes(['data-start' => $errors === [] ? '' : (string) $start, 'data-preview-quiz' => $preview_quiz]); ?>
  >
    <input type="hidden" name="previous" value="<?= e($previous['id'] ?? ''); ?>">
    <?php if ($errors !== []): ?>
      <?php component('alert', [
        'message'  => 'Your check-in isn’t sent yet. Check the steps below.',
        'variant'  => 'danger',
        'announce' => true,
      ]); ?>
    <?php endif; ?>
    <p><?= $is_concern ? 'A problem with ' : 'Check-in for '; ?><?= e($name); ?></p>
    <?php
    foreach ($step_names as $index => $step_name) {
      $is_active = $index === $start;

      if ($step_name === 'photos') {
        photo_step($photos, [
          'title'       => $photo_title,
          'description' => $photo_text,
          'note'        => 'Only our clinical team sees your photos. JPG or PNG.',
          'active'      => $is_active,
          'error'       => $errors['photos'] ?? '',
          'errors'      => $photo_errors,
        ]);
      } elseif ($step_name === 'message') {
        text_step('message', [
          'title'       => 'Tell Your Doctor What Happened',
          'description' => 'What you noticed, and anything you changed before it started.',
          'label'       => 'What happened',
          'value'       => $message,
          'max_length'  => CHECK_IN_MESSAGE_LENGTH,
          'active'      => $is_active,
          'error'       => $errors['message'] ?? '',
          'next_label'  => $send_label,
        ]);
      } else {
        assessment_step($step_name, $questions[$step_name], [
          'active'     => $is_active,
          'values'     => $answers[$step_name] ?? [],
          'error'      => $errors[$step_name] ?? '',
          'next_label' => $step_name === 'side_effects' ? $send_label : 'Continue',
        ]);
      }
    }

    component('button', [
      'label' => $send_label,
      'type'  => 'submit',
      'size'  => 'lg',
      'class' => 'w-full [@media(scripting:enabled)]:hidden',
    ]);
    ?>
  </form>
</div>
