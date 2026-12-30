<?php
/**
 * Component: stepper
 * Purpose:   Shows the steps of a multi-step form: which are done, which one is open and what comes next.
 *            With content, it also shows one step of the form at a time.
 * Structure: Wrapper > <ol> with one <li> per step (marker, text, line), summary, then panels and buttons.
 *            A step is a link with href, a button when the steps have content, and plain text otherwise.
 *            The wrapper is a size container. Under 576px the stacked and inline variants keep the markers in the row,
 *            and show the text of the current step only, in the summary. Screen readers still get every label.
 * Data:      See stepper.docs.php. The state comes from `current`. `content` is raw HTML: escape dynamic values with e().
 *            data-state on each <li> sets its look, so stepper.js only changes that attribute.
 */
$props = array_merge([
  'steps'        => [],
  'current'      => 1,
  'label'        => 'Progress',
  'variant'      => 'stacked',
  'submit_label' => 'Submit',
  'class'        => '',
], $props);

$step_defaults = ['label' => '', 'description' => '', 'icon' => '', 'href' => '', 'error' => '', 'content' => ''];

$steps      = array_map(fn ($step) => $step + $step_defaults, array_values($props['steps']));
$step_count = count($steps);
if ($step_count === 0) {
  return;
}

// One past the last step means that every step is done. With content, one step is always open.
$has_panels = array_filter(array_column($steps, 'content')) !== [];
$current    = max(1, min((int) $props['current'], $has_panels ? $step_count : $step_count + 1));

$list_variants = [
  'stacked'  => 'flex',
  'inline'   => 'flex',
  'vertical' => 'grid',
];

// In a narrow row the last step takes only the width of its marker, so the row ends at the edge.
$item_variants = [
  'stacked'  => 'flex-1 last:flex-none @xl:pr-item @xl:last:flex-1',
  'inline'   => 'flex-1 last:flex-none @xl:flex @xl:flex-auto @xl:items-center @xl:gap-inset @xl:pr-inset @xl:last:flex-none @xl:last:pr-0',
  'vertical' => 'pb-group last:pb-0',
];

$step_variants = [
  'stacked'  => 'flex-col gap-related',
  'inline'   => 'items-center gap-related',
  'vertical' => 'gap-inset',
];

$text_variants = [
  'stacked'  => 'sr-only @xl:not-sr-only',
  'inline'   => 'sr-only @xl:not-sr-only',
  'vertical' => 'pt-tight',
];

// Centered on the 28px marker, with 8px free at both ends. A wide inline line fills the space between two steps.
$line_variants = [
  'stacked'  => 'absolute top-3.25 right-related left-9 h-0.5',
  'inline'   => 'absolute top-3.25 right-related left-9 h-0.5 @xl:static @xl:min-w-item @xl:flex-1',
  'vertical' => 'absolute top-9 bottom-related left-3.25 w-0.5',
];

$marker_classes = class_names(
  'stepper-marker flex size-control-sm shrink-0 items-center justify-center rounded-full border border-control bg-surface',
  'text-sm font-semibold tabular-nums text-muted transition-colors duration-fast',
  'group-data-[state=current]/item:border-2 group-data-[state=current]/item:border-primary group-data-[state=current]/item:text-strong',
  'group-data-[state=complete]/item:border-primary group-data-[state=complete]/item:bg-primary group-data-[state=complete]/item:text-on-primary',
  'group-data-[state=complete]/item:group-hover/step:bg-primary-hover group-data-[state=complete]/item:group-active/step:bg-primary-pressed',
  'group-data-[state=error]/item:border-2 group-data-[state=error]/item:border-danger group-data-[state=error]/item:bg-danger-subtle',
  'group-data-[state=error]/item:text-danger group-data-[state=error]/item:group-hover/step:bg-danger-soft'
);

$label_classes = class_names(
  'stepper-label block font-medium text-muted group-aria-[current=step]/item:font-semibold',
  'group-data-[state=current]/item:text-strong group-data-[state=complete]/item:text-strong group-data-[state=error]/item:text-danger',
  'group-hover/step:underline group-hover/step:underline-offset-4 group-disabled/step:no-underline'
);

$line_classes = class_names(
  'stepper-line rounded-full bg-border transition-colors duration-fast group-data-done/item:bg-primary',
  'forced-colors:bg-[GrayText] forced-colors:group-data-done/item:bg-[Highlight]',
  variant($line_variants, $props['variant'])
);

$step_classes = class_names('stepper-step relative flex w-fit max-w-full text-left', variant($step_variants, $props['variant']));

// The after: layer extends the hit area of the marker to 44px on touch screens.
$control_classes = class_names(
  $step_classes,
  'group/step cursor-pointer rounded-control outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 disabled:cursor-default',
  'pointer-coarse:after:absolute pointer-coarse:after:-top-2 pointer-coarse:after:-left-2 pointer-coarse:after:size-control-lg',
  'js-stepper-step'
);

// Only parts with data-active show. Without JavaScript every panel shows, so the form still works as one page.
$active_classes = '[@media(scripting:enabled)]:not-data-active:hidden';

$navigation = [
  [
    'label'      => 'Next',
    'class'      => class_names($active_classes, 'noscript:hidden js-stepper-next'),
    'attributes' => ['data-active' => $current < $step_count],
  ],
  [
    'label'      => $props['submit_label'],
    'type'       => 'submit',
    'class'      => class_names($active_classes, 'js-stepper-submit'),
    'attributes' => ['data-active' => $current === $step_count],
  ],
  [
    'label'      => 'Back',
    'variant'    => 'ghost',
    'class'      => class_names($active_classes, 'noscript:hidden js-stepper-back'),
    'attributes' => ['data-active' => $current > 1],
  ],
];
?>
<div class="<?= e(class_names('stepper @container w-full min-w-0 text-base', $props['class'], $has_panels ? 'js-stepper' : '')); ?>">
  <?php // Safari drops the list role from a list without bullets, so it is set here. ?>
  <ol
    class="<?= e(class_names('stepper-list', variant($list_variants, $props['variant']), $has_panels ? 'noscript:hidden' : '')); ?>"
    role="list"
    aria-label="<?= e($props['label']); ?>"
  >
    <?php foreach ($steps as $index => $step): ?>
      <?php
      $number    = $index + 1;
      $is_done   = $number < $current;
      $is_open   = $number === $current;
      $has_error = $step['error'] !== '';
      $state     = $is_done ? 'complete' : ($is_open ? 'current' : 'upcoming');

      $item_attributes = [
        'data-state'   => $has_error ? 'error' : $state,
        'data-error'   => $has_error,
        'data-done'    => $is_done,
        'aria-current' => $is_open ? 'step' : '',
      ];

      ob_start();
      ?>
      <span class="<?= e($marker_classes); ?>" aria-hidden="true">
        <span class="hidden group-data-[state=complete]/item:block"><?php component('icon', ['name' => 'check', 'size' => 'sm']); ?></span>
        <span class="hidden group-data-[state=error]/item:block">!</span>
        <span class="group-data-[state=complete]/item:hidden group-data-[state=error]/item:hidden">
          <?php if ($step['icon'] !== ''): ?>
            <?php component('icon', ['name' => $step['icon'], 'size' => 'sm']); ?>
          <?php else: ?>
            <?= e($number); ?>
          <?php endif; ?>
        </span>
      </span>
      <span class="<?= e(class_names('stepper-text min-w-0 wrap-anywhere', variant($text_variants, $props['variant']))); ?>">
        <span class="<?= e($label_classes); ?>">
          <span class="hidden group-data-[state=complete]/item:inline"><span class="sr-only">Completed: </span></span>
          <span class="hidden group-data-[state=error]/item:inline"><span class="sr-only">Needs attention: </span></span>
          <?= e($step['label']); ?>
        </span>
        <?php if ($has_error): ?>
          <span class="stepper-error mt-tight hidden text-sm text-danger group-data-[state=error]/item:block"><?= e($step['error']); ?></span>
        <?php endif; ?>
        <?php if ($step['description'] !== ''): ?>
          <span class="stepper-description mt-tight block text-sm text-muted group-data-[state=error]/item:hidden"><?= e($step['description']); ?></span>
        <?php endif; ?>
      </span>
      <?php $step_html = ob_get_clean(); ?>
      <li
        class="<?= e(class_names('stepper-item group/item relative min-w-0', variant($item_variants, $props['variant']), 'js-stepper-item')); ?>"
        <?= attributes($item_attributes); ?>
      >
        <?php if ($has_panels): ?>
          <button class="<?= e($control_classes); ?>" type="button"<?= attributes(['disabled' => !$is_done]); ?>><?= $step_html; ?></button>
        <?php elseif ($step['href'] !== '' && !$is_open): ?>
          <a class="<?= e($control_classes); ?>" href="<?= e($step['href']); ?>"><?= $step_html; ?></a>
        <?php else: ?>
          <div class="<?= e($step_classes); ?>"><?= $step_html; ?></div>
        <?php endif; ?>
        <?php if ($number < $step_count): ?>
          <span class="<?= e($line_classes); ?>" aria-hidden="true"></span>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ol>
  <?php if ($props['variant'] !== 'vertical'): ?>
    <?php // Repeats what the list already says, so screen readers skip it. ?>
    <div class="stepper-summaries mt-inset noscript:hidden @xl:hidden" aria-hidden="true">
      <?php foreach ($steps as $index => $step): ?>
        <div class="stepper-summary not-data-active:hidden js-stepper-summary"<?= attributes(['data-active' => $index + 1 === $current]); ?>>
          <p class="text-sm text-muted">Step <?= $index + 1; ?> of <?= $step_count; ?></p>
          <p class="font-semibold text-strong"><?= e($step['label']); ?></p>
          <?php if ($step['error'] !== ''): ?>
            <p class="mt-tight text-sm text-danger js-stepper-summary-error"><?= e($step['error']); ?></p>
          <?php elseif ($step['description'] !== ''): ?>
            <p class="mt-tight text-sm text-muted"><?= e($step['description']); ?></p>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
      <?php if ($current > $step_count): ?>
        <p class="font-semibold text-strong">All steps completed</p>
      <?php endif; ?>
    </div>
  <?php endif; ?>
  <?php if ($has_panels): ?>
    <div class="stepper-panels mt-section grid gap-section">
      <?php foreach ($steps as $index => $step): ?>
        <fieldset
          class="<?= e(class_names('stepper-panel grid w-full min-w-0 gap-group outline-none', $active_classes, 'js-stepper-panel')); ?>"
          tabindex="-1"
          <?= attributes(['data-active' => $index + 1 === $current]); ?>
        >
          <legend class="sr-only font-semibold text-strong noscript:not-sr-only noscript:mb-item"><?= e($step['label']); ?></legend>
          <?= $step['content']; ?>
        </fieldset>
      <?php endforeach; ?>
    </div>
    <div class="stepper-actions mt-group flex flex-wrap gap-related">
      <?php foreach ($navigation as $button): ?>
        <?php component('button', $button); ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
