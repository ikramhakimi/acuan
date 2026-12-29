<?php
// The site layout supplies $preview_group and leaves room above any fixed bar with --preview-bottom.
$preview_key    = preview_state();
$preview_states = $preview_group['states'];
$preview_link   = class_names(
  'preview-link flex items-center justify-between gap-related rounded-control px-row-x py-row-y-sm',
  'hover:bg-inverse-hover aria-[current=page]:bg-inverse-hover active:bg-inverse-pressed',
  'outline-ring-soft focus-visible:outline-2 focus-visible:-outline-offset-2'
);
$preview_trigger = [
  'label'         => 'Preview: ' . $preview_states[$preview_key]['name'],
  'variant'       => 'dark',
  'size'          => 'sm',
  'shape'         => 'pill',
  'icon'          => 'chevron-up',
  'icon_position' => 'end',
  'class'         => class_names(
    'max-w-full whitespace-normal! shadow-popover! motion-reduce:transition-none',
    'before:size-2 before:shrink-0 before:rounded-full before:bg-success-border',
    'aria-expanded:[&>.icon]:rotate-180'
  ),
];
$preview_panel = class_names(
  'preview-panel max-h-[calc(100dvh-var(--preview-bottom)-4rem)]! overscroll-contain',
  'gap-related! rounded-container-lg! border-0! bg-inverse! p-related! text-sm! text-on-inverse! outline-ring-soft!',
  '[&_.popover-title]:px-row-x [&_.popover-title]:pt-related [&_.popover-title]:text-on-inverse'
);

ob_start();
?>
<ul class="grid gap-tight" role="list">
  <?php foreach ($preview_states as $key => $state): ?>
    <li>
      <a
        class="<?= e($preview_link); ?>"
        href="<?= e(preview_url($key)); ?>"
        <?= attributes(['aria-current' => $key === $preview_key ? 'page' : '']); ?>
      >
        <span class="grid min-w-0">
          <span class="font-medium"><?= e($state['name']); ?></span>
          <span class="text-on-ink-body"><?= e($state['text']); ?></span>
        </span>
        <?php if ($key === $preview_key): ?>
          <?php component('icon', ['name' => 'circle-check', 'class' => 'text-success-border']); ?>
        <?php endif; ?>
      </a>
    </li>
  <?php endforeach; ?>
</ul>
<?php
$preview_list = ob_get_clean();
?>
<div class="h-[calc(4rem+env(safe-area-inset-bottom))] shrink-0" aria-hidden="true"></div>
<div
  class="preview-switcher fixed bottom-(--preview-bottom) left-1/2 z-dropdown grid w-max max-w-[calc(100%-2rem)] -translate-x-1/2 justify-items-center js-preview-switcher"
  <?= attributes(['data-preview' => $preview_key !== 'live', 'data-account-url' => preview_account_url(url('account'))]); ?>
>
  <?php if ($preview_key !== 'live'): ?>
    <p
      class="preview-status mb-related shrink-0 rounded-container bg-inverse px-row-x py-row-y-sm text-center text-sm text-on-inverse shadow-popover empty:sr-only js-preview-status"
      role="status"
    ></p>
  <?php endif; ?>
  <?php component('popover', [
    'id'      => 'preview-states',
    'title'   => 'Prototype · ' . $preview_group['title'],
    'side'    => 'top',
    'align'   => 'center',
    'size'    => 'lg',
    'trigger' => $preview_trigger,
    'content' => $preview_list,
    'class'   => $preview_panel,
  ]); ?>
</div>
