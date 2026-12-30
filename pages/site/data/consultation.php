<?php

// Mockup of a free consultation that a doctor offers after an assessment and a check-in. Loaded by account.php. The
// offer comes from the doctor's answer to a check-in: see check_in_offer(). A preview can bring its own. The booking is
// in $_SESSION['consultation']: number of the offer, place, at, result, and change, which is null or the change that
// waits for the clinic team: place, at, sent_at.

const CONSULTATION_MINUTES = 30;

const CONSULTATION_PLACES = ['clinic' => 'At the Clinic', 'video' => 'Video Call'];

// Sample times, in 24 hours. Every time is free on every day.
const CONSULTATION_TIMES = ['10:00', '11:30', '14:30', '16:00'];

// State => its status. The overview card and the page show the same one.
const CONSULTATION_STATUSES = [
  'offered'  => ['label' => 'Not booked yet', 'variant' => 'info'],
  'booked'   => ['label' => 'Booked', 'variant' => 'success'],
  'changing' => ['label' => 'Change requested', 'variant' => 'warning'],
  'done'     => ['label' => 'Done', 'variant' => 'neutral'],
  'missed'   => ['label' => 'Missed', 'variant' => 'danger'],
];

// How many working days a client can choose from.
const CONSULTATION_DAYS = 5;

/** The doctor's next working days at the clinic, without today, as '2026-12-31'. A $step of '-1 day' goes back in time. */
function consultation_days(array $doctor, int $count = CONSULTATION_DAYS, string $step = '+1 day'): array
{
  $clinic = require __DIR__ . '/clinic.php';
  $day    = new DateTimeImmutable('today', new DateTimeZone($clinic['timezone']));
  $days   = [];

  while (count($days) < $count) {
    $day = $day->modify($step);
    if (in_array((int) $day->format('N'), $doctor['weekdays'], true)) {
      $days[] = $day->format('Y-m-d');
    }
  }

  return $days;
}

/** Timestamp of a day and a time at the clinic. */
function consultation_at(string $day, string $time): int
{
  $clinic = require __DIR__ . '/clinic.php';

  return (new DateTimeImmutable($day . ' ' . $time, new DateTimeZone($clinic['timezone'])))->getTimestamp();
}

/** "Thursday, 31 December 2026 at 10:00 AM, at the clinic". $booking has place and at. */
function consultation_label(array $booking): string
{
  return clinic_date('l, j F Y', $booking['at']) . ' at ' . clinic_date('g:i A', $booking['at'])
    . ($booking['place'] === 'video' ? ', by video call' : ', at the clinic');
}

/**
 * The offer with its booking, or null without an offer. Nobody plays the clinic team, so a change is
 * approved after REVIEW_SECONDS, but only when that is before the current booking starts.
 */
function consultation(): ?array
{
  $offer = site_account() === null ? null : $_SESSION['preview_records']['consultation'] ?? check_in_offer();
  if ($offer === null) {
    return null;
  }

  $booking = $_SESSION['consultation'] ?? [];
  if (($booking['number'] ?? '') === $offer['number']) {
    $offer = array_merge($offer, $booking);
  }

  $change = $offer['change'];
  if ($change === null) {
    return $offer;
  }

  $approved_at = $change['sent_at'] + REVIEW_SECONDS;
  if ($approved_at < $offer['at'] && time() >= $approved_at) {
    $offer['place']  = $change['place'];
    $offer['at']     = $change['at'];
    $offer['change'] = null;
  } elseif (time() >= $offer['at']) {
    $offer['change'] = null;
  }

  return $offer;
}

/** 'none', 'offered', 'booked', 'changing', 'done' or 'missed'. Takes what consultation() returns. */
function consultation_state(?array $consultation): string
{
  if ($consultation === null) {
    return 'none';
  }

  if ($consultation['at'] === null) {
    return 'offered';
  }

  if ($consultation['result'] !== '') {
    return $consultation['result'];
  }

  if ($consultation['change'] !== null) {
    return 'changing';
  }

  return time() < $consultation['at'] + CONSULTATION_MINUTES * 60 ? 'booked' : 'done';
}

/** Whether the client can ask for a change now: booked, and not started. */
function can_change_consultation(?array $consultation): bool
{
  return consultation_state($consultation) === 'booked' && time() < $consultation['at'];
}

/** Books a time, also again after a missed one. It needs no approval. */
function book_consultation(array $consultation, string $place, int $at): void
{
  $_SESSION['consultation'] = [
    'number' => $consultation['number'],
    'place'  => $place,
    'at'     => $at,
    'result' => '',
    'change' => null,
  ];
}

/** Keeps the booking, with a change that waits for the clinic team. */
function request_consultation_change(array $consultation, string $place, int $at): void
{
  book_consultation($consultation, $consultation['place'], $consultation['at']);
  $_SESSION['consultation']['change'] = ['place' => $place, 'at' => $at, 'sent_at' => time()];
}

/** The booking as a date for What's Next, or null when there is none to come. */
function consultation_event(): ?array
{
  $consultation = consultation();
  $state        = consultation_state($consultation);
  if (!in_array($state, ['booked', 'changing'], true)) {
    return null;
  }

  $doctor = (require __DIR__ . '/doctors.php')[$consultation['doctor']];

  return [
    'at'    => $consultation['at'],
    'label' => clinic_date('j F', $consultation['at']),
    'title' => 'Consultation with ' . $doctor['short_name'],
    'text'  => clinic_date('g:i A', $consultation['at'])
      . ($consultation['place'] === 'video' ? ', by video call.' : ', at the clinic.')
      . ($state === 'changing' ? ' Your change is waiting for approval.' : ''),
  ];
}
