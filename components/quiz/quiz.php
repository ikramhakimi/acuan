<?php
/**
 * Component: quiz
 * Purpose:   A form that asks one question at a time.
 * Structure: Form > progress, one fieldset per question (title, description, answers, error), actions.
 *            Answers use radio/option.php and the checkbox component. A question without options is a text field.
 *            Moving, skipping and checking are in quiz.js. Without JavaScript every question shows at once.
 * Data:      See quiz.docs.php.
 */
$props = array_merge([
  'id'           => '',
  'action'       => '',
  'method'       => 'post',
  'questions'    => [],
  'start'        => '',
  'progress'     => 'text',
  'lock_next'    => false,
  'submit_label' => 'Submit',
  'actions'      => [],
  'class'        => '',
  'attributes'   => [],
], $props);

$questions = [];
foreach ($props['questions'] as $question) {
  $question = array_merge([
    'name'        => '',
    'title'       => '',
    'description' => '',
    'options'     => [],
    'multiple'    => false,
    'other'       => [],
    'placeholder' => '',
    'value'       => '',
    'required'    => false,
    'show_when'   => [],
    'error'       => '',
  ], $question);

  $question['id']     = $props['id'] . '-' . $question['name'];
  $question['values'] = array_map('strval', array_filter((array) $question['value'], fn ($value) => (string) $value !== ''));

  $questions[$question['name']] = $question;
}

// Leaves out questions whose condition is not met yet, so the first progress text is right. quiz.js repeats this.
$shown = [];
foreach ($questions as $name => $question) {
  $condition = $question['show_when'];
  $is_shown  = $condition === [] || (
    isset($shown[$condition['question']])
    && array_intersect(array_map('strval', (array) $condition['value']), $shown[$condition['question']]['values']) !== []
  );

  if ($is_shown) {
    $shown[$name] = $question;
  }
}

// An error from the server comes first, then the chosen start, then the first question.
$with_errors  = array_filter($shown, fn ($question) => $question['error'] !== '');
$start        = isset($shown[$props['start']]) ? $props['start'] : (string) key($shown);
$current_name = $with_errors !== [] ? (string) key($with_errors) : $start;
$total        = count($shown);
$current      = (int) array_search($current_name, array_map('strval', array_keys($shown)), true) + 1;
$is_optional  = $shown !== [] && !$shown[$current_name]['required'];

// Only parts with data-active show. Without JavaScript, everything shows except the buttons that need it.
$step_classes = '[@media(scripting:enabled)]:not-data-active:hidden';

$question_classes = class_names(
  'quiz-question group/fieldset grid w-full min-w-0 gap-item outline-none',
  $step_classes,
  'js-quiz-question'
);

$text_classes = class_names(
  'quiz-text h-control-md px-field-x pointer-coarse:h-control-lg',
  require APP_ROOT . '/components/field/control-classes.php'
);

$navigation = [
  [
    'label'      => 'Next',
    'class'      => class_names($step_classes, 'noscript:hidden js-quiz-next'),
    'attributes' => ['data-active' => $current < $total],
  ],
  [
    'label'      => $props['submit_label'],
    'type'       => 'submit',
    'class'      => class_names($step_classes, 'js-quiz-submit'),
    'attributes' => ['data-active' => $current === $total],
  ],
  [
    'label'      => 'Skip',
    'variant'    => 'secondary',
    'class'      => class_names($step_classes, 'noscript:hidden js-quiz-skip'),
    'attributes' => ['data-active' => $is_optional],
  ],
  [
    'label'      => 'Previous',
    'variant'    => 'ghost',
    'class'      => class_names($step_classes, 'noscript:hidden js-quiz-previous'),
    'attributes' => ['data-active' => $current > 1],
  ],
];

$form_attributes = [
  'id'             => $props['id'],
  'action'         => $props['action'],
  'data-start'     => $start,
  'data-lock-next' => $props['lock_next'],
] + $props['attributes'];

$progress_attributes = [
  'role'           => 'progressbar',
  'aria-label'     => 'Quiz progress',
  'aria-valuemin'  => '1',
  'aria-valuemax'  => $total,
  'aria-valuenow'  => $current,
  'aria-valuetext' => 'Question ' . $current . ' of ' . $total,
];
?>
<form
  class="<?= e(class_names('quiz grid w-full min-w-0 gap-group text-base text-body', $props['class'], 'js-quiz')); ?>"
  method="<?= e($props['method']); ?>"
  <?= attributes($form_attributes); ?>
>
  <div class="quiz-progress grid gap-related noscript:hidden js-quiz-progress"<?= attributes($progress_attributes); ?>>
    <?php if ($props['progress'] === 'bar'): ?>
      <div class="quiz-progress-bar flex gap-tight">
        <?php for ($step = 1; $step <= count($questions); $step++): ?>
          <span
            class="quiz-progress-step h-1.5 flex-1 rounded-full bg-border data-done:bg-primary forced-colors:border forced-colors:data-done:bg-[Highlight] js-quiz-step"
            <?= attributes(['data-done' => $step <= $current, 'hidden' => $step > $total]); ?>
          ></span>
        <?php endfor; ?>
      </div>
    <?php endif; ?>
    <p class="quiz-progress-text text-sm text-muted js-quiz-progress-text">Question <?= $current; ?> of <?= $total; ?></p>
  </div>
  <?php foreach ($questions as $name => $question): ?>
    <?php
    $id          = $question['id'];
    $is_text     = $question['options'] === [] && $question['other'] === [];
    $is_radio    = !$is_text && !$question['multiple'];
    $has_error   = $question['error'] !== '';
    $answer_name = $question['multiple'] ? $name . '[]' : $name;

    $question_attributes = [
      'id'               => $id,
      'role'             => $is_radio ? 'radiogroup' : '',
      'tabindex'         => '-1',
      'aria-describedby' => class_names($question['description'] !== '' ? $id . '-description' : '', $id . '-error'),
      'aria-required'    => $is_radio && $question['required'] ? 'true' : '',
      'aria-invalid'     => $is_radio && $has_error ? 'true' : '',
      'data-name'        => $name,
      'data-required'    => $question['required'],
      'data-active'      => (string) $name === $current_name,
      'data-show-when'   => $question['show_when'] === [] ? '' : json_encode([
        'question' => $question['show_when']['question'],
        'values'   => array_map('strval', array_values((array) $question['show_when']['value'])),
      ]),
    ];

    $text_attributes = [
      'id'               => $id . '-text',
      'name'             => $name,
      'value'            => $question['values'][0] ?? '',
      'placeholder'      => $question['placeholder'],
      'required'         => $question['required'] && $question['show_when'] === [],
      'aria-labelledby'  => $id . '-title',
      'aria-describedby' => $id . '-error',
      'aria-invalid'     => $has_error ? 'true' : '',
    ];

    // The last answer is the person's own. It has the value "other", and its text is sent as <name>_other.
    $options = $question['options'];
    if ($question['other'] !== []) {
      $options['other'] = $question['other'];
    }

    // A legend is outside the grid of its fieldset, so it needs a margin of its own.
    $title_classes = class_names(
      'quiz-title text-base font-semibold wrap-anywhere text-strong',
      $question['description'] !== '' ? 'mb-tight' : 'mb-item'
    );

    $position = 0;
    ?>
    <fieldset class="<?= e($question_classes); ?>"<?= attributes($question_attributes); ?>>
      <legend class="<?= e($title_classes); ?>" id="<?= e($id); ?>-title"><?= e($question['title']); ?></legend>
      <?php if ($question['description'] !== ''): ?>
        <p class="quiz-description text-base leading-content text-body" id="<?= e($id); ?>-description"><?= e($question['description']); ?></p>
      <?php endif; ?>
      <?php if ($is_text): ?>
        <input class="<?= e($text_classes); ?>" type="text"<?= attributes($text_attributes); ?>>
      <?php else: ?>
        <div class="quiz-answers grid gap-related">
          <?php foreach ($options as $value => $option): ?>
            <?php
            $position++;
            $option    = is_array($option) ? $option : ['label' => $option];
            $option_id = $id . '-' . $position;
            $is_other  = $question['other'] !== [] && $position === count($options);

            $radio_option = [
              'id'          => $option_id,
              'name'        => $answer_name,
              'value'       => $value,
              'label'       => $option['label'],
              'description' => $option['description'] ?? '',
              'checked'     => in_array((string) $value, $question['values'], true),
              'required'    => $question['required'] && $question['show_when'] === [],
              'disabled'    => $option['disabled'] ?? false,
              'variant'     => 'card',
              'attributes'  => ['data-other' => $is_other],
            ];
            ?>
            <div class="quiz-answer group/answer grid gap-related">
              <?php if ($is_radio): ?>
                <?php include APP_ROOT . '/components/radio/option.php'; ?>
              <?php else: ?>
                <?php component('checkbox', [
                  'id'         => $option_id,
                  'name'       => $answer_name,
                  'value'      => $value,
                  'label'      => $option['label'],
                  'hint'       => $radio_option['description'],
                  'checked'    => $radio_option['checked'],
                  'disabled'   => $radio_option['disabled'],
                  'variant'    => 'card',
                  'attributes' => $radio_option['attributes'],
                ]); ?>
              <?php endif; ?>
              <?php if ($is_other): ?>
                <?php $other_attributes = [
                  'name'             => $name . '_other',
                  'value'            => $option['value'] ?? '',
                  'placeholder'      => $option['placeholder'] ?? '',
                  'aria-label'       => $option['label'],
                  'aria-describedby' => $id . '-error',
                ]; ?>
                <input
                  class="<?= e(class_names($text_classes, 'not-group-has-checked/answer:hidden js-quiz-other')); ?>"
                  type="text"
                  <?= attributes($other_attributes); ?>
                >
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <p
        class="quiz-error text-sm text-danger js-quiz-error"
        id="<?= e($id); ?>-error"
        <?= attributes(['hidden' => !$has_error]); ?>
      ><?= e($question['error']); ?></p>
    </fieldset>
  <?php endforeach; ?>
  <div class="quiz-actions flex flex-wrap gap-related">
    <?php foreach (array_merge($navigation, $props['actions']) as $action): ?>
      <?php component('button', $action); ?>
    <?php endforeach; ?>
  </div>
</form>
