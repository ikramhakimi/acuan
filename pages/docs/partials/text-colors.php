<?php

// Text colors for each surface: surface => [surface class, strong, base and muted text class].
// Shown on the Fonts page and checked for contrast by scripts/check-tokens.php. Full class names, so Tailwind can find them.
return [
  'background'       => ['bg-background', 'text-strong', 'text-body', 'text-muted'],
  'surface'          => ['bg-surface', 'text-strong', 'text-body', 'text-muted'],
  'muted'            => ['bg-muted', 'text-strong', 'text-body', 'text-muted'],
  'ink'              => ['bg-ink', 'text-on-ink', 'text-on-ink-body', 'text-on-ink-muted'],
  'inverse'          => ['bg-inverse', 'text-on-inverse', 'text-on-inverse-body', 'text-on-inverse-muted'],
  'primary'          => ['bg-primary', 'text-on-primary', 'text-on-primary-body', 'text-on-primary-muted'],
  'info'             => ['bg-info', 'text-on-info', 'text-on-info-body', 'text-on-info-muted'],
  'success'          => ['bg-success', 'text-on-success', 'text-on-success-body', 'text-on-success-muted'],
  'warning'          => ['bg-warning', 'text-on-warning', 'text-on-warning-body', 'text-on-warning-muted'],
  'danger'           => ['bg-danger', 'text-on-danger', 'text-on-danger-body', 'text-on-danger-muted'],
  'caution'          => ['bg-caution', 'text-on-caution', 'text-on-caution-body', 'text-on-caution-muted'],
  'highlight'        => ['bg-highlight', 'text-on-highlight', 'text-on-highlight-body', 'text-on-highlight-muted'],
  'neutral'          => ['bg-neutral', 'text-on-neutral', 'text-on-neutral-body', 'text-on-neutral-muted'],
  'info-subtle'      => ['bg-info-subtle', 'text-info-strong', 'text-info', 'text-info-muted'],
  'success-subtle'   => ['bg-success-subtle', 'text-success-strong', 'text-success', 'text-success-muted'],
  'warning-subtle'   => ['bg-warning-subtle', 'text-warning-strong', 'text-warning', 'text-warning-muted'],
  'danger-subtle'    => ['bg-danger-subtle', 'text-danger-strong', 'text-danger', 'text-danger-muted'],
  'caution-subtle'   => ['bg-caution-subtle', 'text-caution-strong', 'text-caution', 'text-caution-muted'],
  'highlight-subtle' => ['bg-highlight-subtle', 'text-highlight-strong', 'text-highlight', 'text-highlight-muted'],
  'neutral-subtle'   => ['bg-neutral-subtle', 'text-neutral-strong', 'text-neutral', 'text-neutral-muted'],
];
