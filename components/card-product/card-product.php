<?php
/**
 * Component: card-product
 * Purpose:   Shows one product to choose: picture, name and price, then what is inside, a choice or an action.
 *            For a product that is chosen already, such as a cart line, use item-product.
 * Structure: Root > media > media-frame (one or more pictures, or an icon without one), then content.
 *            Content > heading (label, name, detail, rating, price), description, contents, controls, footer.
 *            Footer > note, then the action or the status. It stays at the bottom, so cards in a row line up.
 *            Overlay > badges and an icon-only action, on top of the picture. In split, both are in the content.
 *            The link on the name covers the whole card. controls, footer and overlay come later, so they stay on top.
 * Data:      See card-product.docs.php. `controls` is raw HTML: escape dynamic values with e().
 */
$props = array_merge([
  'name'            => '',
  'href'            => '',
  'image'           => '',
  'alt'             => '',
  'fit'             => 'cover',
  'label'           => '',
  'detail'          => '',
  'rating'          => [],
  'price'           => [],
  'description'     => '',
  'contents'        => [],
  'contents_label'  => 'What is inside',
  'controls'        => '',
  'badges'          => [],
  'sold_out'        => false,
  'note'            => '',
  'status'          => '',
  'action'          => [],
  'form'            => [],
  'variant'         => 'card',
  'heading_level'   => 3,
  'id'              => '',
  'class'           => '',
  'attributes'      => [],
  'link_attributes' => [],
], $props);

$surface_classes = 'rounded-container-lg border border-border bg-surface';
$variants        = [
  'card'  => 'flex flex-col ' . $surface_classes,
  'plain' => 'flex flex-col gap-inset',
  'split' => 'grid sm:grid-cols-2 ' . $surface_classes,
];

$media_variants = [
  'card'  => 'p-related pb-0',
  'plain' => '',
  'split' => 'grid p-related max-sm:pb-0 sm:pr-0',
];

$content_variants = [
  'card'  => 'gap-inset p-container',
  'plain' => 'gap-inset',
  'split' => 'justify-center gap-group p-container-md',
];

// The overlay has the place and shape of the picture.
$overlay_variants = [
  'card'  => 'inset-x-related top-related',
  'plain' => 'inset-x-0 top-0',
  'split' => '',
];

$fits = [
  'cover'   => 'object-cover',
  'contain' => 'object-contain',
];

$is_split    = $props['variant'] === 'split';
$is_sold_out = (bool) $props['sold_out'];
$images      = array_values(array_filter((array) $props['image']));
$note_id     = $props['id'] !== '' && $props['note'] !== '' ? $props['id'] . '-note' : '';

// A sold out product has no sale. A sale says so with a badge, unless it has one of its own or the price shows the saving.
$price = $props['price'];
if ($is_sold_out) {
  $price = ['old' => '', 'saving' => '', 'tone' => 'muted'] + $price;
}

$badges = $props['badges'];
if ($is_sold_out) {
  array_unshift($badges, ['label' => 'Sold out']);
} elseif ($badges === [] && ($price['old'] ?? '') !== '' && ($price['saving'] ?? '') === '') {
  $badges = [['label' => 'Sale', 'variant' => 'caution']];
}

// An action is an icon on the picture with icon_only, and otherwise a full button under the text.
$has_action = $props['action'] !== [] && $props['status'] === '';
$is_icon    = $has_action && !$is_split && !empty($props['action']['icon_only']);
$action     = $props['action'] + ($is_icon ? ['icon' => 'shopping-cart'] : ['size' => 'lg', 'class' => 'w-full']);
$action    += ['variant' => $is_split ? 'primary' : 'secondary'];

if ($note_id !== '') {
  $action['attributes'] = ($action['attributes'] ?? []) + ['aria-describedby' => $note_id];
}

$has_footer  = $props['note'] !== '' || $props['status'] !== '' || ($has_action && !$is_icon);
$has_overlay = !$is_split && ($badges !== [] || $is_icon);

$root_classes = class_names(
  'card-product group/product relative h-full w-full min-w-0 text-base text-body',
  variant($variants, $props['variant']),
  $props['class']
);

$frame_classes = class_names(
  'card-product-media-frame relative flex overflow-hidden rounded-container bg-media overlay-border',
  $is_split ? 'min-h-64' : 'aspect-square',
  $is_sold_out ? 'opacity-50' : ''
);

$name_classes = class_names(
  'card-product-name font-medium text-pretty text-strong',
  $is_split ? 'text-content-title' : 'text-card-title'
);

$price_classes = class_names('card-product-price', ($price['size'] ?? 'md') === 'md' && !$is_split ? '' : 'mt-related');
?>
<?php ob_start(); ?>
<?php if ($props['href'] !== ''): ?>
  <?php component('link', [
    'label'      => $props['name'],
    'href'       => $props['href'],
    'variant'    => 'standalone',
    'class'      => class_names(
      'card-product-link group-hover/product:underline after:absolute after:inset-0',
      $props['link_attributes']['class'] ?? ''
    ),
    'attributes' => array_diff_key($props['link_attributes'], ['class' => '']),
  ]); ?>
<?php else: ?>
  <?= e($props['name']); ?>
<?php endif; ?>
<?php $name_html = ob_get_clean(); ?>

<?php ob_start(); ?>
<?php if ($badges !== []): ?>
  <div class="card-product-badges flex flex-wrap gap-tight">
    <?php foreach ($badges as $badge): ?>
      <?php component('badge', ['class' => class_names('card-product-badge', $badge['class'] ?? '')] + $badge); ?>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php $badges_html = ob_get_clean(); ?>

<article class="<?= e($root_classes); ?>"<?= attributes(['id' => $props['id']] + $props['attributes']); ?>>
  <div class="<?= e(class_names('card-product-media', variant($media_variants, $props['variant']))); ?>">
    <div class="<?= e($frame_classes); ?>">
      <?php if ($images === []): ?>
        <span class="card-product-placeholder m-auto text-muted"><?php component('icon', ['name' => 'image', 'size' => 'lg']); ?></span>
      <?php endif; ?>
      <?php // In split the picture follows the height of the text, so it must not add its own. ?>
      <?php foreach ($images as $index => $image): ?>
        <div class="card-product-picture relative min-w-0 flex-1">
          <img
            class="<?= e(class_names('card-product-image absolute inset-0 size-full', variant($fits, $props['fit']))); ?>"
            src="<?= e($image); ?>"
            alt="<?= e($index === 0 ? $props['alt'] : ''); ?>"
            loading="lazy"
            decoding="async"
          >
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="<?= e(class_names('card-product-content flex min-w-0 flex-1 flex-col', variant($content_variants, $props['variant']))); ?>">
    <div class="card-product-heading grid justify-items-start gap-tight">
      <?php if ($is_split): ?>
        <?= $badges_html; ?>
      <?php endif; ?>
      <?php if ($props['label'] !== ''): ?>
        <p class="card-product-label text-hint text-muted"><?= e($props['label']); ?></p>
      <?php endif; ?>
      <?php if ($props['heading_level'] === 2): ?>
        <h2 class="<?= e($name_classes); ?>"><?= $name_html; ?></h2>
      <?php elseif ($props['heading_level'] === 4): ?>
        <h4 class="<?= e($name_classes); ?>"><?= $name_html; ?></h4>
      <?php else: ?>
        <h3 class="<?= e($name_classes); ?>"><?= $name_html; ?></h3>
      <?php endif; ?>
      <?php if ($props['detail'] !== ''): ?>
        <p class="card-product-detail text-hint text-muted"><?= e($props['detail']); ?></p>
      <?php endif; ?>
      <?php if ($props['rating'] !== []): ?>
        <?php component('rating', ['class' => 'card-product-rating'] + $props['rating'] + ['size' => 'sm']); ?>
      <?php endif; ?>
      <?php if ($price !== []): ?>
        <?php component('price', ['class' => $price_classes] + $price + ['size' => $is_split ? 'lg' : 'md', 'tone' => 'body']); ?>
      <?php endif; ?>
    </div>
    <?php if ($props['description'] !== ''): ?>
      <p class="card-product-description text-pretty leading-content"><?= e($props['description']); ?></p>
    <?php endif; ?>
    <?php if ($props['contents'] !== []): ?>
      <ul class="card-product-contents grid gap-tight" role="list" aria-label="<?= e($props['contents_label']); ?>">
        <?php foreach ($props['contents'] as $item): ?>
          <li class="card-product-contents-item flex items-start gap-related text-strong">
            <?php component('icon', ['name' => $item['icon'] ?? 'check', 'size' => 'sm', 'class' => 'mt-0.5 shrink-0']); ?>
            <?= e($item['label']); ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <?php if ($props['controls'] !== ''): ?>
      <div class="card-product-controls relative"><?= $props['controls']; ?></div>
    <?php endif; ?>
    <?php if ($has_footer): ?>
      <div class="<?= e(class_names('card-product-footer grid gap-inset', $is_split ? '' : 'mt-auto')); ?>">
        <?php if ($props['note'] !== ''): ?>
          <p class="card-product-note text-hint text-pretty text-body"<?= attributes(['id' => $note_id]); ?>><?= e($props['note']); ?></p>
        <?php endif; ?>
        <?php if ($props['status'] !== ''): ?>
          <?php // Takes the place and size of the button. It is text, not a control. ?>
          <p class="card-product-status flex h-control-lg items-center justify-center gap-related rounded-control bg-muted font-medium text-strong">
            <?php component('icon', ['name' => 'check', 'size' => 'sm']); ?>
            <?= e($props['status']); ?>
          </p>
        <?php elseif ($has_action && !$is_icon): ?>
          <?= form_button_html($action, $props['form'], 'card-product-action grid'); ?>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>

  <?php if ($has_overlay): ?>
    <div class="<?= e(class_names(
      'card-product-overlay pointer-events-none absolute flex aspect-square flex-col justify-between p-related',
      variant($overlay_variants, $props['variant'])
    )); ?>">
      <?= $badges_html; ?>
      <?php if ($is_icon): ?>
        <?= form_button_html($action, $props['form'], 'card-product-action pointer-events-auto mt-auto ml-auto flex'); ?>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</article>
