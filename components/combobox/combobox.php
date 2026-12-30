<?php
/**
 * Component: combobox
 * Purpose:   Form field for finding and choosing one option from a long list by typing.
 * Structure: field > wrapper > native select, text input, clear and toggle buttons, status text, popover with the list.
 *            The select always holds the value, so the form sends and resets it as usual. Without JavaScript it is the
 *            field. combobox.js hides it, moves its ID and attributes to the input, and fills the list from its options.
 * Data:      See combobox.docs.php. `options` is value => label.
 */
$props = array_merge([
  'label'       => '',
  'name'        => '',
  'id'          => '',
  'options'     => [],
  'value'       => '',
  'placeholder' => 'Choose an option',
  'empty'       => 'No matches. Try another word.',
  'hint'        => '',
  'error'       => '',
  'required'    => false,
  'disabled'    => false,
  'orientation' => 'vertical',
  'class'       => '',
  'attributes'  => [],
], $props);

$listbox_id   = field_id($props) . '-listbox';
$base_classes = class_names(
  'h-control-md truncate pr-indent-icon pl-field-x pointer-coarse:h-control-lg',
  require APP_ROOT . '/components/field/control-classes.php'
);

$select_classes = class_names('combobox-select cursor-pointer appearance-none', $base_classes, 'js-combobox-select');

// With a choice, the text also leaves room for the clear button.
$input_classes = class_names(
  'combobox-control group-data-filled/combobox:pr-19 pointer-coarse:group-data-filled/combobox:pr-22',
  $base_classes,
  'js-combobox-control'
);

// Until the script is ready, clicks go through the buttons to the select.
$toggle_classes = class_names(
  'combobox-toggle flex h-full w-indent-icon cursor-pointer items-center justify-end pr-field-x text-body',
  'group-data-ready/combobox:pointer-events-auto disabled:cursor-not-allowed pointer-coarse:w-control-lg',
  'js-combobox-toggle'
);

$popover_classes = class_names(
  'combobox-popover fixed inset-auto overflow-y-auto overscroll-contain',
  'rounded-container border border-border-overlay bg-surface bg-clip-padding p-popover text-left text-base text-strong',
  'font-normal whitespace-normal shadow-popover',
  'opacity-0 open:opacity-100 starting:open:opacity-0',
  'transition-[opacity,overlay,display] transition-discrete duration-normal ease-exit open:ease-enter',
  'motion-reduce:transition-none js-combobox-popover'
);

// data-active marks the option that Enter chooses. Only the keyboard adds the outline.
$option_classes = class_names(
  'combobox-option group/option flex cursor-pointer items-start justify-between gap-related rounded-item px-related',
  'py-row-y-sm wrap-anywhere pointer-coarse:py-row-y-md',
  'active:bg-pressed aria-selected:bg-selected aria-selected:font-medium',
  'data-active:bg-hover data-active:active:bg-pressed',
  'outline-ring data-[active=keyboard]:outline-2 data-[active=keyboard]:-outline-offset-2'
);
?>
<?php ob_start(); ?>
<div class="combobox-wrapper group/combobox relative js-combobox">
  <select class="<?= e($select_classes); ?>"<?= attributes(field_attributes($props) + $props['attributes']); ?>>
    <option value=""><?= e($props['placeholder']); ?></option>
    <?php foreach ($props['options'] as $value => $label): ?>
      <?php $is_selected = (string) $value === (string) $props['value']; ?>
      <option value="<?= e($value); ?>"<?= attributes(['selected' => $is_selected]); ?>><?= e($label); ?></option>
    <?php endforeach; ?>
  </select>
  <input
    class="<?= e($input_classes); ?>"
    type="text"
    role="combobox"
    aria-autocomplete="list"
    aria-expanded="false"
    aria-controls="<?= e($listbox_id); ?>"
    placeholder="<?= e($props['placeholder']); ?>"
    autocomplete="off"
    autocapitalize="none"
    autocorrect="off"
    spellcheck="false"
    hidden
  >
  <div class="combobox-actions pointer-events-none absolute inset-y-0 right-0 flex items-center">
    <?php component('button', [
      'label'      => 'Clear ' . $props['label'],
      'icon'       => 'x',
      'icon_only'  => true,
      'variant'    => 'ghost',
      'size'       => 'sm',
      'disabled'   => $props['disabled'],
      'class'      => class_names(
        'combobox-clear pointer-events-auto invisible group-data-filled/combobox:visible disabled:invisible',
        'pointer-coarse:min-w-control-lg pointer-coarse:after:inset-x-0! js-combobox-clear'
      ),
      'attributes' => ['tabindex' => '-1'],
    ]); ?>
    <?php // Screen readers open the list from the input, so this button is for pointers only. ?>
    <button
      class="<?= e($toggle_classes); ?>"
      type="button"
      tabindex="-1"
      aria-hidden="true"
      <?= attributes(['disabled' => $props['disabled']]); ?>
    ><?php component('icon', ['name' => 'chevron-down']); ?></button>
  </div>
  <p class="combobox-status sr-only js-combobox-status" role="status"></p>
  <div class="<?= e($popover_classes); ?>" popover="manual">
    <div
      class="combobox-listbox js-combobox-listbox"
      id="<?= e($listbox_id); ?>"
      role="listbox"
      aria-label="<?= e($props['label']); ?>"
    ></div>
    <p class="combobox-empty px-related py-row-y-sm text-body js-combobox-empty" hidden><?= e($props['empty']); ?></p>
    <template class="js-combobox-template">
      <div class="<?= e($option_classes); ?>" role="option" aria-selected="false">
        <span class="combobox-option-label min-w-0"></span>
        <?php component('icon', [
          'name'  => 'check',
          'size'  => 'sm',
          'class' => 'invisible mt-0.5 group-aria-selected/option:visible',
        ]); ?>
      </div>
    </template>
  </div>
</div>
<?php
component('field', [
  'label'       => $props['label'],
  'id'          => field_id($props),
  'content'     => ob_get_clean(),
  'hint'        => $props['hint'],
  'error'       => $props['error'],
  'required'    => $props['required'],
  'orientation' => $props['orientation'],
  'class'       => class_names('combobox', $props['class']),
]);
