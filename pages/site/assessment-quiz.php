<?php
/**
 * Hair assessment, one question per screen. A single answer moves on by itself; several answers use Continue.
 * Behaviour is in partials/assessment.js. Without JavaScript every question shows at once, with one button at the end.
 */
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
  <h1 class="sr-only">Hair assessment</h1>
  <form
    class="assessment-form grid gap-section js-assessment"
    method="post"
    action="<?= e(url('assessment-quiz-register')); ?>"
    autocomplete="off"
  >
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
