<?php

// Compares styles/tokens.css with the token index. Run: php scripts/check-tokens.php
// Exits with 1 when a token is undocumented, unknown, repeated or incomplete, when markup uses a palette color instead
// of a role, or when a text color is below 4.5:1 on its surface.
require_once dirname(__DIR__) . '/src/bootstrap.php';

$problems = array_filter(token_problems());

foreach ($problems as $problem => $names) {
  echo $problem . ': ' . implode(', ', $names) . PHP_EOL;
}

if ($problems !== []) {
  exit(1);
}

echo count(theme_declarations()) . ' tokens, all documented. No palette colors in markup. Text contrast is at least 4.5:1, or 4.3:1 for muted on gray.' . PHP_EOL;
