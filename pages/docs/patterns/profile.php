<?php $numbers = ['Guides' => '24', 'Followers' => '3,180', 'Following' => '212']; ?>
<?php ob_start(); ?>
<img class="h-40 w-full bg-media object-cover" src="<?= e(asset('samples/homeware/design-studio.webp')); ?>" alt="" loading="lazy">
<?php $media = ob_get_clean(); ?>
<?php ob_start(); ?>
<div class="grid gap-item">
  <div class="flex items-end justify-between gap-item">
    <span class="relative -mt-16 size-20 shrink-0 overflow-hidden rounded-full bg-media ring-4 ring-surface">
      <img class="size-full object-cover" src="<?= e(asset('images/avatars/female-02-md.webp')); ?>" alt="">
    </span>
    <div class="flex gap-related">
      <?php component('button', ['label' => 'Message', 'icon' => 'mail', 'icon_only' => true, 'variant' => 'secondary']); ?>
      <?php component('button', ['label' => 'Follow']); ?>
    </div>
  </div>
  <div class="grid gap-item sm:grid-cols-2">
    <div class="grid gap-tight">
      <h2 class="text-card-title text-strong">Mei Ling Tan</h2>
      <p class="leading-content">Stylist and writer. Small rooms, slow mornings and too many bowls.</p>
    </div>
    <dl class="grid grid-cols-3 content-start gap-item sm:text-right">
      <?php foreach ($numbers as $label => $value): ?>
        <div class="flex flex-col-reverse"><dt class="text-hint text-muted"><?= e($label); ?></dt><dd class="text-section-title text-strong"><?= e($value); ?></dd></div>
      <?php endforeach; ?>
    </dl>
  </div>
</div>
<?= $pattern_card(['media' => $media, 'content' => ob_get_clean()]); ?>
