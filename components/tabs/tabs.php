<?php
/**
 * Component: tabs
 * Purpose:   Switches between views of the same content, one at a time.
 * Structure: Wrapper > tab list (buttons), then one panel per tab. Clicks and arrow keys are in tabs.js.
 * Data:      See tabs.docs.php. Tab `content` is raw HTML: escape dynamic values with e().
 */
$props = array_merge([
  'id'      => '',
  'label'   => '',
  'tabs'    => [],
  'variant' => 'plain',
  'class'   => '',
], $props);

$variants = [
  'plain'  => '',
  'framed' => 'rounded-container border border-border bg-surface',
];

$list_variants = [
  'plain'  => '',
  'framed' => 'px-related pt-tight',
];

$tab_classes = class_names(
  'tabs-tab -mb-px h-control-md shrink-0 cursor-pointer rounded-t-control border-b-2 border-transparent px-row-x',
  'text-base font-medium whitespace-nowrap text-body hover:text-primary active:text-primary-pressed',
  'aria-selected:border-primary aria-selected:text-strong transition-colors duration-fast motion-reduce:transition-none',
  'outline-ring focus-visible:outline-2 focus-visible:-outline-offset-2 pointer-coarse:h-control-lg',
  'js-tabs-tab'
);
?>
<div class="<?= e(class_names('tabs w-full min-w-0', variant($variants, $props['variant']), $props['class'])); ?>">
  <div
    class="<?= e(class_names('tabs-list flex gap-tight border-b border-border', variant($list_variants, $props['variant']), 'js-tabs-list')); ?>"
    role="tablist"
    aria-label="<?= e($props['label']); ?>"
  >
    <?php foreach ($props['tabs'] as $index => $tab): ?>
      <button
        class="<?= e($tab_classes); ?>"
        id="<?= e($props['id'] . '-tab-' . $index); ?>"
        type="button"
        role="tab"
        aria-controls="<?= e($props['id'] . '-panel-' . $index); ?>"
        aria-selected="<?= $index === 0 ? 'true' : 'false'; ?>"
        tabindex="<?= $index === 0 ? '0' : '-1'; ?>"
      ><?= e($tab['label']); ?></button>
    <?php endforeach; ?>
  </div>
  <?php foreach ($props['tabs'] as $index => $tab): ?>
    <div
      class="tabs-panel rounded-b-container outline-ring focus-visible:outline-2"
      id="<?= e($props['id'] . '-panel-' . $index); ?>"
      role="tabpanel"
      aria-labelledby="<?= e($props['id'] . '-tab-' . $index); ?>"
      <?= $index === 0 ? '' : 'hidden'; ?>
    ><?= $tab['content']; ?></div>
  <?php endforeach; ?>
</div>
