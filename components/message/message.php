<?php
/**
 * Component: message
 * Purpose:   One person's turn in a conversation: one or more bubbles, with an avatar, name, status and actions.
 * Structure: Grid > name, avatar beside the bubbles, footer (status, actions). The avatar lines up with the last
 *            bubble, not the footer. A bubble is an <a> with href, a <button> with button, otherwise a <div>.
 *            An action with `tooltip` opens a note on hover or click, through the tooltip component.
 *            “Show more” is a native <details> that lifts the line limit of the text above it. No JavaScript.
 * Data:      See message.docs.php. Bubble `content` is raw HTML: escape dynamic values with e().
 */
$props = array_merge([
  'name'       => '',
  'hide_name'  => false,
  'avatar'     => [],
  'align'      => 'start',
  'variant'    => '',
  'bubbles'    => [],
  'status'     => [],
  'actions'    => [],
  'class'      => '',
  'attributes' => [],
], $props);

$has_avatar = $props['avatar'] !== [];
$is_end     = $props['align'] === 'end';

$default_variants = [
  'start' => 'muted',
  'end'   => 'tinted',
];

$default_variant = $props['variant'] !== '' ? $props['variant'] : variant($default_variants, $props['align']);

$bubbles = array_map(fn ($bubble) => array_merge([
  'text'        => '',
  'content'     => '',
  'variant'     => $default_variant,
  'collapsible' => false,
  'href'        => '',
  'button'      => false,
  'attributes'  => [],
], $bubble), array_values($props['bubbles']));

// Focus outlines are the primary color, so on a primary bubble they take the text color instead.
$variants = [
  'primary' => 'border-transparent bg-primary text-on-primary [&_a]:outline-current',
  'muted'   => 'border-transparent bg-muted text-strong',
  'tinted'  => 'border-transparent bg-primary-subtle text-strong',
  'outline' => 'border-border bg-surface text-strong',
  'danger'  => 'border-transparent bg-danger-subtle text-danger',
  'ghost'   => 'border-transparent text-body',
];

// Only for bubbles that are a link or a button.
$interactive_variants = [
  'primary' => 'hover:bg-primary-hover active:bg-primary-pressed',
  'muted'   => 'hover:bg-hover active:bg-pressed',
  'tinted'  => 'hover:bg-primary-subtle-hover active:bg-primary-subtle-pressed',
  'outline' => 'hover:bg-hover active:bg-pressed',
  'danger'  => 'hover:border-danger-border active:border-danger',
  'ghost'   => 'underline-offset-4 hover:underline',
];

$interactive_classes = class_names(
  'cursor-pointer text-left transition-colors duration-fast motion-reduce:transition-none',
  'outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 pointer-coarse:py-row-y-md'
);

$framed_classes = 'max-w-4/5 rounded-container border px-row-x py-row-y-sm';
$ghost_classes  = 'max-w-full rounded-item';

$more_classes = class_names(
  'message-more-trigger flex w-fit cursor-pointer list-none items-center gap-tight rounded-item text-sm font-medium',
  'underline-offset-4 hover:underline outline-current focus-visible:outline-2 focus-visible:outline-offset-2',
  'pointer-coarse:py-row-y-md [&::-webkit-details-marker]:hidden'
);

$status          = $props['status'] + ['label' => '', 'variant' => 'neutral'];
$status_variants = [
  'neutral' => 'text-muted',
  'danger'  => 'text-danger',
];

$has_status  = $status['label'] !== '';
$has_actions = $props['actions'] !== [];

// The name and status line up with the text of the bubble next to them. A ghost bubble has no padding.
$first_variant  = $bubbles[0]['variant'] ?? $default_variant;
$last_variant   = $bubbles === [] ? $default_variant : $bubbles[count($bubbles) - 1]['variant'];
$name_padding   = $first_variant === 'ghost' ? '' : 'px-row-x';
$status_padding = $last_variant === 'ghost' ? '' : ($has_actions ? 'first:pl-row-x' : 'px-row-x');

$columns       = $is_end ? 'grid-cols-[minmax(0,1fr)_auto]' : 'grid-cols-[auto_minmax(0,1fr)]';
$avatar_column = $is_end ? 'col-start-2' : 'col-start-1';
$main_column   = $has_avatar && !$is_end ? 'col-start-2' : 'col-start-1';

$classes = class_names(
  'message relative grid w-full min-w-0 gap-x-related text-base',
  $has_avatar ? $columns : 'grid-cols-1',
  $props['class']
);

$name_classes = $props['hide_name'] ? 'message-name sr-only' : class_names(
  'message-name row-start-1 mb-tight min-w-0 text-sm font-medium wrap-anywhere text-body',
  $is_end ? 'text-right' : '',
  $main_column,
  $name_padding
);

$bubbles_classes = class_names(
  'message-bubbles row-start-2 flex min-w-0 flex-col gap-related',
  $is_end ? 'items-end' : 'items-start',
  $main_column
);

$footer_classes = class_names(
  'message-footer row-start-3 mt-tight flex min-w-0 flex-wrap items-center gap-x-related gap-y-tight',
  $is_end ? 'justify-end' : '',
  $main_column
);
?>
<div class="<?= e($classes); ?>"<?= attributes($props['attributes']); ?>>
  <?php if ($props['name'] !== ''): ?>
    <p class="<?= e($name_classes); ?>"><?= e($props['name']); ?></p>
  <?php endif; ?>
  <?php if ($has_avatar): ?>
    <div class="<?= e(class_names('message-avatar row-start-2 flex self-end', $avatar_column)); ?>">
      <?php // The name is already in the message, so screen readers skip the avatar. ?>
      <?php component('avatar', $props['avatar'] + ['name' => $props['name'], 'decorative' => true]); ?>
    </div>
  <?php endif; ?>
  <div class="<?= e($bubbles_classes); ?>">
    <?php foreach ($bubbles as $bubble): ?>
      <?php
      $is_interactive = $bubble['href'] !== '' || $bubble['button'];
      $is_text        = $bubble['content'] === '';
      $is_collapsible = $bubble['collapsible'] && $is_text && !$is_interactive;
      $bubble_html    = $is_text ? e($bubble['text']) : $bubble['content'];
      $bubble_classes = class_names(
        'message-bubble w-fit min-w-0 wrap-anywhere',
        $is_text && !$is_collapsible ? 'whitespace-pre-line' : '',
        $bubble['variant'] === 'ghost' ? $ghost_classes : $framed_classes,
        variant($variants, $bubble['variant']),
        $is_interactive ? class_names($interactive_classes, variant($interactive_variants, $bubble['variant'])) : '',
        $is_collapsible ? 'group/bubble' : ''
      );
      ?>
      <?php // No spaces around the text: whitespace-pre-line would show them as empty lines. ?>
      <?php if ($bubble['href'] !== ''): ?>
        <a class="<?= e($bubble_classes); ?>" href="<?= e($bubble['href']); ?>"<?= attributes($bubble['attributes']); ?>><?= $bubble_html; ?></a>
      <?php elseif ($bubble['button']): ?>
        <button class="<?= e($bubble_classes); ?>" type="button"<?= attributes($bubble['attributes']); ?>><?= $bubble_html; ?></button>
      <?php elseif ($is_collapsible): ?>
        <div class="<?= e($bubble_classes); ?>"<?= attributes($bubble['attributes']); ?>>
          <p class="message-text line-clamp-4 whitespace-pre-line group-has-open/bubble:line-clamp-none"><?= $bubble_html; ?></p>
          <details class="message-more group/more mt-tight">
            <summary class="<?= e($more_classes); ?>">
              <span class="group-open/more:hidden">Show more</span>
              <span class="hidden group-open/more:inline">Show less</span>
              <?php component('icon', [
                'name'  => 'chevron-down',
                'size'  => 'sm',
                'class' => 'transition-transform duration-normal ease-move group-open/more:rotate-180 motion-reduce:transition-none',
              ]); ?>
            </summary>
          </details>
        </div>
      <?php else: ?>
        <div class="<?= e($bubble_classes); ?>"<?= attributes($bubble['attributes']); ?>><?= $bubble_html; ?></div>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
  <?php if ($has_status || $has_actions): ?>
    <div class="<?= e($footer_classes); ?>">
      <?php if ($has_status): ?>
        <p class="<?= e(class_names('message-status min-w-0 text-sm wrap-anywhere', variant($status_variants, $status['variant']), $status_padding)); ?>"><?= e($status['label']); ?></p>
      <?php endif; ?>
      <?php if ($has_actions): ?>
        <div class="message-actions flex flex-wrap gap-tight pointer-coarse:gap-item">
          <?php foreach ($props['actions'] as $action): ?>
            <?php
            // Below the button, so the note does not cover the bubble.
            $tooltip = $action['tooltip'] ?? [];
            $button  = array_diff_key($action, ['tooltip' => true])
              + ['variant' => 'ghost', 'size' => 'sm', 'icon_only' => !empty($action['icon'])];
            ?>
            <?php if ($tooltip !== []): ?>
              <?php component('tooltip', ['trigger' => $button] + $tooltip + [
                'content' => e($button['label'] ?? ''),
                'side'    => 'bottom',
              ]); ?>
            <?php else: ?>
              <?php component('button', $button); ?>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>
