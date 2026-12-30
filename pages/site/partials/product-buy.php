<?php
/**
 * Buy column of the product page: name, rating, price, pack size, quantity, Add to Cart with short assurances, and benefits.
 * product.js shows the sticky bar while .js-product-buy is out of view, and handles Share.
 * Data: $product, $details, $reviews, $rating (average), $shop, $rx_state, $can_buy, $whatsapp_href and $mark_classes.
 */
$review_count  = count($reviews);
$sizes         = product_sizes($product);
$has_low_stock = $can_buy && $product['stock'] <= $shop['low_stock'];

$buy_rx = rx_attributes($product, false, $rx_state);
if ($buy_rx !== []) {
  $buy_copy = rx_dialog_copy($product, $rx_state);
  $is_start = $rx_state === 'start';
  $buy_href = $is_start ? $buy_rx['data-rx-assessment'] : preview_account_url(assessment_url(own_assessment_number()));
}

// Short promises below the button. The full terms are in Delivery and returns: keep both in step.
$assurances = [
  ['icon' => 'refresh-cw', 'label' => '14-day unopened returns'],
  ['icon' => 'lock', 'label' => 'Secure checkout'],
];
?>
<div class="product-buy grid gap-group">
  <div class="product-heading grid gap-inset">
    <div class="flex min-h-control-md items-center justify-between gap-item">
      <div class="flex items-center gap-related">
        <p class="product-category"><?= e($product['category']); ?></p>
        <?php if ($product['prescription']): ?>
          <?php include __DIR__ . '/prescription-label.php'; ?>
        <?php endif; ?>
      </div>
      <div class="product-share flex items-center gap-inset noscript:hidden">
        <p class="text-sm js-product-share-status" role="status"></p>
        <?php component('button', [
          'label'   => 'Share',
          'variant' => 'secondary',
          'size'    => 'sm',
          'icon'    => 'share-2',
          'class'   => 'js-product-share',
        ]); ?>
      </div>
    </div>
    <h1 class="product-name text-4xl font-display font-semibold text-pretty text-strong lg:text-5xl"><?= e($product['name']); ?></h1>
    <?php if ($review_count > 0): ?>
      <a
        class="hidden! product-rating flex w-fit items-center gap-related rounded-item underline-offset-4 outline-ring hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 pointer-coarse:py-related"
        href="#reviews"
      >
        <span class="text-strong" aria-hidden="true">
          <?php
          $star_rating = (int) round($rating);
          include __DIR__ . '/rating-stars.php';
          ?>
        </span>
        <span class="font-semibold text-strong"><?= e(number_format($rating, 1)); ?><span class="sr-only"> out of 5</span></span>
        <span><?= $review_count; ?> <?= $review_count === 1 ? 'review' : 'reviews'; ?></span>
      </a>
    <?php endif; ?>
    <p class="product-introduction leading-6 text-pretty"><?= e($details['introduction'] ?? $product['summary']); ?></p>
  </div>

  <?php include __DIR__ . '/product-price.php'; ?>

  <?php if (count($sizes) > 1): ?>
    <?php // Each size is its own product, so a choice is a link to that page. ?>
    <nav class="product-sizes grid gap-related" aria-labelledby="product-sizes-title">
      <p class="font-medium text-strong" id="product-sizes-title">Pack size</p>
      <ul class="grid grid-cols-2 gap-inset">
        <?php foreach ($sizes as $size): ?>
          <?php
          $is_current   = $size['id'] === $product['id'];
          $size_classes = class_names(
            'product-size grid rounded-container border p-inset text-strong outline-ring',
            'focus-visible:outline-2 focus-visible:outline-offset-2',
            $is_current ? 'border-primary bg-selected' : 'border-field bg-surface hover:bg-hover active:bg-pressed'
          );
          ?>
          <li>
            <a
              class="<?= e($size_classes); ?>"
              href="<?= e(product_url($size['id'])); ?>"
              <?= attributes(['aria-current' => $is_current ? 'page' : '']); ?>
            >
              <span class="font-medium"><?= e($size['size']); ?></span>
              <span class="text-sm tabular-nums"><?= e(site_price($size['price'])); ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
  <?php endif; ?>

  <?php if ($rx_state === 'recommended'): ?>
    <div class="product-prescription grid gap-item">
      <?php component('status', ['label' => 'Recommended for You', 'variant' => 'success']); ?>
      <?php if ($can_buy): ?>
        <p>You can order one pack at a time.</p>
      <?php else: ?>
        <?php if (rx_ordered($product)): ?>
          <p>You have ordered your pack. Your doctor checks in with you before the next one.</p>
        <?php else: ?>
          <p>Our doctor says this product suits you.</p>
        <?php endif; ?>
        <?php component('button', [
          'label' => 'See Care Plan',
          'href'  => preview_account_url(assessment_url(own_assessment_number())),
          'size'  => 'lg',
          'class' => 'w-full',
        ]); ?>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <?php if ($can_buy): ?>
    <form class="product-form grid gap-item js-cart-form" id="product-form" method="post" action="<?= e(url('cart')); ?>">
      <input type="hidden" name="action" value="add">
      <input type="hidden" name="id" value="<?= e($product['id']); ?>">
      <?php if ($has_low_stock): ?>
        <?php component('status', ['label' => 'Only ' . $product['stock'] . ' left', 'variant' => 'warning']); ?>
      <?php endif; ?>
      <div class="product-actions flex items-end gap-inset js-product-buy">
        <?php if (!$product['prescription']): ?>
          <?php component('input-number', [
            'label' => 'Quantity',
            'name'  => 'quantity',
            'id'    => 'product-quantity',
            'value' => '1',
            'min'   => 1,
            'max'   => $product['stock'],
            // The side space of the (-) and (+) buttons matches the 7px above and below them inside the 44px box.
            'class' => class_names(
              'max-w-36 [&_.input-group-box]:h-control-lg',
              'pointer-fine:[&_.input-group-start]:pl-[calc((var(--spacing-control-lg)-var(--spacing-control-sm)-2px)/2)]',
              'pointer-fine:[&_.input-group-end]:pr-[calc((var(--spacing-control-lg)-var(--spacing-control-sm)-2px)/2)]'
            ),
          ]); ?>
        <?php endif; ?>
        <?php component('button', [
          'label' => 'Add to Cart',
          'type'  => 'submit',
          'size'  => 'lg',
          'class' => 'min-w-0 flex-1',
        ]); ?>
      </div>
      <p class="product-form-error text-sm text-danger js-cart-form-error" role="alert" hidden></p>
      <ul class="product-form-assurances flex flex-wrap gap-x-item gap-y-related text-sm font-medium text-strong">
        <?php foreach ($assurances as $assurance): ?>
          <li class="flex items-center gap-related">
            <?php component('icon', ['name' => $assurance['icon'], 'size' => 'sm']); ?>
            <?= e($assurance['label']); ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </form>
  <?php elseif ($buy_rx !== []): ?>
    <div class="product-prescription grid gap-item"<?= attributes($buy_rx); ?>>
      <p><?= e($buy_copy['text']); ?></p>
      <?php component('button', [
        'label'      => $is_start ? "See If I'm Eligible" : $buy_copy['label'],
        'href'       => $buy_href,
        'size'       => 'lg',
        'variant'    => $rx_state === 'review' ? 'secondary' : 'primary',
        'class'      => class_names('w-full', $is_start ? 'js-assessment-start' : '', 'js-rx-open'),
        'attributes' => ['aria-haspopup' => 'dialog'],
      ]); ?>
    </div>
  <?php elseif ($rx_state !== 'recommended'): ?>
    <div class="product-sold-out grid gap-item">
      <?php component('status', ['label' => 'Sold out', 'variant' => 'neutral']); ?>
      <p>This product is not available right now. Message us and we will tell you when it is back.</p>
      <?php component('button', [
        'label'      => 'Ask on WhatsApp',
        'variant'    => 'secondary',
        'href'       => $whatsapp_href,
        'icon'       => 'message-square',
        'class'      => 'w-full pointer-coarse:h-control-lg',
        'attributes' => ['target' => '_blank', 'rel' => 'noopener', 'aria-label' => 'Ask on WhatsApp (opens in a new tab)'],
      ]); ?>
    </div>
  <?php endif; ?>

  <?php if (!empty($details['benefits'])): ?>
    <div class="product-benefits grid gap-inset border-t border-border pt-group">
      <h2 class="text-lg font-semibold text-strong">Key Benefits</h2>
      <ul class="grid gap-row-y-sm leading-6">
        <?php foreach ($details['benefits'] as $benefit): ?>
          <li class="group/benefit flex gap-inset">
            <?php // The circle lines up with the title above. Its ring sits just outside the column. ?>
            <?php component('icon', [
              'name'  => 'check',
              'size'  => 'sm',
              'class' => class_names($mark_classes, 'mt-1 bg-success ring-success/15'),
            ]); ?>
            <span class="min-w-0 flex-1 border-b border-dashed border-field pb-row-y-sm group-last/benefit:border-b-0 group-last/benefit:pb-0">
              <?= e($benefit); ?>
            </span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
</div>
