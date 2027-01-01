<?php
/**
 * The field of rating: native radio buttons that look like stars.
 * Data: $props and $max from rating.php.
 */
$id = field_id($props);
?>
<?php ob_start(); ?>
<div class="rating-options -ml-0.5 flex w-fit pointer-coarse:-ml-2.5">
  <?php for ($star = 1; $star <= $max; $star++): ?>
    <label class="rating-option my-tight grid size-control-sm cursor-pointer place-items-center rounded-control outline-ring has-focus-visible:outline-2 has-disabled:cursor-not-allowed pointer-coarse:my-0 pointer-coarse:size-control-lg">
      <input class="sr-only" value="<?= e($star); ?>"<?= attributes([
        'id'       => $star === 1 ? $id : $id . '-' . $star,
        'type'     => 'radio',
        'name'     => $props['name'],
        'checked'  => (int) $props['value'] === $star,
        'required' => $props['required'],
        'disabled' => $props['disabled'],
      ] + $props['attributes']); ?>>
      <span class="sr-only"><?= e($star === 1 ? '1 star' : $star . ' stars'); ?></span>
      <?php component('icon', ['name' => 'star', 'size' => 'lg']); ?>
    </label>
  <?php endfor; ?>
</div>
<?php
component('fieldset', [
  'legend'     => $props['legend'],
  'id'         => $id,
  'content'    => ob_get_clean(),
  'hint'       => $props['hint'],
  'error'      => $props['error'],
  'required'   => $props['required'],
  'class'      => class_names('rating', $props['class']),
  'attributes' => [
    'role'          => 'radiogroup',
    'aria-required' => $props['required'] ? 'true' : '',
    'aria-invalid'  => $props['error'] !== '' ? 'true' : '',
  ],
]);
