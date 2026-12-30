<?php
/**
 * Renewal of a prescription that ended: /account/renewal?prescription=rx-1187. Photos, then a few questions, one per screen.
 * It opens a new round of the assessment that the prescription came from: see data/renewal.php. After a recent check-in only the
 * health question is left. Behaviour is in partials/assessment.js. The form posts here.
 * Mockup: photos are checked and never stored.
 */
require_once __DIR__ . '/partials/account-page.php';
require_once __DIR__ . '/partials/assessment-step.php';

// First, because a post from another site comes without the session cookie and would only look like a guest.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_same_origin();
}

account_or_login();

$preview_key  = preview_state();
$open_renewal = open_renewal();
$wanted       = $_GET['prescription'] ?? '';
$renewable    = array_values(array_filter(
  account_prescriptions(true),
  fn (array $item): bool => $item['can_renew'] && ($wanted === '' || strtolower($item['number']) === $wanted)
));
$prescription = $open_renewal === null ? $renewable[0] ?? null : null;
$concern      = $prescription === null ? null : open_concern($prescription['assessment']);
$prescription = $concern === null ? $prescription : null;

$check_in   = $prescription === null ? null : recent_check_in($prescription['assessment'], $prescription['product']['id']);
$questions  = renewal_questions($check_in !== null);
$has_photos = $check_in === null;

$answers      = [];
$errors       = [];
$photo_errors = [];

$answer_error = fn (string $name): string => empty($questions[$name]['multiple']) ? 'Choose an answer.' : 'Choose at least one answer.';

if ($preview_key === 'renew-errors') {
  $photo_errors = ['front' => 'Choose a JPG or PNG photo.'];
  $errors       = ['photos' => 'Nothing was sent. Choose your 3 photos again.', 'usage' => $answer_error('usage')];
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // An old or repeated form only shows where the renewal is now.
  if ($prescription === null) {
    redirect_to($open_renewal === null && $concern === null ? 'account/prescriptions' : 'account/renewal');
  }

  if ($_POST === [] && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    // Over post_max_size, PHP drops every field.
    $errors['photos'] = 'The photos were too large, so nothing was sent. Choose smaller ones and answer the questions again.';
  } else {
    $answers = renewal_answers($_POST, $questions);
    foreach (array_keys(array_diff_key($questions, $answers)) as $name) {
      $errors[$name] = $answer_error($name);
    }

    foreach ($has_photos ? RENEWAL_PHOTOS : [] as $name => $photo) {
      $file                = $_FILES[$name] ?? null;
      $is_missing          = $file === null || $file['error'] === UPLOAD_ERR_NO_FILE;
      $photo_errors[$name] = $is_missing ? 'Choose a photo.' : reply_photo_error($file);
    }
    $photo_errors = array_filter($photo_errors);

    // A browser never sends the photos back, so any error means that they must be chosen again.
    if ($has_photos && ($errors !== [] || $photo_errors !== [])) {
      $errors['photos'] = 'Nothing was sent. Choose your 3 photos again.';
    }
  }

  if ($errors === []) {
    start_renewal($prescription, $answers, $has_photos ? count(RENEWAL_PHOTOS) : 0, $check_in);
    $_SESSION['renewal_sent'] = $prescription['assessment'];
    redirect_to('account/assessments/' . strtolower($prescription['assessment']));
  }
}

$step_names = array_merge($has_photos ? ['photos'] : [], array_keys($questions));
$start      = 0;
foreach ($step_names as $index => $name) {
  if (isset($errors[$name])) {
    $start = $index;
    break;
  }
}

$shop              = require __DIR__ . '/data/shop.php';
$exit_href         = preview_account_url(url('account/prescriptions'));
$head_noindex      = true;
$page_title        = 'Renew Your Prescription | RR HairClinic';
$page_description  = 'A few questions, so your doctor can renew your prescription.';
$page_current      = 'account';
$assessment_header = [
  'back_href'      => $exit_href,
  'status'         => 'Step ' . ($start + 1) . ' of ' . count($step_names),
  'percent'        => (int) round($start / count($step_names) * 100),
  'help_href'      => whatsapp_url($shop['whatsapp'], 'Hi, I have a question about renewing my prescription.'),
  'progress_label' => 'Renewal progress',
  'exit_label'     => 'Exit Renewal',
  'exit_href'      => $exit_href,
  'exit_class'     => '',
];

if ($prescription === null) {
  $is_open     = $open_renewal !== null;
  $empty_title = $is_open ? 'Your Renewal Is with Our Doctor' : 'There’s Nothing to Renew';
  $empty_text  = $is_open
    ? 'You will hear from us within 24 hours. There is nothing you need to do now.'
    : 'You can renew a prescription when it has expired, or has no packs left.';

  $empty_label = $is_open ? 'See Renewal' : 'Back to Prescriptions';
  $empty_href  = $is_open ? preview_account_url(assessment_url($open_renewal['assessment'])) : $exit_href;

  if ($concern !== null) {
    $empty_title = 'Your Doctor Is Looking at a Problem First';
    $empty_text  = 'You can renew your prescription after they answer your check-in.';
    $empty_label = 'See Check-in';
    $empty_href  = check_in_url($concern['product']);
  }

  $page_title        = $empty_title . ' | RR HairClinic';
  $assessment_header = [
    'status'  => $is_open ? 'Renewal sent' : ($concern === null ? 'Nothing to renew' : 'Not yet'),
    'percent' => $is_open ? 100 : 0,
  ] + $assessment_header;
  ?>
  <section class="renewal-empty mx-auto grid w-full max-w-sm gap-group" aria-labelledby="renewal-empty-title">
    <div class="grid gap-related text-center">
      <h1 class="text-3xl font-display font-semibold text-pretty text-strong" id="renewal-empty-title"><?= e($empty_title); ?></h1>
      <p class="text-pretty"><?= e($empty_text); ?></p>
    </div>
    <?php component('button', [
      'label' => $empty_label,
      'href'  => $empty_href,
      'size'  => 'lg',
      'class' => 'w-full',
    ]); ?>
  </section>
  <?php
  return;
}

$ended = $prescription['is_valid'] ? 'has no packs left' : 'expired on ' . $prescription['until'];

$preview_quiz = '';
if ($preview_key !== 'live') {
  $steps        = ['renew-questions' => 2, 'renew-last' => count($step_names)];
  $sample       = ['usage' => ['directed'], 'change' => ['better'], 'shedding' => ['less'], 'side_effects' => ['none']];
  $preview_quiz = json_encode([
    'question' => $steps[$preview_key] ?? 1,
    'answers'  => $preview_key === 'renew-last' ? $sample : (object) [],
    'next'     => assessment_url($prescription['assessment']) . '?state=renew-sent',
  ]);
}
?>
<div class="renewal mx-auto w-full max-w-medium">
  <h1 class="sr-only">Renew Your Prescription</h1>
  <form
    class="assessment-form grid gap-section js-assessment"
    method="post"
    action="<?= e(url('account/renewal') . '?prescription=' . strtolower($prescription['number'])); ?>"
    enctype="multipart/form-data"
    autocomplete="off"
    data-send
    <?= attributes(['data-start' => $errors === [] ? '' : (string) $start, 'data-preview-quiz' => $preview_quiz]); ?>
  >
    <?php
    if ($errors !== []) {
      component('alert', ['message' => 'Your renewal isn’t sent yet. Check the steps below.', 'variant' => 'danger', 'announce' => true]);
    }
    if ($has_photos) {
      photo_step(RENEWAL_PHOTOS, [
        'title'       => 'Renew Your ' . product_base_name($prescription['product']),
        'description' => 'Your prescription ' . $ended . '. Add 3 photos, so your doctor can see how your hair has changed. '
          . 'Then answer a few short questions.',
        'note'        => 'Only our clinical team sees your photos. JPG or PNG.',
        'active'      => $start === 0,
        'error'       => $errors['photos'] ?? '',
        'errors'      => $photo_errors,
      ]);
    } else {
      ?>
      <p>
        Renewal of <?= e(product_base_name($prescription['product'])); ?>. Your doctor also uses your check-in from
        <?= e(clinic_date('j F Y', $check_in['sent_at'])); ?>.
      </p>
      <?php
    }

    foreach ($questions as $name => $question) {
      assessment_step($name, $question, [
        'active'     => $step_names[$start] === $name,
        'values'     => $answers[$name] ?? [],
        'error'      => $errors[$name] ?? '',
        'next_label' => $name === 'health' ? 'Send to My Doctor' : 'Continue',
      ]);
    }

    component('button', [
      'label' => 'Send to My Doctor',
      'type'  => 'submit',
      'size'  => 'lg',
      'class' => 'w-full [@media(scripting:enabled)]:hidden',
    ]);
    ?>
  </form>
</div>
