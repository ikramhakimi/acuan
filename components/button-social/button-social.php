<?php
/**
 * Component: button-social
 * Purpose:   Sign in, sign up or continue with a provider.
 * Structure: Button with an Icon Brand. Inherits Button focus, link and loading behavior.
 * Data:      See button-social.docs.php. The caller supplies a destination or click handler.
 */
$props = array_merge([
  'provider' => 'google',
  'action'   => 'continue',
  'label'    => '',
  'variant'  => 'secondary',
  'class'    => '',
], $props);

$providers = require __DIR__ . '/../icon-brand/providers.php';
$provider  = $props['provider'];
if (!isset($providers[$provider])) {
  throw new InvalidArgumentException('Unknown social provider: ' . $provider);
}

$actions = [
  'continue' => 'Continue with ',
  'login'    => 'Sign In with ',
  'register' => 'Sign Up with ',
];

component('button', [
  'icon'      => $provider,
  'icon_type' => 'icon-brand',
  'label'     => $props['label'] !== '' ? $props['label'] : variant($actions, $props['action']) . $providers[$provider],
  'class'     => class_names('button-social', $props['class']),
] + $props);
