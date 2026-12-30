<?php
/**
 * Component: assessment step
 * Purpose:   One question per screen, for the assessment and the renewal. Behaviour is in assessment.js and photo-step.js.
 * Structure: Fieldset > title, description, error, answers, and Continue when a click on an answer does not move on.
 * Data:      assessment_step(): name, a question of data/assessment.php or data/renewal.php, and options: active, values (the
 *            answers to check), error and next_label. photo_step(): photos as name => [label, hint], and options: title,
 *            description, note, active, error and errors (by photo).
 */

const ASSESSMENT_STEP = 'assessment-step group/step min-w-0 [@media(scripting:enabled)]:not-data-active:hidden js-assessment-step';

const ASSESSMENT_TITLE = 'assessment-title text-3xl font-semibold tracking-tight text-pretty text-strong outline-none js-assessment-title';

// The same border, fill and focus as a checkbox card, so both kinds of question look alike.
const ASSESSMENT_ANSWER = 'assessment-answer flex cursor-pointer items-center justify-between gap-item rounded-container border border-field '
  . 'bg-surface p-container font-medium text-strong hover:border-primary has-checked:border-primary has-checked:bg-selected '
  . 'outline-ring-soft has-focus-visible:border-primary has-focus-visible:outline-2';

function assessment_step(string $name, array $question, array $options = []): void
{
  $question += ['description' => '', 'multiple' => false, 'optional' => false, 'exclusive' => ''];
  $options  += ['active' => false, 'values' => [], 'error' => '', 'next_label' => 'Continue'];

  $step_id  = 'assessment-' . $name;
  $position = 0;

  $step_attributes = [
    'aria-describedby' => class_names(
      $question['description'] !== '' ? $step_id . '-description' : '',
      $options['error'] !== '' ? $step_id . '-error' : ''
    ),
    'data-name'        => $name,
    'data-optional'    => $question['optional'],
    'data-active'      => $options['active'],
  ];
  ?>
      <fieldset class="<?= e(ASSESSMENT_STEP); ?>"<?= attributes($step_attributes); ?>>
        <legend
          class="<?= e(ASSESSMENT_TITLE); ?>"
          tabindex="-1"
        ><?= e($question['title']); ?></legend>
        <?php if ($question['description'] !== ''): ?>
          <p class="assessment-description mt-related" id="<?= e($step_id); ?>-description"><?= e($question['description']); ?></p>
        <?php endif; ?>
        <?php if ($options['error'] !== ''): ?>
          <p class="assessment-error mt-related text-danger" id="<?= e($step_id); ?>-error"><?= e($options['error']); ?></p>
        <?php endif; ?>
        <div class="assessment-answers mt-group grid gap-inset">
          <?php foreach ($question['options'] as $value => $label): ?>
            <?php
            $position++;
            $is_checked = in_array((string) $value, $options['values'], true);
            ?>
            <?php if ($question['multiple']): ?>
              <?php component('checkbox', [
                'id'         => $step_id . '-' . $position,
                'name'       => $name . '[]',
                'value'      => $value,
                'label'      => $label,
                'checked'    => $is_checked,
                'variant'    => 'card',
                'attributes' => ['data-exclusive' => $value === $question['exclusive']],
              ]); ?>
            <?php else: ?>
              <label class="<?= e(ASSESSMENT_ANSWER); ?>">
                <input class="sr-only" type="radio" name="<?= e($name); ?>" value="<?= e($value); ?>" required<?= attributes(['checked' => $is_checked]); ?>>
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
              'label' => $options['next_label'],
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
  <?php
}

function photo_step(array $photos, array $options): void
{
  $options += ['active' => false, 'error' => '', 'errors' => []];
  ?>
  <fieldset
    class="<?= e(ASSESSMENT_STEP); ?>"
    <?= attributes([
      'aria-describedby' => class_names('photos-description', $options['error'] !== '' ? 'photos-error' : ''),
      'data-name'        => 'photos',
      'data-active'      => $options['active'],
    ]); ?>
  >
    <legend class="<?= e(ASSESSMENT_TITLE); ?>" tabindex="-1"><?= e($options['title']); ?></legend>
    <p class="assessment-description mt-related" id="photos-description"><?= e($options['description']); ?></p>
    <?php if ($options['error'] !== ''): ?>
      <p class="assessment-error mt-related text-danger" id="photos-error"><?= e($options['error']); ?></p>
    <?php endif; ?>
    <div class="assessment-photos mt-group grid gap-inset">
      <?php foreach ($photos as $name => $photo): ?>
        <?php $error = $options['errors'][$name] ?? ''; ?>
        <div class="assessment-photo grid gap-tight js-photo">
          <label class="<?= e(ASSESSMENT_ANSWER); ?>">
            <input
              class="sr-only js-photo-input"
              type="file"
              name="<?= e($name); ?>"
              accept="image/jpeg,image/png"
              required
              aria-describedby="photo-<?= e($name); ?>-hint photo-<?= e($name); ?>-error"
              <?= attributes(['aria-invalid' => $error === '' ? '' : 'true']); ?>
            >
            <span class="relative grid size-14 shrink-0 place-items-center overflow-hidden rounded-control bg-muted">
              <?php component('icon', ['name' => 'image']); ?>
              <img class="absolute inset-0 size-full object-cover js-photo-preview" alt="" hidden>
            </span>
            <span class="grid min-w-0 flex-1">
              <span><?= e($photo['label']); ?></span>
              <span class="font-normal text-body text-pretty" id="photo-<?= e($name); ?>-hint"><?= e($photo['hint']); ?></span>
              <span class="font-normal text-body js-photo-status" role="status"></span>
            </span>
          </label>
          <p class="text-sm text-danger js-photo-error" id="photo-<?= e($name); ?>-error" role="alert"<?= attributes(['hidden' => $error === '']); ?>><?= e($error); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
    <p class="mt-item"><?= e($options['note']); ?></p>
    <div class="assessment-actions mt-group noscript:hidden">
      <?php component('button', ['label' => 'Continue', 'size' => 'lg', 'class' => 'w-full js-assessment-next']); ?>
    </div>
  </fieldset>
  <?php
}
