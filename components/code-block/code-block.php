<?php
/**
 * Component: code-block
 * Purpose:   Shows code with a button that copies it.
 * Structure: Wrapper > scrollable <pre>, then the copy button on top. Before it, the copy status. With toast feedback,
 *            a tooltip on the button and a template with the check icon instead. Copying is in code-block.js.
 * Data:      See code-block.docs.php. PHP is colored on the server by php_code_parts() in src/docs.php.
 */
$props = array_merge([
  'code'     => '',
  'label'    => 'Code',
  'language' => 'php',
  'variant'  => 'framed',
  'feedback' => 'inline',
  'class'    => '',
], $props);

$variants = [
  'framed' => 'rounded-container border border-border',
  'flush'  => 'rounded-b-container',
];

$part_classes = [
  'name'    => 'text-strong',
  'value'   => 'text-primary',
  'comment' => 'text-muted',
  'plain'   => '',
];

$parts = $props['language'] === 'php' ? php_code_parts($props['code']) : [['plain', $props['code']]];

$has_toast   = $props['feedback'] === 'toast';
$copy_button = [
  'label'     => 'Copy code',
  'variant'   => 'secondary',
  'size'      => 'sm',
  'icon'      => 'copy',
  'icon_only' => true,
  'class'     => 'js-code-block-copy',
];

// The icons ignore the pointer, so swapping them under it does not open the tooltip again.
$copy_tooltip = [
  'id'      => trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($props['label'])), '-') . '-copy-tooltip',
  'content' => e($copy_button['label']),
  'trigger' => ['class' => 'js-code-block-copy [&>svg]:pointer-events-none'] + $copy_button,
];
?>
<div class="<?= e(class_names('code-block relative w-full min-w-0 bg-background', variant($variants, $props['variant']), $props['class'], 'js-code-block')); ?>"<?= attributes(['data-toast-label' => $has_toast ? $props['label'] : '']); ?>>
  <pre
    class="code-block-content overflow-x-auto rounded-[inherit] p-container text-sm text-body outline-ring focus-visible:outline-2 focus-visible:-outline-offset-2"
    tabindex="0"
    role="region"
    aria-label="<?= e($props['label']); ?>"
  ><code class="js-code-block-source"><?php foreach ($parts as [$type, $text]): ?><?php if ($part_classes[$type] === ''): ?><?= e($text); ?><?php else: ?><span class="<?= e($part_classes[$type]); ?>"><?= e($text); ?></span><?php endif; ?><?php endforeach; ?></code></pre>
  <div class="code-block-actions absolute top-related right-related flex items-center gap-related">
    <?php if ($has_toast): ?>
      <?php component('tooltip', $copy_tooltip); ?>
      <template class="js-code-block-icon"><?php component('icon', ['name' => 'check', 'size' => 'sm']); ?></template>
    <?php else: ?>
      <span class="code-block-status rounded-item bg-background px-tight text-hint text-muted js-code-block-status" role="status"></span>
      <?php component('button', $copy_button); ?>
    <?php endif; ?>
  </div>
</div>
