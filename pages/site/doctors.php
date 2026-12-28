<?php
/**
 * Doctors and the rest of the clinic team, as one directory: doctors in rows, then nurses and the front desk in tabs.
 * Doctors come from data/doctors.php, nurses and clerks from data/team.php, and who does which treatment from
 * data/treatment-details.php. A portrait at public/images/doctors/dr-<id>.webp replaces a doctor's small photo.
 */
require_once __DIR__ . '/data/data.php';

$page_title       = 'Our Doctors and Team | RR HairClinic';
$page_description = 'Meet the doctors, nurses and front desk team at RR HairClinic.';
$page_current     = 'doctors';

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

$nurses  = $team['nurses'];
$clerks  = $team['clerks'];
$support = array_merge($nurses, $clerks);
$counts  = ['Doctors' => count($doctors), 'Nurses' => count($nurses), 'Front desk' => count($clerks)];

$person_list = function (array $people) use ($avatar): string {
  ob_start();
  ?>
  <ul class="grid gap-x-group sm:grid-cols-2 lg:grid-cols-3" role="list">
    <?php foreach ($people as $person): ?>
      <li class="flex items-center gap-inset border-b border-border py-row-y-md">
        <img class="size-16 shrink-0 rounded-container object-cover" src="<?= e($avatar($person['photo'])); ?>" alt="" loading="lazy">
        <div class="min-w-0">
          <h3 class="text-lg font-semibold text-strong"><?= e($person['name']); ?></h3>
          <p><?= e($person['role']); ?></p>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php
  return (string) ob_get_clean();
};
?>
<div class="doctors mx-auto grid w-full max-w-page gap-page-y px-gutter">
  <div class="grid gap-section">
    <header class="grid items-end gap-group lg:grid-cols-12">
      <div class="grid gap-item lg:col-span-7">
        <h1 class="text-5xl font-semibold tracking-tight text-strong">Our team</h1>
        <p class="max-w-medium text-xl text-pretty">The people who plan, carry out and follow up your treatment in Cyberjaya.</p>
      </div>
      <dl class="grid grid-cols-3 gap-item lg:col-span-5">
        <?php foreach ($counts as $label => $count): ?>
          <div class="flex flex-col-reverse justify-end border-l border-border pl-inset">
            <dt><?= e($label); ?></dt>
            <dd class="text-3xl font-semibold text-strong tabular-nums"><?= $count; ?></dd>
          </div>
        <?php endforeach; ?>
      </dl>
    </header>

    <section aria-labelledby="doctors-title">
      <h2 class="border-b border-strong pb-row-y-sm text-2xl font-semibold text-strong" id="doctors-title">Doctors</h2>
      <ul role="list">
        <?php foreach ($doctors as $doctor_id => $doctor): ?>
          <li class="grid gap-group border-b border-border py-container-lg md:grid-cols-12">
            <div class="flex items-start gap-item md:col-span-4">
              <?php if ($doctor['photo'] !== ''): ?>
                <img class="size-24 shrink-0 rounded-container object-cover" src="<?= e(asset($doctor['photo'])); ?>" alt="">
              <?php else: ?>
                <span class="grid size-24 shrink-0 place-items-center rounded-container bg-muted text-2xl font-semibold text-strong" aria-hidden="true"><?= e($doctor['initials']); ?></span>
              <?php endif; ?>
              <div>
                <h3 class="text-xl font-semibold text-strong"><?= e($doctor['name']); ?></h3>
                <p><?= e($doctor['role']); ?></p>
              </div>
            </div>
            <dl class="grid content-start gap-item sm:grid-cols-2 md:col-span-6">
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
            <div class="md:col-span-2 md:justify-self-end">
              <?php component('button', [
                'label' => 'Ask ' . $doctor['short_name'],
                'href'  => url('contact?doctor=' . $doctor_id),
                'size'  => 'lg',
              ]); ?>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
  </div>

  <section class="grid gap-item" aria-labelledby="support-title">
    <h2 class="text-2xl font-semibold text-strong" id="support-title">Nurses and front desk</h2>
    <?php component('tabs', [
      'id'    => 'doctors-team',
      'label' => 'Filter the team',
      'tabs'  => [
        ['label' => 'Everyone', 'content' => $person_list($support)],
        ['label' => 'Nurses', 'content' => $person_list($nurses)],
        ['label' => 'Front desk', 'content' => $person_list($clerks)],
      ],
    ]); ?>
  </section>
</div>
