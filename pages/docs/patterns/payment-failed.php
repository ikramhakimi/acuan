<?php ob_start(); ?>
<div class="grid gap-item">
  <?php component('alert', [
    'variant' => 'danger',
    'title'   => 'Your card was declined',
    'message' => 'You have not been charged. Try another card, or ask your bank why.',
  ]); ?>
  <?php component('radio', [
    'legend'  => 'Pay with',
    'name'    => 'pattern_payment_method',
    'variant' => 'card',
    'options' => [
      'card_0817' => ['label' => 'Card ending in 0817', 'description' => 'Expires 09/28'],
      'card_4242' => ['label' => 'Card ending in 4242', 'description' => 'Declined today at 10:42'],
      'transfer'  => ['label' => 'Bank transfer', 'description' => 'We ship when the money arrives'],
    ],
    'value'   => 'card_0817',
  ]); ?>
  <?php component('button', ['label' => 'Pay $102.00', 'icon' => 'lock', 'size' => 'lg']); ?>
</div>
<?= $pattern_card([
  'title'       => 'Payment',
  'description' => 'Four items, with free delivery.',
  'content'     => ob_get_clean(),
]); ?>
