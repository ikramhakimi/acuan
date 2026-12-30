<?php
/**
 * Doctors and the rest of the clinic team, as one directory: doctors, then nurses, then the front desk.
 * Doctors come from data/doctors.php, nurses and clerks from data/team.php, and who does which treatment from
 * data/treatment-details.php. A portrait at public/images/doctors/dr-<id>.webp replaces a doctor's small photo.
 * A team picture at public/images/doctors/team.webp (square) replaces the faces in the header.
 */
require_once __DIR__ . '/data/data.php';
require_once __DIR__ . '/partials/page-shell.php';

$page_title       = 'Our Doctors and Team | RR HairClinic';
$page_description = 'Meet the doctors, nurses and front desk team at RR HairClinic.';
$page_current     = 'doctors';
$page_has_band    = true;

$all_details = require __DIR__ . '/data/treatment-details.php';
$treatments  = array_intersect_key(site_data('treatments'), $all_details);
$doctors     = require __DIR__ . '/data/doctors.php';
$team        = require __DIR__ . '/data/team.php';
$avatar      = fn (string $name): string => asset('images/avatars/' . $name . '.jpeg');

foreach ($doctors as $doctor_id => $doctor) {
  $portrait = 'images/doctors/dr-' . $doctor_id . '.webp';

  if (is_file(APP_ROOT . '/public/' . $portrait)) {
    $doctors[$doctor_id]['photo'] = $portrait;
  }

  // Shown when there is no photo: "Dr Safwan Jamael" => "SJ".
  $doctors[$doctor_id]['initials'] = implode('', array_map(
    fn (string $word): string => $word[0],
    array_slice(explode(' ', $doctor['name']), 1)
  ));
  $doctors[$doctor_id]['treatments'] = array_filter(
    $treatments,
    fn (string $id): bool => in_array($doctor_id, $all_details[$id]['doctors']['ids'], true),
    ARRAY_FILTER_USE_KEY
  );
}

$nurses = $team['nurses'];
$clerks = $team['clerks'];
$counts = ['Doctors' => count($doctors), 'Nurses' => count($nurses), 'Front desk' => count($clerks)];

$sections = [
  'doctors'    => ['label' => 'Doctors', 'icon' => 'users'],
  'nurses'     => ['label' => 'Nurses', 'icon' => 'shield-check'],
  'front-desk' => ['label' => 'Front desk', 'icon' => 'phone'],
];

// Nine faces for the header: the doctors with a photo, then staff.
$team_photo = 'images/doctors/team.webp';
$faces      = array_slice(array_merge(
  array_map(fn (array $doctor): string => asset($doctor['photo']), array_filter($doctors, fn (array $d): bool => $d['photo'] !== '')),
  array_map(fn (array $person): string => $avatar($person['photo']), array_merge($nurses, $clerks))
), 0, 9);

$person_list = function (array $people) use ($avatar): void {
  ?>
  <ul class="grid gap-x-item rounded-container bg-muted px-container py-row-y-xs sm:grid-cols-2" role="list">
    <?php foreach ($people as $person): ?>
      <li class="flex items-center gap-inset py-row-y-md">
        <img class="size-16 shrink-0 rounded-container object-cover overlay-border" src="<?= e($avatar($person['photo'])); ?>" alt="" loading="lazy">
        <div class="min-w-0">
          <h3 class="font-semibold text-strong"><?= e($person['name']); ?></h3>
          <p><?= e($person['role']); ?></p>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php
};

ob_start();
?>
<?php if (is_file(APP_ROOT . '/public/' . $team_photo)): ?>
  <?php component('image', [
    'src'        => asset($team_photo),
    'alt'        => 'The RR HairClinic team',
    'ratio'      => 'square',
    'attributes' => ['loading' => 'eager', 'fetchpriority' => 'high'],
  ]); ?>
<?php else: ?>
  <div class="doctors-faces grid aspect-square grid-cols-3 gap-related self-start" aria-hidden="true">
    <?php foreach ($faces as $face): ?>
      <img class="size-full min-h-0 rounded-container object-cover overlay-border" src="<?= e($face); ?>" alt="">
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php
$header_media = ob_get_clean();

ob_start();
?>
<div class="grid justify-items-start gap-group">
  <dl class="flex flex-wrap gap-group">
    <?php foreach ($counts as $label => $count): ?>
      <div class="flex flex-col-reverse justify-end">
        <dt><?= e($label); ?></dt>
        <dd class="text-3xl font-semibold text-strong tabular-nums"><?= $count; ?></dd>
      </div>
    <?php endforeach; ?>
  </dl>
  <div class="flex flex-wrap gap-related">
    <?php component('button', [
      'label'         => 'Contact Us',
      'href'          => url('contact'),
      'size'          => 'lg',
      'icon'          => 'arrow-right',
      'icon_position' => 'end',
    ]); ?>
    <?php component('button', [
      'label'   => 'Start Free Assessment',
      'href'    => url('assessment-quiz'),
      'variant' => 'secondary',
      'size'    => 'lg',
      'class'   => 'js-assessment-start',
    ]); ?>
  </div>
  <?php // Large screens have the side menu instead. ?>
  <nav class="doctors-jump lg:hidden" aria-label="Parts of the team">
    <ul class="flex flex-wrap gap-related" role="list">
      <?php foreach ($sections as $id => $section): ?>
        <li>
          <?php component('button', ['label' => ucwords($section['label']), 'href' => '#' . $id, 'variant' => 'secondary', 'shape' => 'pill']); ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </nav>
</div>
<?php
$header_actions = ob_get_clean();

ob_start();
include __DIR__ . '/partials/sidebar-contact.php';
$side_content = ob_get_clean();

ob_start();

page_section_card('doctors', 'Doctors', 'They plan your treatment and follow your progress.', function () use ($doctors): void {
  ?>
  <ul class="contents" role="list">
    <?php foreach ($doctors as $doctor_id => $doctor): ?>
      <li class="grid gap-group rounded-container bg-muted p-container">
        <div class="flex flex-col gap-item sm:flex-row sm:items-center">
          <div class="flex min-w-0 items-center gap-item sm:flex-1">
            <?php if ($doctor['photo'] !== ''): ?>
              <img class="size-24 shrink-0 rounded-container object-cover overlay-border" src="<?= e(asset($doctor['photo'])); ?>" alt="">
            <?php else: ?>
              <span class="grid size-24 shrink-0 place-items-center rounded-container bg-surface text-2xl font-semibold text-strong" aria-hidden="true"><?= e($doctor['initials']); ?></span>
            <?php endif; ?>
            <div class="min-w-0 flex-1">
              <h3 class="text-xl font-semibold text-strong"><?= e($doctor['name']); ?></h3>
              <p><?= e($doctor['role']); ?></p>
            </div>
          </div>
          <?php component('button', ['label' => 'Ask ' . $doctor['short_name'], 'href' => url('contact?doctor=' . $doctor_id)]); ?>
        </div>
        <dl class="grid gap-item sm:grid-cols-2">
          <div>
            <dt class="text-muted">Qualification</dt>
            <dd class="text-strong"><?= e($doctor['credential']); ?></dd>
            <dt class="mt-item text-muted">In the clinic</dt>
            <dd class="text-strong"><?= e($doctor['days']); ?></dd>
          </div>
          <div>
            <dt class="text-muted">Treatments</dt>
            <?php foreach ($doctor['treatments'] as $treatment): ?>
              <dd><?php component('link', ['label' => $treatment['name'], 'href' => url('treatments/' . $treatment['slug']), 'variant' => 'standalone']); ?></dd>
            <?php endforeach; ?>
          </div>
        </dl>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php
});

page_section_card('nurses', 'Nurses', 'They assist in theatre, run sessions and check on you afterwards.', fn () => $person_list($nurses));
page_section_card('front-desk', 'Front Desk', 'They handle your visits, orders and payments.', fn () => $person_list($clerks));

page_shell([
  'header'  => [
    'title'   => 'Our Team',
    'text'    => 'The people who plan, carry out and follow up your treatment in Cyberjaya.',
    'actions' => $header_actions,
    'media'   => $header_media,
  ],
  'menu'    => ['label' => 'Parts of the team', 'links' => $sections],
  'side'    => ['label' => 'Contact us', 'content' => $side_content],
  'content' => ob_get_clean(),
]);
