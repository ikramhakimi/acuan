<?php
// Message of an empty cart, in the drawer and on the cart page. Data: optional $cart_empty_level (2 or 3).
$cart_shop_action = ['label' => 'Browse Products', 'href' => url('shop'), 'class' => 'w-full max-w-narrow'];

// What an empty cart offers depends on the assessment: not sent, with the doctor, or reviewed.
$cart_empty_states = [
  'none'     => [
    'description' => 'Not sure what your hair needs? Answer 10 short questions and a doctor will review them for free.',
    'actions'     => [
      ['label' => 'Start Free Assessment', 'href' => url('assessment-quiz'), 'class' => 'w-full max-w-narrow js-assessment-start'],
      ['variant' => 'secondary'] + $cart_shop_action,
    ],
  ],
  'pending'  => [
    'description' => 'Your answers are with our doctor. Browse everyday care while you wait.',
    'actions'     => [
      $cart_shop_action,
      ['label' => 'View Assessment', 'variant' => 'secondary', 'href' => url('account'), 'class' => 'w-full max-w-narrow'],
    ],
  ],
  'reviewed' => [
    'description' => 'Our doctor has reviewed your answers and picked the products below.',
    'actions'     => [
      ['label' => 'View Assessment', 'href' => url('account'), 'class' => 'w-full max-w-narrow'],
      ['variant' => 'secondary'] + $cart_shop_action,
    ],
  ],
];
?>
<?php component('empty', $cart_empty_states[assessment_status()] + [
  'icon'          => 'shopping-bag',
  'title'         => 'Your cart is empty',
  'heading_level' => $cart_empty_level ?? 3,
  'class'         => '[&_.empty-actions]:w-full',
]); ?>
