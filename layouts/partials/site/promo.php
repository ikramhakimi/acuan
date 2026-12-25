<?php
// Promotion above the navbar. Sample offer: confirm the discount and end date before launch.
// Project version of the announcement component: neutral, centered and with an icon button.
// The .js-alert hooks reuse the dismiss behaviour of alert.js.
$promo_message = 'New Year 2027: enjoy 10% off hair care sets until 31 January 2027.';
?>
<section class="promo relative w-full border-b border-border bg-background js-alert" aria-label="New Year promotion">
  <?php // The equal side padding keeps the text centered and clear of the button. ?>
  <p class="promo-message px-16 py-row-y-md text-center text-sm"><?= e($promo_message); ?></p>
  <div class="promo-dismiss absolute top-related right-gutter">
    <?php component('button', [
      'label'     => 'Dismiss',
      'variant'   => 'ghost',
      'size'      => 'sm',
      'icon'      => 'x',
      'icon_only' => true,
      'class'     => 'js-alert-dismiss',
    ]); ?>
  </div>
</section>
