<?php
/**
 * Prototype: the appointments page of a front desk. Everything that belongs to it is in pages/dashboard/appointments/.
 * Nothing is saved or sent. A reload brings the sample data back.
 * Add ?state=loading, empty, no-results, error or disabled to open the page in that state.
 */
$page_title   = 'Appointments';
$page_current = 'dashboard/appointments';

$appointment_data = require __DIR__ . '/appointments/data.php';

$appointment_statuses = [
  'unconfirmed' => ['Unconfirmed', 'warning'],
  'confirmed'   => ['Confirmed', 'success'],
  'late'        => ['Late', 'danger'],
  'arrived'     => ['Checked in', 'info'],
  'in_visit'    => ['In visit', 'info'],
  'completed'   => ['Completed', 'neutral'],
  'cancelled'   => ['Cancelled', 'neutral'],
  'no_show'     => ['No-show', 'danger'],
];

// Status => label of the button that moves the appointment on. The other statuses have no next step.
$appointment_steps = [
  'unconfirmed' => 'Confirm',
  'confirmed'   => 'Check In',
  'late'        => 'Check In',
  'arrived'     => 'Start Visit',
  'in_visit'    => 'End Visit',
];

$appointment_lists = [
  'today'    => [
    'label'       => 'Today',
    'when'        => 'Time',
    'statuses'    => ['attention' => 'Needs attention'] + array_map(fn ($status) => $status[0], $appointment_statuses),
    'empty_title' => 'No appointments today',
    'empty_text'  => 'The day is still free. Book a visit for someone who calls or walks in.',
  ],
  'upcoming' => [
    'label'       => 'Upcoming',
    'when'        => 'Date and time',
    'statuses'    => ['unconfirmed' => 'Unconfirmed', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled'],
    'empty_title' => 'No upcoming appointments',
    'empty_text'  => 'Nothing is booked after today. New visits appear here.',
  ],
  'past'     => [
    'label'       => 'Past',
    'when'        => 'Date and time',
    'statuses'    => ['completed' => 'Completed', 'cancelled' => 'Cancelled', 'no_show' => 'No-show'],
    'empty_title' => 'No past appointments',
    'empty_text'  => 'Visits move here the day after they take place.',
  ],
];

$figures = [
  'total'       => 'Appointments today',
  'waiting'     => 'In the waiting room',
  'unconfirmed' => 'Still to confirm',
  'open'        => 'Open times today',
];

$preview_states = [
  'normal'     => 'Normal',
  'loading'    => 'Loading',
  'empty'      => 'Empty',
  'no-results' => 'No search results',
  'error'      => 'Error',
  'disabled'   => 'Disabled: booking paused',
];

// Colors and shape of the alert component, which has no place for a button.
$notice_classes = 'flex flex-col items-start gap-item rounded-container border p-container sm:flex-row sm:items-center sm:justify-between';

$json_flags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR;
?>
<div class="appt group/appt js-appt" data-preview="normal">
  <header class="appt-header grid gap-item">
    <?php component('breadcrumb', ['items' => [
      ['label' => 'Dashboard', 'href' => url('dashboard')],
      ['label' => 'Appointments'],
    ]]); ?>
    <div class="flex flex-wrap items-start justify-between gap-item">
      <div class="grid gap-tight">
        <h1 class="appt-title text-3xl font-semibold tracking-tight text-strong">Appointments</h1>
        <p class="appt-description max-w-reading text-body">Check people in, book visits and handle changes to the day.</p>
      </div>
      <div class="flex gap-related pointer-coarse:gap-item">
        <?php component('button', [
          'label'      => 'New Appointment',
          'icon'       => 'plus',
          'class'      => 'js-dialog-open js-appt-new',
          'attributes' => ['id' => 'appt-new-button', 'aria-haspopup' => 'dialog', 'data-dialog' => 'appt-new'],
        ]); ?>
        <?php component('menu', [
          'id'      => 'appt-actions',
          'align'   => 'end',
          'trigger' => ['label' => 'More actions', 'icon' => 'ellipsis', 'icon_only' => true],
          'items'   => [
            ['label' => 'Refresh List', 'icon' => 'refresh-cw', 'class' => 'js-appt-refresh'],
            ['label' => 'Export as CSV', 'icon' => 'download', 'class' => 'js-appt-export'],
            ['label' => 'Pause Booking', 'icon' => 'lock', 'class' => 'js-appt-pause'],
            ['label' => 'Resume Booking', 'icon' => 'calendar', 'class' => 'js-appt-resume'],
          ],
        ]); ?>
      </div>
    </div>
  </header>

  <div class="appt-notices mt-group grid gap-item js-appt-notices" hidden>
    <div class="appt-paused border-info-border bg-info-subtle text-info js-appt-paused <?= e($notice_classes); ?>" hidden>
      <div class="grid gap-tight">
        <p class="font-medium">Booking is paused</p>
        <p>You cannot add appointments now. You can still check people in and cancel visits.</p>
      </div>
      <?php component('button', ['label' => 'Resume Booking', 'variant' => 'secondary', 'class' => 'js-appt-resume']); ?>
    </div>
    <div class="appt-attention border-warning-border bg-warning-subtle text-warning js-appt-attention <?= e($notice_classes); ?>" hidden>
      <div class="grid gap-tight">
        <p class="font-medium js-appt-attention-title"></p>
        <p class="js-appt-attention-text"></p>
      </div>
      <?php component('button', ['label' => 'Review These', 'variant' => 'secondary', 'class' => 'js-appt-review']); ?>
    </div>
  </div>

  <section class="appt-summary mt-group" aria-labelledby="appt-summary-title">
    <h2 class="sr-only" id="appt-summary-title">Today in numbers</h2>
    <?php // The gap of 1px over a border color draws the lines, so they also fit when the figures take two rows. ?>
    <dl class="grid grid-cols-2 gap-px overflow-hidden rounded-container border border-border bg-border lg:grid-cols-4">
      <?php foreach ($figures as $figure => $figure_label): ?>
        <div class="grid content-start gap-tight bg-surface p-container">
          <dt class="text-body"><?= e($figure_label); ?></dt>
          <dd class="grid gap-tight group-data-[preview=loading]/appt:hidden">
            <span class="text-3xl font-semibold text-strong tabular-nums js-appt-figure" data-figure="<?= e($figure); ?>"></span>
            <span class="text-sm text-muted js-appt-figure-note" data-figure="<?= e($figure); ?>"></span>
          </dd>
          <dd class="hidden gap-tight group-data-[preview=loading]/appt:grid">
            <span class="sr-only">Loading</span>
            <span class="my-1 h-6 w-12 rounded-item bg-muted"></span>
            <span class="my-0.5 h-3 w-24 rounded-item bg-muted"></span>
          </dd>
        </div>
      <?php endforeach; ?>
    </dl>
  </section>

  <section class="appt-schedule mt-section" aria-labelledby="appt-schedule-title">
    <div class="flex flex-wrap items-baseline justify-between gap-x-item gap-y-tight">
      <h2 class="text-xl font-semibold text-strong" id="appt-schedule-title">Schedule</h2>
      <p class="text-sm text-muted tabular-nums js-appt-updated"></p>
    </div>
    <?php
    $appointment_tabs = [];
    foreach ($appointment_lists as $list_name => $list) {
      ob_start();
      include __DIR__ . '/appointments/list.php';
      $appointment_tabs[] = ['label' => $list['label'], 'content' => ob_get_clean()];
    }

    component('tabs', [
      'id'    => 'appt-tabs',
      'label' => 'Appointments by date',
      'tabs'  => $appointment_tabs,
      'class' => 'mt-related',
    ]);
    ?>
  </section>

  <?php // For reviewing the prototype only. Remove it when the page is integrated. ?>
  <aside class="appt-preview mt-section flex flex-col gap-item rounded-container border border-dashed border-control p-container sm:flex-row sm:items-center sm:justify-between" aria-labelledby="appt-preview-title">
    <div class="grid gap-tight">
      <h2 class="font-semibold text-strong" id="appt-preview-title">Prototype controls</h2>
      <p class="text-body">Not part of the design. Shows the page in each of its states.</p>
    </div>
    <?php component('select', [
      'label'   => 'Page state',
      'name'    => 'appt_state',
      'id'      => 'appt-state',
      'options' => $preview_states,
      'class'   => 'sm:max-w-64',
    ]); ?>
  </aside>

  <?php
  include __DIR__ . '/appointments/details.php';
  include __DIR__ . '/appointments/new-appointment.php';
  include __DIR__ . '/appointments/cancel-appointment.php';
  include __DIR__ . '/appointments/templates.php';
  ?>
</div>

<?php // At the top, because the actions of the drawer are at the bottom. ?>
<?php component('toast', ['position' => 'top-center']); ?>
<script class="js-appt-data" type="application/json"><?= json_encode($appointment_data, $json_flags); ?></script>
<script type="module"><?php readfile(__DIR__ . '/appointments/appointments.js'); ?></script>
