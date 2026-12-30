<?php
/** Showcase scene: a settings form with most kinds of field. Sample data only. */
$time_zones = [];
foreach (DateTimeZone::listIdentifiers() as $zone) {
  // "Asia/Kuala_Lumpur" becomes "Kuala Lumpur, Asia".
  $time_zones[$zone] = implode(', ', array_reverse(explode('/', str_replace('_', ' ', $zone))));
}
asort($time_zones);

$format_fields = component_html('select', [
  'label'   => 'Date format',
  'name'    => 'showcase_date_format',
  'options' => ['short' => '31/12/2026', 'long' => '31 December 2026', 'iso' => '2026-12-31'],
  'value'   => 'long',
]) . component_html('input', [
  'label'      => 'Currency code',
  'name'       => 'showcase_currency',
  'value'      => 'MYR',
  'hint'       => 'Three letters, such as MYR or USD.',
  'required'   => true,
  'class'      => 'max-w-48',
  'attributes' => [
    'autocomplete' => 'off',
    'pattern'      => '[A-Z]{3}',
    'maxlength'    => 3,
    'data-error'   => 'Enter a currency code of three capital letters.',
  ],
]);

$setting_groups = [
  [
    'title'       => 'Profile',
    'description' => 'What other members see.',
    'fields'      => [
      'input'       => [
        'label'      => 'Workspace name',
        'name'       => 'showcase_workspace',
        'value'      => 'Example workspace',
        'required'   => true,
        'attributes' => ['autocomplete' => 'off', 'data-error' => 'Enter a workspace name.'],
      ],
      'input-group' => [
        'label'      => 'Web address',
        'name'       => 'showcase_address',
        'value'      => 'example-workspace',
        'start'      => [['text' => 'example.com/']],
        'attributes' => ['autocomplete' => 'off'],
      ],
      'textarea'    => [
        'label' => 'About',
        'name'  => 'showcase_about',
        'rows'  => 3,
        'hint'  => 'One or two sentences are enough.',
      ],
      'file-upload' => [
        'label'  => 'Logo',
        'name'   => 'showcase_logo',
        'accept' => 'image/jpeg,image/png',
        'icon'   => 'image',
        'hint'   => 'JPG or PNG.',
      ],
    ],
  ],
  [
    'title'       => 'Preferences',
    'description' => 'Used for dates, reports and new projects.',
    'fields'      => [
      'combobox'     => [
        'label'      => 'Time zone',
        'name'       => 'showcase_zone',
        'options'    => $time_zones,
        'value'      => 'Asia/Kuala_Lumpur',
        'required'   => true,
        'attributes' => ['data-error' => 'Choose a time zone.'],
      ],
      'select'       => [
        'label'   => 'Week starts on',
        'name'    => 'showcase_week',
        'options' => ['monday' => 'Monday', 'saturday' => 'Saturday', 'sunday' => 'Sunday'],
        'value'   => 'monday',
      ],
      'collapse'     => [
        'id'      => 'showcase-formats',
        'trigger' => ['label' => 'Date and Number Formats'],
        'content' => $format_fields,
      ],
      'radio'        => [
        'legend'  => 'Plan',
        'name'    => 'showcase_plan',
        'variant' => 'card',
        'options' => [
          'team'     => ['label' => 'Team', 'description' => 'Up to 20 members.'],
          'business' => ['label' => 'Business', 'description' => 'Unlimited members and priority support.'],
        ],
        'value'   => 'team',
      ],
      'input-number' => [
        'label' => 'Members',
        'name'  => 'showcase_members',
        'value' => 8,
        'min'   => 1,
        'max'   => 20,
        'class' => 'max-w-48',
      ],
      'slider'       => [
        'label' => 'Storage alert',
        'name'  => 'showcase_storage',
        'value' => 80,
        'unit'  => '%',
        'hint'  => 'We email you when storage reaches this level.',
      ],
    ],
  ],
  [
    'title'       => 'Notifications',
    'description' => 'Sent to alex@example.com.',
    'fields'      => [
      'switch'   => [
        'label'   => 'Email updates',
        'name'    => 'showcase_updates',
        'hint'    => 'One email when something changes.',
        'checked' => true,
      ],
      'checkbox' => ['label' => 'Send me a weekly summary', 'name' => 'showcase_summary', 'checked' => true],
    ],
  ],
];
?>
<?php ob_start(); ?>
<div class="grid gap-section">
  <?php foreach ($setting_groups as $group): ?>
    <div class="grid gap-item lg:grid-cols-3">
      <div class="grid content-start gap-tight">
        <h4 class="text-lg font-semibold text-strong"><?= e($group['title']); ?></h4>
        <p><?= e($group['description']); ?></p>
      </div>
      <div class="grid min-w-0 gap-group lg:col-span-2">
        <?php foreach ($group['fields'] as $name => $field): ?>
          <?php component($name, $field); ?>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php $settings_fields = ob_get_clean(); ?>

<div class="mx-auto grid max-w-content gap-group p-container-lg">
  <h3 class="text-lg font-semibold text-strong">Workspace settings</h3>
  <?php component('alert', [
    'title'       => 'Your trial ends in 5 days',
    'message'     => 'Choose a plan to keep your projects.',
    'variant'     => 'warning',
    'dismissible' => true,
  ]); ?>
  <?php component('form', [
    'method'  => 'get',
    'action'  => url('docs/showcase') . '#settings',
    'content' => $settings_fields,
    'actions' => [
      ['label' => 'Save Changes', 'type' => 'submit'],
      ['label' => 'Reset', 'type' => 'reset', 'variant' => 'secondary'],
    ],
  ]); ?>
</div>
