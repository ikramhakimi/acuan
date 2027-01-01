<?php
/**
 * Component: input-otp
 * Purpose:   Field for a short code that someone receives by email, text message or an app.
 * Structure: field > one native input on top of a row of boxes. The input is see-through and takes the typing, pasting
 *            and autofill. The boxes only show its characters. input-otp.js copies them.
 *            Without JavaScript the boxes are hidden and the input looks like a normal field.
 * Data:      See input-otp.docs.php.
 */
$props = array_merge([
  'label'      => 'Code',
  'name'       => '',
  'id'         => '',
  'value'      => '',
  'length'     => 6,
  'group'      => 0,
  'hint'       => '',
  'error'      => '',
  'required'   => false,
  'disabled'   => false,
  'class'      => '',
  'attributes' => [],
], $props);

$length = max(1, (int) $props['length']);
$group  = (int) $props['group'];

$control_classes = class_names(
  'input-otp-control absolute inset-0 z-1 size-full cursor-text rounded-control bg-transparent text-lg',
  'text-transparent caret-transparent outline-none selection:bg-transparent disabled:cursor-not-allowed',
  'noscript:static noscript:h-control-lg noscript:border noscript:border-field noscript:bg-surface',
  'noscript:px-field-x noscript:text-strong noscript:caret-current js-input-otp-control'
);

$control_attributes = field_attributes($props) + [
  'type'         => 'text',
  'value'        => $props['value'],
  'inputmode'    => 'numeric',
  'autocomplete' => 'one-time-code',
  'maxlength'    => $length,
  'pattern'      => '[0-9]{' . $length . '}',
] + $props['attributes'];

// The error and disabled states come from the input, through the box around both.
$slot_classes = class_names(
  'input-otp-slot flex h-control-lg min-w-0 flex-1 items-center justify-center rounded-control border border-field',
  'bg-surface text-xl font-medium text-strong tabular-nums',
  'data-active:border-primary data-active:outline-2 data-active:outline-ring-soft',
  // The bar that stands for the cursor in an empty box.
  'data-active:empty:after:h-5 data-active:empty:after:w-px data-active:empty:after:bg-current',
  'group-has-aria-[invalid=true]/otp:border-danger group-has-disabled/otp:border-border',
  'group-has-disabled/otp:bg-muted group-has-disabled/otp:text-disabled js-input-otp-slot'
);
?>
<?php ob_start(); ?>
<div class="input-otp-box group/otp relative js-input-otp">
  <input class="<?= e($control_classes); ?>"<?= attributes($control_attributes); ?>>
  <div class="input-otp-slots flex items-center gap-related noscript:hidden" aria-hidden="true">
    <?php for ($index = 0; $index < $length; $index++): ?>
      <?php if ($group > 0 && $index > 0 && $index % $group === 0): ?>
        <span class="input-otp-separator h-px w-related shrink-0 bg-control"></span>
      <?php endif; ?>
      <span class="<?= e($slot_classes); ?>"><?= e(substr((string) $props['value'], $index, 1)); ?></span>
    <?php endfor; ?>
  </div>
</div>
<?php
component('field', [
  'label'    => $props['label'],
  'id'       => field_id($props),
  'content'  => ob_get_clean(),
  'hint'     => $props['hint'],
  'error'    => $props['error'],
  'required' => $props['required'],
  'class'    => class_names('input-otp', $props['class']),
]);
