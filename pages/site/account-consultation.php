<?php
/**
 * The free consultation that a doctor offers: /account/consultation. Pick a time, then booked, waiting for a change, done, or
 * missed and book again. See data/consultation.php for the states. The form posts here, and ?change=1 opens it for a change.
 */
require_once __DIR__ . '/partials/account-page.php';

account_or_login();
$consultation = consultation();
$state        = consultation_state($consultation);
$doctor       = (require __DIR__ . '/data/doctors.php')[$consultation['doctor'] ?? 'rujhan'];
$page_path    = 'account/consultation';
$wants_change = ($_GET['change'] ?? '') === '1';
$is_change    = $wants_change && can_change_consultation($consultation);
$has_form     = $is_change || in_array($state, ['offered', 'missed'], true);

$day_options = [];
foreach (consultation_days($doctor) as $day) {
  $day_options[$day] = clinic_date('l, j F', consultation_at($day, '12:00'));
}

$time_options = [];
foreach (CONSULTATION_TIMES as $time) {
  $time_options[$time] = clinic_date('g:i A', consultation_at('2026-01-01', $time));
}

$form_fields = [
  'place' => [
    'legend'  => 'Where',
    'options' => [
      'clinic' => ['label' => CONSULTATION_PLACES['clinic'], 'description' => 'In Cyberjaya, with your doctor.'],
      'video'  => ['label' => CONSULTATION_PLACES['video'], 'description' => 'We send the link on WhatsApp.'],
    ],
    'error'   => 'Choose the clinic or a video call.',
  ],
  'day'   => ['legend' => 'Day', 'options' => $day_options, 'error' => 'Choose a day.'],
  'time'  => ['legend' => 'Time', 'options' => $time_options, 'error' => 'Choose a time.'],
];

// A choice that is no longer in the list selects nothing.
$values = $is_change ? [
  'place' => $consultation['place'],
  'day'   => clinic_date('Y-m-d', $consultation['at']),
  'time'  => clinic_date('H:i', $consultation['at']),
] : [];
$errors = preview_state() === 'consult-errors' ? array_map(fn (array $field): string => $field['error'], $form_fields) : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_same_origin();

  // An old or repeated form only shows the page again. A change that is no longer possible must not book a time.
  if (!$has_form || $wants_change !== $is_change) {
    redirect_to($page_path);
  }

  $values = posted_fields();
  foreach ($form_fields as $name => $field) {
    if (!isset($field['options'][$values[$name] ?? ''])) {
      $errors[$name] = $field['error'];
    }
  }

  if ($errors === []) {
    $at      = consultation_at($values['day'], $values['time']);
    $is_same = $is_change && $values['place'] === $consultation['place'] && $at === $consultation['at'];

    if (!$is_change) {
      book_consultation($consultation, $values['place'], $at);
      $_SESSION['consultation_notice'] = 'Your consultation is booked.';
    } elseif (!$is_same) {
      request_consultation_change($consultation, $values['place'], $at);
      $_SESSION['consultation_notice'] = 'Your request is sent.';
    }
    redirect_to($page_path);
  }
}

$notice = $_SESSION['consultation_notice'] ?? '';
unset($_SESSION['consultation_notice']);

$head_noindex  = true;
$page_title    = 'Free Consultation | RR HairClinic';
$page_current  = 'account';
$page_has_band = true;

$shop    = require __DIR__ . '/data/shop.php';
$clinic  = require __DIR__ . '/data/clinic.php';
$headers = [
  'none'     => ['Free Consultation', 'Your doctor can offer you one after an assessment and a check-in.'],
  'offered'  => ['Free Consultation', $doctor['short_name'] . ' would like to talk to you, at the clinic or by video call.'],
  'booked'   => ['Your Consultation', 'You have a time with ' . $doctor['short_name'] . '.'],
  'changing' => ['Your Consultation', 'You asked for a change. Your booking stays until our clinic team approves it.'],
  'done'     => ['Your Consultation', 'You have talked to ' . $doctor['short_name'] . '. Here is what they said.'],
  'missed'   => ['Your Consultation', 'You missed your time, but you can book again for free.'],
];

// Rows about one time. $booking has place and at.
$booking_facts = fn (array $booking): array => [
  ['label' => 'Where', 'value' => CONSULTATION_PLACES[$booking['place']]],
  ['label' => 'Day', 'value' => clinic_date('l, j F Y', $booking['at'])],
  ['label' => 'Time', 'value' => clinic_date('g:i A', $booking['at']) . ', ' . CONSULTATION_MINUTES . ' minutes'],
];

// One tile with buttons, and an optional line of text below them. $buttons are props of the button component.
$render_buttons = function (array $buttons, string $note = ''): void {
  ?>
  <div class="<?= e(ACCOUNT_TILE); ?>">
    <div class="grid justify-items-start gap-item py-row-y-md">
      <div class="flex flex-wrap gap-related">
        <?php foreach ($buttons as $button): ?>
          <?php component('button', $button); ?>
        <?php endforeach; ?>
      </div>
      <?= $note; ?>
    </div>
  </div>
  <?php
};

$render_booking = function () use (
  $consultation,
  $state,
  $is_change,
  $notice,
  $doctor,
  $clinic,
  $shop,
  $page_path,
  $booking_facts,
  $render_buttons
): void {
  if ($notice !== '') {
    component('alert', ['message' => $notice, 'variant' => 'success', 'announce' => true]);
  }

  account_facts(array_merge($booking_facts($consultation), [
    ['label' => 'Doctor', 'value' => $doctor['name']],
    ['label' => 'Price', 'value' => 'Free'],
    $consultation['place'] === 'video'
      ? ['label' => 'Video link', 'value' => 'Our clinic team sends it on WhatsApp before the call.']
      : ['label' => 'Address', 'value' => implode(' ', $clinic['address'])],
  ]));

  if ($state === 'changing' || $is_change || !can_change_consultation($consultation)) {
    return;
  }

  $message = 'Hi, I need to cancel my consultation on ' . consultation_label($consultation) . '.';
  $link    = component_html('link', [
    'label'      => 'message us on WhatsApp',
    'href'       => whatsapp_url($shop['whatsapp'], $message),
    'attributes' => ['target' => '_blank', 'rel' => 'noopener', 'aria-label' => 'message us on WhatsApp (opens in a new tab)'],
  ]);
  $render_buttons(
    [[
      'label'   => 'Request a Change',
      'href'    => preview_account_url(url($page_path . '?change=1')),
      'variant' => 'secondary',
    ]],
    '<p>To cancel, ' . $link . '.</p>'
  );
};

$render_form = function () use ($form_fields, $values, $errors, $is_change, $state, $page_path): void {
  $fields = [];
  foreach ($form_fields as $name => $field) {
    $fields[$name] = component_html('radio', [
      'legend'     => $field['legend'],
      'name'       => $name,
      'options'    => $field['options'],
      'value'      => $values[$name] ?? '',
      'error'      => $errors[$name] ?? '',
      'required'   => true,
      'attributes' => ['data-error' => $field['error']],
    ]);
  }

  $actions = [['label' => $state === 'missed' ? 'Book Again' : 'Book Consultation', 'type' => 'submit']];
  if ($is_change) {
    $actions = [
      ['label' => 'Send Request', 'type' => 'submit'],
      ['label' => 'Keep This Booking', 'href' => preview_account_url(url($page_path)), 'variant' => 'secondary'],
    ];
  }

  if ($is_change) {
    account_text('Our clinic team must approve the change, and your booking stays until they do. '
      . 'Please ask at least 24 hours before your appointment.');
  }
  ?>
  <div class="<?= e(ACCOUNT_TILE); ?>">
    <?php component('form', [
      'action'  => url($page_path . ($is_change ? '?change=1' : '')) . '#pick',
      'content' => $fields['place'] . '<div class="grid items-start gap-group sm:grid-cols-2">'
        . $fields['day'] . $fields['time'] . '</div>',
      'errors'  => $errors,
      'actions' => $actions,
      'class'   => 'py-row-y-md',
    ]); ?>
  </div>
  <?php
};

ob_start();
if ($state === 'none') {
  page_section_card(
    'how',
    'How to Get a Free Consultation',
    'You have no offer from a doctor yet.',
    function () use ($render_buttons): void {
      account_text('Start with an assessment, then tell us how your treatment is going in a check-in. If a talk would help, your '
        . 'doctor offers you a free consultation here. A walk-in consultation at the clinic is paid.');
      $render_buttons([['label' => 'Go to Your Account', 'href' => preview_account_url(url('account'))]]);
    }
  );
} elseif ($state === 'offered') {
  page_section_card(
    'offer',
    'From Your Doctor',
    'Why they would like to talk to you.',
    function () use ($consultation, $doctor): void {
      account_doctor_note($doctor, 'Offered ' . $consultation['offered'], $consultation['message']);
      account_text('This consultation is free, because you did an assessment, and a check-in on ' . $consultation['checked_in'] . '.');
    }
  );
} elseif ($state === 'done') {
  page_section_card(
    'result',
    'From Your Doctor',
    'What they said after your consultation.',
    function () use ($consultation, $doctor, $render_buttons): void {
      account_doctor_note($doctor, 'Consultation on ' . clinic_date('j F Y', $consultation['at']), $consultation['result_note']);
      $render_buttons([[
        'label' => 'See Care Plan',
        'href'  => preview_account_url(assessment_url($consultation['assessment'])),
      ]]);
    },
    '',
    component_html('status', CONSULTATION_STATUSES['done'])
  );
} elseif ($state === 'missed') {
  page_section_card(
    'missed',
    'You Missed Your Consultation',
    'It was on ' . consultation_label($consultation) . '.',
    fn () => account_text('It happens. Your next consultation is still free, so choose a new time below.'),
    '',
    component_html('status', CONSULTATION_STATUSES['missed'])
  );
} else {
  page_section_card(
    'booking',
    $state === 'changing' ? 'Your Current Booking' : 'Your Booking',
    $state === 'changing' ? 'Come at this time unless we approve your change.' : 'Free, because your doctor offered it.',
    $render_booking,
    '',
    component_html('status', CONSULTATION_STATUSES['booked'])
  );
}

if ($state === 'changing') {
  page_section_card(
    'change',
    'The Change You Asked For',
    'Waiting for our clinic team to approve it.',
    function () use ($consultation, $booking_facts): void {
      account_facts($booking_facts($consultation['change']));
      account_text('You will hear from us within one working day. There is nothing you need to do now.');
    },
    '',
    component_html('status', CONSULTATION_STATUSES['changing'])
  );
}

if ($has_form) {
  page_section_card(
    'pick',
    $is_change ? 'Request a Change' : 'Pick a Time',
    CONSULTATION_MINUTES . ' minutes with ' . $doctor['short_name'] . '. All times are Malaysia time.',
    $render_form
  );
}

account_page([
  'current' => 'account',
  'title'   => $headers[$state][0],
  'text'    => $headers[$state][1],
  'actions' => component_html('link', [
    'label'   => 'Back to Overview',
    'href'    => preview_account_url(url('account')),
    'variant' => 'standalone',
    'icon'    => 'arrow-left',
    'class'   => 'inline-flex items-center gap-related',
  ]),
  'content' => ob_get_clean(),
]);
