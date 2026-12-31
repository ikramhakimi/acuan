<?php
/** Drawer with one appointment. appointments.js fills every element with data-field, the timeline and the lists. */
$detail_labels = [
  'when'       => 'Date and time',
  'service'    => 'Service',
  'clinician'  => 'Clinician',
  'room'       => 'Room',
  'visit_type' => 'Visit type',
  'phone'      => 'Phone',
  'reminders'  => 'Reminders',
  'files'      => 'Files',
  'reason'     => 'Reason',
];

$detail_items = [];
foreach ($detail_labels as $field => $detail_label) {
  $detail_items[] = [
    'label'   => $detail_label,
    'content' => '<span class="tabular-nums js-appt-field" data-field="' . e($field) . '"></span>',
  ];
}

$group_title = 'text-base font-semibold text-strong';

$detail_actions = [];
foreach (array_unique($appointment_steps) as $step_status => $step_label) {
  $detail_actions[] = [
    'label'      => $step_label,
    'class'      => 'js-appt-next',
    'attributes' => ['data-label' => $step_label],
  ];
}
$detail_actions[] = [
  'label'      => 'Cancel Appointment',
  'variant'    => 'secondary',
  'class'      => 'js-dialog-open js-appt-cancel',
  'attributes' => ['aria-haspopup' => 'dialog', 'data-dialog' => 'appt-cancel'],
];
$detail_actions[] = [
  'label'      => 'Book Again',
  'variant'    => 'secondary',
  'class'      => 'js-dialog-open js-appt-new js-appt-rebook',
  'attributes' => ['aria-haspopup' => 'dialog', 'data-dialog' => 'appt-new'],
];

ob_start();
?>
<div class="appt-details grid gap-group">
  <div class="flex items-center gap-inset">
    <span class="js-appt-avatar"></span>
    <span class="js-appt-badge"></span>
  </div>
  <section class="grid gap-inset" aria-labelledby="appt-details-visit">
    <h3 class="<?= e($group_title); ?>" id="appt-details-visit">Visit</h3>
    <?php component('data-list', ['items' => $detail_items]); ?>
  </section>
  <section class="grid gap-inset" aria-labelledby="appt-details-timeline">
    <h3 class="<?= e($group_title); ?>" id="appt-details-timeline">Timeline</h3>
    <ol class="js-appt-timeline" role="list"></ol>
  </section>
  <section class="grid gap-inset" aria-labelledby="appt-details-preparation">
    <h3 class="<?= e($group_title); ?>" id="appt-details-preparation">How to prepare</h3>
    <ol class="grid list-decimal gap-related pl-indent-list js-appt-preparation"></ol>
  </section>
  <section class="grid gap-inset" aria-labelledby="appt-details-notes">
    <h3 class="<?= e($group_title); ?>" id="appt-details-notes">Notes for the front desk</h3>
    <ul class="grid list-square gap-related pl-indent-list js-appt-notes"></ul>
  </section>
</div>
<?php
component('drawer', [
  'id'          => 'appt-details',
  'title'       => 'Appointment',
  'description' => 'Details',
  'size'        => 'md',
  'content'     => ob_get_clean(),
  'actions'     => $detail_actions,
  'class'       => 'js-appt-details-drawer',
]);
