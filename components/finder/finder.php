<?php
/**
 * Component: finder
 * Purpose:   Search for a whole site: type, move to a result and go there.
 * Structure: Trigger (icon button, or a button that looks like a field), then native <dialog> > search form with the
 *            input and Close, listbox > groups of results, message, footer with the keys.
 *            dialog.js opens and closes it. finder.js filters the results, and adds recent and popular searches.
 *            With preview, the panel shows in the page without a <dialog>, for docs.
 * Data:      See finder.docs.php. Every result is in the page, so keep it to about 200. For more, set action.
 */
$props = array_merge([
  'id'          => '',
  'label'       => 'Search',
  'placeholder' => '',
  'groups'      => [],
  'popular'     => [],
  'recent'      => false,
  'limit'       => 5,
  'action'      => '',
  'name'        => 'q',
  'empty'       => 'No matches. Check the spelling, or try a shorter word.',
  'variant'     => 'icon',
  'trigger'     => [],
  'shortcut'    => false,
  'preview'     => false,
  'class'       => '',
], $props);

$id          = $props['id'];
$placeholder = $props['placeholder'] !== '' ? $props['placeholder'] : $props['label'];
$has_action  = $props['action'] !== '';

$trigger_attributes = [
  'aria-haspopup'     => 'dialog',
  'aria-keyshortcuts' => $props['shortcut'] ? 'Meta+K Control+K' : '',
  'data-dialog'       => $id,
];

// Looks like an input, so people know they can type. It opens the dialog, where the real input is.
$field_trigger_classes = class_names(
  'finder-trigger flex h-control-md w-full min-w-0 cursor-pointer items-center gap-related rounded-control border',
  'border-field bg-surface px-field-x text-left text-base text-muted outline-ring hover:border-control',
  'focus-visible:outline-2 focus-visible:outline-offset-2 pointer-coarse:h-control-lg',
  $props['class'],
  'js-dialog-open'
);

$panel_classes = class_names(
  'finder flex-col overflow-hidden rounded-container-lg border border-border-overlay bg-surface bg-clip-padding text-base',
  'text-body shadow-modal'
);

// Fixed to the top, so the input stays in place while the list below it changes height.
$dialog_classes = class_names(
  $panel_classes,
  'mx-auto mt-related mb-auto max-h-[calc(100dvh-1rem)] w-[calc(100%-1rem)] max-w-reading open:flex',
  'sm:mt-[12vh] sm:max-h-[min(36rem,76vh)] backdrop:bg-overlay',
  require APP_ROOT . '/components/dialog/motion-classes.php',
  'js-dialog js-finder'
);

$root_attributes = [
  'id'                     => $id,
  'aria-label'             => $props['label'],
  'data-close-on-backdrop' => !$props['preview'],
  'data-limit'             => $props['limit'],
  'data-recent'            => $props['recent'],
  'data-shortcut'          => $props['shortcut'] && !$props['preview'],
];

$form_attributes = [
  'action' => $props['action'],
  'role'   => 'search',
];

$input_attributes = [
  'name'      => $has_action ? $props['name'] : '',
  // The dialog gives it focus. In a preview it would take focus from the page.
  'autofocus' => !$props['preview'],
];

// data-active marks the result that Enter opens. Only the keyboard adds the outline, as in Combobox.
$option_classes = class_names(
  'finder-option group/option flex w-full cursor-pointer items-center gap-inset rounded-control px-row-x py-row-y-sm',
  'text-left text-strong active:bg-pressed data-active:bg-hover data-active:active:bg-pressed pointer-coarse:min-h-control-lg',
  'outline-ring data-[active=keyboard]:outline-2 data-[active=keyboard]:-outline-offset-2'
);
$group_title_classes = 'finder-group-title px-row-x pt-row-y-sm pb-row-y-xs text-sm font-medium text-muted';
$key_classes         = class_names(
  'finder-key inline-flex h-5 min-w-5 items-center justify-center rounded-item border border-border-overlay bg-surface',
  'bg-clip-padding px-tight font-sans text-sm text-body'
);
?>
<?php ob_start(); ?>
<form class="finder-form flex shrink-0 items-center gap-related border-b border-border pr-container pl-container js-finder-form"<?= attributes($form_attributes); ?>>
  <?php component('icon', ['name' => 'search', 'class' => 'finder-icon shrink-0 text-muted']); ?>
  <input
    class="finder-input h-14 min-w-0 flex-1 bg-transparent px-tight text-lg text-strong outline-none placeholder:text-muted js-finder-input"
    id="<?= e($id); ?>-input"
    type="text"
    inputmode="search"
    enterkeyhint="search"
    role="combobox"
    aria-label="<?= e($props['label']); ?>"
    aria-autocomplete="list"
    aria-expanded="true"
    aria-controls="<?= e($id); ?>-list"
    placeholder="<?= e($placeholder); ?>"
    autocomplete="off"
    autocapitalize="none"
    autocorrect="off"
    spellcheck="false"
    <?= attributes($input_attributes); ?>
  >
  <?php component('button', [
    'label'      => 'Close',
    'variant'    => 'secondary',
    'size'       => 'sm',
    'icon'       => 'x',
    'icon_only'  => true,
    'class'      => 'finder-close js-dialog-close',
    'attributes' => ['inert' => $props['preview']],
  ]); ?>
</form>
<div class="finder-results min-h-0 flex-1 overflow-y-auto overscroll-contain p-related js-finder-results">
  <div class="finder-list grid gap-related js-finder-list" id="<?= e($id); ?>-list" role="listbox" aria-label="Results">
    <?php // finder.js fills these two groups. Recent searches stay in the browser. ?>
    <?php foreach (['recent' => 'Recent searches', 'popular' => 'Popular searches'] as $kind => $title): ?>
      <div
        class="<?= e('finder-group finder-' . $kind . ' js-finder-' . $kind); ?>"
        role="group"
        aria-labelledby="<?= e($id . '-' . $kind); ?>"
        <?= attributes(['hidden' => $kind === 'recent' || $props['popular'] === []]); ?>
      >
        <p class="<?= e($group_title_classes); ?>" id="<?= e($id . '-' . $kind); ?>"><?= e($title); ?></p>
        <?php foreach ($kind === 'popular' ? $props['popular'] : [] as $index => $term): ?>
          <button
            class="<?= e(class_names($option_classes, 'js-finder-option')); ?>"
            id="<?= e($id . '-popular-' . $index); ?>"
            type="button"
            role="option"
            aria-selected="false"
            tabindex="-1"
            data-term="<?= e($term); ?>"
          >
            <?php component('icon', ['name' => 'trending-up', 'size' => 'sm', 'class' => 'opacity-60']); ?>
            <span class="finder-option-label min-w-0 truncate"><?= e($term); ?></span>
          </button>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
    <?php foreach ($props['groups'] as $group_index => $group): ?>
      <?php $group_id = $id . '-group-' . $group_index; ?>
      <div
        class="finder-group js-finder-group"
        role="group"
        aria-labelledby="<?= e($group_id); ?>"
        <?= attributes(['data-search-only' => $group['search_only'] ?? false, 'hidden' => $group['search_only'] ?? false]); ?>
      >
        <p class="<?= e($group_title_classes); ?>" id="<?= e($group_id); ?>"><?= e($group['title']); ?></p>
        <?php foreach ($group['items'] as $index => $item): ?>
          <a
            class="<?= e(class_names($option_classes, 'js-finder-option')); ?>"
            id="<?= e($group_id . '-' . $index); ?>"
            href="<?= e($item['href']); ?>"
            role="option"
            aria-selected="false"
            tabindex="-1"
            <?= attributes(['data-keywords' => $item['keywords'] ?? '']); ?>
          >
            <?php if (!empty($item['image'])): ?>
              <img
                class="finder-option-image size-10 shrink-0 rounded-item bg-media object-cover"
                src="<?= e($item['image']); ?>"
                alt=""
                width="40"
                height="40"
                loading="lazy"
              >
            <?php elseif (!empty($item['icon'])): ?>
              <?php component('icon', ['name' => $item['icon'], 'size' => 'sm', 'class' => 'opacity-60']); ?>
            <?php endif; ?>
            <span class="finder-option-text grid min-w-0 flex-1">
              <span class="finder-option-label truncate js-finder-label"><?= e($item['label']); ?></span>
              <?php if (($item['detail'] ?? '') !== ''): ?>
                <span class="finder-option-detail truncate text-sm text-muted group-data-active/option:text-body js-finder-detail"><?= e($item['detail']); ?></span>
              <?php endif; ?>
            </span>
            <?php if (($item['meta'] ?? '') !== ''): ?>
              <span class="finder-option-meta shrink-0 text-body tabular-nums"><?= e($item['meta']); ?></span>
            <?php endif; ?>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
    <?php if ($has_action): ?>
      <a
        class="<?= e(class_names($option_classes, 'finder-all border-t border-border js-finder-option js-finder-all')); ?>"
        id="<?= e($id); ?>-all"
        href="<?= e($props['action']); ?>"
        role="option"
        aria-selected="false"
        tabindex="-1"
        hidden
      >
        <?php component('icon', ['name' => 'search', 'size' => 'sm', 'class' => 'opacity-60']); ?>
        <span class="finder-option-label min-w-0 flex-1 truncate">Search everything for “<span class="finder-query js-finder-query"></span>”</span>
        <?php component('icon', ['name' => 'arrow-right', 'size' => 'sm']); ?>
      </a>
    <?php endif; ?>
  </div>
  <p class="finder-empty px-row-x py-row-y-lg text-center text-balance js-finder-empty" hidden><?= e($props['empty']); ?></p>
</div>
<p class="finder-status sr-only js-finder-status" role="status"></p>
<?php // Touch screens have no keys to explain. Screen readers hear how a list works already. ?>
<div class="finder-footer flex shrink-0 gap-item border-t border-border bg-muted px-container py-row-y-sm text-sm pointer-coarse:hidden" aria-hidden="true">
  <span class="finder-hint flex items-center gap-related"><span class="flex gap-tight"><kbd class="<?= e($key_classes); ?>">↑</kbd><kbd class="<?= e($key_classes); ?>">↓</kbd></span> Move</span>
  <span class="finder-hint flex items-center gap-related"><kbd class="<?= e($key_classes); ?>">↵</kbd> Open</span>
  <span class="finder-hint flex items-center gap-related"><kbd class="<?= e($key_classes); ?>">Esc</kbd> Close</span>
</div>
<template class="js-finder-term">
  <button class="<?= e(class_names($option_classes, 'js-finder-option')); ?>" type="button" role="option" aria-selected="false" tabindex="-1">
    <?php component('icon', ['name' => 'clock', 'size' => 'sm', 'class' => 'opacity-60']); ?>
    <span class="finder-option-label min-w-0 truncate js-finder-label"></span>
  </button>
</template>
<template class="js-finder-clear">
  <button class="<?= e(class_names($option_classes, 'js-finder-option')); ?>" type="button" role="option" aria-selected="false" tabindex="-1" data-clear>
    <?php component('icon', ['name' => 'x', 'size' => 'sm', 'class' => 'opacity-60']); ?>
    <span class="finder-option-label">Clear Recent Searches</span>
  </button>
</template>
<?php $panel = ob_get_clean(); ?>
<?php if ($props['preview']): ?>
  <div class="<?= e(class_names($panel_classes, 'finder-preview flex max-h-144 w-full max-w-reading', $props['class'], 'js-finder')); ?>" role="group"<?= attributes($root_attributes); ?>><?= $panel; ?></div>
  <?php return; ?>
<?php endif; ?>
<?php if ($props['variant'] === 'field'): ?>
  <button class="<?= e($field_trigger_classes); ?>" type="button"<?= attributes($trigger_attributes); ?>>
    <?php component('icon', ['name' => 'search', 'size' => 'sm']); ?>
    <span class="finder-trigger-label min-w-0 flex-1 truncate"><?= e($placeholder); ?></span>
    <?php if ($props['shortcut']): ?>
      <kbd class="finder-trigger-key font-mono text-sm pointer-coarse:hidden js-finder-key" aria-hidden="true">⌘K</kbd>
    <?php endif; ?>
  </button>
<?php else: ?>
  <?php component('button', array_merge([
    'label'     => $props['label'],
    'icon'      => 'search',
    'icon_only' => true,
    'variant'   => 'ghost',
  ], $props['trigger'], [
    'class'      => class_names($props['trigger']['class'] ?? '', $props['class'], 'js-dialog-open'),
    'attributes' => $trigger_attributes + ($props['trigger']['attributes'] ?? []),
  ])); ?>
<?php endif; ?>
<dialog class="<?= e($dialog_classes); ?>"<?= attributes($root_attributes); ?>><?= $panel; ?></dialog>
