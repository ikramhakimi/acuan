<?php
/**
 * One group of color tokens as swatches. Each swatch is a button that copies its class.
 * The color comes from the CSS variable, so a swatch cannot differ from tokens.css.
 * Data: $group_title, $group_hint, $group_tokens (rows from token_groups()).
 */
?>
<div class="docs-swatch-group grid gap-item py-group sm:grid-cols-5">
  <div class="grid content-start gap-tight">
    <h4 class="docs-swatch-group-title text-label text-strong"><?= e($group_title); ?></h4>
    <?php if ($group_hint !== ''): ?>
      <p class="docs-swatch-group-hint text-hint text-muted"><?= e($group_hint); ?></p>
    <?php endif; ?>
  </div>
  <ul class="docs-swatches grid grid-cols-2 gap-x-inset gap-y-item min-[30rem]:grid-cols-3 sm:col-span-4 lg:grid-cols-5">
    <?php foreach ($group_tokens as $token): ?>
      <li>
        <button
          class="docs-swatch grid w-full cursor-pointer gap-related rounded-control text-left outline-ring focus-visible:outline-2 focus-visible:outline-offset-4 js-docs-copy"
          type="button"
          data-copy="<?= e($token['utility']); ?>"
        >
          <span class="overlay-border block h-14 rounded-control" style="background-color: var(<?= e($token['name']); ?>)"></span>
          <span class="block min-w-0">
            <span class="block text-sm font-medium wrap-anywhere text-strong"><span class="sr-only">Copy </span><?= e($token['utility']); ?></span>
            <span class="block font-mono text-xs wrap-anywhere text-muted"><?= e($token['value']); ?></span>
          </span>
        </button>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
