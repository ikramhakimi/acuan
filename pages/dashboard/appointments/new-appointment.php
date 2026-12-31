<?php
/** Dialog with the form for a new appointment. Free times and the limits of each service come from appointments.js. */
$patient_options = array_map(fn ($patient) => $patient['name'], $appointment_data['patients']);
$service_options = array_map(
  fn ($service) => $service['name'] . ', ' . $service['minutes'] . ' min',
  $appointment_data['services']
);

ob_start();
?>
<div class="grid gap-group sm:grid-cols-2">
  <?php component('combobox', [
    'label'       => 'Patient',
    'name'        => 'patient',
    'id'          => 'appt-new-patient',
    'options'     => $patient_options,
    'placeholder' => 'Type a name',
    'empty'       => 'No patient with this name. Check the spelling.',
    'required'    => true,
    'attributes'  => ['autofocus' => true, 'data-error' => 'Choose a patient from the list.'],
  ]); ?>
  <?php component('select', [
    'label'       => 'Service',
    'name'        => 'service',
    'id'          => 'appt-new-service',
    'options'     => $service_options,
    'placeholder' => 'Choose a service',
    'hint'        => 'The service decides the clinician and the room.',
    'required'    => true,
    'attributes'  => ['data-error' => 'Choose a service.'],
  ]); ?>
  <?php component('input', [
    'label'      => 'Date',
    'name'       => 'date',
    'id'         => 'appt-new-date',
    'type'       => 'date',
    'hint'       => 'Monday to Saturday.',
    'required'   => true,
    'attributes' => ['min' => $appointment_data['today'], 'data-error' => 'Choose a date from today onward.'],
  ]); ?>
  <?php component('select', [
    'label'       => 'Time',
    'name'        => 'time',
    'id'          => 'appt-new-time',
    'placeholder' => 'Choose a time',
    'hint'        => 'Choose a service and a date first.',
    'required'    => true,
    'disabled'    => true,
    'attributes'  => ['data-error' => 'Choose a time.'],
  ]); ?>
  <?php component('radio', [
    'legend'  => 'Visit type',
    'name'    => 'visit_type',
    'id'      => 'appt-new-visit-type',
    'options' => ['in_person' => 'In person', 'video' => 'Video call'],
    'value'   => 'in_person',
    'hint'    => 'Consultations and follow-up visits can also be a video call.',
  ]); ?>
  <?php component('fieldset', [
    'legend'  => 'Reminders',
    'id'      => 'appt-new-reminders',
    'hint'    => 'Sent the day before, to the contact details on file.',
    'content' => component_html('checkbox', [
      'label'   => 'Text message',
      'name'    => 'reminders[]',
      'id'      => 'appt-new-reminders-text',
      'value'   => 'text',
      'checked' => true,
    ]) . component_html('checkbox', [
      'label' => 'Email',
      'name'  => 'reminders[]',
      'id'    => 'appt-new-reminders-email',
      'value' => 'email',
    ]),
  ]); ?>
  <?php component('textarea', [
    'label'      => 'Notes',
    'name'       => 'notes',
    'id'         => 'appt-new-notes',
    'rows'       => 3,
    'hint'       => 'Optional. Only staff can read this. 300 characters at most.',
    'class'      => 'sm:col-span-2',
    'attributes' => ['maxlength' => 300],
  ]); ?>
  <?php component('file-upload', [
    'label'     => 'Documents',
    'name'      => 'documents',
    'id'        => 'appt-new-documents',
    'accept'    => '.pdf,.jpg,.jpeg,.png',
    'max_files' => 3,
    'max_size'  => 5 * 1024 * 1024,
    'hint'      => 'Optional, such as a referral letter. Up to 3 files. PDF, JPG or PNG, 5 MB each.',
    'class'     => 'sm:col-span-2',
  ]); ?>
</div>
<?php
component('dialog', [
  'id'          => 'appt-new',
  'title'       => 'New appointment',
  'description' => 'Book a visit for someone who is already registered.',
  'size'        => 'lg',
  'content'     => component_html('form', [
    'content'    => ob_get_clean(),
    'attributes' => ['id' => 'appt-new-form', 'enctype' => 'multipart/form-data'],
  ]),
  'actions'     => [
    ['label' => 'Book Appointment', 'type' => 'submit', 'attributes' => ['form' => 'appt-new-form']],
    ['label' => 'Discard', 'variant' => 'secondary', 'class' => 'js-dialog-close js-appt-discard'],
  ],
]);
