<?php
/**
 * Block:     announcement-bar
 * Structure: A named region above navigation, with one offer and action or a list of benefits, then Dismiss.
 * Data:      Choose sale, update, countdown or marquee. Replace the sample links, copy and weekly deadline.
 * Behavior:  Load announcement-bar.js in scripts/app.js for the timer and marquee. The shared alert.js handles
 *            dismissal and focus return, just as it does for Announcement. Without JS the date and list stay still.
 */
$view     = $view ?? 'sale';
$shop     = url('docs/blocks/ecommerce/product-listing/preview');
$features = url('docs/blocks/marketing/features/preview?view=tabs');
$deadline = new DateTimeImmutable('next Monday midnight', new DateTimeZone('Asia/Kuala_Lumpur'));
$units    = ['Days', 'Hrs', 'Min', 'Sec'];
$benefits = [
  'Free delivery over $80',
  '30 days to return your order',
  'Save $8 on the rounded vase',
  'Free pickup in store',
  'Two years of free repairs',
];

$styles = [
  'sale'      => 'bg-primary text-on-primary',
  'update'    => 'border-b border-border bg-surface text-strong',
  'countdown' => 'bg-ink text-on-ink',
  'marquee'   => 'bg-danger text-on-danger',
];
$bar_class = class_names('announcement-bar w-full text-base', variant($styles, $view), 'js-alert');
$container = class_names(
  'announcement-bar-container flex items-center gap-item px-container sm:px-related',
  $view === 'countdown' ? 'py-row-y-md' : 'py-row-y-sm md:py-row-y-xs'
);
$focus     = $view === 'update' ? '' : 'focus-visible:outline-current';
$control   = class_names('text-inherit hover:bg-current/10 active:bg-current/20', $focus);
$action    = [
  'shape'         => 'pill',
  'size'          => 'compact',
  'icon'          => 'arrow-right',
  'icon_position' => 'end',
  'variant'       => $view === 'update' ? 'dark' : 'secondary',
  'class'         => class_names('announcement-bar-action', $view === 'update' ? '' : 'focus-visible:outline-surface'),
];
?>
<section class="<?= e($bar_class); ?>" aria-label="Announcement">
  <div class="<?= e($container); ?>">
    <?php if ($view === 'marquee'): ?>
      <div class="announcement-bar-benefits flex min-w-0 flex-1 items-center gap-item js-announcement-bar-benefits">
        <?php component('icon', ['name' => 'tag', 'class' => 'announcement-bar-tag']); ?>
        <div class="announcement-bar-window min-w-0 flex-1 overflow-hidden">
          <div class="announcement-bar-track">
            <ul class="announcement-bar-list flex flex-wrap justify-start md:justify-around gap-y-related font-medium">
              <?php foreach ($benefits as $benefit): ?>
                <li class="announcement-bar-benefit flex items-center gap-item pr-item">
                  <span class="announcement-bar-dot size-1 shrink-0 rounded-full bg-current" aria-hidden="true"></span>
                  <?= e($benefit); ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
        <button
          class="announcement-bar-toggle hidden size-control-lg shrink-0 cursor-pointer items-center justify-center
                 rounded-full hover:bg-current/10 focus-visible:outline-current
                 focus-visible:outline-2 focus-visible:outline-offset-2"
          type="button"
          aria-label="Pause announcements"
        >
          <?php component('icon', ['name' => 'pause']); ?>
          <?php component('icon', ['name' => 'play', 'class' => 'hidden']); ?>
        </button>
      </div>
    <?php elseif ($view === 'countdown'): ?>
      <div class="announcement-bar-offer flex flex-1 flex-col items-start gap-item md:flex-row md:items-center
                  md:justify-center md:pl-13 lg:gap-group js-announcement-bar-offer">
        <div class="announcement-bar-deal">
          <p class="announcement-bar-kicker text-sm font-medium text-ink-accent">This week’s offer</p>
          <p class="announcement-bar-title text-lg font-semibold">Save $33 on the First Home Set</p>
        </div>
        <div class="announcement-bar-clock flex shrink-0 flex-wrap items-center gap-related">
          <time class="announcement-bar-end text-on-ink-body" datetime="<?= e($deadline->format('c')); ?>">
            Ends <?= e($deadline->format('j M Y, H:i')); ?> MYT
          </time>
          <span class="announcement-bar-remaining hidden items-center gap-tight tabular-nums" role="timer">
            <?php foreach ($units as $index => $unit): ?>
              <?php if ($index > 0): ?>
                <span class="announcement-bar-separator text-on-ink-muted" aria-hidden="true">:</span>
              <?php endif; ?>
              <span class="announcement-bar-unit flex w-control-md flex-col items-center
                           rounded-control bg-current/10 py-tight lg:w-control-lg">
                <span class="announcement-bar-value text-xl leading-5 font-semibold"></span>
                <span class="announcement-bar-label text-sm text-on-ink-body"><?= e($unit); ?></span>
              </span>
            <?php endforeach; ?>
          </span>
          <button class="announcement-bar-switch hidden min-h-control-lg cursor-pointer rounded-item text-sm text-on-ink-body
                         underline underline-offset-4 hover:decoration-2 focus-visible:outline-current
                         focus-visible:outline-2 focus-visible:outline-offset-2"
                  type="button">Show Date</button>
        </div>
        <?php component('button', ['label' => 'Shop the Sale', 'href' => $shop] + $action); ?>
      </div>
    <?php else: ?>
      <div class="announcement-bar-content flex min-w-0 flex-1 flex-col items-start gap-related
                  md:pl-13 md:flex-row md:items-center md:justify-center md:gap-item">
        <?php if ($view === 'update'): ?>
          <p class="announcement-bar-news">
            <?php component('badge', [
              'label'   => 'New',
              'variant' => 'highlight',
              'dot'     => true,
              'class'   => 'mr-related align-middle',
            ]); ?>
            Track online and in-store sales in one dashboard.
          </p>
          <?php component('button', ['label' => 'Try the Dashboard', 'href' => $features] + $action); ?>
        <?php else: ?>
          <p class="announcement-bar-sale flex items-center gap-related text-lg font-medium">
            <?php component('icon', ['name' => 'tag']); ?>
            Save up to $33 on homeware
          </p>
          <?php component('button', ['label' => 'Shop the Sale', 'href' => $shop] + $action); ?>
        <?php endif; ?>
      </div>
    <?php endif; ?>
    <?php component('button', [
      'label'     => 'Dismiss announcement',
      'icon'      => 'x',
      'icon_only' => true,
      'variant'   => 'ghost',
      'shape'     => 'pill',
      'class'     => class_names('announcement-bar-dismiss self-start md:self-center', $control, 'js-alert-dismiss'),
    ]); ?>
  </div>
</section>
