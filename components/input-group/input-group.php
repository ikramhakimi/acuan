<?php
/**
 * Component: input-group
 * Purpose:   Form field with icons, text or buttons inside its border.
 * Structure: field > box > top items, row (start items, input or textarea, end items), bottom items.
 *            The box has the border and focus outline. input-group.js focuses the control on a click beside it.
 * Data:      See input-group.docs.php. An item with `label` is a button, one with only `icon` or `text` is an addon.
 */
$props = array_merge([
  'label'       => '',
  'name'        => '',
  'id'          => '',
  'type'        => 'text',
  'value'       => '',
  'start'       => [],
  'end'         => [],
  'top'         => [],
  'bottom'      => [],
  'multiline'   => false,
  'rows'        => 3,
  'hint'        => '',
  'error'       => '',
  'required'    => false,
  'readonly'    => false,
  'disabled'    => false,
  'orientation' => 'vertical',
  'class'       => '',
  'attributes'  => [],
], $props);

$id       = field_id($props);
$has_rows = $props['multiline'] || $props['top'] !== [] || $props['bottom'] !== [];

// The box follows the state of its control only, so a disabled button inside does not grey out the field.
$box_classes = class_names(
  'input-group-box flex w-full flex-col rounded-control border border-field text-base text-body pointer-coarse:text-lg',
  $props['readonly'] ? 'bg-muted' : 'bg-surface',
  $has_rows ? '' : 'h-control-md pointer-coarse:h-control-lg',
  'outline-ring-soft has-[.input-group-control:focus-visible]:outline-2',
  'has-[.input-group-control:focus-visible:not([aria-invalid=true])]:border-primary',
  'has-[.input-group-control:disabled]:border-border has-[.input-group-control:disabled]:bg-muted',
  'has-[.input-group-control[aria-invalid=true]]:border-danger js-input-group'
);

$row_classes = class_names(
  'input-group-row flex min-w-0',
  $props['multiline'] ? 'items-start' : 'items-center',
  $props['multiline'] ? '' : ($has_rows ? 'h-control-md pointer-coarse:h-control-lg' : 'h-full')
);

// The outline is on the box. The corners matter for the background that browsers give autofilled fields.
// w-0 drops the browser's own width for inputs, which would push the box out of a narrow screen. flex-1 fills the row.
$control_classes = class_names(
  'input-group-control w-0 min-w-0 flex-1 rounded-control bg-transparent text-strong outline-none placeholder:text-muted',
  'disabled:cursor-not-allowed disabled:text-disabled disabled:placeholder:text-disabled',
  $props['multiline'] ? 'block min-h-control-lg resize-y py-field-y' : 'h-full',
  $props['start'] === [] ? 'pl-field-x' : 'pl-related',
  $props['end'] === [] ? 'pr-field-x' : 'pr-related',
  'js-input-group-control'
);

// Buttons are inset by 4px. Icons and text line up with the text of a field.
$addon_classes = [
  'start'  => 'flex shrink-0 items-center gap-tight pl-tight',
  'end'    => 'flex shrink-0 items-center gap-tight pr-tight',
  'top'    => 'flex flex-wrap items-center gap-tight px-tight pt-tight',
  'bottom' => 'flex flex-wrap items-center gap-tight px-tight pb-tight',
];

$passive_classes = [
  'start'  => 'first:pl-related',
  'end'    => 'last:pr-related',
  'top'    => 'min-h-control-sm first:pl-related last:pr-related',
  'bottom' => 'min-h-control-sm first:pl-related last:pr-related',
];

// On touch screens buttons are wider instead of reaching over their neighbors. The after: layer still adds height.
$button_classes = 'pointer-coarse:min-w-control-lg pointer-coarse:after:inset-x-0!';
$button_props   = ['variant' => 'ghost', 'size' => 'sm', 'disabled' => $props['disabled']];

$areas           = [];
$description_ids = [];

foreach (array_keys($addon_classes) as $area) {
  $html = '';

  foreach (array_values($props[$area]) as $index => $item) {
    $type    = $item['component'] ?? (isset($item['label']) ? 'button' : 'addon');
    $passive = class_names('inline-flex items-center gap-related', $passive_classes[$area], $item['class'] ?? '');

    if ($type === 'addon') {
      $text    = $item['text'] ?? '';
      $text_id = $text !== '' ? $id . '-' . $area . '-' . $index : '';
      $icon    = isset($item['icon']) ? component_html('icon', ['name' => $item['icon'], 'class' => 'text-muted']) : '';
      $html   .= '<span class="' . e(class_names('input-group-addon', $passive)) . '"' . attributes(['id' => $text_id]) . '>'
        . $icon . e($text) . '</span>';

      if ($text_id !== '') {
        $description_ids[] = $text_id;
      }
    } elseif ($type === 'button') {
      $item['class'] = class_names($button_classes, $item['class'] ?? '');
      $html         .= component_html('button', $item + $button_props);
    } elseif (in_array($type, ['menu', 'popover', 'tooltip'], true)) {
      $trigger          = ($item['trigger'] ?? []) + $button_props;
      $trigger['class'] = class_names($button_classes, $trigger['class'] ?? '');
      $html            .= component_html($type, ['trigger' => $trigger] + $item);
    } else {
      throw new InvalidArgumentException('Input group cannot hold: ' . $type);
    }
  }

  $areas[$area] = $html === '' ? '' : '<div class="' . e(class_names('input-group-' . $area, $addon_classes[$area])) . '">'
    . $html . '</div>';
}

// Text such as “https://” is read after the label, together with the hint and error.
$control_attributes = field_attributes($props);
$control_attributes['aria-describedby'] = class_names($control_attributes['aria-describedby'], ...$description_ids);
$control_attributes['readonly']         = $props['readonly'];
?>
<?php ob_start(); ?>
<div class="<?= e($box_classes); ?>">
  <?= $areas['top']; ?>
  <div class="<?= e($row_classes); ?>">
    <?= $areas['start']; ?>
    <?php if ($props['multiline']): ?>
      <?php // The browser drops the line break after the opening tag, so a value can start with its own. ?>
      <textarea class="<?= e($control_classes); ?>"<?= attributes($control_attributes + ['rows' => $props['rows']] + $props['attributes']); ?>>
<?= e($props['value']); ?></textarea>
    <?php else: ?>
      <input class="<?= e($control_classes); ?>"<?= attributes($control_attributes + [
        'type'  => $props['type'],
        'value' => $props['value'],
      ] + $props['attributes']); ?>>
    <?php endif; ?>
    <?= $areas['end']; ?>
  </div>
  <?= $areas['bottom']; ?>
</div>
<?php
component('field', [
  'label'       => $props['label'],
  'id'          => $id,
  'content'     => ob_get_clean(),
  'hint'        => $props['hint'],
  'error'       => $props['error'],
  'required'    => $props['required'],
  'orientation' => $props['orientation'],
  'class'       => class_names('input-group', $props['class']),
]);
