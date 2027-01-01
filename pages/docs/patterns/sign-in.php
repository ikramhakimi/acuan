<?php ob_start(); ?>
<div class="grid gap-group">
  <div class="grid justify-items-center gap-tight text-center">
    <span class="mb-related grid size-control-lg place-items-center rounded-full bg-primary text-on-primary">
      <?php component('icon', ['name' => 'shapes']); ?>
    </span>
    <h2 class="text-page-title text-strong">Welcome back</h2>
    <p>Sign in to your workspace.</p>
  </div>
  <div class="grid gap-item">
    <?php component('button', ['label' => 'Continue with a Passkey', 'variant' => 'secondary', 'icon' => 'key-round']); ?>
    <?php component('separator', ['label' => 'or']); ?>
    <?php component('input', [
      'label'      => 'Email',
      'name'       => 'pattern_email',
      'type'       => 'email',
      'attributes' => ['placeholder' => 'you@example.com', 'autocomplete' => 'off'],
    ]); ?>
    <?php component('input-password', ['name' => 'pattern_password', 'autocomplete' => 'off']); ?>
    <div class="flex items-center justify-between gap-item">
      <?php component('checkbox', ['label' => 'Keep me signed in', 'name' => 'pattern_remember', 'checked' => true]); ?>
      <?php component('link', ['label' => 'Forgot password?', 'href' => '#', 'class' => 'shrink-0']); ?>
    </div>
    <?php component('button', ['label' => 'Sign In']); ?>
  </div>
</div>
<?= $pattern_card(['content' => ob_get_clean()]); ?>
