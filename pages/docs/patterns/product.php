<div class="grid overflow-hidden rounded-container border border-border bg-surface sm:grid-cols-2">
  <div class="grid p-related max-sm:pb-0 sm:pr-0">
    <div class="relative min-h-64 overflow-hidden rounded-container bg-media">
      <img class="absolute inset-0 size-full object-cover" src="<?= e(asset('samples/homeware/dome-table-lamp.webp')); ?>" alt="Dome table lamp on a wooden surface" loading="lazy">
    </div>
  </div>
  <div class="grid content-center gap-group p-container-md">
    <div class="grid justify-items-start gap-related">
      <?php component('badge', ['label' => 'New', 'variant' => 'highlight']); ?>
      <h2 class="text-content-title text-pretty text-strong">Dome Table Lamp</h2>
      <p class="leading-content">A soft, even light for desks and bedside tables. Dims with one touch.</p>
      <p class="text-section-title text-strong">$84.00</p>
    </div>
    <?php component('radio', [
      'legend'  => 'Size',
      'name'    => 'pattern_size',
      'variant' => 'segmented',
      'options' => ['small' => '24 cm', 'medium' => '32 cm', 'large' => '40 cm'],
      'value'   => 'medium',
    ]); ?>
    <div class="flex gap-related">
      <?php component('button', ['label' => 'Add to Cart', 'icon' => 'shopping-cart', 'size' => 'lg', 'class' => 'flex-1']); ?>
      <?php component('button', ['label' => 'Share', 'icon' => 'share-2', 'icon_only' => true, 'size' => 'lg', 'variant' => 'secondary']); ?>
    </div>
    <p class="flex items-center gap-related text-hint text-muted">
      <?php component('icon', ['name' => 'truck', 'size' => 'sm']); ?>
      Free delivery in 2 to 4 days
    </p>
  </div>
</div>
