<?php
/**
 * Component: input-password
 * Purpose:   Field for a password or another secret. Shows asterisks, with a button to show the text.
 * Structure: Wrapper > input-group (native password input, toggle button), template with the icon for the other state.
 *            The asterisk is a font (font-mask), so the input stays a real password field. Toggling is in input-password.js.
 * Data:      See input-password.docs.php.
 */
$props = array_merge([
  'label'        => 'Password',
  'name'         => '',
  'id'           => '',
  'value'        => '',
  'autocomplete' => 'current-password',
  'toggle_label' => 'Show password',
  'hint'         => '',
  'error'        => '',
  'required'     => false,
  'readonly'     => false,
  'disabled'     => false,
  'orientation'  => 'vertical',
  'class'        => '',
  'attributes'   => [],
], $props);

// The mask font is for the hidden state only, so a shown password uses the normal font.
$classes = class_names(
  'input-password w-full [&_.input-group-control[type=password]]:font-mask',
  $props['class'],
  'js-input-password'
);

$toggle = [
  'label'      => $props['toggle_label'],
  'icon'       => 'eye-off',
  'icon_only'  => true,
  'class'      => 'js-input-password-toggle',
  'attributes' => ['aria-pressed' => 'false', 'aria-controls' => field_id($props)],
];
?>
<div class="<?= e($classes); ?>">
  <?php component('input-group', [
    'label'       => $props['label'],
    'name'        => $props['name'],
    'id'          => $props['id'],
    'type'        => 'password',
    'value'       => $props['value'],
    'end'         => [$toggle],
    'hint'        => $props['hint'],
    'error'       => $props['error'],
    'required'    => $props['required'],
    'readonly'    => $props['readonly'],
    'disabled'    => $props['disabled'],
    'orientation' => $props['orientation'],
    'attributes'  => $props['attributes'] + [
      'autocomplete'   => $props['autocomplete'],
      'autocapitalize' => 'none',
      'autocorrect'    => 'off',
      'spellcheck'     => 'false',
    ],
  ]); ?>
  <template class="js-input-password-icon"><?php component('icon', ['name' => 'eye', 'size' => 'sm']); ?></template>
</div>
