<?php
/**
 * Reviews of one product, beside the average and how many reviews gave each rating. Not shown without reviews.
 * Data: $reviews (from data/product-reviews.php) and $rating (average).
 */
$review_count  = count($reviews);
$rating_counts = array_count_values(array_column($reviews, 'rating'));
?>
<section
  class="product-reviews mx-auto grid w-full max-w-page grid-cols-1 scroll-mt-group gap-section px-gutter lg:grid-cols-12"
  id="reviews"
  aria-labelledby="reviews-title"
>
  <div class="product-reviews-summary grid grid-cols-1 content-start gap-group lg:col-span-4">
    <h2 class="text-3xl font-display font-semibold text-strong lg:text-4xl" id="reviews-title">Customer reviews</h2>
    <div class="flex items-center gap-item">
      <p class="text-6xl font-semibold tracking-tight text-strong tabular-nums">
        <?= e(number_format($rating, 1)); ?><span class="sr-only"> out of 5</span>
      </p>
      <div class="grid gap-tight">
        <div class="text-strong" aria-hidden="true">
          <?php
          $star_rating = (int) round($rating);
          include __DIR__ . '/rating-stars.php';
          ?>
        </div>
        <p>From <?= $review_count; ?> <?= $review_count === 1 ? 'review' : 'reviews'; ?></p>
      </div>
    </div>
    <ul class="grid max-w-narrow gap-related">
      <?php for ($stars = 5; $stars >= 1; $stars--): ?>
        <?php $star_count = $rating_counts[$stars] ?? 0; ?>
        <li class="flex items-center gap-inset tabular-nums">
          <span class="w-12 shrink-0"><?= $stars; ?> <?= $stars === 1 ? 'star' : 'stars'; ?></span>
          <svg class="h-2 w-0 min-w-0 flex-1 rounded-full bg-border" aria-hidden="true">
            <rect class="fill-inverse" width="<?= round($star_count / $review_count * 100); ?>%" height="100%" />
          </svg>
          <span class="w-6 shrink-0 text-right"><?= $star_count; ?><span class="sr-only"> <?= $star_count === 1 ? 'review' : 'reviews'; ?></span></span>
        </li>
      <?php endfor; ?>
    </ul>
    <p class="flex gap-related text-sm">
      <?php component('icon', ['name' => 'shield-check']); ?>
      Only customers who bought this product can leave a review.
    </p>
  </div>
  <ul class="product-reviews-list grid gap-inset sm:grid-cols-2 lg:col-span-8">
    <?php foreach ($reviews as $review): ?>
      <li class="product-review flex flex-col gap-item rounded-container border border-border bg-surface p-container-lg">
        <div class="flex items-center justify-between gap-item">
          <div class="text-strong">
            <?php
            $star_rating = $review['rating'];
            include __DIR__ . '/rating-stars.php';
            ?>
          </div>
          <time class="text-sm" datetime="<?= e($review['date']); ?>"><?= e(date('j M Y', strtotime($review['date']))); ?></time>
        </div>
        <p class="text-base text-pretty text-strong"><?= e($review['text']); ?></p>
        <div class="mt-auto flex items-center gap-inset">
          <?php component('avatar', ['name' => $review['name'], 'src' => asset($review['photo']), 'decorative' => true]); ?>
          <span class="font-medium text-strong"><?= e($review['name']); ?></span>
          <?php component('badge', ['label' => 'Verified purchase', 'variant' => 'success', 'class' => 'ml-auto']); ?>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
</section>
