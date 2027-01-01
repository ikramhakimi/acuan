<?php ob_start(); ?>
<div class="grid gap-item">
  <div class="flex items-center gap-inset rounded-control bg-muted p-inset">
    <img class="size-14 shrink-0 rounded-control bg-media object-cover overlay-border" src="<?= e(asset('samples/homeware/round-stool.webp')); ?>" alt="" loading="lazy">
    <div class="grid min-w-0 flex-1">
      <p class="font-medium text-strong">Round Stool</p>
      <p class="text-muted">2 bought, $120.00 each</p>
    </div>
  </div>
  <div class="grid gap-item sm:grid-cols-2">
    <?php component('input-number', [
      'label' => 'Quantity',
      'name'  => 'pattern_refund_quantity',
      'value' => 1,
      'min'   => 1,
      'max'   => 2,
    ]); ?>
    <?php component('select', [
      'label'   => 'Reason',
      'name'    => 'pattern_refund_reason',
      'options' => ['damaged' => 'Arrived damaged', 'wrong' => 'Wrong item', 'changed' => 'Changed their mind'],
      'value'   => 'damaged',
    ]); ?>
  </div>
  <?php component('checkbox', ['label' => 'Put the item back in stock', 'name' => 'pattern_refund_stock']); ?>
  <dl class="grid gap-related border-t border-border pt-item">
    <div class="flex justify-between gap-item"><dt>Item</dt><dd class="text-strong tabular-nums">$120.00</dd></div>
    <div class="flex justify-between gap-item"><dt>Tax (6%)</dt><dd class="text-strong tabular-nums">$7.20</dd></div>
    <div class="flex items-baseline justify-between gap-item text-strong"><dt class="font-medium">Refund to Visa 4242</dt><dd class="text-section-title tabular-nums">$127.20</dd></div>
  </dl>
</div>
<?= $pattern_dialog([
  'id'          => 'pattern-dialog-refund',
  'title'       => 'Refund order 1271',
  'description' => 'The money arrives in 3 to 5 working days.',
  'content'     => ob_get_clean(),
  'actions'     => [
    ['label' => 'Refund $127.20'],
    ['label' => 'Cancel', 'variant' => 'secondary'],
  ],
]); ?>
