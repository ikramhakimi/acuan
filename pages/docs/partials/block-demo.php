<?php
/**
 * Preview and Code tabs for one block, or for one view of it.
 * Data: $group_slug, $name, $block, and $view (a name from the block's views, or an empty string).
 * The preview is a real page in a frame, so breakpoints follow the chosen width. A width that does not fit is scaled
 * down by blocks/preview.js. Without JavaScript the frame fills the space.
 */
$preview_url = url('docs/blocks/' . $group_slug . '/' . $name . '/preview') . ($view !== '' ? '?view=' . $view : '');
$demo_id     = $name . ($view !== '' ? '-' . $view : '');
$demo_title  = $block['title'] . ($view !== '' ? ', ' . $block['views'][$view][0] : '');
?>
<?php ob_start(); ?>
<div class="block-preview js-block-preview">
  <div class="block-toolbar flex flex-wrap items-center justify-between gap-related border-b border-border p-related">
    <div class="js-block-preview-width">
      <?php component('radio', [
        'legend'        => $demo_title . ' preview width',
        'name'          => $demo_id . '-width',
        'variant'       => 'segmented',
        'options'       => ['1280' => 'Desktop', '768' => 'Tablet', '390' => 'Phone'],
        'value'         => '1280',
        'legend_hidden' => true,
      ]); ?>
    </div>
    <?php component('button', [
      'label'      => 'Full Screen',
      'href'       => $preview_url,
      'icon'       => 'maximize',
      'variant'    => 'secondary',
      'size'       => 'sm',
      'attributes' => ['target' => '_blank', 'aria-label' => 'Full Screen: ' . $demo_title . ', opens in a new tab'],
    ]); ?>
  </div>
  <div class="block-stage flex h-[80dvh] justify-center overflow-hidden rounded-b-container bg-muted js-block-preview-stage">
    <iframe
      class="block-frame size-full shrink-0 origin-top bg-background js-block-preview-frame"
      src="<?= e($preview_url); ?>"
      title="<?= e($demo_title); ?> preview"
      loading="lazy"
    ></iframe>
  </div>
</div>
<?php
$preview = ob_get_clean();

component('tabs', [
  'id'      => $demo_id . '-demo',
  'label'   => $demo_title,
  'variant' => 'framed',
  'class'   => 'docs-demo mt-item',
  'tabs'    => [
    ['label' => 'Preview', 'content' => $preview],
    [
      'label'   => 'Code',
      'content' => component_html('code-block', [
        'code'    => block_code($group_slug, $name, $view),
        'label'   => $demo_title . ' code',
        'variant' => 'flush',
        'class'   => '[&_pre]:max-h-[80dvh] [&_pre]:overflow-y-auto',
      ]),
    ],
  ],
]);
