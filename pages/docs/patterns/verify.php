<?php ob_start(); ?>
<div class="grid gap-group">
  <div class="grid justify-items-center gap-tight text-center">
    <span class="mb-related grid size-control-lg place-items-center rounded-full bg-muted text-strong">
      <?php component('icon', ['name' => 'mail']); ?>
    </span>
    <h2 class="text-card-title text-strong">Check your email</h2>
    <p class="leading-content">Enter the code we sent to aisyah@example.com.</p>
  </div>
  <?php component('input-otp', ['label' => 'Verification code', 'name' => 'pattern_code', 'value' => '482', 'group' => 3]); ?>
  <div class="grid gap-item">
    <?php component('button', ['label' => 'Verify']); ?>
    <p class="text-center text-hint text-muted">No code? <?php component('link', ['label' => 'Send it again', 'href' => '#']); ?></p>
  </div>
</div>
<?= $pattern_card(['content' => ob_get_clean()]); ?>
