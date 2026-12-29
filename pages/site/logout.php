<?php
/**
 * Log out. Takes a form post only, so a link on another site cannot log someone out. See log_out() in data/account.php.
 */
require_once __DIR__ . '/data/account.php';
cart_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  redirect_to('account');
}

require_same_origin();
log_out();
redirect_to('');
