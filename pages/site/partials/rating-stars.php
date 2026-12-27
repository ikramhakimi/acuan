<?php
/**
 * Row of five stars, with the ones above the rating in grey. The space around each star in rating-star.php is the gap.
 * Data: $star_rating (whole number of stars, 1 to 5).
 */
?>
<div class="rating-stars flex" role="img" aria-label="<?= e($star_rating); ?> out of 5 stars">
  <?php for ($star = 1; $star <= 5; $star++): ?>
    <span class="<?= $star > $star_rating ? 'text-border' : ''; ?>"><?php include __DIR__ . '/rating-star.php'; ?></span>
  <?php endfor; ?>
</div>
