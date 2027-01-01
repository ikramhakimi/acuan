<?php
/**
 * Component: avatar
 * Purpose:   Small round picture of a person, with initials or an icon when there is no picture.
 * Structure: <span> > media (fallback, with the <img> on top) and an optional status dot.
 *            The image has the media background, so the fallback does not show through a cut-out picture.
 *            avatar.js hides an image that fails to load, so the fallback shows.
 * Data:      See avatar.docs.php.
 */
$props = array_merge([
  'name'       => '',
  'src'        => '',
  'initials'   => '',
  'size'       => 'md',
  'status'     => [],
  'decorative' => false,
  'class'      => '',
  'attributes' => [],
], $props);

$sizes = [
  'sm' => 'size-control-sm text-sm',
  'md' => 'size-control-md text-sm',
  'lg' => 'size-control-lg text-base',
];

$dot_sizes = [
  'sm' => 'size-2',
  'md' => 'size-2.5',
  'lg' => 'size-3',
];

$status_variants = [
  'neutral' => 'bg-control text-strong',
  'primary' => 'bg-primary text-on-primary',
  'info'    => 'bg-info text-on-inverse',
  'success' => 'bg-success text-on-inverse',
  'warning' => 'bg-warning text-on-inverse',
  'danger'  => 'bg-danger text-on-danger',
];

// First letter of the first and last word: "Alex Morgan Tan" => "AT". CSS turns them into capitals.
$initials = $props['initials'];
if ($initials === '' && preg_match_all('/(?<!\S)[\p{L}\p{N}]/u', $props['name'], $matches) > 0) {
  $letters  = $matches[0];
  $initials = $letters[0] . (count($letters) > 1 ? end($letters) : '');
}

$status       = $props['status'] + ['label' => '', 'variant' => 'neutral', 'icon' => ''];
$has_status   = $props['status'] !== [];
$status_class = class_names(
  'avatar-status absolute right-0 bottom-0 rounded-full ring-2 ring-surface',
  $status['icon'] === '' ? variant($dot_sizes, $props['size']) : '',
  variant($status_variants, $status['variant'])
);

// The whole avatar is one image to screen readers: "Alex Tan, online".
$label             = implode(', ', array_filter([$props['name'], $status['label']], 'strlen'));
$is_hidden         = $props['decorative'] || $label === '';
$avatar_attributes = ($is_hidden ? ['aria-hidden' => 'true'] : ['role' => 'img', 'aria-label' => $label])
  + $props['attributes'];
?>
<span
  class="<?= e(class_names('avatar relative inline-flex shrink-0 rounded-full', variant($sizes, $props['size']), $props['class'])); ?>"
  <?= attributes($avatar_attributes); ?>
>
  <span class="avatar-media relative flex size-full items-center justify-center overflow-hidden rounded-full overlay-border bg-muted font-medium text-strong uppercase select-none">
    <?php if ($initials !== ''): ?>
      <span class="avatar-initials"><?= e($initials); ?></span>
    <?php else: ?>
      <?php component('icon', ['name' => 'user', 'size' => $props['size']]); ?>
    <?php endif; ?>
    <?php if ($props['src'] !== ''): ?>
      <img
        class="avatar-image absolute inset-0 size-full bg-media object-cover js-avatar-image"
        src="<?= e($props['src']); ?>"
        alt=""
        decoding="async"
      >
    <?php endif; ?>
  </span>
  <?php if ($has_status): ?>
    <span class="<?= e($status_class); ?>">
      <?php if ($status['icon'] !== ''): ?>
        <?php component('icon', ['name' => $status['icon'], 'size' => 'sm', 'class' => 'p-0.5']); ?>
      <?php endif; ?>
    </span>
  <?php endif; ?>
</span>
