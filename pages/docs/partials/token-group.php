<?php
/**
 * Compact list of tokens with a live sample. Samples use the token's CSS variable, so they cannot differ from tokens.css.
 * Data: $group_title, $group_tokens (rows from token_groups()), $sample (color, spacing, radius or shadow).
 */
$is_shadow   = $sample === 'shadow';
$row_classes = $sample === 'spacing' ? 'py-row-y-xs' : 'py-row-y-sm';
$group_count = count($group_tokens);

// On phones the role follows the value in the same line of text. Shadow values are long, so they always get their own.
$body_classes  = $is_shadow ? 'sm:grid-cols-3' : 'sm:grid-cols-5';
$name_classes  = $is_shadow ? 'sm:row-span-2' : 'sm:col-span-2';
$value_classes = $is_shadow ? 'sm:col-span-2' : 'max-sm:mr-related max-sm:inline';
$role_classes  = $is_shadow ? 'sm:col-span-2' : 'max-sm:inline sm:col-span-2';
?>
<div class="docs-token-group mt-group">
  <div class="docs-token-group-header flex items-baseline justify-between gap-item">
    <h3 class="docs-token-group-title font-semibold text-strong"><?= e($group_title); ?></h3>
    <p class="docs-token-group-count text-sm text-muted"><?= $group_count; ?> <?= $group_count === 1 ? 'token' : 'tokens'; ?></p>
  </div>
  <ul class="docs-token-group-list mt-related divide-y divide-border rounded-container border border-border bg-surface px-container">
    <?php foreach ($group_tokens as $token): ?>
      <li class="docs-token flex items-center gap-item <?= e($row_classes); ?>">
        <?php if ($sample === 'color'): ?>
          <span class="docs-token-sample size-7 shrink-0 rounded-item border border-border" style="background-color: var(<?= e($token['name']); ?>)"></span>
        <?php elseif ($sample === 'spacing'): ?>
          <span class="docs-token-sample flex w-16 shrink-0"><span class="h-2 bg-primary" style="width: var(<?= e($token['name']); ?>)"></span></span>
        <?php elseif ($sample === 'radius'): ?>
          <span class="docs-token-sample size-10 shrink-0 border border-control bg-muted" style="border-radius: var(<?= e($token['name']); ?>)"></span>
        <?php elseif ($is_shadow): ?>
          <span class="docs-token-sample my-related size-10 shrink-0 rounded-container border border-border bg-surface" style="box-shadow: var(<?= e($token['name']); ?>)"></span>
        <?php endif; ?>
        <div class="docs-token-body min-w-0 flex-1 gap-x-item sm:grid sm:items-center <?= e($body_classes); ?>">
          <p class="<?= e(class_names('docs-token-name font-mono text-sm font-medium text-strong wrap-break-word', $name_classes)); ?>"><?= e($token['name']); ?></p>
          <p class="<?= e(class_names('docs-token-value font-mono text-sm wrap-break-word text-muted', $value_classes)); ?>"><?= e($token['value']); ?></p>
          <p class="<?= e(class_names('docs-token-role', $role_classes)); ?>"><?= e($token['role']); ?></p>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
