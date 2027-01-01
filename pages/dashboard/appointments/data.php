<?php
/**
 * Sample data of the appointments prototype. Every person, number and visit is fictional.
 * Dates follow the real date, so “today” always has visits. The time of day is fixed at $now, so the day looks the same
 * whenever the page is opened. appointments.js gets all of this as JSON and changes it in memory only.
 */
$today = new DateTimeImmutable('today');
$now   = '10:40';

$clinicians = [
  'osei'  => ['name' => 'Dr Amara Osei', 'room' => 'Room 1'],
  'meyer' => ['name' => 'Dr Lucas Meyer', 'room' => 'Room 2'],
  'nair'  => ['name' => 'Priya Nair, nurse', 'room' => 'Treatment room'],
  'rossi' => ['name' => 'Elena Rossi, physio', 'room' => 'Room 3'],
];

// The service decides the clinician, the length and what the patient has to prepare.
$services = [
  'consultation' => [
    'name'        => 'General consultation',
    'clinician'   => 'osei',
    'minutes'     => 30,
    'video'       => true,
    'preparation' => [
      'Write down your symptoms and when they started.',
      'Bring a list of the medicines you take.',
      'Arrive 10 minutes early to check your details.',
    ],
  ],
  'follow_up'    => [
    'name'        => 'Follow-up visit',
    'clinician'   => 'osei',
    'minutes'     => 30,
    'video'       => true,
    'preparation' => [
      'Bring the plan from your last visit.',
      'Note what has changed since then.',
      'Arrive 5 minutes early.',
    ],
  ],
  'skin_check'   => [
    'name'        => 'Skin check',
    'clinician'   => 'meyer',
    'minutes'     => 30,
    'video'       => false,
    'preparation' => [
      'Remove make-up and nail polish at home.',
      'Wear clothes that are easy to change out of.',
      'Point out any spot that is new or has changed.',
    ],
  ],
  'blood_test'   => [
    'name'        => 'Blood test',
    'clinician'   => 'nair',
    'minutes'     => 30,
    'video'       => false,
    'preparation' => [
      'Do not eat for 8 hours before the test.',
      'Drink water as usual.',
      'Bring the request form from your doctor.',
      'Wear a top with loose sleeves.',
    ],
  ],
  'vaccination'  => [
    'name'        => 'Vaccination',
    'clinician'   => 'nair',
    'minutes'     => 30,
    'video'       => false,
    'preparation' => [
      'Bring your vaccination record.',
      'Tell the nurse about allergies before the injection.',
      'Stay in the waiting area for 15 minutes afterward.',
    ],
  ],
  'physio'       => [
    'name'        => 'Physiotherapy session',
    'clinician'   => 'rossi',
    'minutes'     => 60,
    'video'       => false,
    'preparation' => [
      'Wear sports clothes and flat shoes.',
      'Bring any scans or reports of the injury.',
      'Do your warm-up exercises at home first.',
    ],
  ],
];

// Key => [name, phone, photo in public/images/avatars, or '' for initials, and notes for the front desk].
// Name and photo match the profiles in pages/docs/partials/sample-people.php.
$patient_rows = [
  'aisyah'    => ['Aisyah Rahman', '555-0114', 'female-01', ['Prefers morning visits.', 'Allergic to penicillin.']],
  'ismail'    => ['Ismail Yusof', '555-0127', 'male-09', ['Call instead of sending a text message.', 'Needs a receipt for the insurer.']],
  'nadia'     => ['Nadia Karim', '555-0131', 'female-14', ['Moved in October. Check the address on file.', 'Prefers a video call when possible.']],
  'danial'    => ['Danial Roslan', '555-0146', 'male-14', ['Uses a wheelchair. Keep the wide entrance clear.', 'A relative collects him after the visit.']],
  'mei_ling'  => ['Mei Ling Tan', '555-0152', 'female-02', ['Ask for the referral letter at check-in.', 'Interpreter booked for Mandarin.']],
  'farid'     => ['Farid Osman', '555-0163', 'male-03', ['Nervous about needles. Offer the quiet room.', 'Lie-down chair works best.']],
  'salmah'    => ['Salmah Idris', '555-0168', 'female-03', ['Second visit this month.', 'Send results by email.']],
  'hafiz'     => ['Hafiz Zainal', '555-0175', '', ['Works nights. Do not call before noon.', 'Asks for a printed receipt.']],
  'intan'     => ['Intan Zulkifli', '555-0179', '', ['Travels on the 09:40 bus and may be a few minutes late.', 'Allergic to latex.']],
  'arjun'     => ['Arjun Pillai', '555-0182', 'male-02', ['New patient. Registration form still to sign.', 'Emergency contact is missing.']],
  'laila'     => ['Laila Hamzah', '555-0186', 'female-11', ['Prefers written instructions.', 'Bring the large-print form.']],
  'kamal'     => ['Kamal Ariffin', '555-0191', '', ['Recovering from a knee injury. Offer a seat near the door.', 'Has a parking permit for bay 4.']],
  'maya'      => ['Maya Sulaiman', '555-0103', 'female-06', ['Comes with her baby. Keep space for a pram.', 'Prefers appointments after 09:30.']],
  'zainuddin' => ['Zainuddin Salleh', '555-0108', 'male-06', ['Hearing aid in the left ear. Speak facing him.', 'Pays by card.']],
  'sofea'     => ['Sofea Azman', '555-0119', 'female-08', ['Has asked for an earlier time if one opens.', 'Works near the clinic, 10 minutes away.']],
  'adam'      => ['Adam Firdaus', '555-0122', 'male-07', ['Bring the blood pressure diary.', 'Prefers a phone call the day before.']],
  'rania'     => ['Rania Haddad', '555-0135', 'female-04', ['Prefers a female clinician.', 'Needs a letter for her employer.']],
  'irfan'     => ['Irfan Malik', '555-0139', 'male-08', ['Missed one visit in autumn. Confirm by phone.', 'Shares a phone number with his partner.']],
  'grace'     => ['Grace Wong', '555-0143', 'female-13', ['Student. Free on Tuesday and Thursday.', 'Allergic to ibuprofen.']],
  'yusuf'     => ['Yusuf Rahim', '555-0157', '', ['Bring the previous X-ray.', 'Asked for a reminder on the same day.']],
];

$patients = [];
foreach ($patient_rows as $key => [$name, $phone, $photo, $notes]) {
  $patients[$key] = [
    'name'  => $name,
    'phone' => $phone,
    'photo' => $photo !== '' ? asset('images/avatars/' . $photo . '-md.webp') : '',
    'notes' => $notes,
  ];
}

// [time, patient, service, status]. An optional fifth item is extra data for the visit.
$today_rows = [
  ['09:00', 'adam', 'follow_up', 'completed'],
  ['09:00', 'salmah', 'blood_test', 'completed'],
  ['09:30', 'irfan', 'skin_check', 'no_show'],
  ['10:00', 'kamal', 'physio', 'in_visit'],
  ['10:30', 'aisyah', 'consultation', 'in_visit'],
  ['10:30', 'intan', 'skin_check', 'late'],
  ['10:30', 'farid', 'blood_test', 'arrived'],
  ['11:00', 'danial', 'follow_up', 'arrived'],
  ['11:00', 'maya', 'vaccination', 'confirmed'],
  ['11:00', 'yusuf', 'physio', 'confirmed'],
  ['11:30', 'mei_ling', 'consultation', 'confirmed', ['files' => ['referral-letter.pdf']]],
  ['12:00', 'zainuddin', 'skin_check', 'confirmed'],
  ['13:30', 'arjun', 'consultation', 'unconfirmed'],
  ['14:00', 'laila', 'blood_test', 'unconfirmed'],
  ['14:30', 'hafiz', 'vaccination', 'cancelled', ['reason' => 'Patient asked to cancel']],
  ['15:00', 'nadia', 'follow_up', 'confirmed', ['visit_type' => 'video']],
];

// The same, with the number of open days from today first. The clinic is closed on Sunday.
$other_rows = [
  [1, '09:00', 'sofea', 'consultation', 'confirmed'],
  [1, '09:30', 'rania', 'blood_test', 'confirmed'],
  [1, '10:00', 'grace', 'physio', 'unconfirmed'],
  [1, '11:30', 'ismail', 'skin_check', 'confirmed'],
  [1, '14:00', 'irfan', 'follow_up', 'unconfirmed', ['visit_type' => 'video']],
  [2, '09:00', 'laila', 'vaccination', 'confirmed'],
  [2, '10:30', 'kamal', 'physio', 'confirmed'],
  [2, '11:00', 'salmah', 'follow_up', 'confirmed'],
  [2, '15:30', 'yusuf', 'skin_check', 'cancelled', ['reason' => 'Clinician is not available']],
  [3, '09:30', 'aisyah', 'blood_test', 'confirmed'],
  [3, '10:00', 'zainuddin', 'consultation', 'unconfirmed'],
  [3, '14:30', 'maya', 'follow_up', 'confirmed', ['visit_type' => 'video']],
  [4, '09:00', 'adam', 'blood_test', 'confirmed'],
  [4, '11:00', 'danial', 'physio', 'confirmed'],
  [4, '16:00', 'arjun', 'follow_up', 'unconfirmed'],
  [6, '09:30', 'mei_ling', 'skin_check', 'confirmed'],
  [6, '10:30', 'hafiz', 'vaccination', 'confirmed'],
  [6, '13:30', 'nadia', 'consultation', 'confirmed'],
  [8, '10:00', 'farid', 'follow_up', 'confirmed'],
  [8, '15:00', 'intan', 'physio', 'unconfirmed'],
  [10, '09:00', 'ismail', 'blood_test', 'confirmed'],
  [10, '11:30', 'rania', 'consultation', 'confirmed'],
  [-1, '16:00', 'sofea', 'blood_test', 'completed'],
  [-1, '14:30', 'grace', 'consultation', 'completed'],
  [-1, '11:00', 'kamal', 'physio', 'completed'],
  [-1, '09:30', 'rania', 'skin_check', 'cancelled', ['reason' => 'Patient asked to cancel']],
  [-2, '15:00', 'maya', 'follow_up', 'completed'],
  [-2, '11:30', 'arjun', 'consultation', 'completed'],
  [-2, '10:00', 'zainuddin', 'vaccination', 'completed'],
  [-2, '09:00', 'laila', 'blood_test', 'completed'],
  [-3, '16:30', 'ismail', 'skin_check', 'no_show'],
  [-3, '13:30', 'yusuf', 'physio', 'completed'],
  [-3, '10:30', 'salmah', 'consultation', 'completed'],
  [-4, '14:00', 'nadia', 'follow_up', 'completed', ['visit_type' => 'video']],
  [-4, '11:00', 'adam', 'blood_test', 'completed'],
  [-4, '09:30', 'aisyah', 'consultation', 'completed'],
  [-5, '15:30', 'hafiz', 'skin_check', 'completed'],
  [-5, '10:00', 'danial', 'physio', 'completed'],
  [-6, '13:30', 'farid', 'consultation', 'cancelled', ['reason' => 'Booked by mistake']],
  [-6, '09:00', 'mei_ling', 'blood_test', 'completed'],
  [-7, '14:30', 'intan', 'vaccination', 'completed'],
  [-7, '11:00', 'sofea', 'follow_up', 'completed'],
  [-8, '10:30', 'irfan', 'skin_check', 'completed'],
  [-8, '09:30', 'grace', 'physio', 'completed'],
];

$open_day = function (int $offset) use ($today): DateTimeImmutable {
  $date = $today;
  $step = $offset < 0 ? '-1 day' : '+1 day';

  for ($left = abs($offset); $left > 0; $left--) {
    $date = $date->modify($step);
    if ($date->format('N') === '7') {
      $date = $date->modify($step);
    }
  }

  return $date;
};

/** The visit timeline: what happened to an appointment until now, oldest first. */
$build_events = function (int $id, DateTimeImmutable $date, string $time, string $status, int $minutes) use ($today, $now): array {
  $start     = $date->modify($time);
  $booked    = min($date, $today)->modify('-' . (3 + $id % 9) . ' days');
  $confirmed = $booked->modify('+1 day');
  $latest    = $today->modify($now);

  $event = fn (string $label, DateTimeImmutable $at, string $by): array => [
    'label' => $label,
    'date'  => $at->format('Y-m-d'),
    'time'  => $at->format('H:i'),
    'by'    => $by,
  ];

  $events = [$event('Booked', $booked->modify($id % 2 === 0 ? '14:05' : '09:20'), $id % 3 === 0 ? 'Online' : 'Front desk')];

  if ($status !== 'unconfirmed') {
    $events[] = $event('Confirmed', $confirmed->modify('10:15'), 'Text message');
  }

  if (in_array($status, ['arrived', 'in_visit', 'completed'], true)) {
    // Nobody can arrive after the current time.
    $events[] = $event('Checked in', min($start->modify('-8 minutes'), $latest->modify('-4 minutes')), 'Front desk');
  }

  if (in_array($status, ['in_visit', 'completed'], true)) {
    $events[] = $event('Visit started', $start->modify('+2 minutes'), 'Clinician');
  }

  if ($status === 'completed') {
    $events[] = $event('Visit completed', $start->modify('+' . ($minutes - 2) . ' minutes'), 'Clinician');
  }

  if ($status === 'no_show') {
    $events[] = $event('Marked as no-show', $start->modify('+20 minutes'), 'Front desk');
  }

  if ($status === 'cancelled') {
    $events[] = $event('Cancelled', $confirmed->modify('16:30'), 'Front desk');
  }

  return $events;
};

$appointment_rows = array_merge(array_map(fn ($row) => array_merge([0], $row), $today_rows), $other_rows);
$appointments     = [];

foreach ($appointment_rows as $index => $row) {
  [$offset, $time, $patient, $service, $status] = $row;

  $id   = 1041 + $index;
  $date = $open_day($offset);

  $appointments[] = ($row[5] ?? []) + [
    'id'         => $id,
    'patient'    => $patient,
    'service'    => $service,
    'date'       => $date->format('Y-m-d'),
    'time'       => $time,
    'status'     => $status,
    'visit_type' => 'in_person',
    'reminders'  => $index % 4 === 0 ? ['text', 'email'] : ['text'],
    'notes'      => [],
    'files'      => [],
    'reason'     => '',
    'events'     => $build_events($id, $date, $time, $status, $services[$service]['minutes']),
  ];
}

return [
  'today'        => $today->format('Y-m-d'),
  'now'          => $now,
  'clinicians'   => $clinicians,
  'services'     => $services,
  'patients'     => $patients,
  'appointments' => $appointments,
];
