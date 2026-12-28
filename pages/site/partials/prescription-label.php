<?php
// Rx label of a prescription product. Screen readers get the full words.
?>
<span class="prescription-label inline-flex">
  <span class="inline-flex" aria-hidden="true"><?php component('badge', ['label' => 'Rx', 'variant' => 'info']); ?></span>
  <span class="sr-only">Prescription only</span>
</span>
