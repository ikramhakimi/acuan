<?php
$cities = [
  'Amsterdam', 'Auckland', 'Bangkok', 'Barcelona', 'Berlin', 'Copenhagen', 'Dublin', 'Hong Kong', 'Jakarta',
  'Kuala Lumpur', 'Lisbon', 'London', 'Manila', 'Melbourne', 'Milan', 'New York', 'Oslo', 'Paris', 'Seoul',
  'Singapore', 'Stockholm', 'Sydney', 'Taipei', 'Tokyo', 'Toronto', 'Vancouver', 'Vienna', 'Zurich',
];
?>
<?php ob_start(); ?>
<?php component('input', [
  'label'      => 'Full name',
  'name'       => 'pattern_address_name',
  'value'      => 'Salmah Idris',
  'required'   => true,
  'attributes' => ['data-error' => 'Enter your full name.', 'autocomplete' => 'off'],
]); ?>
<?php component('input', [
  'label'      => 'Street and number',
  'name'       => 'pattern_address_street',
  'value'      => '18 Garden Row',
  'hint'       => 'Add the floor or the flat, if there is one.',
  'required'   => true,
  'attributes' => ['data-error' => 'Enter your street and number.', 'autocomplete' => 'off'],
]); ?>
<div class="grid gap-group sm:grid-cols-2 sm:gap-item">
  <?php component('combobox', [
    'label'       => 'City',
    'name'        => 'pattern_address_city',
    'options'     => array_combine($cities, $cities),
    'placeholder' => 'Search for a city',
    'empty'       => 'We do not deliver there yet.',
    'required'    => true,
    'attributes'  => ['data-error' => 'Choose a city from the list.'],
  ]); ?>
  <?php component('input', [
    'label'      => 'Postcode',
    'name'       => 'pattern_address_postcode',
    'required'   => true,
    'attributes' => ['data-error' => 'Enter your postcode.', 'autocomplete' => 'off'],
  ]); ?>
</div>
<?php $address_fields = ob_get_clean(); ?>
<?php ob_start(); ?>
<?php component('checkbox', ['label' => 'Leave it with a neighbor', 'name' => 'pattern_address_neighbor', 'checked' => true]); ?>
<?php component('checkbox', ['label' => 'Leave it in a safe place', 'name' => 'pattern_address_safe_place']); ?>
<?php component('checkbox', ['label' => 'Call me first', 'name' => 'pattern_address_call']); ?>
<?php $absent_fields = ob_get_clean(); ?>
<?php ob_start(); ?>
<?php component('field-group', ['content' => $address_fields]); ?>
<?php component('fieldset', [
  'legend'  => 'If nobody is home',
  'id'      => 'pattern-address-absent',
  'content' => $absent_fields,
  'hint'    => 'Choose any that suit you.',
]); ?>
<?php $form_fields = ob_get_clean(); ?>
<?php // Nothing is saved. A complete form reloads the wall and comes back to this card. ?>
<?= $pattern_card([
  'title'       => 'Delivery address',
  'description' => 'Step 2 of 3. Next, you choose how to pay.',
  'content'     => component_html('form', [
    'action'  => '#checkout-address-pattern',
    'method'  => 'get',
    'content' => $form_fields,
    'actions' => [
      ['label' => 'Continue to Payment', 'type' => 'submit'],
      ['label' => 'Back to Cart', 'variant' => 'ghost'],
    ],
  ]),
]); ?>
