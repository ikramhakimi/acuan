<?php
/** Confirmation before an appointment is cancelled. appointments.js writes who and when in the description. */
ob_start();
component('radio', [
  'legend'     => 'Why is it cancelled?',
  'name'       => 'reason',
  'id'         => 'appt-cancel-reason',
  'options'    => [
    'Patient asked to cancel'    => 'Patient asked to cancel',
    'Clinician is not available' => 'Clinician is not available',
    'Booked by mistake'          => 'Booked by mistake',
    'other'                      => 'Another reason',
  ],
  'required'   => true,
  'attributes' => ['data-error' => 'Choose a reason.'],
]);
component('input', [
  'label'      => 'Describe the reason',
  'name'       => 'reason_text',
  'id'         => 'appt-cancel-text',
  'hint'       => 'Needed only for another reason.',
  'disabled'   => true,
  'attributes' => ['maxlength' => 80, 'autocomplete' => 'off', 'data-error' => 'Describe the reason in a few words.'],
]);
component('checkbox', [
  'label'   => 'Tell the patient by text message',
  'name'    => 'notify',
  'id'      => 'appt-cancel-notify',
  'checked' => true,
]);

component('dialog', [
  'id'          => 'appt-cancel',
  'title'       => 'Cancel this appointment?',
  'description' => 'The time opens up for someone else. You cannot undo this.',
  'size'        => 'sm',
  'content'     => component_html('form', ['content' => ob_get_clean(), 'attributes' => ['id' => 'appt-cancel-form']]),
  'actions'     => [
    [
      'label'      => 'Cancel Appointment',
      'variant'    => 'danger',
      'type'       => 'submit',
      'attributes' => ['form' => 'appt-cancel-form'],
    ],
    ['label' => 'Keep Appointment', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
  ],
]);
