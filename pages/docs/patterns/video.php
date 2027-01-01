<?php ob_start(); ?>
<div class="p-related pb-0">
  <?php component('video', [
    'src'    => url('samples/homeware/lamp-push-in.mp4'),
    'label'  => 'A table lamp turning on in a white room',
    'poster' => url('samples/homeware/lamp-push-in-poster.webp'),
  ]); ?>
</div>
<?php $media = ob_get_clean(); ?>
<?php ob_start(); ?>
<div class="grid gap-related">
  <span class="text-hint text-muted">Video, 7 seconds, no sound</span>
  <h2 class="text-content-title text-pretty text-strong">One lamp changes the whole room</h2>
  <p class="leading-content">Watch the dome lamp come on beside the sofa, and see how far its light reaches.</p>
</div>
<?= $pattern_card(['media' => $media, 'content' => ob_get_clean()]); ?>
