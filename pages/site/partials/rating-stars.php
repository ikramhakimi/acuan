<?php
/**
 * Row of filled stars. The space around each star in rating-star.php is the gap between them.
 * Data: $star_rating (whole number of stars, 1 to 5).
 */
?>
<div class="rating-stars flex" role="img" aria-label="<?= e($star_rating); ?> out of 5 stars">
  <?php for ($star = 1; $star <= $star_rating; $star++): ?>
    <?php include __DIR__ . '/rating-star.php'; ?>
  <?php endfor; ?>
</div>
