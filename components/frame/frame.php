<?php
/**
 * Component: frame
 * Purpose:   One section of a page that holds one or more panels under a shared heading.
 * Structure: Tinted shell > header (title, description, header action), panels, footer (text, actions).
 *            Empty parts are not rendered. Panel titles sit one heading level below the frame title.
 * Data:      See frame.docs.php. `header_action`, `footer` and panel `content` are raw HTML.
 */
$props = array_merge([
  'title'         => '',
  'heading_level' => 2,
  'description'   => '',
  'header_action' => '',
  'panels'        => [],
  'footer'        => '',
  'actions'       => [],
  'class'         => '',
], $props);

$has_heading = $props['title'] !== '' || $props['description'] !== '';
$has_header  = $has_heading || $props['header_action'] !== '';
$has_footer  = $props['footer'] !== '' || $props['actions'] !== [];

// A title alone lines up with the middle of its action. With a description, both start at the top.
$header_align = $props['description'] === '' ? 'items-center' : 'items-start';

$title_classes       = 'frame-title text-card-title text-strong';
$panel_title_classes = 'frame-panel-title text-group-title text-strong';
?>
<section class="<?= e(class_names('frame grid w-full content-start gap-tight rounded-container-lg border border-border bg-muted p-tight', $props['class'])); ?>">
  <?php if ($has_header): ?>
    <div class="<?= e(class_names('frame-header flex justify-between gap-item px-container py-row-y-sm', $header_align)); ?>">
      <div class="frame-heading grid min-w-0 gap-tight">
        <?php if ($props['title'] !== '' && $props['heading_level'] === 3): ?>
          <h3 class="<?= e($title_classes); ?>"><?= e($props['title']); ?></h3>
        <?php elseif ($props['title'] !== ''): ?>
          <h2 class="<?= e($title_classes); ?>"><?= e($props['title']); ?></h2>
        <?php endif; ?>
        <?php if ($props['description'] !== ''): ?>
          <p class="frame-description text-base leading-content text-body"><?= e($props['description']); ?></p>
        <?php endif; ?>
      </div>
      <?php if ($props['header_action'] !== ''): ?>
        <div class="frame-header-action ml-auto shrink-0"><?= $props['header_action']; ?></div>
      <?php endif; ?>
    </div>
  <?php endif; ?>
  <?php foreach ($props['panels'] as $panel): ?>
    <?php $panel = array_merge(['title' => '', 'description' => '', 'content' => ''], $panel); ?>
    <div class="frame-panel grid gap-item rounded-container border border-border bg-surface p-container">
      <?php if ($panel['title'] !== '' || $panel['description'] !== ''): ?>
        <div class="frame-panel-heading grid gap-tight">
          <?php if ($panel['title'] !== '' && $props['heading_level'] === 3): ?>
            <h4 class="<?= e($panel_title_classes); ?>"><?= e($panel['title']); ?></h4>
          <?php elseif ($panel['title'] !== ''): ?>
            <h3 class="<?= e($panel_title_classes); ?>"><?= e($panel['title']); ?></h3>
          <?php endif; ?>
          <?php if ($panel['description'] !== ''): ?>
            <p class="frame-panel-description text-base leading-content text-body"><?= e($panel['description']); ?></p>
          <?php endif; ?>
        </div>
      <?php endif; ?>
      <?php if ($panel['content'] !== ''): ?>
        <div class="frame-panel-content text-base text-body"><?= $panel['content']; ?></div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
  <?php if ($has_footer): ?>
    <div class="frame-footer flex flex-wrap items-center justify-between gap-related px-container py-row-y-sm">
      <?php if ($props['footer'] !== ''): ?>
        <div class="frame-footer-content text-hint text-muted"><?= $props['footer']; ?></div>
      <?php endif; ?>
      <?php if ($props['actions'] !== []): ?>
        <div class="frame-actions flex flex-wrap gap-related">
          <?php foreach ($props['actions'] as $action): ?>
            <?php component('button', $action); ?>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</section>
