<?php component('toast', [
  'toasts'  => [
    ['message' => 'Product hidden', 'variant' => 'success', 'action' => ['label' => 'Undo']],
    ['message' => 'Only 2 Round Stools left', 'variant' => 'warning'],
    ['title' => 'Payment failed', 'message' => 'The card was declined. Try another card.', 'variant' => 'danger'],
  ],
  'preview' => true,
]); ?>
