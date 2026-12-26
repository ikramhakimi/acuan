<?php
/**
 * Card that shows one testimonial at a time. Behaviour is in testimonials.js.
 * All slides share one grid cell, so the card keeps the height of the longest one.
 * Data: $testimonials (records from data/testimonials.php).
 */
$testimonials = array_values($testimonials);
$slide_total  = count($testimonials);
?>
<section
  class="testimonials flex min-w-0 flex-col gap-section rounded-container-lg bg-muted p-container-lg sm:p-container-xl md:max-lg:gap-group md:max-lg:p-container-lg js-testimonials"
  aria-roledescription="carousel"
  aria-label="From our customers"
>
  <div class="testimonials-header flex h-6 items-start justify-between gap-item">
    <p class="text-xs font-medium text-strong">From Our Customers</p>
    <span class="testimonials-mark text-6xl font-bold select-none" aria-hidden="true">“</span>
  </div>
  <div class="testimonials-slides grid flex-1" aria-live="polite" aria-atomic="true">
    <?php foreach ($testimonials as $index => $testimonial): ?>
      <figure
        class="testimonials-slide col-start-1 row-start-1 flex flex-col gap-item <?= $index > 0 ? 'invisible ' : ''; ?>js-testimonials-slide"
        role="group"
        aria-roledescription="slide"
        aria-label="<?= e($index + 1 . ' of ' . $slide_total); ?>"
      >
        <?php
        $star_rating = $testimonial['rating'];
        include __DIR__ . '/rating-stars.php';
        ?>
        <blockquote class="testimonials-quote text-3xl font-medium tracking-tight text-pretty text-strong">
          <p><?= e($testimonial['quote']); ?></p>
        </blockquote>
        <figcaption class="testimonials-author mt-auto flex items-center gap-inset pt-group">
          <?php component('avatar', [
            'name'       => $testimonial['name'],
            'src'        => asset($testimonial['photo']),
            'size'       => 'lg',
            'decorative' => true,
          ]); ?>
          <div class="min-w-0">
            <p class="font-medium text-strong"><?= e($testimonial['name']); ?></p>
            <p class="text-xs"><?= e($testimonial['place']); ?></p>
          </div>
        </figcaption>
      </figure>
    <?php endforeach; ?>
  </div>
  <?php // Hidden until the script runs: without it the buttons do nothing. ?>
  <div class="testimonials-footer invisible flex items-center justify-between gap-item js-testimonials-controls">
    <div class="flex items-center gap-item">
      <div class="testimonials-dots -ml-2 flex" role="group" aria-label="Choose a testimonial">
        <?php foreach ($testimonials as $index => $testimonial): ?>
          <button
            class="testimonials-dot group/dot grid h-control-md w-6 cursor-pointer place-items-center rounded-control outline-ring focus-visible:outline-2 js-testimonials-dot"
            type="button"
            aria-label="Show testimonial <?= e($index + 1); ?>"
            aria-current="<?= $index === 0 ? 'true' : 'false'; ?>"
          >
            <span class="size-1.5 rounded-full bg-control group-aria-[current=true]/dot:bg-inverse"></span>
          </button>
        <?php endforeach; ?>
      </div>
      <p class="testimonials-count text-xs tabular-nums" aria-hidden="true">
        <span class="js-testimonials-current">1</span> / <?= e($slide_total); ?>
      </p>
    </div>
    <div class="testimonials-buttons flex gap-related">
      <?php component('button', [
        'label'     => 'Previous testimonial',
        'variant'   => 'secondary',
        'icon'      => 'arrow-left',
        'icon_only' => true,
        'class'     => 'js-testimonials-previous',
      ]); ?>
      <?php component('button', [
        'label'     => 'Next testimonial',
        'variant'   => 'secondary',
        'icon'      => 'arrow-right',
        'icon_only' => true,
        'class'     => 'js-testimonials-next',
      ]); ?>
    </div>
  </div>
</section>
