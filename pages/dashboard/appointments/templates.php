<?php
/**
 * HTML that appointments.js copies, so the parts it adds are the real components.
 * __ID__ becomes the number of the appointment. Text always goes in with textContent.
 */
const APPOINTMENT_PAGE_LIMIT = 6;

$cell_classes = 'px-row-x py-row-y-md';

$name_classes = class_names(
  'relative cursor-pointer rounded-item text-left font-medium text-strong underline-offset-4 hover:underline',
  'outline-ring focus-visible:outline-2 focus-visible:outline-offset-2',
  'pointer-coarse:after:absolute pointer-coarse:after:-inset-y-3 pointer-coarse:after:inset-x-0',
  'js-dialog-open js-appt-details'
);

$menu_items = [[
  'label'      => 'View Details',
  'icon'       => 'eye',
  'class'      => 'js-dialog-open js-appt-details',
  'attributes' => ['aria-haspopup' => 'dialog', 'data-dialog' => 'appt-details'],
]];
foreach (array_unique($appointment_steps) as $step_label) {
  $menu_items[] = [
    'label'      => $step_label,
    'icon'       => 'check',
    'class'      => 'js-appt-next',
    'attributes' => ['data-label' => $step_label],
  ];
}
$menu_items[] = ['label' => 'Send Reminder', 'icon' => 'bell', 'class' => 'js-appt-remind'];
$menu_items[] = [
  'label'      => 'Book Again',
  'icon'       => 'calendar',
  'class'      => 'js-dialog-open js-appt-new js-appt-rebook',
  'attributes' => ['aria-haspopup' => 'dialog', 'data-dialog' => 'appt-new'],
];
$menu_items[] = [
  'label'      => 'Cancel Appointment',
  'icon'       => 'x',
  'variant'    => 'danger',
  'class'      => 'js-dialog-open js-appt-cancel',
  'attributes' => ['aria-haspopup' => 'dialog', 'data-dialog' => 'appt-cancel'],
];

$avatar_sizes = ['row' => 'md', 'details' => 'lg'];
?>
<template class="js-appt-row-template">
  <tr class="appt-row js-appt-row" data-appointment="__ID__">
    <td class="<?= e($cell_classes); ?> align-top whitespace-nowrap tabular-nums @xl:align-middle">
      <span class="block text-hint text-muted js-appt-date"></span>
      <span class="block font-medium text-strong js-appt-time"></span>
    </td>
    <th class="<?= e($cell_classes); ?> w-full text-left font-normal @xl:w-auto" scope="row">
      <div class="flex items-start gap-inset @xl:items-center">
        <span class="js-appt-avatar"></span>
        <div class="grid min-w-0 justify-items-start gap-tight @xl:gap-0">
          <button class="<?= e($name_classes); ?>" type="button" aria-haspopup="dialog" data-dialog="appt-details"></button>
          <span class="hidden text-hint text-muted tabular-nums @xl:block js-appt-reference"></span>
          <?php // On a narrow list these replace the columns that do not fit. ?>
          <span class="text-hint text-muted @xl:hidden js-appt-short"></span>
          <span class="@xl:hidden js-appt-badge"></span>
        </div>
      </div>
    </th>
    <td class="<?= e($cell_classes); ?> hidden @xl:table-cell">
      <span class="block js-appt-service"></span>
      <span class="block text-hint text-muted @4xl:hidden js-appt-clinician"></span>
      <span class="hidden text-hint text-muted @4xl:block js-appt-length"></span>
    </td>
    <td class="<?= e($cell_classes); ?> hidden @4xl:table-cell">
      <span class="block js-appt-clinician"></span>
      <span class="block text-hint text-muted js-appt-room"></span>
    </td>
    <td class="<?= e($cell_classes); ?> hidden whitespace-nowrap @xl:table-cell"><span class="js-appt-badge"></span></td>
    <td class="<?= e($cell_classes); ?> align-top @xl:align-middle">
      <div class="flex items-center justify-end gap-related pointer-coarse:gap-item">
        <div class="hidden @3xl:contents">
          <?php foreach (array_unique($appointment_steps) as $step_label): ?>
            <?php component('button', [
              'label'      => $step_label,
              'variant'    => 'secondary',
              'size'       => 'sm',
              'class'      => 'js-appt-next',
              'attributes' => ['data-label' => $step_label],
            ]); ?>
          <?php endforeach; ?>
        </div>
        <?php component('menu', [
          'id'      => 'appt-menu-__ID__',
          'align'   => 'end',
          'trigger' => [
            'label'     => 'Actions',
            'icon'      => 'ellipsis',
            'icon_only' => true,
            'variant'   => 'ghost',
            'size'      => 'sm',
            'class'     => 'js-appt-menu',
          ],
          'items'   => $menu_items,
        ]); ?>
      </div>
    </td>
  </tr>
</template>

<?php foreach ($appointment_statuses as $status => [$status_label, $status_variant]): ?>
  <template class="js-appt-badge-template" data-status="<?= e($status); ?>"><?php component('badge', ['label' => $status_label, 'variant' => $status_variant]); ?></template>
<?php endforeach; ?>

<?php // The name is always beside it, so the avatar is decoration. The script sets the initials and the picture. ?>
<?php foreach ($avatar_sizes as $place => $avatar_size): ?>
  <template class="js-appt-avatar-template" data-place="<?= e($place); ?>"><?php component('avatar', [
    'name'       => 'A',
    'src'        => 'data:,',
    'size'       => $avatar_size,
    'decorative' => true,
  ]); ?></template>
<?php endforeach; ?>

<?php // The pagination component is made on the server, so every page it can show is made ahead. ?>
<?php for ($page_count = 2; $page_count <= APPOINTMENT_PAGE_LIMIT; $page_count++): ?>
  <?php for ($page = 1; $page <= $page_count; $page++): ?>
    <template class="js-appt-pages-template" data-pages="<?= e($page . '-' . $page_count); ?>"><?php component('pagination', [
      'page'       => $page,
      'page_count' => $page_count,
      'href'       => '#appt-schedule-title',
      'label'      => 'Appointment pages',
      'align'      => 'end',
    ]); ?></template>
  <?php endfor; ?>
<?php endfor; ?>

<template class="js-appt-error-template"><?php component('alert', [
  'title'    => 'Appointments did not load',
  'message'  => 'Check your connection, then try again. Nothing was changed.',
  'variant'  => 'danger',
  'announce' => true,
]); ?></template>

<?php // An event of the timeline. data-kind is done, next or stopped, and the icon and text say the same as the color. ?>
<template class="js-appt-event-template">
  <li class="group/event relative flex gap-inset pb-item last:pb-0">
    <span class="absolute top-6 bottom-1 left-2.5 w-px bg-border group-last/event:hidden" aria-hidden="true"></span>
    <span class="grid size-5 shrink-0 place-items-center rounded-full border border-transparent bg-inverse text-on-inverse group-data-[kind=next]/event:border-dashed group-data-[kind=next]/event:border-control group-data-[kind=next]/event:bg-surface group-data-[kind=stopped]/event:bg-danger" aria-hidden="true">
      <?php component('icon', ['name' => 'check', 'size' => 'sm', 'class' => 'hidden p-0.5 group-data-[kind=done]/event:block']); ?>
      <?php component('icon', ['name' => 'x', 'size' => 'sm', 'class' => 'hidden p-0.5 group-data-[kind=stopped]/event:block']); ?>
    </span>
    <div class="grid min-w-0">
      <p class="font-medium text-strong group-data-[kind=next]/event:font-normal group-data-[kind=next]/event:text-body js-appt-event-label"></p>
      <p class="text-hint text-muted tabular-nums js-appt-event-text"></p>
    </div>
  </li>
</template>
