<?php
/**
 * Component: stepper
 * Purpose:   Shows the steps of a multi-step form: which are done, which one is open and what comes next.
 *            With content, it also shows one step of the form at a time.
 * Structure: Wrapper > header with an <ol> (one <li> per step: marker, text, line) and a summary, then panels and buttons.
 *            A step is a link with href, a button when the steps have content, and plain text otherwise.
 *            The wrapper is a size container. Under 576px the stacked and inline variants keep the markers in the row,
 *            and show the text of the current step only, in the summary. Screen readers still get every label.
 *            segmented draws each step as a part of one bar. guide puts each panel, with its buttons, inside its <li>.
 *            compact hides the list from view and puts Back, the count and Skip in a bar above the panel.
 * Data:      See stepper.docs.php. The state comes from `current`. `content` is raw HTML: escape dynamic values with e().
 *            data-state on each <li> sets its look, so stepper.js only changes attributes and text.
 */
$props = array_merge([
  'steps'        => [],
  'current'      => 1,
  'label'        => 'Progress',
  'variant'      => 'stacked',
  'marker'       => 'circle',
  'submit_label' => 'Submit',
  'class'        => '',
  'attributes'   => [],
], $props);

$step_defaults = [
  'label'        => '',
  'description'  => '',
  'icon'         => '',
  'href'         => '',
  'content'      => '',
  'optional'     => false,
  'skipped'      => false,
  'loading'      => false,
  'error'        => '',
  'error_action' => [],
];

$steps      = array_map(fn ($step) => $step + $step_defaults, array_values($props['steps']));
$step_count = count($steps);
if ($step_count === 0) {
  return;
}

// One past the last step means that every step is done. With content, one step is always open.
$has_panels = array_filter(array_column($steps, 'content')) !== [];
$current    = max(1, min((int) $props['current'], $has_panels ? $step_count : $step_count + 1));

$is_segmented   = $props['variant'] === 'segmented';
$is_guide       = $props['variant'] === 'guide';
$is_compact     = $props['variant'] === 'compact';
$is_compact_bar = $is_compact && $has_panels;
$has_summary    = !in_array($props['variant'], ['vertical', 'guide'], true);

// The summary is above a narrow segmented bar, and after a wide one.
$header_variants = [
  'stacked'   => '',
  'inline'    => '',
  'vertical'  => '',
  'segmented' => 'flex flex-col-reverse gap-related @xl:flex-row @xl:items-center @xl:gap-item',
  'guide'     => '',
  'compact'   => $is_compact_bar ? 'grid grid-cols-3 items-center noscript:hidden' : '',
];

$list_variants = [
  'stacked'   => 'flex',
  'inline'    => 'flex',
  'vertical'  => 'grid',
  'segmented' => 'flex min-w-0 gap-0.5 @xl:flex-1',
  'guide'     => 'grid',
  'compact'   => 'sr-only',
];

// In a narrow row the last step takes only the width of its marker, so the row ends at the edge.
$item_variants = [
  'stacked'   => 'flex-1 last:flex-none @xl:pr-item @xl:last:flex-1',
  'inline'    => 'flex-1 last:flex-none @xl:flex @xl:flex-auto @xl:items-center @xl:gap-inset @xl:pr-inset @xl:last:flex-none @xl:last:pr-0',
  'vertical'  => 'pb-group last:pb-0',
  'segmented' => 'flex-1',
  'guide'     => 'pb-group last:pb-0',
  'compact'   => '',
];

$step_variants = [
  'stacked'   => 'flex-col gap-related',
  'inline'    => 'items-center gap-related',
  'vertical'  => 'gap-inset',
  'segmented' => 'h-1.5 items-center justify-center gap-tight @xl:h-control-sm @xl:px-control-x-sm',
  'guide'     => 'gap-inset',
  'compact'   => '',
];

$text_variants = [
  'stacked'   => 'sr-only @xl:not-sr-only',
  'inline'    => 'sr-only @xl:not-sr-only',
  'vertical'  => 'pt-tight',
  'segmented' => 'sr-only @xl:not-sr-only @xl:truncate',
  'guide'     => 'pt-tight',
  'compact'   => '',
];

// Centered on the 28px marker, with 8px free at both ends. A wide inline line fills the space between two steps.
$line_variants = [
  'stacked'   => 'absolute top-3.25 right-related left-9 h-0.5',
  'inline'    => 'absolute top-3.25 right-related left-9 h-0.5 @xl:static @xl:min-w-item @xl:flex-1',
  'vertical'  => 'absolute top-9 bottom-related left-3.25 w-0.5',
  'segmented' => 'hidden',
  'guide'     => 'absolute top-9 bottom-related left-3.25 w-0.5',
  'compact'   => 'hidden',
];

$markers = [
  'circle' => 'rounded-full',
  'square' => 'rounded-control',
];

// The after: layer extends the hit area to 44px on touch screens. A thin segment is 26px high with a mouse too.
$hit_area_classes = $is_segmented
  ? 'after:absolute after:inset-x-0 after:-inset-y-2.5 @xl:after:inset-y-0 pointer-coarse:after:-inset-y-5 @xl:pointer-coarse:after:-inset-y-2'
  : 'pointer-coarse:after:absolute pointer-coarse:after:-top-2 pointer-coarse:after:-left-2 pointer-coarse:after:size-control-lg';

$marker_classes = class_names(
  'stepper-marker flex size-control-sm shrink-0 items-center justify-center border border-control bg-surface',
  variant($markers, $props['marker']),
  'text-sm font-semibold tabular-nums text-muted transition-colors duration-fast',
  'group-data-[state=current]/item:border-2 group-data-[state=current]/item:border-primary group-data-[state=current]/item:text-strong',
  'group-data-[state=complete]/item:border-primary group-data-[state=complete]/item:bg-primary group-data-[state=complete]/item:text-on-primary',
  'group-data-[state=complete]/item:group-hover/step:bg-primary-hover group-data-[state=complete]/item:group-active/step:bg-primary-pressed',
  'group-data-[state=error]/item:border-2 group-data-[state=error]/item:border-danger group-data-[state=error]/item:bg-danger-subtle',
  'group-data-[state=error]/item:text-danger group-data-[state=error]/item:group-hover/step:bg-danger-soft',
  'group-data-[state=skipped]/item:border-dashed'
);

$label_classes = class_names(
  'stepper-label block font-medium text-muted group-aria-[current=step]/item:font-semibold',
  'group-data-[state=current]/item:text-strong group-data-[state=error]/item:text-danger',
  $is_segmented
    ? 'truncate text-sm group-data-[state=complete]/item:text-on-primary'
    : 'group-data-[state=complete]/item:text-strong',
  'group-hover/step:underline group-hover/step:underline-offset-4 group-disabled/step:no-underline'
);

$line_classes = class_names(
  'stepper-line overflow-hidden rounded-full bg-track forced-colors:bg-[GrayText]',
  variant($line_variants, $props['variant'])
);

// The line fills toward the next step.
$is_upright        = in_array($props['variant'], ['vertical', 'guide'], true);
$line_fill_classes = class_names(
  'stepper-line-fill block size-full bg-primary transition-transform duration-slow ease-move motion-reduce:transition-none',
  $is_upright ? 'origin-top not-group-data-done/item:scale-y-0' : 'origin-left not-group-data-done/item:scale-x-0',
  'forced-colors:bg-[Highlight]'
);

// Clips the fill, so the focus outline and the hit area of the step can reach past it.
$segment_classes = class_names(
  'stepper-segment absolute inset-0 -z-1 overflow-hidden rounded-item bg-track forced-colors:border',
  'group-first/item:rounded-l-full group-last/item:rounded-r-full',
  'group-data-[state=current]/item:bg-checked group-data-[state=current]/item:inset-ring-2 group-data-[state=current]/item:inset-ring-primary',
  'group-data-[state=error]/item:bg-danger-subtle group-data-[state=error]/item:inset-ring-2 group-data-[state=error]/item:inset-ring-danger',
  'group-data-[state=skipped]/item:border group-data-[state=skipped]/item:border-dashed',
  'group-data-[state=skipped]/item:border-control group-data-[state=skipped]/item:bg-surface'
);

$segment_fill_classes = class_names(
  'stepper-segment-fill block size-full origin-left bg-primary not-group-data-[state=complete]/item:scale-x-0',
  'transition-[scale,background-color] duration-slow ease-move motion-reduce:transition-none',
  'group-hover/step:bg-primary-hover group-active/step:bg-primary-pressed forced-colors:bg-[Highlight]'
);

$step_classes = class_names(
  'stepper-step relative flex max-w-full text-left',
  $is_segmented ? 'isolate w-full' : 'w-fit',
  variant($step_variants, $props['variant'])
);

$control_classes = class_names(
  $step_classes,
  'group/step cursor-pointer rounded-control outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 disabled:cursor-default',
  $hit_area_classes,
  'js-stepper-step'
);

// Only parts with data-active show. Without JavaScript every panel shows, so the form still works as one page.
$active_classes = '[@media(scripting:enabled)]:not-data-active:hidden';

$is_optional = $current <= $step_count && $steps[$current - 1]['optional'];

$buttons = [
  'next'   => [
    'label'      => 'Next',
    'size'       => $is_compact ? 'lg' : 'md',
    'class'      => class_names($is_compact ? 'w-full' : '', $active_classes, 'noscript:hidden js-stepper-next'),
    'attributes' => ['data-active' => $current < $step_count],
  ],
  'submit' => [
    'label'      => $props['submit_label'],
    'type'       => 'submit',
    'size'       => $is_compact ? 'lg' : 'md',
    'class'      => class_names($is_compact ? 'w-full' : '', $active_classes, 'js-stepper-submit'),
    'attributes' => ['data-active' => $current === $step_count],
  ],
  'skip'   => [
    'label'      => 'Skip',
    'variant'    => $is_compact ? 'ghost' : 'secondary',
    'class'      => class_names($active_classes, 'noscript:hidden js-stepper-skip'),
    'attributes' => ['data-active' => $is_optional],
  ],
  'back'   => [
    'label'      => 'Back',
    'variant'    => 'ghost',
    'icon'       => $is_compact ? 'chevron-left' : '',
    'icon_only'  => $is_compact,
    'class'      => class_names($active_classes, 'noscript:hidden js-stepper-back'),
    'attributes' => ['data-active' => $current > 1],
  ],
];

// Skip is only there when a step can be skipped.
if (array_filter(array_column($steps, 'optional')) === []) {
  unset($buttons['skip']);
}

$render_actions = function (array $names) use ($buttons): void {
  ?>
  <div class="stepper-actions flex flex-wrap gap-related">
    <?php foreach (array_intersect_key($buttons, array_flip($names)) as $button): ?>
      <?php component('button', $button); ?>
    <?php endforeach; ?>
  </div>
  <?php
};

// A panel slides in from the side it comes from. Without data-direction, on page load, it does not move.
$panel_classes = class_names(
  'stepper-panel w-full min-w-0 outline-none',
  $is_guide ? 'grid gap-item' : 'grid gap-group',
  'transition-[opacity,translate] duration-slow ease-enter motion-reduce:transition-none',
  'group-data-direction/stepper:starting:opacity-0',
  $is_guide ? '' : 'group-data-[direction=next]/stepper:starting:translate-x-related',
  $is_guide ? '' : 'group-data-[direction=back]/stepper:starting:-translate-x-related',
  $active_classes,
  'js-stepper-panel'
);

$legend_classes = class_names(
  'font-semibold text-strong',
  $is_compact ? 'mb-item text-2xl' : 'sr-only',
  $is_compact || $is_guide ? '' : 'noscript:not-sr-only noscript:mb-item'
);

$render_panel = function (int $index) use (
  $steps, $current, $step_count, $is_guide, $is_compact, $panel_classes, $legend_classes, $render_actions
): void {
  $step    = $steps[$index];
  $number  = $index + 1;
  $actions = [
    $number < $step_count ? 'next' : 'submit',
    $step['optional'] ? 'skip' : '',
    $number > 1 ? 'back' : '',
  ];
  ?>
  <fieldset class="<?= e($panel_classes); ?>" tabindex="-1"<?= attributes(['data-active' => $number === $current]); ?>>
    <legend class="<?= e($legend_classes); ?>"><?= e($step['label']); ?></legend>
    <?php if ($is_compact && $step['description'] !== ''): ?>
      <p class="stepper-panel-description text-body"><?= e($step['description']); ?></p>
    <?php endif; ?>
    <?= $step['content']; ?>
    <?php if ($is_guide): ?>
      <?php $render_actions($actions); ?>
    <?php endif; ?>
  </fieldset>
  <?php
};

?>
<div
  class="<?= e(class_names('stepper group/stepper @container w-full min-w-0 text-base', $props['class'], 'js-stepper')); ?>"
  <?= attributes($props['attributes']); ?>
>
  <div class="<?= e(class_names('stepper-header', variant($header_variants, $props['variant']))); ?>">
    <?php if ($is_compact_bar): ?>
      <div class="-ml-related"><?php component('button', $buttons['back']); ?></div>
    <?php endif; ?>
    <?php // Safari drops the list role from a list without bullets, so it is set here. ?>
    <ol
      class="<?= e(class_names(
        'stepper-list',
        variant($list_variants, $props['variant']),
        $has_panels && !$is_guide ? 'noscript:hidden' : ''
      )); ?>"
      role="list"
      aria-label="<?= e($props['label']); ?>"
    >
      <?php foreach ($steps as $index => $step): ?>
        <?php
        $number     = $index + 1;
        $is_done    = $number < $current;
        $is_open    = $number === $current;
        $has_error  = $step['error'] !== '';
        $is_skipped = $is_done && $step['skipped'];
        $state      = $is_done ? 'complete' : ($is_open ? 'current' : 'upcoming');
        $state      = $is_skipped ? 'skipped' : $state;

        $item_attributes = [
          'data-label'    => $step['label'],
          'data-optional' => $step['optional'],
          'data-state'    => $has_error ? 'error' : $state,
          'data-error'    => $has_error,
          'data-skipped'  => $step['skipped'],
          'data-loading'  => $is_open && $step['loading'] && !$has_error,
          'data-done'     => $is_done,
          'aria-current'  => $is_open ? 'step' : '',
        ];

        ob_start();
        ?>
        <?php if ($is_segmented): ?>
          <span class="<?= e($segment_classes); ?>" aria-hidden="true"><span class="<?= e($segment_fill_classes); ?>"></span></span>
          <span class="stepper-segment-icon hidden shrink-0 @xl:block" aria-hidden="true">
            <span class="hidden text-on-primary group-data-[state=complete]/item:block"><?php component('icon', ['name' => 'check', 'size' => 'sm']); ?></span>
            <span class="hidden text-danger group-data-[state=error]/item:block"><?php component('icon', ['name' => 'circle-alert', 'size' => 'sm']); ?></span>
          </span>
        <?php elseif (!$is_compact): ?>
          <span class="<?= e($marker_classes); ?>" aria-hidden="true">
            <span class="hidden group-data-[state=complete]/item:block"><?php component('icon', ['name' => 'check', 'size' => 'sm']); ?></span>
            <span class="hidden group-data-[state=skipped]/item:block"><?php component('icon', ['name' => 'minus', 'size' => 'sm']); ?></span>
            <span class="hidden group-data-[state=error]/item:block">!</span>
            <span class="hidden group-data-loading/item:block"><?php component('icon', ['name' => 'loader-circle', 'size' => 'sm', 'class' => 'animate-spin motion-reduce:animate-none']); ?></span>
            <span class="<?= e(class_names(
              'group-data-[state=complete]/item:hidden group-data-[state=skipped]/item:hidden',
              'group-data-[state=error]/item:hidden group-data-loading/item:hidden'
            )); ?>">
              <?php if ($step['icon'] !== ''): ?>
                <?php component('icon', ['name' => $step['icon'], 'size' => 'sm']); ?>
              <?php else: ?>
                <?= e($number); ?>
              <?php endif; ?>
            </span>
          </span>
        <?php endif; ?>
        <span class="<?= e(class_names('stepper-text min-w-0 wrap-anywhere', variant($text_variants, $props['variant']))); ?>">
          <span class="<?= e($label_classes); ?>">
            <span class="hidden group-data-[state=complete]/item:inline"><span class="sr-only">Completed: </span></span>
            <span class="hidden group-data-[state=error]/item:inline"><span class="sr-only">Needs attention: </span></span>
            <span class="hidden group-data-loading/item:inline"><span class="sr-only">In progress: </span></span>
            <?= e($step['label']); ?>
            <?php if ($step['optional']): ?>
              <span class="stepper-optional font-normal group-data-[state=skipped]/item:hidden">(optional)</span>
            <?php endif; ?>
            <span class="stepper-skipped hidden font-normal group-data-[state=skipped]/item:inline">(skipped)</span>
          </span>
          <?php if (!$is_segmented): ?>
            <span class="stepper-error mt-tight hidden text-sm text-danger group-data-[state=error]/item:block js-stepper-error"><?= e($step['error']); ?></span>
            <?php if ($step['description'] !== ''): ?>
              <span class="stepper-description mt-tight block text-hint text-muted group-data-[state=error]/item:hidden"><?= e($step['description']); ?></span>
            <?php endif; ?>
          <?php endif; ?>
        </span>
        <?php $step_html = ob_get_clean(); ?>
        <li
          class="<?= e(class_names('stepper-item group/item relative min-w-0 outline-none', variant($item_variants, $props['variant']), 'js-stepper-item')); ?>"
          <?= attributes($item_attributes); ?>
        >
          <?php if ($has_panels && !$is_compact): ?>
            <button class="<?= e($control_classes); ?>" type="button"<?= attributes(['disabled' => !$is_done]); ?>><?= $step_html; ?></button>
          <?php elseif ($step['href'] !== '' && !$is_open && !$is_compact): ?>
            <a class="<?= e($control_classes); ?>" href="<?= e($step['href']); ?>"><?= $step_html; ?></a>
          <?php else: ?>
            <div class="<?= e($step_classes); ?>"><?= $step_html; ?></div>
          <?php endif; ?>
          <?php if ($is_upright && $step['error_action'] !== []): ?>
            <?php // In line with the text beside the marker. ?>
            <div class="stepper-error-action mt-inset ml-10 hidden group-data-[state=error]/item:block">
              <?php component('button', $step['error_action'] + ['variant' => 'secondary', 'size' => 'sm']); ?>
            </div>
          <?php endif; ?>
          <?php if ($is_guide && $has_panels): ?>
            <div class="stepper-guide-panel ml-10 pt-inset has-[>fieldset:not([data-active])]:[@media(scripting:enabled)]:hidden">
              <?php $render_panel($index); ?>
            </div>
          <?php endif; ?>
          <?php if ($number < $step_count): ?>
            <span class="<?= e($line_classes); ?>" aria-hidden="true"><span class="<?= e($line_fill_classes); ?>"></span></span>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ol>
    <?php if ($has_summary): ?>
      <?php // Repeats what the list already says, so screen readers skip it. ?>
      <div
        class="<?= e(class_names(
          'stepper-summaries noscript:hidden',
          $is_segmented || $is_compact ? '' : 'mt-inset @xl:hidden',
          $is_compact_bar ? 'text-center' : ''
        )); ?>"
        aria-hidden="true"
      >
        <?php foreach ($steps as $index => $step): ?>
          <div class="stepper-summary not-data-active:hidden js-stepper-summary"<?= attributes(['data-active' => $index + 1 === $current]); ?>>
            <?php if ($is_compact_bar): ?>
              <p class="font-medium text-muted tabular-nums"><?= $index + 1; ?>/<?= $step_count; ?></p>
            <?php else: ?>
              <div class="<?= $is_segmented ? 'flex flex-row-reverse items-baseline justify-between gap-item' : ''; ?>">
                <p class="shrink-0 text-hint text-muted tabular-nums">Step <?= $index + 1; ?> of <?= $step_count; ?></p>
                <p class="<?= e(class_names('font-semibold text-strong', $is_segmented ? 'min-w-0 wrap-anywhere @xl:hidden' : '')); ?>">
                  <?= e($step['label']); ?>
                  <?php if ($step['optional']): ?>
                    <span class="font-normal text-muted">(optional)</span>
                  <?php endif; ?>
                </p>
              </div>
              <p class="<?= e(class_names('peer mt-tight text-sm text-danger empty:hidden', $is_segmented ? '@xl:hidden' : '', 'js-stepper-summary-error')); ?>"><?= e($step['error']); ?></p>
              <?php if ($step['description'] !== ''): ?>
                <p class="<?= e(class_names('mt-tight hidden text-hint text-muted peer-empty:block', $is_segmented ? '@xl:peer-empty:hidden' : '')); ?>"><?= e($step['description']); ?></p>
              <?php endif; ?>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
        <?php if (!$has_panels): ?>
          <p class="font-semibold text-strong not-data-active:hidden js-stepper-summary"<?= attributes(['data-active' => $current > $step_count]); ?>>
            All steps completed
          </p>
        <?php endif; ?>
      </div>
    <?php endif; ?>
    <?php if ($is_compact_bar && isset($buttons['skip'])): ?>
      <div class="-mr-item justify-self-end"><?php component('button', $buttons['skip']); ?></div>
    <?php endif; ?>
  </div>
  <?php if ($has_panels && !$is_guide): ?>
    <div class="<?= e(class_names('stepper-panels grid gap-section', $is_compact ? 'mt-group' : 'mt-section')); ?>">
      <?php foreach (array_keys($steps) as $index): ?>
        <?php $render_panel($index); ?>
      <?php endforeach; ?>
    </div>
    <div class="mt-group"><?php $render_actions($is_compact ? ['next', 'submit'] : ['next', 'submit', 'skip', 'back']); ?></div>
  <?php endif; ?>
  <?php if ($has_panels): ?>
    <?php // Only for steps without a form. A form leaves the page instead. ?>
    <p
      class="<?= e(class_names('stepper-done font-semibold text-strong outline-none not-data-active:hidden', $is_guide ? 'mt-group' : '', 'js-stepper-done')); ?>"
      tabindex="-1"
    >All steps completed</p>
  <?php else: ?>
    <p class="sr-only js-stepper-status" role="status"></p>
  <?php endif; ?>
</div>
