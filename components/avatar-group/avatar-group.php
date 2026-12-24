<?php
/**
 * Component: avatar-group
 * Purpose:   Several people in a row of overlapping avatars, with a count for the rest.
 * Structure: <ul> > one <li> per avatar, then an optional <li> with the count.
 * Data:      See avatar-group.docs.php. Items take the props of avatar.
 */
$props = array_merge([
  'label' => '',
  'items' => [],
  'max'   => 0,
  'total' => 0,
  'size'  => 'md',
  'class' => '',
], $props);

$items     = $props['max'] > 0 ? array_slice($props['items'], 0, $props['max']) : $props['items'];
$remaining = max($props['total'], count($props['items'])) - count($items);

if ($remaining > 0) {
  $items[] = ['name' => $remaining . ' more', 'initials' => '+' . $remaining];
}
?>
<?php // Safari drops the list role from lists without bullets, so it is set here. ?>
<ul
  class="<?= e(class_names('avatar-group flex -space-x-related', $props['class'])); ?>"
  role="list"
  <?= attributes(['aria-label' => $props['label']]); ?>
>
  <?php foreach ($items as $item): ?>
    <li class="avatar-group-item relative flex rounded-full ring-2 ring-surface">
      <?php component('avatar', ['size' => $props['size']] + $item); ?>
    </li>
  <?php endforeach; ?>
</ul>
