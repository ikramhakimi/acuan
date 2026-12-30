<?php
/**
 * Hair assessment, one question per screen. A single answer moves on by itself; several answers use Continue.
 * Behaviour is in partials/assessment.js. Without JavaScript every question shows at once, with one button at the end.
 * A client who already sent one sees that first, because new answers replace it. See can_start_assessment().
 * While the doctor waits for a reply, the page of that question opens instead.
 */
require_once __DIR__ . '/data/account.php';
cart_start();

if (assessment_status() === 'question') {
  redirect_to('account/assessments/' . strtolower(own_assessment_number()));
}

$quiz_product = requested_assessment_product();
$quiz_path    = assessment_quiz_path($quiz_product['id'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_same_origin();
  if (assessment_status() === 'reviewed') {
    $_SESSION['assessment']['restart'] = true;
  }
  redirect_to($quiz_path);
}

$page_title       = 'Hair Assessment | RR HairClinic';
$page_description = 'Answer 10 questions about your hair and scalp to understand your options.';
$page_current     = 'assessment-quiz';

$assessment = require __DIR__ . '/data/assessment.php';
$questions  = $assessment['questions'];

$assessment_header = [
  'back_href' => url(),
  'status'    => 'Step 1 of ' . count($questions),
  'percent'   => 0,
  'help_href' => $assessment['help_href'],
];

if (!can_start_assessment()) {
  $sent       = $_SESSION['assessment'];
  $is_pending = assessment_status() === 'pending';

  $repeat_title      = $is_pending ? 'Your Answers Are with Our Doctor' : 'Start a New Assessment?';
  $head_noindex      = true;
  $page_title        = $repeat_title . ' | RR HairClinic';
  $assessment_header = [
    'status'  => $is_pending ? 'Answers sent' : 'Before you start',
    'percent' => $is_pending ? 100 : 0,
  ] + $assessment_header;
  ?>
  <section class="assessment-repeat mx-auto grid w-full max-w-sm gap-group" aria-labelledby="assessment-repeat-title">
    <div class="assessment-repeat-header grid gap-related text-center">
      <h1 class="text-3xl font-display font-semibold text-pretty text-strong" id="assessment-repeat-title">
        <?= e($repeat_title); ?>
      </h1>
      <?php if ($is_pending): ?>
        <p class="text-pretty">You will hear from us within 24 hours. You can send new answers after our doctor replies.</p>
      <?php else: ?>
        <p class="text-pretty">
          Our doctor reviewed the assessment you sent on <?= e(clinic_date('j F Y', $sent['sent_at'])); ?>. When you send new
          answers, they replace it, together with what our doctor said.
        </p>
      <?php endif; ?>
    </div>
    <div class="assessment-repeat-actions grid gap-related">
      <?php component('button', [
        'label' => 'See Your Assessment',
        'href'  => preview_account_url(assessment_url(own_assessment_number())),
        'size'  => 'lg',
        'class' => 'w-full',
      ]); ?>
      <?php if ($is_pending): ?>
        <?php component('button', [
          'label'      => 'Ask on WhatsApp',
          'variant'    => 'secondary',
          'size'       => 'lg',
          'href'       => $assessment['help_href'],
          'class'      => 'w-full',
          'attributes' => ['target' => '_blank', 'rel' => 'noopener', 'aria-label' => 'Ask on WhatsApp (opens in a new tab)'],
        ]); ?>
      <?php else: ?>
        <form method="post" action="<?= e(url($quiz_path)); ?>">
          <?php component('button', [
            'label'   => 'Start New Assessment',
            'type'    => 'submit',
            'variant' => 'secondary',
            'size'    => 'lg',
            'class'   => 'w-full',
          ]); ?>
        </form>
      <?php endif; ?>
    </div>
  </section>
  <?php
  return;
}

$preview_quiz = '';
$preview_key  = preview_state();
if ($preview_key !== 'live') {
  $question_number = preview_group()['states'][$preview_key]['question'];
  $sample          = require __DIR__ . '/data/account-sample.php';
  $answers         = array_column($sample['assessments'], 'answers', 'number')['A-1042'];
  $preview_quiz    = json_encode([
    'question' => $question_number,
    'answers'  => array_intersect_key($answers, array_slice($questions, 0, $question_number - 1)),
    'next'     => preview_url($preview_key === 'quiz-product' ? 'send-product' : 'send-guest'),
  ]);
}

$step_classes = class_names(
  'assessment-step group/step min-w-0 [@media(scripting:enabled)]:not-data-active:hidden',
  'js-assessment-step'
);

// The same border, fill and focus as a checkbox card, so both kinds of question look alike.
$answer_classes = class_names(
  'assessment-answer flex cursor-pointer items-center justify-between gap-item rounded-container border border-field',
  'bg-surface p-container font-medium text-strong hover:border-primary has-checked:border-primary has-checked:bg-selected',
  'outline-ring-soft has-focus-visible:border-primary has-focus-visible:outline-2'
);
?>
<div class="assessment mx-auto w-full max-w-medium">
  <h1 class="sr-only">Hair Assessment</h1>
  <p
    class="mb-related text-xs text-muted js-assessment-product"
    <?= attributes(['data-id' => $quiz_product['id'] ?? '', 'hidden' => $quiz_product === null]); ?>
  >
    For <span class="js-assessment-product-name"><?= e($quiz_product['name'] ?? ''); ?></span>
  </p>
  <form
    class="assessment-form grid gap-section js-assessment"
    method="post"
    action="<?= e(url('assessment-quiz-register')); ?>"
    autocomplete="off"
    <?= attributes(['data-preview-quiz' => $preview_quiz]); ?>
  >
    <?php if ($quiz_product !== null): ?>
      <input type="hidden" name="product" value="<?= e($quiz_product['id']); ?>">
    <?php endif; ?>
    <?php foreach (array_keys($questions) as $index => $name): ?>
      <?php
      $question = $questions[$name] + [
        'description' => '',
        'multiple'    => false,
        'optional'    => false,
        'exclusive'   => '',
      ];

      $step_id  = 'assessment-' . $name;
      $position = 0;

      $step_attributes = [
        'aria-describedby' => $question['description'] !== '' ? $step_id . '-description' : '',
        'data-name'        => $name,
        'data-optional'    => $question['optional'],
        'data-active'      => $index === 0,
      ];
      ?>
      <fieldset class="<?= e($step_classes); ?>"<?= attributes($step_attributes); ?>>
        <legend
          class="assessment-title text-3xl font-semibold tracking-tight text-pretty text-strong outline-none js-assessment-title"
          tabindex="-1"
        ><?= e($question['title']); ?></legend>
        <?php if ($question['description'] !== ''): ?>
          <p class="assessment-description mt-related" id="<?= e($step_id); ?>-description"><?= e($question['description']); ?></p>
        <?php endif; ?>
        <div class="assessment-answers mt-group grid gap-inset">
          <?php foreach ($question['options'] as $value => $label): ?>
            <?php $position++; ?>
            <?php if ($question['multiple']): ?>
              <?php component('checkbox', [
                'id'         => $step_id . '-' . $position,
                'name'       => $name . '[]',
                'value'      => $value,
                'label'      => $label,
                'variant'    => 'card',
                'attributes' => ['data-exclusive' => $value === $question['exclusive']],
              ]); ?>
            <?php else: ?>
              <label class="<?= e($answer_classes); ?>">
                <input class="sr-only" type="radio" name="<?= e($name); ?>" value="<?= e($value); ?>" required>
                <?= e($label); ?>
                <?php component('icon', ['name' => 'chevron-right']); ?>
              </label>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
        <?php if ($question['multiple']): ?>
          <div class="assessment-actions mt-group noscript:hidden">
            <?php if ($question['optional']): ?>
              <?php component('button', [
                'label'   => 'I’m Not Sure',
                'variant' => 'secondary',
                'size'    => 'lg',
                'class'   => 'w-full group-has-checked/step:hidden js-assessment-next',
              ]); ?>
            <?php endif; ?>
            <?php component('button', [
              'label' => 'Continue',
              'size'  => 'lg',
              'class' => class_names(
                'w-full',
                $question['optional'] ? 'not-group-has-checked/step:hidden' : '',
                'js-assessment-next'
              ),
            ]); ?>
          </div>
        <?php endif; ?>
      </fieldset>
    <?php endforeach; ?>
    <?php component('button', [
      'label' => 'Continue',
      'type'  => 'submit',
      'size'  => 'lg',
      'class' => 'w-full [@media(scripting:enabled)]:hidden',
    ]); ?>
  </form>
</div>
