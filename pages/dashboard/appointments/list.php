<?php
/**
 * One tab of the appointments prototype: search and filters, then one of five views, then count and pages.
 * Data: $list_name (today, upcoming or past), $list and $appointment_data. appointments.js fills the rows.
 */
$list_id           = 'appt-' . $list_name;
$clinician_options = ['' => 'All clinicians'] + array_map(fn ($clinician) => $clinician['name'], $appointment_data['clinicians']);

// The classes of the table component, whose cells take text only. Columns join as the list gets wider.
$heading_classes = 'px-row-x py-row-y-sm text-left text-sm font-normal whitespace-nowrap text-muted';
$columns         = [
  [$list['when'], ''],
  ['Patient', ''],
  ['Service', 'hidden @xl:table-cell'],
  ['Clinician', 'hidden @4xl:table-cell'],
  ['Status', 'hidden @xl:table-cell'],
];

$skeleton_widths = [['w-32', 'w-24'], ['w-40', 'w-20'], ['w-28', 'w-24'], ['w-36', 'w-20'], ['w-32', 'w-24'], ['w-40', 'w-20']];
?>
<div class="appt-list @container grid gap-item pt-item outline-hidden js-appt-list" data-list="<?= e($list_name); ?>" tabindex="-1">
  <div class="appt-filters grid grid-cols-2 items-end gap-item @xl:grid-cols-12" role="search" aria-label="<?= e($list['label']); ?> appointments">
    <?php component('input-group', [
      'label'      => 'Search',
      'name'       => $list_name . '_search',
      'id'         => $list_id . '-search',
      'type'       => 'search',
      'start'      => [['icon' => 'search']],
      'class'      => 'col-span-2 @xl:col-span-4 @4xl:col-span-5',
      'attributes' => ['placeholder' => 'Name, phone or reference', 'autocomplete' => 'off', 'data-filter' => 'query'],
    ]); ?>
    <?php component('select', [
      'label'      => 'Status',
      'name'       => $list_name . '_status',
      'id'         => $list_id . '-status',
      'options'    => ['' => 'All statuses'] + $list['statuses'],
      'class'      => '@xl:col-span-3',
      'attributes' => ['data-filter' => 'status'],
    ]); ?>
    <?php component('select', [
      'label'      => 'Clinician',
      'name'       => $list_name . '_clinician',
      'id'         => $list_id . '-clinician',
      'options'    => $clinician_options,
      'class'      => '@xl:col-span-3',
      'attributes' => ['data-filter' => 'clinician'],
    ]); ?>
    <?php component('button', [
      'label'      => 'Clear',
      'variant'    => 'secondary',
      'disabled'   => true,
      'class'      => 'col-span-2 disabled:hidden @xl:disabled:inline-flex @4xl:col-span-1 js-appt-clear',
      'attributes' => ['aria-label' => 'Clear search and filters'],
    ]); ?>
  </div>

  <div class="appt-views min-w-0">
    <div class="appt-table w-full min-w-0 overflow-x-auto rounded-container border border-border bg-surface outline-ring focus-visible:outline-2 js-appt-view" data-view="table" tabindex="0" role="region" aria-label="<?= e($list['label']); ?> appointments" hidden>
      <table class="w-full text-base text-body">
        <thead class="border-b border-border bg-muted">
          <tr>
            <?php foreach ($columns as [$column, $column_class]): ?>
              <th class="<?= e(class_names($heading_classes, $column_class)); ?>" scope="col"><?= e($column); ?></th>
            <?php endforeach; ?>
            <th class="<?= e($heading_classes); ?>" scope="col"><span class="sr-only">Actions</span></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-border js-appt-rows"></tbody>
      </table>
    </div>

    <div class="appt-loading overflow-hidden rounded-container border border-border bg-surface js-appt-view" data-view="loading" hidden>
      <p class="border-b border-border bg-muted px-row-x py-row-y-sm text-hint text-muted">
        <?php component('shimmer', ['text' => 'Loading appointments…']); ?>
      </p>
      <ul class="divide-y divide-border" aria-hidden="true">
        <?php foreach ($skeleton_widths as [$name_width, $text_width]): ?>
          <li class="flex items-center gap-item px-row-x py-row-y-md">
            <span class="h-3 w-10 shrink-0 rounded-item bg-muted"></span>
            <span class="size-control-md shrink-0 rounded-full bg-muted"></span>
            <span class="grid flex-1 gap-related">
              <span class="h-3 rounded-item bg-muted <?= e($name_width); ?>"></span>
              <span class="h-3 rounded-item bg-muted <?= e($text_width); ?>"></span>
            </span>
            <span class="h-6 w-20 shrink-0 rounded-control bg-muted"></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="appt-messages" role="status">
      <div class="rounded-container border border-border bg-surface js-appt-view" data-view="no-results" hidden>
        <?php component('empty', [
          'title'       => 'No appointments match',
          'description' => 'Check the spelling, or clear the search and filters to see the whole list.',
          'icon'        => 'search',
          'actions'     => [['label' => 'Clear Search and Filters', 'variant' => 'secondary', 'class' => 'js-appt-clear']],
        ]); ?>
      </div>
      <div class="rounded-container border border-border bg-surface js-appt-view" data-view="empty" hidden>
        <?php component('empty', [
          'title'       => $list['empty_title'],
          'description' => $list['empty_text'],
          'icon'        => 'calendar',
          'actions'     => $list_name === 'past' ? [] : [[
            'label'      => 'New Appointment',
            'icon'       => 'plus',
            'class'      => 'js-dialog-open js-appt-new',
            'attributes' => ['aria-haspopup' => 'dialog', 'data-dialog' => 'appt-new'],
          ]],
        ]); ?>
      </div>
    </div>

    <div class="appt-error grid justify-items-start gap-item js-appt-view" data-view="error" hidden>
      <div class="w-full js-appt-error-message"></div>
      <?php component('button', ['label' => 'Try Again', 'icon' => 'refresh-cw', 'variant' => 'secondary', 'class' => 'js-appt-retry']); ?>
    </div>
  </div>

  <div class="appt-footer flex flex-col items-end gap-item sm:flex-row sm:items-center">
    <p class="text-hint text-muted tabular-nums js-appt-count" role="status"></p>
    <div class="w-full min-w-0 sm:w-auto sm:flex-1 js-appt-pages"></div>
  </div>
</div>
