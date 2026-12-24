<?php
$page_title   = 'Example form';
$page_current = 'dashboard/example-form';

$text_fields = [
  [
    'label'      => 'Full name',
    'name'       => 'full_name',
    'required'   => true,
    'attributes' => ['autocomplete' => 'off', 'data-error' => 'Enter the full name.'],
  ],
  [
    'label'      => 'Phone number',
    'name'       => 'phone',
    'type'       => 'tel',
    'required'   => true,
    'attributes' => ['autocomplete' => 'off', 'data-error' => 'Enter a phone number.'],
  ],
  ['label' => 'Preferred date', 'name' => 'preferred_date', 'type' => 'date'],
];

$page_header = [
  'title'       => 'Example form',
  'description' => 'Sample fields that show a wide form. Nothing is saved.',
];
?>
<?php include APP_ROOT . '/layouts/partials/dashboard/page-header.php'; ?>

<?php ob_start(); ?>
<div class="grid gap-group sm:grid-cols-2">
  <?php foreach ($text_fields as $field): ?>
    <?php component('input', $field); ?>
  <?php endforeach; ?>
  <?php component('select', [
    'label'       => 'Preferred time',
    'name'        => 'preferred_time',
    'placeholder' => 'Choose a time',
    'options'     => ['morning' => 'Morning', 'afternoon' => 'Afternoon'],
    'required'    => true,
    'attributes'  => ['data-error' => 'Choose a preferred time.'],
  ]); ?>
  <?php component('radio', [
    'legend'  => 'Contact by',
    'name'    => 'contact_by',
    'options' => ['phone' => 'Phone', 'email' => 'Email'],
    'value'   => 'phone',
  ]); ?>
  <?php component('textarea', [
    'label' => 'Notes',
    'name'  => 'notes',
    'hint'  => 'Optional.',
    'class' => 'sm:col-span-2',
  ]); ?>
</div>
<?php $fields = ob_get_clean(); ?>
<div class="dashboard-form mt-section max-w-content rounded-container border border-border bg-surface p-container-lg">
  <?php component('form', [
    'method'  => 'get',
    'content' => $fields,
    'actions' => [
      ['label' => 'Save changes', 'type' => 'submit'],
      ['label' => 'Cancel', 'variant' => 'secondary', 'href' => url('dashboard')],
    ],
  ]); ?>
</div>
