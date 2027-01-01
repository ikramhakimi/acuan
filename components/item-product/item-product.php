<?php
/**
 * Component: item-product
 * Purpose:   Shows a product that is chosen already, in one row: a cart line, an order line, or a small suggestion.
 *            Size lg is also the list view of a shop. For a grid of products, use card-product.
 * Structure: Root > media, then content. Content > header (heading and price), footer (controls and action).
 *            Heading > label, name, detail, badges, description, status.
 *            sm and md: the price stands at the end of the row. With an action and no controls, it goes below the name.
 *            lg: the price stands beside the controls, and the action in the top corner.
 * Data:      See item-product.docs.php. `controls` is raw HTML: escape dynamic values with e().
 */
$props = array_merge([
  'name'            => '',
  'href'            => '',
  'image'           => '',
  'alt'             => '',
  'fit'             => 'cover',
  'label'           => '',
  'detail'          => '',
  'description'     => '',
  'price'           => [],
  'badges'          => [],
  'status'          => [],
  'sold_out'        => false,
  'controls'        => '',
  'action'          => [],
  'form'            => [],
  'size'            => 'md',
  'variant'         => 'plain',
  'heading_level'   => 0,
  'id'              => '',
  'class'           => '',
  'attributes'      => [],
  'link_attributes' => [],
], $props);

$sizes = [
  'md' => 'w-16',
  'sm' => 'w-12',
  'lg' => 'w-20 sm:w-32',
];

// Muted text is one shade darker on gray, for 4.5:1.
$variants = [
  'plain'   => '',
  'outline' => 'rounded-container border border-border bg-surface',
  'muted'   => 'rounded-container bg-muted [--text-color-muted:var(--text-color-neutral-muted)]',
];

$fits = [
  'cover'   => 'object-cover',
  'contain' => 'object-contain',
];

$statuses = [
  'success' => 'text-success',
  'neutral' => 'text-body',
  'warning' => 'text-warning',
  'danger'  => 'text-danger',
];

$is_large     = $props['size'] === 'lg';
$is_sold_out  = (bool) $props['sold_out'];
$has_controls = $props['controls'] !== '';
$has_action   = $props['action'] !== [];
$has_price    = $props['price'] !== [];

// Where the price and the action go depends on what else is in the row.
$price_in_header  = !$is_large && ($has_controls || !$has_action);
$price_in_heading = !$is_large && !$price_in_header;
$action_on_side   = $has_action && !$has_controls && !$is_large;
$action_on_top    = $has_action && $has_controls && $is_large;
$has_footer       = $has_controls || $is_large;

$badges = $props['badges'];
if ($is_sold_out) {
  array_unshift($badges, ['label' => 'Sold out']);
}

$root_classes = class_names(
  'item-product flex w-full min-w-0 text-base text-body',
  $is_large ? 'gap-item' : 'gap-inset',
  $has_controls || $is_large ? 'items-start' : 'items-center',
  variant($variants, $props['variant']),
  $props['variant'] === 'plain' ? '' : ($is_large ? 'p-container' : 'p-inset'),
  $props['class']
);

$name_classes = class_names(
  'item-product-name text-pretty text-strong',
  $is_large ? 'text-card-title font-medium' : 'text-label'
);

$price_props = $props['price'] + [
  'size'  => $is_large ? 'lg' : 'md',
  'align' => $price_in_header ? 'end' : 'start',
  'tone'  => $is_sold_out ? 'muted' : 'strong',
  'class' => class_names('item-product-price', $price_in_header ? 'shrink-0' : ''),
];

$action_props = $props['action'] + ['variant' => 'secondary', 'size' => $is_large ? 'md' : 'sm'];
?>
<?php ob_start(); ?>
<?php if ($props['href'] !== ''): ?>
  <?php component('link', [
    'label'      => $props['name'],
    'href'       => $props['href'],
    'variant'    => 'standalone',
    'class'      => class_names(
      'item-product-link relative pointer-coarse:after:absolute pointer-coarse:after:-inset-y-3 pointer-coarse:after:inset-x-0',
      $props['link_attributes']['class'] ?? ''
    ),
    'attributes' => array_diff_key($props['link_attributes'], ['class' => '']),
  ]); ?>
<?php else: ?>
  <?= e($props['name']); ?>
<?php endif; ?>
<?php $name_html = ob_get_clean(); ?>

<?php // The margins make up for the empty space around the icon, so it lines up with the edge of the row. ?>
<?php $action_class = class_names(
  'item-product-action flex shrink-0',
  $action_on_side ? '' : 'ml-auto',
  !empty($action_props['icon_only']) && $action_props['variant'] === 'ghost' ? '-mr-1.5' : '',
  $action_on_top ? '-mt-1.5' : ''
); ?>
<?php $action_html = $has_action ? form_button_html($action_props, $props['form'], $action_class) : ''; ?>

<div class="<?= e($root_classes); ?>"<?= attributes(['id' => $props['id']] + $props['attributes']); ?>>
  <div class="<?= e(class_names('item-product-media shrink-0', variant($sizes, $props['size']))); ?>">
    <div class="<?= e(class_names(
      'item-product-media-frame relative grid aspect-square place-items-center overflow-hidden rounded-control bg-media overlay-border',
      $is_sold_out ? 'opacity-50' : ''
    )); ?>">
      <?php if ($props['image'] === ''): ?>
        <span class="item-product-placeholder text-muted"><?php component('icon', ['name' => 'image', 'size' => 'sm']); ?></span>
      <?php else: ?>
        <img
          class="<?= e(class_names('item-product-image absolute inset-0 size-full', variant($fits, $props['fit']))); ?>"
          src="<?= e($props['image']); ?>"
          alt="<?= e($props['alt']); ?>"
          loading="lazy"
          decoding="async"
        >
      <?php endif; ?>
    </div>
  </div>

  <div class="<?= e(class_names(
    'item-product-content grid min-w-0 flex-1 gap-related',
    $is_large ? 'sm:min-h-32 sm:content-between' : ''
  )); ?>">
    <div class="item-product-header flex items-start justify-between gap-item">
      <div class="item-product-heading grid min-w-0 justify-items-start gap-tight">
        <?php if ($props['label'] !== ''): ?>
          <p class="item-product-label text-hint text-muted"><?= e($props['label']); ?></p>
        <?php endif; ?>
        <?php if ($props['heading_level'] === 2): ?>
          <h2 class="<?= e($name_classes); ?>"><?= $name_html; ?></h2>
        <?php elseif ($props['heading_level'] === 3): ?>
          <h3 class="<?= e($name_classes); ?>"><?= $name_html; ?></h3>
        <?php elseif ($props['heading_level'] === 4): ?>
          <h4 class="<?= e($name_classes); ?>"><?= $name_html; ?></h4>
        <?php else: ?>
          <p class="<?= e($name_classes); ?>"><?= $name_html; ?></p>
        <?php endif; ?>
        <?php if ($props['detail'] !== ''): ?>
          <p class="item-product-detail text-hint text-muted"><?= e($props['detail']); ?></p>
        <?php endif; ?>
        <?php if ($badges !== []): ?>
          <div class="item-product-badges flex flex-wrap gap-tight">
            <?php foreach ($badges as $badge): ?>
              <?php // A neutral badge is as gray as the muted row, so there it takes the surface color. ?>
              <?php component('badge', ['class' => class_names(
                'item-product-badge',
                $props['variant'] === 'muted' && ($badge['variant'] ?? 'neutral') === 'neutral' ? 'bg-surface!' : '',
                $badge['class'] ?? ''
              )] + $badge); ?>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <?php if ($props['description'] !== ''): ?>
          <p class="item-product-description text-pretty"><?= e($props['description']); ?></p>
        <?php endif; ?>
        <?php if ($props['status'] !== []): ?>
          <p class="<?= e(class_names(
            'item-product-status flex items-center gap-tight text-sm font-medium',
            variant($statuses, $props['status']['variant'] ?? 'success')
          )); ?>">
            <?php component('icon', ['name' => $props['status']['icon'] ?? 'check', 'size' => 'sm']); ?>
            <?= e($props['status']['label']); ?>
          </p>
        <?php endif; ?>
        <?php if ($has_price && $price_in_heading): ?>
          <?php component('price', $price_props); ?>
        <?php endif; ?>
      </div>
      <?php if ($has_price && $price_in_header): ?>
        <?php component('price', $price_props); ?>
      <?php endif; ?>
      <?= $action_on_top ? $action_html : ''; ?>
    </div>
    <?php if ($has_footer): ?>
      <div class="item-product-footer flex flex-wrap items-center gap-x-item gap-y-related">
        <?php if ($has_controls): ?>
          <div class="item-product-controls min-w-0"><?= $props['controls']; ?></div>
        <?php endif; ?>
        <?php if ($has_price && $is_large): ?>
          <?php component('price', $price_props); ?>
        <?php endif; ?>
        <?= !$action_on_top ? $action_html : ''; ?>
      </div>
    <?php endif; ?>
  </div>
  <?= $action_on_side ? $action_html : ''; ?>
</div>
