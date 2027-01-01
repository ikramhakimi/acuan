<?php
$lines = [
  ['Dome Table Lamp, 32 cm', 2, '$168.00'],
  ['Round Stool', 1, '$120.00'],
  ['Storage Canister', 3, '$96.00'],
];
$totals = [
  ['label' => 'Subtotal', 'value' => '$384.00'],
  ['label' => 'Delivery', 'value' => 'Free'],
  ['label' => 'Tax (6%)', 'value' => '$23.04'],
];
?>
<?php ob_start(); ?>
<div class="grid gap-group">
  <div class="grid gap-item rounded-control bg-background p-container sm:grid-cols-3">
    <div class="grid content-start gap-tight"><span class="text-hint text-muted">Billed to</span><span class="font-medium text-strong">Northside Studio</span></div>
    <div class="grid content-start gap-tight"><span class="text-hint text-muted">Issued</span><span class="font-medium text-strong">18 Dec 2026</span></div>
    <div class="grid content-start gap-tight"><span class="text-hint text-muted">Due</span><span class="font-medium text-strong">17 Jan 2027</span></div>
  </div>
  <table class="w-full">
    <thead class="text-hint text-muted">
      <tr class="border-b border-border">
        <th class="pb-related text-left font-normal" scope="col">Item</th>
        <th class="px-item pb-related text-right font-normal" scope="col">Qty</th>
        <th class="pb-related text-right font-normal" scope="col">Amount</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-border border-b border-border">
      <?php foreach ($lines as [$item, $quantity, $amount]): ?>
        <tr>
          <th class="py-row-y-md text-left font-medium text-strong" scope="row"><?= e($item); ?></th>
          <td class="px-item py-row-y-md text-right tabular-nums"><?= e($quantity); ?></td>
          <td class="py-row-y-md text-right text-strong tabular-nums"><?= e($amount); ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <dl class="ml-auto grid w-full gap-related sm:w-1/2">
    <?php foreach ($totals as $total): ?>
      <div class="flex justify-between gap-item"><dt><?= e($total['label']); ?></dt><dd class="text-strong tabular-nums"><?= e($total['value']); ?></dd></div>
    <?php endforeach; ?>
    <div class="flex items-baseline justify-between gap-item border-t border-border pt-related text-strong">
      <dt class="font-medium">Total due</dt><dd class="text-section-title tabular-nums">$407.04</dd>
    </div>
  </dl>
  <div class="flex flex-wrap justify-end gap-related">
    <?php component('button', ['label' => 'Download PDF', 'icon' => 'download', 'variant' => 'secondary']); ?>
    <?php component('button', ['label' => 'Pay Invoice']); ?>
  </div>
</div>
<?= $pattern_card([
  'title'         => 'Invoice INV-0192',
  'header_action' => component_html('badge', ['label' => 'Due in 16 days', 'variant' => 'warning']),
  'content'       => ob_get_clean(),
]); ?>
