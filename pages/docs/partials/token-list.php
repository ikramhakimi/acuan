<?php
/**
 * Lists color tokens with a swatch, palette value and usage.
 * Data: $tokens (name => [swatch class, usage]). A name without -- gets the --color- prefix.
 */
$token_values = token_values();
?>
<ul class="docs-tokens mt-related divide-y divide-border">
  <?php foreach ($tokens as $name => [$swatch_class, $usage]): ?>
    <?php $full_name = strpos($name, '--') === 0 ? $name : '--color-' . $name; ?>
    <li class="docs-token flex items-start gap-item py-row-y-md">
      <span class="docs-token-swatch size-10 shrink-0 rounded-control border border-border <?= e($swatch_class); ?>"></span>
      <div class="docs-token-body grid min-w-0 flex-1 gap-x-item sm:grid-cols-2">
        <div>
          <p class="docs-token-name font-mono text-sm font-medium text-strong"><?= e($full_name); ?></p>
          <p class="docs-token-value font-mono text-sm text-muted"><?= e($token_values[$full_name] ?? 'Not in tokens.css'); ?></p>
        </div>
        <p class="docs-token-usage"><?= e($usage); ?></p>
      </div>
    </li>
  <?php endforeach; ?>
</ul>
