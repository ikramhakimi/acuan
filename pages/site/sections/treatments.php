<?php
// Treatments of the clinic: three as cards, then the rest as a list. Records come from data/treatments.php and photos
// from data/treatment-details.php.
require_once __DIR__ . '/../data/data.php';

$treatments       = site_data('treatments');
$treatment_photos = array_map(
  fn (array $details): string => $details['photo']['src'] ?? '',
  require __DIR__ . '/../data/treatment-details.php'
);

$featured_ids        = array_flip(['TRT-001', 'TRT-002', 'TRT-003']);
$featured_treatments = array_intersect_key($treatments, $featured_ids);
$more_treatments     = array_diff_key($treatments, $featured_ids);

// The button shows on hover where there is a mouse, and always on touch screens. Same as the product card.
$action_classes = class_names(
  'treatment-card-action absolute inset-x-inset bottom-inset flex justify-center transition-opacity duration-normal',
  'motion-reduce:transition-none pointer-fine:opacity-0 pointer-fine:group-hover/treatment:opacity-100',
  'pointer-fine:focus-within:opacity-100'
);
?>
<section class="home-treatments scroll-mt-section py-section md:py-page-y" id="treatments" aria-labelledby="home-treatments-title">
  <div class="home-treatments-container mx-auto grid w-full max-w-page gap-section px-gutter">
    <div class="home-treatments-heading grid gap-item sm:justify-items-center sm:text-center">
      <p class="text-sm text-muted uppercase">Treatments</p>
      <h2
        class="max-w-reading text-3xl font-display font-semibold text-balance text-strong lg:text-5xl"
        id="home-treatments-title"
      >
        Treatments your doctor may suggest after your assessment
      </h2>
    </div>

    <ul class="home-treatments-list grid gap-x-inset gap-y-group sm:grid-cols-3">
      <?php foreach ($featured_treatments as $id => $treatment): ?>
        <li class="treatment-card group/treatment grid min-w-0 content-start gap-item">
          <div class="treatment-card-media relative rounded-container overlay-border">
            <?php component('image', ['src' => asset($treatment_photos[$id]), 'ratio' => 'square']); ?>
            <div class="<?= e($action_classes); ?>">
              <?php component('button', [
                'label'         => 'Learn More',
                'href'          => url('treatments/' . $treatment['slug']),
                'variant'       => 'secondary',
                'shape'         => 'pill',
                'icon'          => 'arrow-right',
                'icon_position' => 'end',
                'attributes'    => ['aria-label' => 'Learn More: ' . $treatment['name']],
              ]); ?>
            </div>
          </div>
          <div class="treatment-card-content">
            <p class="mb-1 text-sm text-muted"><?= e($treatment['type']); ?></p>
            <h3 class="text-lg font-semibold text-pretty text-strong">
              <?php component('link', ['label' => $treatment['name'], 'href' => url('treatments/' . $treatment['slug']), 'variant' => 'standalone']); ?>
            </h3>
            <p class="text-pretty"><?= e($treatment['summary']); ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>

    <div class="home-treatments-more mx-auto w-full max-w-content">
      <div class="flex items-baseline justify-between gap-item border-b border-border pb-row-y-md">
        <h3 class="text-lg font-semibold text-strong">More Treatments</h3>
        <?php component('link', ['label' => 'Browse more', 'href' => url('treatments'), 'variant' => 'standalone']); ?>
      </div>
      <ul class="grid gap-x-group sm:grid-cols-2">
        <?php foreach ($more_treatments as $id => $treatment): ?>
          <li class="border-b border-dashed border-border">
            <a
              class="group/row flex items-center gap-inset rounded-control py-row-y-lg outline-ring focus-visible:outline-2"
              href="<?= e(url('treatments/' . $treatment['slug'])); ?>"
            >
              <?php if (!empty($treatment_photos[$id])): ?>
                <img
                  class="size-16 shrink-0 rounded-container bg-muted object-cover"
                  src="<?= e(asset($treatment_photos[$id])); ?>"
                  alt=""
                  loading="lazy"
                  decoding="async"
                >
              <?php else: ?>
                <span class="grid size-16 shrink-0 place-items-center rounded-container bg-muted text-muted">
                  <?php component('icon', ['name' => 'image']); ?>
                </span>
              <?php endif; ?>
              <span class="grid min-w-0">
                <span class="font-semibold text-strong underline-offset-4 group-hover/row:underline"><?= e($treatment['name']); ?></span>
                <span class="text-pretty"><?= e($treatment['summary']); ?></span>
              </span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
