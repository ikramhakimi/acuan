<?php
// Side panel: who is in the clinic today, and a chat that opens WhatsApp with a ready message.
require_once __DIR__ . '/../data/data.php';

$contact_clinic  = require __DIR__ . '/../data/clinic.php';
$contact_shop    = require __DIR__ . '/../data/shop.php';
$contact_doctors = require __DIR__ . '/../data/doctors.php';
$contact_now     = new DateTime('now', new DateTimeZone($contact_clinic['timezone']));
$contact_open    = clinic_is_open($contact_clinic, $contact_now);
$contact_today   = (int) $contact_now->format('N');
$contact_on_duty = array_filter(
  $contact_doctors,
  fn (array $doctor): bool => in_array($contact_today, $doctor['weekdays'], true)
);

// Outside opening hours, everyone is shown and nobody is said to be in.
$contact_is_live = $contact_open && $contact_on_duty !== [];
$contact_people  = $contact_is_live ? $contact_on_duty : $contact_doctors;
$contact_names   = implode(' and ', array_column($contact_people, 'short_name'));
$contact_chats   = [
  'Hairline?' => 'Hi, I have a question about my hairline.',
  'Price?'    => 'Hi, I would like to ask about treatment prices.',
  'Visit?'    => 'Hi, I would like to visit the clinic.',
];
$contact_link    = ['target' => '_blank', 'rel' => 'noopener'];
?>
<div class="grid gap-inset">
  <div class="flex -space-x-2" aria-hidden="true">
    <?php foreach ($contact_people as $doctor): ?>
      <?php component('avatar', [
        'name'       => str_replace('Dr ', '', $doctor['name']),
        'src'        => $doctor['photo'] === '' ? '' : asset($doctor['photo']),
        'size'       => 'lg',
        'decorative' => true,
        'class'      => 'size-16! ring-2 ring-surface',
      ]); ?>
    <?php endforeach; ?>
  </div>
  <div>
    <h2 class="text-2xl font-display font-semibold text-balance text-strong">
      <?= $contact_is_live ? 'In the Clinic Today' : 'Leave Us a Message'; ?>
    </h2>
    <p><?= e($contact_is_live ? $contact_names : 'We reply when the clinic opens.'); ?></p>
  </div>
</div>
<p class="justify-self-start rounded-container rounded-tl-none bg-surface px-container py-row-y-md text-pretty text-strong">
  Hi! Ask us anything about your hair.
</p>
<ul class="flex flex-wrap gap-related" role="list" aria-label="Start a WhatsApp message">
  <?php foreach ($contact_chats as $label => $message): ?>
    <li>
      <?php component('button', [
        'label'      => $label,
        'href'       => whatsapp_url($contact_shop['whatsapp'], $message),
        'variant'    => 'secondary',
        'shape'      => 'pill',
        'attributes' => $contact_link + ['aria-label' => $label . ' Ask on WhatsApp (opens in a new tab)'],
      ]); ?>
    </li>
  <?php endforeach; ?>
</ul>
<?php component('button', [
  'label'      => 'Chat on WhatsApp',
  'href'       => whatsapp_url($contact_shop['whatsapp'], 'Hi, I have a question.'),
  'size'       => 'lg',
  'class'      => 'w-full',
  'attributes' => $contact_link + ['aria-label' => 'Chat on WhatsApp (opens in a new tab)'],
]); ?>
