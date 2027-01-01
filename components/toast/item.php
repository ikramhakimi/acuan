<?php
/**
 * One toast, for toast.php.
 * Structure: <li> > icon tile, body (title, message, action), dismiss button.
 * Data: $toast (message, title, variant, tone, action, duration, dismissible, preview) and $is_template.
 *       The template has every icon and both kinds of action. toast.js keeps the ones it needs.
 */
$toast = array_merge([
  'title'       => '',
  'message'     => '',
  'variant'     => 'info',
  'tone'        => 'dark',
  'action'      => [],
  'duration'    => null,
  'dismissible' => true,
  'preview'     => false,
], $toast);

// Variant => [icon, name for screen readers, tile]. The icons differ in shape, so color is only an extra cue.
$variants = [
  'info'    => ['info', 'Information', 'bg-info text-on-info'],
  'success' => ['circle-check', 'Success', 'bg-success text-on-success'],
  'warning' => ['triangle-alert', 'Warning', 'bg-warning text-on-warning'],
  'danger'  => ['circle-alert', 'Error', 'bg-danger text-on-danger'],
];

if (!isset($variants[$toast['variant']])) {
  trigger_error('Unknown toast variant "' . $toast['variant'] . '".', E_USER_WARNING);
  $toast['variant'] = 'info';
}

if (!in_array($toast['tone'], ['dark', 'color'], true)) {
  trigger_error('Unknown toast tone "' . $toast['tone'] . '". Use: dark, color', E_USER_WARNING);
  $toast['tone'] = 'dark';
}

$shown_variants = $is_template ? $variants : [$toast['variant'] => $variants[$toast['variant']]];
$has_action     = $toast['action'] !== [];
$href           = $toast['action']['href'] ?? '';
$name           = $toast['title'] !== '' ? $toast['title'] : $toast['message'];

// A toast that stays needs a way to close it. Without a duration, danger and toasts with an action stay.
$stays_default  = $has_action || $toast['variant'] === 'danger';
$stays          = $toast['duration'] === null ? $stays_default : (int) $toast['duration'] === 0;
$is_dismissible = $is_template || $toast['dismissible'] || $stays;

// Lighter than the shared tokens, for the icon tile and the color tone. Only inside a toast.
// Body text on these fills is plain white, because a tint is too faint. White on success and warning is about 3.2:1.
$palette_classes = class_names(
  '[--color-info:var(--color-info-bright)] [--color-success:var(--color-success-bright)]',
  '[--color-warning:var(--color-warning-bright)] [--color-danger:var(--color-danger-bright)]',
  '[--text-color-on-info-body:var(--color-white)] [--text-color-on-success-body:var(--color-white)]',
  '[--text-color-on-warning-body:var(--color-white)] [--text-color-on-danger-body:var(--color-white)]'
);

// The color tone fills the whole toast, so the icon tile is clear. toast.js changes the tone and variant, so every
// variant is here.
$color_classes = class_names(
  'data-[tone=color]:data-[variant=info]:bg-info/85',
  'data-[tone=color]:data-[variant=info]:[--toast-body:var(--text-color-on-info-body)]',
  'data-[tone=color]:data-[variant=success]:bg-success/85',
  'data-[tone=color]:data-[variant=success]:[--toast-body:var(--text-color-on-success-body)]',
  'data-[tone=color]:data-[variant=warning]:bg-warning/85',
  'data-[tone=color]:data-[variant=warning]:[--toast-body:var(--text-color-on-warning-body)]',
  'data-[tone=color]:data-[variant=danger]:bg-danger/85',
  'data-[tone=color]:data-[variant=danger]:[--toast-body:var(--text-color-on-danger-body)]'
);

// The dark button would be a solid square on the glass. The group variant makes these win over the button's own classes.
$dismiss_classes = class_names(
  'my-0.5 noscript:hidden group-data-tone/toast:bg-transparent group-data-tone/toast:shadow-none',
  'group-data-tone/toast:hover:bg-(--text-color-on-inverse)/15',
  'group-data-tone/toast:active:bg-(--text-color-on-inverse)/25',
  'js-toast-dismiss'
);

// Glass: a see-through fill over a blurred page. The page behind is also darkened, so text stays readable on white.
// It has no border, except in forced colors, where fills and shadows are gone.
$glass_classes = class_names(
  'bg-inverse/75 forced-colors:border',
  'backdrop-blur-xl backdrop-brightness-60 backdrop-saturate-150',
  'shadow-[0_4px_12px_rgb(24_24_27/0.14),0_16px_40px_rgb(24_24_27/0.3)]'
);

$toast_classes = class_names(
  'toast group/toast pointer-events-auto flex w-full items-start gap-inset rounded-container p-inset text-left text-base',
  'font-normal whitespace-normal text-on-inverse',
  $glass_classes,
  '[--color-ring:var(--text-color-on-inverse)] [--toast-body:var(--text-color-on-inverse-body)]',
  $palette_classes,
  $color_classes,
  'transition-[opacity,translate] duration-normal ease-enter motion-reduce:transition-none',
  'data-[state=entering]:translate-y-4 data-[state=entering]:opacity-0',
  'group-data-[edge=top]/toasts:data-[state=entering]:-translate-y-4',
  'data-[state=leaving]:opacity-0 data-[state=leaving]:ease-exit',
  'js-toast'
);

$toast_attributes = [
  'data-variant'  => $toast['variant'],
  'data-tone'     => $toast['tone'],
  'data-duration' => $toast['duration'] === null ? '' : (string) (int) $toast['duration'],
];

$action_button = ['variant' => 'secondary', 'size' => 'sm', 'class' => 'my-0.5 js-toast-action'];

// A button needs a script, so it is hidden without one. A link works either way.
$actions = [
  'link'   => ['label' => $toast['action']['label'] ?? '', 'href' => $href !== '' ? $href : '#'] + $action_button,
  'button' => [
    'label'      => $toast['action']['label'] ?? '',
    'class'      => 'my-0.5 noscript:hidden js-toast-action',
    'attributes' => ['data-name' => $toast['action']['name'] ?? ''],
  ] + $action_button,
];

if (!$is_template) {
  $actions = $has_action ? [$href !== '' ? $actions['link'] : $actions['button']] : [];
}
?>
<li class="<?= e($toast_classes); ?>"<?= attributes($toast_attributes); ?>>
  <?php foreach ($shown_variants as $variant => [$icon, $label, $tile_classes]): ?>
    <span
      class="toast-icon grid size-control-compact shrink-0 place-items-center rounded-control group-data-[tone=color]/toast:bg-transparent <?= e($tile_classes); ?> js-toast-icon"
      data-variant="<?= e($variant); ?>"
    ><?php component('icon', ['name' => $icon, 'label' => $label]); ?></span>
  <?php endforeach; ?>
  <?php // The action sits beside a short message, and moves below a long one. ?>
  <div class="toast-body flex min-w-0 flex-1 flex-wrap items-center gap-x-item gap-y-tight">
    <div class="toast-text max-w-full min-w-0 flex-auto py-1.5 wrap-anywhere">
      <?php if ($is_template || $toast['title'] !== ''): ?>
        <p class="toast-title font-medium js-toast-title"><?= e($toast['title']); ?></p>
      <?php endif; ?>
      <p class="toast-message [.toast-title+&]:text-(color:--toast-body) js-toast-message"><?= e($toast['message']); ?></p>
    </div>
    <?php foreach ($actions as $action): ?>
      <?php component('button', $action); ?>
    <?php endforeach; ?>
  </div>
  <?php if ($is_dismissible): ?>
    <?php component('button', [
      'label'      => 'Dismiss: ' . $name,
      'variant'    => 'dark',
      'size'       => 'sm',
      'icon'       => 'x',
      'icon_only'  => true,
      'class'      => $dismiss_classes,
      // A preview cannot close, so its dismiss button is only for show.
      'attributes' => ['inert' => $toast['preview']],
    ]); ?>
  <?php endif; ?>
</li>
