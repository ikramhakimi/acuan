<?php

// URL => page file in pages/ and layout file in layouts/.
// {slug} matches lowercase letters, numbers and hyphens, and is available as $route_params['slug']. {group} is the same.
$routes = [
  '/'                                   => ['page' => 'home', 'layout' => 'site'],
  '/dashboard'                          => ['page' => 'dashboard/index', 'layout' => 'dashboard'],
  '/dashboard/appointments'             => ['page' => 'dashboard/appointments', 'layout' => 'dashboard'],
  '/dashboard/example-form'             => ['page' => 'dashboard/example-form', 'layout' => 'dashboard'],
  '/docs'                               => ['page' => 'docs/index', 'layout' => 'docs'],
  '/docs/overview'                      => ['page' => 'docs/overview', 'layout' => 'docs'],
  '/docs/patterns'                      => ['page' => 'docs/patterns', 'layout' => 'showcase'],
  '/docs/showcase'                      => ['page' => 'docs/showcase', 'layout' => 'showcase'],
  '/docs/studio'                        => ['page' => 'docs/studio', 'layout' => 'studio'],
  '/docs/studio/glow'                   => ['page' => 'docs/studio/glow', 'layout' => 'studio'],
  '/docs/foundations'                   => ['page' => 'docs/foundations', 'layout' => 'docs'],
  '/docs/foundations/{slug}'            => ['page' => 'docs/foundation', 'layout' => 'docs'],
  '/docs/blocks'                        => ['page' => 'docs/blocks', 'layout' => 'docs'],
  '/docs/blocks/{group}'                => ['page' => 'docs/block-group', 'layout' => 'docs'],
  '/docs/blocks/{group}/{slug}'         => ['page' => 'docs/block', 'layout' => 'docs'],
  '/docs/blocks/{group}/{slug}/preview' => ['page' => 'docs/block-preview', 'layout' => 'block'],
  '/docs/components'                    => ['page' => 'docs/components', 'layout' => 'docs'],
  '/docs/components/{slug}'             => ['page' => 'docs/component', 'layout' => 'docs'],
];

if (is_local_request()) {
  $routes['/development'] = ['page' => 'development', 'layout' => 'showcase'];
}

return $routes;
