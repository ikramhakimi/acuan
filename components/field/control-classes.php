<?php

// Shared look of input, select and textarea. Each component adds its own height and padding.
return class_names(
  'w-full rounded-control border border-field bg-surface text-base text-strong',
  'placeholder:text-muted',
  'pointer-coarse:text-lg', // 16px on touch screens: iOS Safari zooms in on smaller fields.
  'outline-ring-soft focus-visible:border-primary focus-visible:outline-2',
  'disabled:cursor-not-allowed disabled:border-border disabled:bg-muted disabled:text-disabled',
  'disabled:placeholder:text-disabled',
  'aria-[invalid=true]:border-danger'
);
