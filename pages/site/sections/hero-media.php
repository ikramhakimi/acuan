<?php // Shared by the hero variations. Set $results_id to a different value for each one on a page. ?>
<div class="home-hero-media grid gap-inset lg:grid-cols-3">
  <?php // No set height: the grid stretches it to the comparison beside it. ?>
  <figure class="home-testimonial flex flex-col justify-between gap-group rounded-container-lg bg-muted p-container-lg">
    <blockquote class="home-testimonial-quote text-2xl font-semibold text-balance text-strong">
      <p>“<?= e($testimonial['quote']); ?>”</p>
    </blockquote>
    <figcaption class="home-testimonial-author flex items-center gap-related">
      <?php component('avatar', ['name' => $testimonial['name'], 'src' => $testimonial['photo'], 'decorative' => true]); ?>
      <div class="min-w-0">
        <p class="font-medium text-strong"><?= e($testimonial['name']); ?></p>
        <p class="text-muted"><?= e($testimonial['meta']); ?></p>
      </div>
    </figcaption>
  </figure>
  <div class="home-results min-w-0 self-start lg:col-span-2">
    <?php component('comparison', [
      'id'         => $results_id,
      'label'      => 'Divider between month 0 and the chosen month',
      'tabs_label' => 'Treatment month',
      'before'     => ['content' => '<div class="size-full bg-pressed"></div>', 'label' => 'Month 0'],
      'tabs'       => $month_tabs,
      'ratio'      => 'photo',
      'class'      => 'lg:[&_.comparison-frame]:aspect-video', // 16:9 on desktop only.
    ]); ?>
  </div>
</div>
