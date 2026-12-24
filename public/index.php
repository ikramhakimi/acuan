<?php

require_once dirname(__DIR__) . '/src/bootstrap.php';

$route        = match_route(require APP_ROOT . '/src/routes.php', request_path());
$route_params = $route['params'] ?? [];

if ($route === null) {
  http_response_code(404);
  $route = ['page' => '404', 'layout' => 'site'];
}

// Pages run first so they can set $page_title and $page_current for the layout.
ob_start();
include APP_ROOT . '/pages/' . $route['page'] . '.php';
$content = ob_get_clean();

include APP_ROOT . '/layouts/' . $route['layout'] . '.php';
