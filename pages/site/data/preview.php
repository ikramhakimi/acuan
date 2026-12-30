<?php

require_once __DIR__ . '/preview-states.php';

const PREVIEW_ENABLED = true;

/** The router already knows the layout and page when the first cart_start() runs. */
function preview_group(): array
{
  global $route;
  static $group = null;

  if (!PREVIEW_ENABLED || !in_array($route['layout'] ?? '', ['site', 'assessment'], true)) {
    return [];
  }

  return $group = $group ?? preview_states($route['page']);
}

function preview_state(): string
{
  $key = $_GET['state'] ?? '';

  if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' || !is_string($key)) {
    return 'live';
  }

  $state = preview_group()['states'][$key] ?? null;
  if ($state === null || (isset($state['path']) && request_path() !== '/' . $state['path'])) {
    return 'live';
  }

  return $key;
}

/** A state can target a specific product, assessment or step of an order. Live stays on the current page. */
function preview_url(string $key): string
{
  $group = preview_group();
  $query = $_GET;
  unset($query['state']);

  $path = request_path();
  if ($path === '/contact' || $path === '/forgot-password') {
    unset($query['sent'], $query['doctor'], $query['topic']);
  } elseif ($path === '/account/consultation') {
    unset($query['change']);
  } elseif ($path === '/account/renewal') {
    unset($query['prescription']);
  } elseif ($path === '/account/checkin') {
    unset($query['product'], $query['type']);
  }

  $href = url($path);
  if ($key !== 'live' && isset($group['states'][$key])) {
    $state          = $group['states'][$key];
    $query['state'] = $key;
    if ($group['result']) {
      $href = assessment_url($state['number']);
    } elseif (isset($state['path'])) {
      $href = url($state['path']);
    } elseif (isset($state['id'])) {
      $query['id'] = $state['id'];
    } elseif (isset($state['doctor'])) {
      $query['doctor'] = $state['doctor'];
    }
  }

  return $href . ($query === [] ? '' : '?' . http_build_query($query));
}

/** Follow the matching cart or checkout sample on navigation links. Form actions always use url(). */
function preview_order_url(string $path): string
{
  $links = [
    'cart'     => [
      'cart'             => 'cart-products',
      'checkout-guest'   => 'cart-products',
      'checkout-errors'  => 'cart-products',
      'payment-atome'    => 'cart-products',
      'payment-card'     => 'cart-products',
      'checkout-account' => 'cart-rx',
    ],
    'checkout' => [
      'cart'          => 'checkout-guest',
      'cart-products' => 'checkout-guest',
      'cart-removed'  => 'checkout-guest',
      'cart-error'    => 'checkout-guest',
      'payment-atome' => 'checkout-guest',
      'payment-card'  => 'checkout-guest',
      'cart-rx'       => 'checkout-account',
    ],
  ];
  $state = $links[$path][preview_state()] ?? '';

  return url($path) . ($state === '' ? '' : '?state=' . rawurlencode($state));
}

/** Account links follow the client. The profile notices and Logged In share the On Treatment client. */
function preview_account_url(string $href): string
{
  $key = preview_state();
  if ($key === 'live') {
    return $href;
  }

  $key = preview_group()['states'][$key]['account'] ?? $key;
  if (in_array($key, ['saved', 'errors', 'logged-in'], true)) {
    $key = 'using';
  }

  return $href . (strpos($href, '?') === false ? '?' : '&') . 'state=' . rawurlencode($key);
}
