<?php $tool = ['variant' => 'secondary', 'icon_only' => true]; ?>
<?php ob_start(); ?>
<div class="grid gap-item">
  <img class="aspect-video w-full rounded-container bg-media object-cover" src="<?= e(asset('samples/homeware/wall-shelves.webp')); ?>" alt="Wall shelves with bowls and vases" loading="lazy">
  <div class="flex justify-center gap-related">
    <?php component('button', ['label' => 'Edit', 'icon' => 'pencil'] + $tool); ?>
    <?php component('button', ['label' => 'Copy', 'icon' => 'copy'] + $tool); ?>
    <?php component('tooltip', [
      'id'      => 'pattern-tooltip-download',
      'content' => 'Download at full size',
      'trigger' => ['label' => 'Download', 'icon' => 'download'] + $tool,
      'preview' => true,
    ]); ?>
    <?php component('button', ['label' => 'Share', 'icon' => 'share-2'] + $tool); ?>
    <?php component('button', ['label' => 'Delete', 'icon' => 'trash'] + $tool); ?>
  </div>
</div>
<?= $pattern_card(['title' => 'Photo 3 of 12', 'content' => ob_get_clean()]); ?>
