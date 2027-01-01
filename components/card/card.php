<?php
/**
 * Component: card
 * Purpose:   Groups related content and actions about one subject.
 * Structure: Wrapper > media, header (title, description, header action), content, actions.
 *            Empty parts are not rendered. --card-spacing sets the padding, the gaps and the side inset of each part.
 *            The tone sets the surface, the corners and the text color.
 * Data:      See card.docs.php. `media`, `header_action` and `content` are raw HTML: escape dynamic values with e().
 */
$props = array_merge([
  'title'         => '',
  'heading_level' => 3,
  'description'   => '',
  'header_action' => '',
  'media'         => '',
  'content'       => '',
  'actions'       => [],
  'padding'       => 'md',
  'tone'          => 'outline',
  'class'         => '',
], $props);

$paddings = [
  'md' => '[--card-spacing:var(--spacing-container-md)]',
  'sm' => '[--card-spacing:var(--spacing-container)]',
  'lg' => '[--card-spacing:var(--spacing-container-lg)]',
];

$tones = [
  'outline' => 'rounded-container border border-border bg-surface',
  'plain'   => 'rounded-container-lg bg-surface',
  'scene'   => 'rounded-container-lg bg-current/8',
];

// The inner corner of the outline is 1px smaller than the outer one.
$media_radii = [
  'outline' => 'rounded-t-[calc(var(--radius-container)-1px)]',
  'plain'   => 'rounded-t-container-lg',
  'scene'   => 'rounded-t-container-lg',
];

// A scene card takes the text color of the scene around it.
$is_scene     = $props['tone'] === 'scene';
$strong_class = $is_scene ? '' : 'text-strong';
$body_class   = $is_scene ? '' : 'text-body';

$has_heading = $props['title'] !== '' || $props['description'] !== '';
$has_header  = $has_heading || $props['header_action'] !== '';
$has_media   = $props['media'] !== '';
$has_body    = $has_header || $props['content'] !== '' || $props['actions'] !== [];

// Media sits flush with the card edge, so it takes the place of the top padding.
$card_classes = class_names(
  'card grid w-full content-start gap-(--card-spacing)',
  variant($tones, $props['tone']),
  variant($paddings, $props['padding']),
  $has_media ? '' : 'pt-(--card-spacing)',
  $has_media && !$has_body ? '' : 'pb-(--card-spacing)',
  $props['class']
);

// A title alone lines up with the middle of its action. With a description, both start at the top.
$header_align = $props['description'] === '' ? 'items-center' : 'items-start';

$title_classes = class_names(
  'card-title',
  $strong_class,
  $props['padding'] === 'sm' ? 'text-group-title' : 'text-card-title'
);
?>
<div class="<?= e($card_classes); ?>">
  <?php if ($has_media): ?>
    <div class="<?= e(class_names('card-media overflow-hidden', variant($media_radii, $props['tone']))); ?>"><?= $props['media']; ?></div>
  <?php endif; ?>
  <?php if ($has_header): ?>
    <div class="<?= e(class_names('card-header flex justify-between gap-item px-(--card-spacing)', $header_align)); ?>">
      <div class="card-heading grid min-w-0 gap-tight">
        <?php if ($props['title'] !== '' && $props['heading_level'] === 2): ?>
          <h2 class="<?= e($title_classes); ?>"><?= e($props['title']); ?></h2>
        <?php elseif ($props['title'] !== '' && $props['heading_level'] === 4): ?>
          <h4 class="<?= e($title_classes); ?>"><?= e($props['title']); ?></h4>
        <?php elseif ($props['title'] !== ''): ?>
          <h3 class="<?= e($title_classes); ?>"><?= e($props['title']); ?></h3>
        <?php endif; ?>
        <?php if ($props['description'] !== ''): ?>
          <p class="<?= e(class_names('card-description text-base leading-content', $body_class)); ?>"><?= e($props['description']); ?></p>
        <?php endif; ?>
      </div>
      <?php if ($props['header_action'] !== ''): ?>
        <div class="card-header-action ml-auto shrink-0"><?= $props['header_action']; ?></div>
      <?php endif; ?>
    </div>
  <?php endif; ?>
  <?php if ($props['content'] !== ''): ?>
    <div class="<?= e(class_names('card-content min-w-0 px-(--card-spacing) text-base', $body_class)); ?>"><?= $props['content']; ?></div>
  <?php endif; ?>
  <?php if ($props['actions'] !== []): ?>
    <div class="card-actions flex flex-wrap gap-related px-(--card-spacing)">
      <?php foreach ($props['actions'] as $action): ?>
        <?php component('button', $action); ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
