<?php
/**
 * Progress of an order, in the header band of the cart, checkout, payment and confirmation pages.
 * Data: $order_step, the current step: cart, checkout, payment or complete. With complete, every step is done.
 */
$order_steps = [
  'cart'     => ['label' => 'Cart', 'href' => preview_order_url('cart')],
  'checkout' => ['label' => 'Checkout', 'href' => preview_order_url('checkout')],
  'payment'  => ['label' => 'Payment', 'href' => url('checkout/payment')],
];

$step_names   = array_keys($order_steps);
$is_complete  = $order_step === 'complete';
$step_current = $is_complete ? count($order_steps) : array_search($order_step, $step_names, true);
$step_classes = [
  'done'    => 'border-transparent bg-inverse text-on-inverse',
  'current' => 'border-primary text-primary',
  'next'    => 'border-field text-muted',
];
?>
<nav class="order-steps" aria-label="Order progress">
  <ol class="flex flex-wrap items-center gap-x-item gap-y-related" role="list">
    <?php foreach (array_values($order_steps) as $index => $step): ?>
      <?php $step_status = $index < $step_current ? 'done' : ($index === $step_current ? 'current' : 'next'); ?>
      <li class="flex items-center gap-related"<?= attributes(['aria-current' => $step_status === 'current' ? 'step' : '']); ?>>
        <span class="<?= e(class_names('grid size-6 place-items-center rounded-full border text-xs font-medium', $step_classes[$step_status])); ?>" aria-hidden="true">
          <?php if ($step_status === 'done'): ?>
            <?php component('icon', ['name' => 'check', 'size' => 'sm']); ?>
          <?php else: ?>
            <?= $index + 1; ?>
          <?php endif; ?>
        </span>
        <?php // Once the order is placed there is nothing to go back to. ?>
        <?php if ($step_status === 'done' && !$is_complete): ?>
          <?php component('link', ['label' => $step['label'], 'href' => $step['href'], 'variant' => 'standalone']); ?>
        <?php else: ?>
          <span class="<?= ['done' => '', 'current' => 'font-medium text-strong', 'next' => 'text-muted'][$step_status]; ?>"><?= e($step['label']); ?></span>
        <?php endif; ?>
        <?php if ($step_status === 'done'): ?>
          <span class="sr-only">(done)</span>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ol>
</nav>
