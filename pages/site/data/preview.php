<?php

require_once __DIR__ . '/preview-states.php';

const PREVIEW_ENABLED = true;

/** The router already knows the layout and page when the first cart_start() runs. */
function preview_group(): array
{
  global $route;
  static $group = null;

  if (!PREVIEW_ENABLED || ($route['layout'] ?? '') !== 'site') {
    return [];
  }

  return $group = $group ?? preview_states($route['page']);
}

function preview_state(): string
{
  $key = $_GET['state'] ?? '';

  return ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' && is_string($key) && isset(preview_group()['states'][$key])
    ? $key
    : 'live';
}

/** The switcher changes only the state, except for the number on an individual assessment. */
function preview_url(string $key): string
{
  $group = preview_group();
  $query = $_GET;
  unset($query['state']);

  $href = url(request_path());
  if ($key !== 'live') {
    $query['state'] = $key;
    if ($group['result']) {
      $href = assessment_url($group['states'][$key]['number']);
    }
  }

  return $href . ($query === [] ? '' : '?' . http_build_query($query));
}

/** Only account links follow the client. The profile notices and Logged In share the On Treatment client. */
function preview_account_url(string $href): string
{
  $key = preview_state();
  if ($key === 'live') {
    return $href;
  }

  if (in_array($key, ['saved', 'errors', 'logged-in'], true)) {
    $key = 'using';
  }

  return $href . (strpos($href, '?') === false ? '?' : '&') . 'state=' . rawurlencode($key);
}
