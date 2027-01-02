<?php
/**
 * Block:     register
 * Purpose:   Create an account by email or with a provider. Preview verification and correct the address.
 * Structure: Registration fields inside the shared account layout. See $view for the eight compositions.
 * Behavior:  Load account.js from scripts/app.js. This demo never creates accounts or sends email.
 *            Forms use method="dialog" to prevent sending personal data even without JS.
 * Data:      Replace sample headings, links, artwork, policies and mock actions when integrating.
 */
$view = $view ?? 'minimal';
// Set this to true for compact inside an existing dialog, drawer or page panel.
$embedded = false;

$register    = true;
$prefix      = 'register-' . $view;
$other_url   = url('docs/blocks/marketing/login/preview') . '?view=' . $view;
$action      = 'Create Account';
$extra_steps = '';
$headings    = [
  'minimal'   => ['Create an account', 'Use your email to get started.'],
  'card'      => ['Get started', 'Create your account in a few steps.'],
  'social'    => ['Join your team', 'Choose how to create your workspace account.'],
  'split'     => ['Create your account', 'Save your first idea and start a collection.'],
  'compact'   => ['Sign up to save this room', ''],
  'workspace' => ['Start a workspace', 'Give your team a place to work together.'],
  'benefits'  => ['Become a member', 'Joining is free. No payment details needed.'],
  'visual'    => ['Create an account', 'Start your own creative space.'],
];

ob_start();
if ($view === 'card' || $view === 'workspace') {
  $workspace = $view === 'workspace';
  component('input', [
    'id'         => $prefix . '-name',
    'label'      => $workspace ? 'Workspace name (optional)' : 'Full name (optional)',
    'attributes' => ['autocomplete' => $workspace ? 'organization' : 'name'],
  ]);
}
component('input', [
  'label'      => $view === 'workspace' ? 'Work email' : 'Email',
  'id'         => $prefix . '-email',
  'type'       => 'email',
  'required'   => true,
  'attributes' => [
    'placeholder'  => 'you@example.com',
    'autocomplete' => 'email',
    'data-error'   => 'Enter an email address like you@example.com.',
  ],
]);
if ($view === 'benefits') {
  component('input-phone', [
    'id'         => $prefix . '-phone',
    'label'      => 'Phone number (optional)',
    'attributes' => ['placeholder' => '012 345 6789'],
  ]);
}
component('password-strength', [
  'id'       => $prefix . '-password',
  'label'    => 'Password',
  'required' => true,
]);
$fields = ob_get_clean();
?>
<?php require __DIR__ . '/_account.php'; ?>
