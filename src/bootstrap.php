<?php

define('APP_ROOT', dirname(__DIR__));

// Set APP_DEBUG=1 in the environment to show errors in the browser.
error_reporting(E_ALL);
ini_set('display_errors', getenv('APP_DEBUG') === '1' ? '1' : '0');
ini_set('log_errors', '1');

require_once APP_ROOT . '/src/helpers.php';
require_once APP_ROOT . '/src/router.php';
require_once APP_ROOT . '/src/docs.php';
require_once APP_ROOT . '/src/token-checks.php';
