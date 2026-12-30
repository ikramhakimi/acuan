<?php
/**
 * A set to swap to, with its products and which of them are in the cart. In the drawer. The cart page has set-steps.php.
 * Data: $suggest_offer (from cart_set_offer()). Prints nothing when it is null.
 */
if ($suggest_offer !== null) {
  $suggest_set    = $suggest_offer['set'];
  $suggest_extra  = $suggest_offer['extra'];
  $suggest_labels = [];

  foreach ($suggest_offer['items'] as $suggest_item) {
    if (in_array($suggest_item['id'], $suggest_offer['owned'], true)) {
      $suggest_labels[] = '1 ' . $suggest_item['name'];
    }
  }

  $suggest_last  = array_pop($suggest_labels);
  $suggest_swap  = $suggest_labels === [] ? $suggest_last : implode(', ', $suggest_labels) . ' and ' . $suggest_last;
  $suggest_price = site_price(abs($suggest_extra)) . ($suggest_extra < 0 ? ' less' : ' more');
}
?>
<?php if ($suggest_offer !== null): ?>
  <?php ob_start(); ?>
  <div class="cart-set grid gap-item">
    <div class="cart-set-header flex items-start justify-between gap-item">
      <?php component('link', [
        'label' => $suggest_set['name'],
        'href'  => product_url($suggest_set['id']),
        'class' => 'font-medium text-strong',
      ]); ?>
      <p class="flex shrink-0 flex-wrap items-baseline justify-end gap-x-related tabular-nums">
        <?php if ($suggest_offer['saving'] > 0): ?>
          <s class="text-sm">
            <span class="sr-only">Bought separately </span><?= e(site_price($suggest_set['price'] + $suggest_offer['saving'])); ?>
          </s>
        <?php endif; ?>
        <span class="font-medium text-strong"><?= e(site_price($suggest_set['price'])); ?></span>
      </p>
    </div>
    <ul class="cart-set-items grid gap-related" role="list">
      <?php foreach ($suggest_offer['items'] as $suggest_item): ?>
        <li class="cart-set-item flex items-center gap-inset">
          <div class="w-12 shrink-0 rounded-container overlay-border">
            <?php component('image', [
              'src'   => asset(product_photo($suggest_item['id'])),
              'ratio' => 'square',
            ]); ?>
          </div>
          <div class="grid min-w-0 flex-1">
            <p class="font-medium text-strong"><?= e($suggest_item['name']); ?></p>
            <?php if (in_array($suggest_item['id'], $suggest_offer['owned'], true)): ?>
              <p class="flex items-center gap-tight text-sm font-medium text-success">
                <?php component('icon', ['name' => 'check', 'size' => 'sm']); ?>
                In your cart
              </p>
            <?php else: ?>
              <p class="text-sm tabular-nums"><?= e(site_price($suggest_item['price'])); ?> on its own</p>
            <?php endif; ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <?php $suggest_panel = ob_get_clean(); ?>
  <?php ob_start(); ?>
  <p id="cart-set-note">
    Replaces <?= e($suggest_swap); ?> in your cart.
    <?php if (abs($suggest_extra) >= 0.01): ?>
      You pay <strong class="font-medium whitespace-nowrap text-on-ink tabular-nums"><?= e($suggest_price); ?></strong>.
    <?php endif; ?>
  </p>
  <?php $suggest_note = ob_get_clean(); ?>
  <?php // The same gap as between the products above, so the set reads as part of that group. ?>
  <form class="cart-suggestions mt-related js-cart-form" method="post" action="<?= e(url('cart')); ?>">
    <?php include __DIR__ . '/cart-view.php'; ?>
    <input type="hidden" name="action" value="swap">
    <input type="hidden" name="id" value="<?= e($suggest_set['id']); ?>">
    <?php
    // A dark frame around a white panel. The title is one size smaller than the drawer title above it.
    // The footer gets as much space under the button as beside it: p-container, on top of the p-tight of the frame.
    $suggest_frame_classes = class_names(
      '[&.frame]:border-transparent [&.frame]:bg-ink [&_.frame-panel]:border-transparent',
      '[&_.frame-title]:text-base [&_.frame-title]:text-on-ink [&_.frame-footer-content]:text-on-ink-body',
      '[&_.frame-footer]:pb-container [&_.frame-footer]:[--color-ring:var(--text-color-on-ink)]',
      '[&_.frame-actions]:w-full'
    );
    ?>
    <?php component('frame', [
      'title'         => $suggest_offer['title'],
      'heading_level' => 3,
      'header_action' => $suggest_offer['saving'] > 0
        ? component_html('badge', ['label' => 'Save ' . site_price($suggest_offer['saving']), 'variant' => 'success'])
        : '',
      'panels'        => [['content' => $suggest_panel]],
      'footer'        => $suggest_note,
      'actions'       => [
        [
          'label'      => 'Swap to Set',
          'type'       => 'submit',
          'variant'    => 'secondary',
          'class'      => 'w-full',
          'attributes' => ['id' => 'cart-swap-' . $suggest_set['id'], 'aria-describedby' => 'cart-set-note'],
        ],
      ],
      'class'         => $suggest_frame_classes,
    ]); ?>
  </form>
<?php endif; ?>
