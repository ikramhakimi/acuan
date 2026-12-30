<?php
/**
 * Component: file-upload
 * Purpose:   Lets people choose, check and remove files before they send a form.
 * Structure: field > native file input and its parts. One file is a row: thumbnail, name, buttons.
 *            More files (max_files above 1) are a drop panel, then a grid of cards made from the template.
 *            Without JavaScript the native input shows instead, because only the browser then knows the chosen file.
 *            The native input keeps the focus, the validation and the chosen files. Behaviour is in file-upload.js.
 * Data:      See file-upload.docs.php.
 */
$props = array_merge([
  'label'        => '',
  'name'         => '',
  'id'           => '',
  'value'        => [],
  'accept'       => '',
  'max_files'    => 1,
  'max_size'     => 0,
  'shrink_to'    => 0,
  'icon'         => 'file-text',
  'button_label' => '',
  'empty_label'  => '',
  'hint'         => '',
  'error'        => '',
  'required'     => false,
  'disabled'     => false,
  'orientation'  => 'vertical',
  'class'        => '',
  'attributes'   => [],
], $props);

$is_multiple = $props['max_files'] > 1;
$has_value   = !$is_multiple && $props['value'] !== [];
$value       = array_merge(['name' => '', 'src' => ''], $has_value ? $props['value'] : []);
$id          = field_id($props);

$button_label = $props['button_label'] !== '' ? $props['button_label'] : ($is_multiple ? 'Add Files' : 'Choose File');
$empty_label  = $props['empty_label'] !== '' ? $props['empty_label'] : ($is_multiple ? 'Drop files here, or choose them.' : 'No file chosen');

// PHP reads several files only from a name that ends in []. A current file already meets required.
$control_attributes = [
  'name'     => $props['name'] . ($is_multiple ? '[]' : ''),
  'required' => $props['required'] && !$has_value,
] + field_attributes($props) + [
  'type'     => 'file',
  'accept'   => $props['accept'],
  'multiple' => $is_multiple,
] + $props['attributes'];

$root_attributes = [
  'data-max-files' => $props['max_files'],
  'data-max-size'  => $props['max_size'] ?: '',
  'data-shrink-to' => $props['shrink_to'] ?: '',
  'data-required'  => $props['required'],
];

// The button inside the native input only shows without JavaScript. It looks like the one of input with type file.
$input_classes = class_names(
  'file-upload-input sr-only noscript:not-sr-only',
  'file:mr-field-x file:h-control-md file:cursor-pointer file:rounded-control file:border file:border-solid file:border-field',
  'file:bg-muted file:px-control-x-sm file:font-medium file:text-strong pointer-coarse:file:h-control-lg',
  'disabled:file:cursor-not-allowed disabled:file:text-body js-file-upload-input'
);

// A label opens the file picker without JavaScript, which a button cannot. It copies the compact secondary button.
$choose_classes = class_names(
  'file-upload-choose relative inline-flex h-control-compact shrink-0 items-center justify-center rounded-control',
  'border px-control-x-sm text-base font-medium whitespace-nowrap transition-colors duration-fast',
  'motion-reduce:transition-none pointer-coarse:after:absolute pointer-coarse:after:inset-x-0',
  'pointer-coarse:after:-inset-y-1.75',
  'outline-ring group-has-[input:focus-visible]/upload:outline-2',
  'group-has-[input:focus-visible]/upload:outline-offset-2',
  $props['disabled']
    ? 'cursor-not-allowed border-border bg-muted text-body'
    : class_names(
      'cursor-pointer border-border-overlay bg-surface bg-clip-padding text-strong shadow-raised',
      'hover:bg-hover active:bg-pressed'
    ),
  'js-file-upload-label'
);

$panel_classes = class_names(
  'file-upload-panel grid justify-items-center gap-item rounded-container border border-dashed p-container py-section',
  'noscript:hidden',
  'text-center group-has-[input[aria-invalid=true]]/upload:border-danger',
  'group-data-over/upload:border-primary group-data-over/upload:bg-selected',
  $props['disabled'] ? 'border-border bg-muted' : 'border-control bg-surface',
  'js-file-upload-panel'
);

$card_classes = class_names(
  'file-upload-item grid min-w-0 cursor-grab content-start overflow-hidden rounded-container border border-border',
  'bg-surface data-over:border-primary data-over:bg-selected js-file-upload-item'
);

// Without JavaScript the row still shows a current file, but it cannot show a new one.
$row_classes = class_names(
  'file-upload-row flex flex-wrap items-center gap-item rounded-container group-data-over/upload:bg-selected',
  $has_value ? '' : 'noscript:hidden'
);

$tile_classes = class_names(
  'file-upload-tile relative grid size-16 shrink-0 place-items-center overflow-hidden rounded-container',
  'border border-border bg-muted text-body'
);

$remove_button = [
  'label'    => 'Remove',
  'variant'  => 'secondary',
  'size'     => 'compact',
  'disabled' => !$has_value || $props['disabled'],
  'class'    => 'js-file-upload-remove',
];

$clear_button = [
  'label'   => 'Clear All',
  'variant' => 'secondary',
  'size'    => 'compact',
  'class'   => 'js-file-upload-clear',
];

$card_buttons = [
  ['label' => 'Move earlier', 'icon' => 'chevron-left', 'class' => 'js-file-upload-earlier'],
  ['label' => 'Move later', 'icon' => 'chevron-right', 'class' => 'js-file-upload-later'],
  ['label' => 'Remove', 'icon' => 'trash', 'class' => 'ml-auto js-file-upload-remove'],
];
?>
<?php ob_start(); ?>
<label class="<?= e($choose_classes); ?>" for="<?= e($id); ?>">
  <span class="js-file-upload-choose"<?= attributes(['hidden' => $has_value]); ?>><?= e($button_label); ?></span>
  <?php if (!$is_multiple): ?>
    <span class="js-file-upload-replace"<?= attributes(['hidden' => !$has_value]); ?>>Replace</span>
  <?php endif; ?>
</label>
<?php $choose_label = ob_get_clean(); ?>
<?php ob_start(); ?>
<div
  class="file-upload-control group/upload relative grid min-w-0 gap-related js-file-upload"
  <?= attributes($root_attributes); ?>
>
  <input class="<?= e($input_classes); ?>"<?= attributes($control_attributes); ?>>
  <?php if ($is_multiple): ?>
    <div class="<?= e($panel_classes); ?>">
      <p class="file-upload-empty text-base text-body"><?= e($empty_label); ?></p>
      <?= $choose_label; ?>
    </div>
    <div class="file-upload-files @container/upload grid gap-item rounded-container group-data-over/upload:bg-selected js-file-upload-files"
      hidden>
      <ul class="grid grid-cols-2 gap-item @narrow/upload:grid-cols-3 @reading/upload:grid-cols-4 js-file-upload-list"
        aria-label="Chosen files"></ul>
      <div class="file-upload-footer flex flex-wrap items-center gap-related">
        <p class="mr-auto text-sm text-body tabular-nums js-file-upload-count"></p>
        <div class="flex gap-related">
          <?php component('button', $clear_button); ?>
        </div>
      </div>
    </div>
    <template class="js-file-upload-template">
      <li class="<?= e($card_classes); ?>" draggable="true">
        <div class="relative grid aspect-4/3 place-items-center overflow-hidden bg-muted text-body">
          <?php component('icon', ['name' => $props['icon'], 'size' => 'lg']); ?>
          <img class="absolute inset-0 size-full object-cover js-file-upload-preview" alt="" draggable="false" hidden>
        </div>
        <div class="grid min-w-0 p-inset pb-0">
          <p class="truncate text-base font-medium text-strong js-file-upload-name"></p>
          <p class="text-sm text-body js-file-upload-meta"></p>
        </div>
        <div class="flex gap-related p-inset pointer-coarse:gap-item">
          <?php foreach ($card_buttons as $card_button): ?>
            <?php component('button', $card_button + ['variant' => 'secondary', 'size' => 'sm', 'icon_only' => true]); ?>
          <?php endforeach; ?>
        </div>
      </li>
    </template>
  <?php else: ?>
    <div class="<?= e($row_classes); ?>">
      <span class="<?= e($tile_classes); ?>">
        <?php component('icon', ['name' => $props['icon']]); ?>
        <img
          class="absolute inset-0 size-full object-cover js-file-upload-preview"
          alt=""
          <?= attributes(['src' => $value['src'], 'data-src' => $value['src'], 'hidden' => $value['src'] === '']); ?>
        >
      </span>
      <div class="grid min-w-32 flex-1">
        <p
          class="truncate text-base text-strong js-file-upload-name"
          <?= attributes(['data-empty' => $empty_label, 'data-value' => $value['name']]); ?>
        ><?= e($has_value ? $value['name'] : $empty_label); ?></p>
        <p class="text-sm text-body js-file-upload-meta"><?= $has_value ? 'Current file' : ''; ?></p>
      </div>
      <div class="flex gap-related noscript:hidden">
        <?= $choose_label; ?>
        <?php component('button', $remove_button); ?>
      </div>
    </div>
    <?php if ($has_value): ?>
      <input class="js-file-upload-removed" type="hidden" name="<?= e($props['name']); ?>_remove" value="1" disabled>
    <?php endif; ?>
  <?php endif; ?>
  <p
    class="file-upload-problem text-sm text-danger js-file-upload-problem"
    id="<?= e($id); ?>-problem"
    role="alert"
    hidden
  ></p>
  <p class="sr-only js-file-upload-status" role="status"></p>
</div>
<?php $content = ob_get_clean(); ?>
<?php component('field', [
  'label'       => $props['label'],
  'id'          => $id,
  'content'     => $content,
  'hint'        => $props['hint'],
  'error'       => $props['error'],
  'required'    => $props['required'],
  'orientation' => $props['orientation'],
  'class'       => class_names('file-upload', $props['class']),
]); ?>
