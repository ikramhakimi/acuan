<?php

// Compares styles/tokens.css with the token index. Run: php scripts/check-tokens.php
// Exits with 1 when a token is undocumented, unknown, repeated or incomplete.
require_once dirname(__DIR__) . '/src/bootstrap.php';

$problems = array_filter(token_problems());

foreach ($problems as $problem => $names) {
  echo $problem . ': ' . implode(', ', $names) . PHP_EOL;
}

if ($problems !== []) {
  exit(1);
}

echo count(theme_declarations()) . ' tokens, all documented.' . PHP_EOL;
