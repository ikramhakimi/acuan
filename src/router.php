<?php

/** URL prefix of the app, e.g. "/acuan", or "" when served from the web root. */
function base_path(): string
{
  $script_dir   = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
  $request_path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
  $is_direct    = strpos($request_path . '/', $script_dir . '/') === 0;

  // The root .htaccess hides /public from the URL, so drop it from the prefix too.
  if (!$is_direct && substr($script_dir, -strlen('/public')) === '/public') {
    return substr($script_dir, 0, -strlen('/public'));
  }

  return $script_dir;
}

/** Current path without the base path or trailing slash, e.g. "/docs". */
function request_path(): string
{
  $path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
  $base = base_path();

  if ($base !== '' && strpos($path . '/', $base . '/') === 0) {
    $path = substr($path, strlen($base));
  }

  return '/' . trim($path, '/');
}

/** Returns the matching route with its params, or null. */
function match_route(array $routes, string $path): ?array
{
  foreach ($routes as $pattern => $route) {
    $regex = preg_replace('/\{([a-z_]+)\}/', '(?<$1>[a-z0-9-]+)', $pattern);

    if (preg_match('#^' . $regex . '$#D', $path, $matches) === 1) {
      $route['params'] = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
      return $route;
    }
  }

  return null;
}
