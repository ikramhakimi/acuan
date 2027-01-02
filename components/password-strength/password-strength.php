<?php
/**
 * Component: password-strength
 * Purpose:   Help people choose a new password. Only the listed rules affect validity.
 * Structure: Input Password, four strength segments, live status and a checklist.
 * Data:      See password-strength.docs.php. The native pattern and live checks share the same expressions.
 */
$props = array_merge([
  'name'       => '',
  'id'         => '',
  'label'      => 'New password',
  'minimum'    => 15,
  'rules'      => [],
  'class'      => '',
  'attributes' => [],
], $props);

$id      = field_id($props);
$minimum = max(1, (int) $props['minimum']);
$options = [
  'letter' => ['\p{L}', 'A letter'],
  'number' => ['\p{Nd}', 'A number'],
  'symbol' => ['[\p{P}\p{S}]', 'A symbol'],
  'upper'  => ['\p{Lu}', 'An uppercase letter'],
  'lower'  => ['\p{Ll}', 'A lowercase letter'],
];
$checks = [
  'length' => ['.{' . $minimum . ',}', 'At least ' . $minimum . ($minimum === 1 ? ' character' : ' characters')],
];
$pattern = '';
foreach ($props['rules'] as $rule) {
  if (!isset($options[$rule])) {
    throw new InvalidArgumentException('Unknown password rule: ' . $rule);
  }
  $checks[$rule] = $options[$rule];
  $pattern      .= '(?=.*' . $options[$rule][0] . ')';
}
$pattern .= $checks['length'][0];

$input = [
  'autocomplete' => 'new-password',
  'class'        => '',
  'attributes'   => ['pattern' => $pattern] + $props['attributes'] + [
    'data-error' => 'Enter a password that meets the listed requirements.',
  ],
] + $props;

$classes = class_names('password-strength grid w-full gap-related', $props['class'], 'js-password-strength');
?>
<div class="<?= e($classes); ?>">
  <?php component('input-password', $input); ?>
  <div class="password-strength-feedback grid gap-related js-password-strength-feedback" hidden>
    <div class="password-strength-track flex gap-tight" aria-hidden="true">
      <?php for ($index = 0; $index < 4; $index++): ?>
        <span class="password-strength-segment h-1 flex-1 rounded-full bg-border"></span>
      <?php endfor; ?>
    </div>
    <p class="password-strength-status flex flex-wrap justify-between gap-tight text-sm" role="status">
      <span class="password-strength-rating font-medium text-strong js-password-strength-rating"></span>
      <span class="password-strength-count text-body tabular-nums js-password-strength-count"></span>
      <span class="password-strength-summary sr-only js-password-strength-summary"></span>
    </p>
  </div>
  <ul class="password-strength-requirements grid gap-tight text-hint text-body" id="<?= e($id); ?>-requirements">
    <?php foreach ($checks as [$expression, $label]): ?>
      <li
        class="password-strength-rule group/rule flex items-center gap-related data-met:text-success"
        data-check="<?= e($expression); ?>"
      >
        <span class="password-strength-marker grid size-4 shrink-0 place-items-center" aria-hidden="true">
          <span class="password-strength-dot size-1.5 rounded-full bg-control group-data-met/rule:hidden"></span>
          <?php component('icon', [
            'name'  => 'circle-check',
            'size'  => 'sm',
            'class' => 'hidden group-data-met/rule:block',
          ]); ?>
        </span>
        <span class="password-strength-label"><?= e($label); ?></span>
        <span class="password-strength-met sr-only hidden group-data-met/rule:block">Met</span>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
