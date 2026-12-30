<?php
/**
 * Component: code-block
 * Purpose:   Shows code with a button that copies it.
 * Structure: Wrapper > scrollable <pre>, then the copy status and button on top. Copying is in code-block.js.
 * Data:      See code-block.docs.php. PHP is colored on the server by php_code_parts() in src/docs.php.
 */
$props = array_merge([
  'code'     => '',
  'label'    => 'Code',
  'language' => 'php',
  'variant'  => 'framed',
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
?>
<div class="<?= e(class_names('code-block relative w-full min-w-0 bg-background', variant($variants, $props['variant']), $props['class'], 'js-code-block')); ?>">
  <pre
    class="code-block-content overflow-x-auto rounded-[inherit] p-container text-sm text-body outline-ring focus-visible:outline-2 focus-visible:-outline-offset-2"
    tabindex="0"
    role="region"
    aria-label="<?= e($props['label']); ?>"
  ><code class="js-code-block-source"><?php foreach ($parts as [$type, $text]): ?><?php if ($part_classes[$type] === ''): ?><?= e($text); ?><?php else: ?><span class="<?= e($part_classes[$type]); ?>"><?= e($text); ?></span><?php endif; ?><?php endforeach; ?></code></pre>
  <div class="code-block-actions absolute top-related right-related flex items-center gap-related">
    <span class="code-block-status rounded-item bg-background px-tight text-sm text-muted js-code-block-status" role="status"></span>
    <?php component('button', [
      'label'     => 'Copy code',
      'variant'   => 'secondary',
      'size'      => 'sm',
      'icon'      => 'copy',
      'icon_only' => true,
      'class'     => 'js-code-block-copy',
    ]); ?>
  </div>
</div>
