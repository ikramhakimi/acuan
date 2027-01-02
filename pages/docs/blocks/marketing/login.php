<?php
/**
 * Block:     login
 * Purpose:   Sign in with credentials, a provider or a passkey. Includes the password recovery steps.
 * Structure: Login fields and reset forms inside the shared account layout. See $view for the eight compositions.
 * Behavior:  Load account.js from scripts/app.js. All account actions are local simulations. Use fictional details.
 *            The forms use method="dialog" so that even without JS no credentials are sent.
 * Data:      Replace the sample headings, account link, artwork and mock actions when integrating.
 */
$view = $view ?? 'minimal';
// Set this to true for compact inside an existing dialog, drawer or page panel.
$embedded = false;

$register   = false;
$prefix     = 'login-' . $view;
$other_url  = url('docs/blocks/marketing/register/preview') . '?view=' . $view;
$action     = 'Sign In';
$headings   = [
  'minimal'   => ['Welcome back', 'Sign in to your account to continue.'],
  'card'      => ['Sign in', 'Use your email or a connected account.'],
  'social'    => ['Back to your team', 'Choose how to sign in to your workspace.'],
  'split'     => ['Welcome back', 'Pick up where you left off in your studio.'],
  'compact'   => ['Sign in to save this room', ''],
  'workspace' => ['Open your workspace', 'Sign in to see your projects and notes.'],
  'benefits'  => ['Member sign-in', 'Access your orders and saved pieces.'],
  'visual'    => ['Sign in', 'Welcome back to your creative space.'],
];

$allow_username = $view === 'card';
ob_start();
component('input', [
  'label'      => $allow_username ? 'Email or username' : 'Email',
  'id'         => $prefix . '-email',
  'type'       => $allow_username ? 'text' : 'email',
  'required'   => true,
  'attributes' => [
    'autocomplete' => 'username',
    'placeholder'  => $allow_username ? 'Email or username' : 'you@example.com',
    'pattern'      => $allow_username ? '.*\S.*' : '',
    'data-error'   => $allow_username ? 'Enter your email or username.' : 'Enter an email address like you@example.com.',
  ],
]);
component('input-password', [
  'id'         => $prefix . '-password',
  'required'   => true,
  'attributes' => ['data-error' => 'Enter your password.'],
]);
?>
<div class="login-options flex flex-wrap items-center justify-between gap-x-related">
  <?php if ($view !== 'compact'): ?>
    <?php component('checkbox', [
      'label' => 'Remember me',
      'id'    => $prefix . '-remember',
      'class' => 'w-auto!',
    ]); ?>
  <?php endif; ?>
  <button class="login-recover ml-auto text-label text-strong underline underline-offset-4 hover:decoration-2
    rounded-item outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 pointer-coarse:min-h-control-lg
    cursor-pointer js-account-next" type="button" data-next="recover">Forgot password?</button>
</div>
<?php
$fields = ob_get_clean();

// A separate email field keeps the reset request independent of the sign-in password.
ob_start();
?>
<div class="login-recovery grid gap-item" data-step="recover" hidden>
  <h2 class="login-recovery-title pr-8 text-page-title text-strong" tabindex="-1">Reset your password</h2>
  <p class="login-recovery-text">Enter the email you used to sign up. We’ll send you a reset link.</p>
  <?php component('form', [
    'method'     => 'dialog',
    'attributes' => ['data-next' => 'inbox'],
    'content'    => component_html('input', [
      'label'      => 'Email',
      'id'         => $prefix . '-recovery-email',
      'type'       => 'email',
      'required'   => true,
      'attributes' => ['autocomplete' => 'email', 'data-error' => 'Enter an email address like you@example.com.'],
    ]),
    'actions'    => [['label' => 'Send Reset Link', 'type' => 'submit', 'class' => 'w-full']],
  ]); ?>
  <?php component('button', [
    'label'      => 'Back to Sign In',
    'variant'    => 'ghost',
    'icon'       => 'arrow-left',
    'class'      => 'js-account-next',
    'attributes' => ['data-next' => $view === 'social' ? 'email' : 'entry'],
  ]); ?>
</div>
<div class="login-reset grid gap-item" data-step="reset" hidden>
  <h2 class="login-reset-title pr-8 text-page-title text-strong" tabindex="-1">Choose a new password</h2>
  <?php component('form', [
    'method'     => 'dialog',
    'attributes' => ['data-next' => 'updated'],
    'content'    => component_html('password-strength', ['id' => $prefix . '-new-password', 'required' => true]),
    'actions'    => [['label' => 'Update Password', 'type' => 'submit', 'class' => 'w-full']],
  ]); ?>
  <?php component('button', [
    'label'      => 'Cancel',
    'variant'    => 'ghost',
    'class'      => 'js-account-next',
    'attributes' => ['data-next' => $view === 'social' ? 'email' : 'entry'],
  ]); ?>
</div>
<div class="login-updated grid gap-item" data-step="updated" hidden>
  <h2 class="login-updated-title pr-8 text-page-title text-strong" tabindex="-1">Password reset complete</h2>
  <p class="login-updated-text">This was a preview. No password was saved.</p>
  <?php component('button', [
    'label'      => 'Back to Sign In',
    'class'      => 'js-account-next',
    'attributes' => ['data-next' => $view === 'social' ? 'email' : 'entry'],
  ]); ?>
</div>
<?php $extra_steps = ob_get_clean(); ?>
<?php require __DIR__ . '/_account.php'; ?>
