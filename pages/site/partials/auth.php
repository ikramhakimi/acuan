<?php
/**
 * Component: auth
 * Purpose:   Shared screen of /login, /register and /forgot-password: a product panel beside the ways to log in.
 * Structure: Section > panel (from lg), then heading, provider buttons, separator, form and the link to the other page.
 * Data:      $auth: action, title, intro, errors, fields (HTML), hidden (HTML, sent by the provider buttons and the email
 *            form), submit, note (HTML), switch_text, switch_label, switch_href.
 *            body (HTML) replaces the provider buttons and the email form. Then only title, intro and switch_* are needed.
 */
$providers = ['google' => 'Continue with Google', 'apple' => 'Continue with Apple'];
?>
<section class="auth mx-auto grid w-full max-w-page grid-cols-1 gap-group px-gutter lg:grid-cols-2" aria-labelledby="auth-title">
  <div class="auth-panel hidden grid-rows-[auto_1fr] gap-group overflow-hidden rounded-container-lg bg-mist p-container-xl lg:grid">
    <div class="grid gap-related">
      <p class="text-3xl font-semibold tracking-tight text-balance text-strong">Care for your hair, at your pace.</p>
      <p class="text-base text-pretty">Your assessment, your doctor’s picks and your orders in one place.</p>
    </div>
    <img class="auth-image w-full self-end rounded-container" src="<?= e(asset('images/home/lineup.webp')); ?>" alt="">
  </div>
  <div class="auth-main mx-auto grid w-full max-w-sm content-center gap-group lg:py-section">
    <div class="auth-header grid gap-related text-center">
      <h1 class="text-3xl font-display font-semibold text-strong" id="auth-title"><?= e($auth['title']); ?></h1>
      <p class="text-base text-pretty wrap-anywhere"><?= e($auth['intro']); ?></p>
    </div>
    <?php if (isset($auth['body'])): ?>
      <?= $auth['body']; ?>
    <?php else: ?>
      <form class="auth-providers grid gap-related" method="post" action="<?= e($auth['action']); ?>">
        <?= $auth['hidden']; ?>
        <?php foreach ($providers as $provider => $label): ?>
          <?php component('button', [
            'label'      => $label,
            'type'       => 'submit',
            'variant'    => 'secondary',
            'size'       => 'lg',
            'class'      => 'w-full',
            'attributes' => ['name' => 'provider', 'value' => $provider],
          ]); ?>
        <?php endforeach; ?>
      </form>
      <?php component('separator', ['label' => 'or continue with email']); ?>
      <?php component('form', [
        'action'  => $auth['action'],
        'content' => '<div class="auth-fields grid gap-item">' . $auth['fields'] . '</div>' . $auth['hidden'] . $auth['note'],
        'errors'  => $auth['errors'],
        'actions' => [['label' => $auth['submit'], 'type' => 'submit', 'size' => 'lg', 'class' => 'w-full']],
      ]); ?>
    <?php endif; ?>
    <p class="auth-switch text-center text-pretty">
      <?= e($auth['switch_text']); ?>
      <?php component('link', ['label' => $auth['switch_label'], 'href' => $auth['switch_href'], 'class' => 'font-medium text-strong']); ?>
    </p>
  </div>
</section>
