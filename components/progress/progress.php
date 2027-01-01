<?php
/**
 * Component: progress
 * Purpose:   Bar that shows how much of a task is done, such as an upload or a quiz.
 * Structure: header (label), track (the progressbar) > fill, and a hint. value_position places the value in the
 *            header, after the track, or in a bubble that follows the fill.
 *            The empty hint stays in the HTML, so progress.js can fill it.
 *            Steps, stripes and the moving bar are in progress.css.
 * Data:      See progress.docs.php. A value of null means the amount is not known.
 */
$props = array_merge([
  'label'          => '',
  'label_hidden'   => false,
  'value'          => null,
  'max'            => 100,
  'steps'          => false,
  'value_text'     => '',
  'value_hidden'   => false,
  'value_position' => 'top',
  'hint'           => '',
  'variant'        => 'primary',
  'striped'        => false,
  'size'           => 'md',
  'class'          => '',
  'attributes'     => [],
], $props);

$sizes = [
  'md' => 'h-2',
  'sm' => 'h-1',
  'lg' => 'h-3',
];

// Colors depend on data-variant, so progress.js can change them.
$variants = [
  'primary' => 'primary',
  'info'    => 'info',
  'success' => 'success',
  'warning' => 'warning',
  'danger'  => 'danger',
];

$positions = [
  'top'      => 'top',
  'end'      => 'end',
  'floating' => 'floating',
];

$is_known = $props['value'] !== null;
$max      = max(0, (float) $props['max']);
$value    = min($max, max(0, (float) $props['value']));
$percent  = $max > 0 ? $value / $max * 100 : 0;

// Rounded down, so 100% shows only when the task is done. progress.js repeats this.
$default_text = $props['steps'] ? $value . ' of ' . $max : floor($percent + 0.000001) . '%';
$value_text   = $props['value_text'] !== '' || !$is_known ? $props['value_text'] : $default_text;

// On the root, so the fill and the floating value share it.
$progress_style = '--progress: ' . ($is_known ? number_format($percent, 2, '.', '') : '100') . '%;';

$root_attributes = [
  'data-variant'       => variant($variants, $props['variant']),
  'data-indeterminate' => !$is_known,
  'data-striped'       => $props['striped'],
  'style'              => class_names($progress_style, $props['attributes']['style'] ?? ''),
] + $props['attributes'];

$track_attributes = [
  'role'           => 'progressbar',
  'aria-label'     => $props['label'],
  'aria-valuemin'  => '0',
  'aria-valuemax'  => $max,
  'aria-valuenow'  => $is_known ? $value : null,
  'aria-valuetext' => $value_text,
  'data-steps'     => $props['steps'],
  'style'          => $props['steps'] ? '--progress-steps: ' . max(1, (int) $max) : '',
];

$track_classes = class_names(
  'progress-track min-w-0 flex-1 overflow-hidden rounded-full bg-track forced-colors:border js-progress-track',
  variant($sizes, $props['size'])
);

// The fill moves with translate, so its rounded end keeps its shape.
// States use the bright shades: the base ones are made for text and look dull on a thin bar.
$fill_classes = class_names(
  'progress-fill h-full w-full -translate-x-[calc(100%-var(--progress))] rounded-full bg-primary',
  'group-data-[variant=info]/progress:bg-info-bright group-data-[variant=success]/progress:bg-success-bright',
  'group-data-[variant=warning]/progress:bg-warning-bright group-data-[variant=danger]/progress:bg-danger-bright',
  'group-data-indeterminate/progress:w-2/5 motion-reduce:group-data-indeterminate/progress:w-full',
  'transition-transform duration-slow ease-move motion-reduce:transition-none forced-colors:bg-[Highlight]!'
);

$position   = $props['value_hidden'] ? '' : variant($positions, $props['value_position']);
$has_label  = $props['label'] !== '' && !$props['label_hidden'];
$has_header = $has_label || $position === 'top';

// The value moves right by a share of the bar, and back by the same share of itself, so it never passes the ends.
$move_classes = 'transition-transform duration-slow ease-move motion-reduce:transition-none';
?>
<div
  class="<?= e(class_names('progress group/progress grid w-full gap-related text-base js-progress', $props['class'])); ?>"
  <?= attributes($root_attributes); ?>
>
  <?php if ($has_header): ?>
    <?php // Hidden from screen readers: the progressbar already has the label and the value. ?>
    <div class="progress-header flex items-end justify-between gap-item" aria-hidden="true">
      <?php if ($has_label): ?>
        <span class="progress-label min-w-0 font-medium wrap-anywhere text-strong"><?= e($props['label']); ?></span>
      <?php endif; ?>
      <?php if ($position === 'top'): ?>
        <span class="progress-value ml-auto shrink-0 text-body tabular-nums js-progress-value"><?= e($value_text); ?></span>
      <?php endif; ?>
    </div>
  <?php endif; ?>
  <?php if ($position === 'floating'): ?>
    <div class="progress-float overflow-x-clip" aria-hidden="true">
      <div class="<?= e('progress-float-position flex translate-x-(--progress) ' . $move_classes); ?>">
        <span
          class="<?= e(class_names(
            'progress-value -translate-x-(--progress) rounded-full bg-inverse px-pill-x py-pill-y text-sm font-medium',
            'whitespace-nowrap text-on-inverse tabular-nums empty:hidden forced-colors:border js-progress-value',
            $move_classes
          )); ?>"
        ><?= e($value_text); ?></span>
      </div>
    </div>
  <?php endif; ?>
  <div class="progress-row flex items-center gap-item">
    <div class="<?= e($track_classes); ?>"<?= attributes($track_attributes); ?>>
      <div class="<?= e($fill_classes); ?>"></div>
    </div>
    <?php if ($position === 'end'): ?>
      <span
        class="progress-value min-w-9 shrink-0 text-right text-body tabular-nums js-progress-value"
        aria-hidden="true"
      ><?= e($value_text); ?></span>
    <?php endif; ?>
  </div>
  <p
    class="progress-hint text-sm wrap-anywhere text-muted group-data-[variant=danger]/progress:text-danger js-progress-hint"
    <?= attributes(['hidden' => $props['hint'] === '']); ?>
  ><?= e($props['hint']); ?></p>
</div>
