<?php
// Promotion strip above the navbar. Sample offer: confirm the discount and end date before launch.
// The strip spans the screen and its content lines up with the hero. It hides once the alert is dismissed.
?>
<div class="site-promo hidden border-b border-info-border bg-info-subtle has-[.alert]:block">
  <div class="site-promo-container mx-auto w-full max-w-page px-gutter">
    <?php component('alert', [
      'message'     => 'New Year 2027: enjoy 10% off hair care sets until 31 January 2027.',
      'dismissible' => true,
      'class'       => 'rounded-none border-0 px-0 py-row-y-md',
    ]); ?>
  </div>
</div>
