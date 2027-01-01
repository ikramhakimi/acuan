<?php
/**
 * One month as a grid of buttons, six weeks long. calendar.js writes the names, numbers and states, and hides the
 * weeks it does not need.
 * Data: $id and $props from calendar.php.
 */
$day_classes = class_names(
  'calendar-day relative flex h-control-md w-full cursor-pointer items-center justify-center rounded-control',
  'text-base text-strong tabular-nums hover:bg-hover active:bg-pressed pointer-coarse:h-control-lg',
  'outline-ring focus-visible:outline-2 focus-visible:-outline-offset-2',
  'aria-disabled:cursor-not-allowed aria-disabled:bg-transparent aria-disabled:text-disabled aria-disabled:line-through',
  'aria-pressed:bg-primary aria-pressed:font-medium aria-pressed:text-on-primary aria-pressed:hover:bg-primary-hover',
  'aria-pressed:focus-visible:outline-offset-2 forced-colors:aria-pressed:outline-2',
  // A dot under the number of today.
  'aria-[current=date]:font-semibold aria-[current=date]:after:absolute aria-[current=date]:after:bottom-1',
  'aria-[current=date]:after:size-1 aria-[current=date]:after:rounded-full aria-[current=date]:after:bg-current',
  'js-calendar-day'
);
?>
<div class="calendar-month grid gap-related noscript:hidden js-calendar-month">
  <div class="calendar-header flex items-center justify-between gap-related">
    <?php component('button', [
      'label'     => 'Previous month',
      'icon'      => 'chevron-left',
      'icon_only' => true,
      'variant'   => 'ghost',
      'size'      => 'sm',
      'class'     => 'js-calendar-previous',
    ]); ?>
    <p class="calendar-title text-group-title text-strong js-calendar-title" id="<?= e($id); ?>-month" aria-live="polite"></p>
    <?php component('button', [
      'label'     => 'Next month',
      'icon'      => 'chevron-right',
      'icon_only' => true,
      'variant'   => 'ghost',
      'size'      => 'sm',
      'class'     => 'js-calendar-next',
    ]); ?>
  </div>
  <table class="calendar-grid w-full table-fixed" role="grid" aria-labelledby="<?= e($id); ?>-month">
    <thead>
      <tr>
        <?php for ($day = 0; $day < 7; $day++): ?>
          <th class="calendar-weekday h-6 text-center text-sm font-normal text-muted js-calendar-weekday" scope="col"></th>
        <?php endfor; ?>
      </tr>
    </thead>
    <tbody>
      <?php for ($week = 0; $week < 6; $week++): ?>
        <tr class="js-calendar-week">
          <?php for ($day = 0; $day < 7; $day++): ?>
            <td class="p-px" role="gridcell"><button class="<?= e($day_classes); ?>" type="button" tabindex="-1"></button></td>
          <?php endfor; ?>
        </tr>
      <?php endfor; ?>
    </tbody>
  </table>
</div>
