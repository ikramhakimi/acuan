<?php
/**
 * Products that go together, in order of use, beside a picture with the offer of a set.
 * On the page of a set it lists the products in that set.
 * Data: $product, $routine (records in order), $set (record of a set to offer, or null), $set_products,
 *       and $products (all records).
 */
$is_set     = $set_products !== [];
$offer      = $is_set ? $product : $set;
$offer_cost = $offer === null ? 0 : array_sum(array_map(fn (string $id): float => $products[$id]['price'] ?? 0, $offer['items']));
$saving     = $offer === null ? 0 : $offer_cost - $offer['price'];
?>
<section class="product-routine py-page-y md:mx-inset md:rounded-container-lg" aria-labelledby="product-routine-title">
  <div class="mx-auto grid w-full max-w-page gap-section px-gutter">
    <div class="grid gap-item sm:justify-items-center sm:text-center">
      <p class="text-xs text-muted uppercase"><?= $is_set ? 'In this set' : 'Works well with'; ?></p>
      <h2 class="max-w-reading text-3xl font-semibold tracking-tight text-balance text-strong lg:text-4xl" id="product-routine-title">
        <?= $is_set ? 'How the set fits together' : 'Complete your routine'; ?>
      </h2>
    </div>
    <div class="grid gap-inset lg:grid-cols-2">
      <?php // Sample photo: replace with a real one before launch. ?>
      <div class="product-routine-offer relative flex min-h-100 flex-col justify-end overflow-hidden rounded-container bg-muted p-inset">
        <img
          class="absolute inset-0 size-full object-cover"
          src="<?= e(asset(product_photo($offer['id'] ?? $product['id']))); ?>"
          alt=""
          loading="lazy"
          decoding="async"
        >
        <?php if ($offer !== null): ?>
          <div class="relative flex flex-wrap items-center justify-between gap-item rounded-container bg-surface p-container">
            <div class="grid min-w-0">
              <h3 class="text-lg font-semibold text-strong"><?= e($offer['name']); ?></h3>
              <p class="flex flex-wrap items-baseline gap-x-related">
                <span class="font-medium text-strong tabular-nums"><?= e(site_price($offer['price'])); ?></span>
                <?php if ($saving > 0): ?>
                  <s class="tabular-nums"><span class="sr-only">Bought separately </span><?= e(site_price($offer_cost)); ?></s>
                  <span class="font-medium text-success tabular-nums">Save <?= e(site_price($saving)); ?></span>
                <?php endif; ?>
              </p>
            </div>
            <div class="flex flex-wrap gap-related">
              <?php if (!$is_set): ?>
                <?php component('button', ['label' => 'View Set', 'variant' => 'secondary', 'href' => product_url($offer['id'])]); ?>
              <?php endif; ?>
              <?php if (can_add_to_cart($offer)): ?>
                <form class="js-cart-form" method="post" action="<?= e(url('cart')); ?>">
                  <input type="hidden" name="action" value="add">
                  <input type="hidden" name="id" value="<?= e($offer['id']); ?>">
                  <?php component('button', ['label' => 'Add Set to Cart', 'type' => 'submit', 'variant' => 'dark']); ?>
                </form>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
      <ol class="product-routine-steps grid gap-inset" role="list">
        <?php foreach ($routine as $index => $item): ?>
          <?php
          $is_current = $item['id'] === $product['id'];
          ?>
          <li class="product-routine-step flex items-center gap-item rounded-container border p-inset <?= $is_current ? 'border-primary' : 'border-border'; ?>">
            <div class="w-24 shrink-0 sm:w-28">
              <?php component('image', ['src' => asset(product_photo($item['id'])), 'ratio' => 'square']); ?>
            </div>
            <div class="flex min-w-0 flex-1 flex-wrap items-center justify-between gap-x-item gap-y-inset">
              <div class="grid min-w-0">
                <p class="text-xs">Step <?= $index + 1; ?><?= empty($item['step']) ? '' : ' · ' . e($item['step']); ?></p>
                <h3 class="text-lg font-semibold text-strong">
                  <?php if ($is_current): ?>
                    <?= e($item['name']); ?>
                  <?php else: ?>
                    <?php component('link', ['label' => $item['name'], 'href' => product_url($item['id']), 'variant' => 'standalone']); ?>
                  <?php endif; ?>
                </h3>
                <p class="flex flex-wrap items-baseline gap-x-related tabular-nums">
                  <?= e(site_price($item['price'])); ?>
                  <?php if (!empty($item['regular_price'])): ?>
                    <s class="text-xs"><span class="sr-only">Regular price </span><?= e(site_price($item['regular_price'])); ?></s>
                  <?php endif; ?>
                </p>
              </div>
              <?php if ($is_current): ?>
                <?php component('badge', ['label' => 'Viewing now']); ?>
              <?php elseif ($item['prescription']): ?>
                <?php include __DIR__ . '/prescription-label.php'; ?>
              <?php elseif ($item['stock'] < 1): ?>
                <?php component('badge', ['label' => 'Sold out']); ?>
              <?php else: ?>
                <form class="js-cart-form" method="post" action="<?= e(url('cart')); ?>">
                  <input type="hidden" name="action" value="add">
                  <input type="hidden" name="id" value="<?= e($item['id']); ?>">
                  <?php component('button', [
                    'label'      => 'Add to Cart',
                    'type'       => 'submit',
                    'variant'    => 'secondary',
                    'attributes' => ['aria-label' => 'Add to Cart: ' . $item['name']],
                  ]); ?>
                </form>
              <?php endif; ?>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>
