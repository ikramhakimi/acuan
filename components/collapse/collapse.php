<?php
/**
 * Component: collapse
 * Purpose:   One button that shows or hides one panel, such as advanced options or the rest of a long text.
 * Structure: Wrapper > trigger button, then the panel > content. With a preview, the button comes after the panel.
 *            Without content it renders only the button, and without a trigger only the panel. The shared id joins them.
 *            A closed panel has hidden="until-found", so find in page and links to an ID can still open it.
 *            Behaviour is in collapse.js. Without JavaScript all content shows and the button does not.
 *            The root class is collapse-root, because Tailwind has a utility named collapse that hides an element.
 * Data:      See collapse.docs.php. `content` is raw HTML: escape dynamic values with e().
 *            On the panel, data-open is the state and data-clipped cuts the text to the preview.
 *            collapse.js adds data-moving while the height changes, and --collapse-height, which ends at a line of text.
 */
$props = array_merge([
  'id'      => '',
  'trigger' => [],
  'content' => '',
  'open'    => false,
  'preview' => 0,
  'class'   => '',
], $props);

$has_trigger = $props['trigger'] !== [];
$has_panel   = $props['content'] !== '';
$has_preview = (int) $props['preview'] > 0;

// A field with an error from the server must be in view.
$is_open = $props['open'] || strpos($props['content'], 'aria-invalid="true"') !== false;

$trigger = array_merge([
  'label'         => '',
  'open_label'    => '',
  'variant'       => 'secondary',
  'icon'          => 'chevron-down',
  'icon_position' => 'end',
  'class'         => '',
  'attributes'    => [],
], $props['trigger']);

// Only the chevron turns. An icon of your own keeps its position.
$chevron_classes = class_names(
  '[&>svg]:transition-transform [&>svg]:duration-normal [&>svg]:ease-move motion-reduce:[&>svg]:transition-none',
  'aria-expanded:[&>svg]:rotate-180'
);

// After closing, the button scrolls back into view if needed. The margin keeps the preview above it in view too.
$preview_trigger_classes = 'mt-inset scroll-mt-[calc(var(--collapse-lines)*var(--leading-content)+var(--spacing-section))]';

$trigger_props = array_diff_key($trigger, ['open_label' => true]);

$trigger_props['label'] = $is_open && $trigger['open_label'] !== '' ? $trigger['open_label'] : $trigger['label'];
$trigger_props['class'] = class_names(
  'collapse-trigger scroll-my-item justify-self-start noscript:hidden',
  $trigger['icon'] === 'chevron-down' ? $chevron_classes : '',
  $has_panel && $has_preview ? $preview_trigger_classes : '',
  $trigger['class'],
  'js-collapse-trigger'
);
$trigger_props['attributes'] = [
  'aria-expanded'   => $is_open ? 'true' : 'false',
  'aria-controls'   => $props['id'],
  'data-label'      => $trigger['open_label'] !== '' ? $trigger['label'] : '',
  'data-open-label' => $trigger['open_label'],
] + $trigger['attributes'];

if (!$has_panel) {
  component('button', $trigger_props);
  return;
}

// The height animates where the browser supports interpolate-size. Elsewhere the panel changes at once.
$panel_classes = class_names(
  'collapse-panel min-w-0 [interpolate-size:allow-keywords] data-moving:overflow-y-clip',
  'data-moving:transition-[height,content-visibility] data-moving:transition-discrete',
  'data-moving:duration-normal data-moving:ease-move motion-reduce:data-moving:transition-none'
);

$hidden_classes = class_names(
  '[@media(scripting:enabled)]:[&[hidden]]:h-0',
  'noscript:block noscript:[content-visibility:visible]'
);

// Scrolling stays possible, because the browser scrolls to a match in the cut text. collapse.js then opens the panel.
$preview_classes = class_names(
  'text-base leading-content',
  '[@media(scripting:enabled)]:data-clipped:h-[var(--collapse-height,calc(var(--collapse-lines)*1lh))]',
  '[@media(scripting:enabled)]:data-clipped:overflow-hidden',
  '[@media(scripting:enabled)]:data-clipped:[mask-image:linear-gradient(to_bottom,black_calc(100%-1lh),transparent)]'
);

$panel_attributes = [
  'id'           => $props['id'],
  'hidden'       => $is_open || $has_preview ? '' : 'until-found',
  'data-open'    => $is_open,
  'data-preview' => $has_preview ? (int) $props['preview'] : '',
  'data-clipped' => $has_preview && !$is_open,
];

// The space above the content is inside the panel, so nothing is left when it closes.
$content_classes = class_names(
  'collapse-content grid grid-cols-1',
  $has_preview ? 'gap-item' : 'gap-group',
  $has_trigger && !$has_preview ? 'pt-item' : '',
  'js-collapse-content'
);
?>
<div
  class="<?= e(class_names('collapse-root grid w-full min-w-0 grid-cols-1', $props['class'])); ?>"
  <?= attributes(['style' => $has_preview ? '--collapse-lines: ' . (int) $props['preview'] : '']); ?>
>
  <?php if ($has_trigger && !$has_preview): ?>
    <?php component('button', $trigger_props); ?>
  <?php endif; ?>
  <div
    class="<?= e(class_names($panel_classes, $has_preview ? $preview_classes : $hidden_classes, 'js-collapse-panel')); ?>"
    <?= attributes($panel_attributes); ?>
  >
    <div class="<?= e($content_classes); ?>"><?= $props['content']; ?></div>
  </div>
  <?php if ($has_trigger && $has_preview): ?>
    <?php component('button', $trigger_props); ?>
  <?php endif; ?>
</div>
