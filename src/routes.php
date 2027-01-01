<?php

// URL => page file in pages/ and layout file in layouts/.
// {slug} matches lowercase letters, numbers and hyphens, and is available as $route_params['slug']. {group} is the same.
$routes = [
  '/'                                   => ['page' => 'site/home', 'layout' => 'site'],
  '/home-2'                             => ['page' => 'site/home-2', 'layout' => 'site'],
  '/hero'                               => ['page' => 'site/hero', 'layout' => 'hero'],
  '/hero-{number}'                      => ['page' => 'site/hero', 'layout' => 'hero'],
  '/assessment-quiz'                    => ['page' => 'site/assessment-quiz', 'layout' => 'assessment'],
  '/assessment-quiz-register'           => ['page' => 'site/assessment-quiz-register', 'layout' => 'assessment'],
  '/assessment-quiz-complete'           => ['page' => 'site/assessment-quiz-complete', 'layout' => 'site'],
  '/doctors'                            => ['page' => 'site/doctors', 'layout' => 'site'],
  '/contact'                            => ['page' => 'site/contact', 'layout' => 'site'],
  '/shop'                               => ['page' => 'site/shop', 'layout' => 'site'],
  '/product'                            => ['page' => 'site/product', 'layout' => 'site'],
  '/treatments'                         => ['page' => 'site/treatments', 'layout' => 'site'],
  '/treatments/{slug}'                  => ['page' => 'site/treatment', 'layout' => 'site'],
  '/policies/{slug}'                    => ['page' => 'site/policy', 'layout' => 'site'],
  '/cart'                               => ['page' => 'site/cart', 'layout' => 'site'],
  '/checkout'                           => ['page' => 'site/checkout', 'layout' => 'site'],
  '/checkout/payment'                   => ['page' => 'site/checkout-payment', 'layout' => 'site'],
  '/checkout/complete'                  => ['page' => 'site/checkout-complete', 'layout' => 'site'],
  '/login'                              => ['page' => 'site/login', 'layout' => 'site'],
  '/register'                           => ['page' => 'site/register', 'layout' => 'site'],
  '/forgot-password'                    => ['page' => 'site/forgot-password', 'layout' => 'site'],
  '/account'                            => ['page' => 'site/account', 'layout' => 'site'],
  '/account/orders'                     => ['page' => 'site/account-orders', 'layout' => 'site'],
  '/account/assessments'                => ['page' => 'site/account-assessments', 'layout' => 'site'],
  '/account/assessments/{number}'       => ['page' => 'site/account-assessment', 'layout' => 'site'],
  '/account/prescriptions'              => ['page' => 'site/account-prescriptions', 'layout' => 'site'],
  '/account/renewal'                    => ['page' => 'site/account-renewal', 'layout' => 'assessment'],
  '/account/checkin'                    => ['page' => 'site/account-checkin', 'layout' => 'assessment'],
  '/account/consultation'               => ['page' => 'site/account-consultation', 'layout' => 'site'],
  '/account/profile'                    => ['page' => 'site/account-profile', 'layout' => 'site'],
  '/logout'                             => ['page' => 'site/logout', 'layout' => 'site'],
  '/flows'                              => ['page' => 'site/flows', 'layout' => 'site'],
  '/flows/{slug}'                       => ['page' => 'site/flow', 'layout' => 'site'],
  '/project'                            => ['page' => 'site/project', 'layout' => 'site'],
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

// Local UI prototypes. The folder is not in git, so the route exists only where the kit does.
if (is_dir(APP_ROOT . '/prototypes/_kit')) {
  $routes['/prototypes/{slug}'] = ['page' => '../prototypes/_kit/page', 'layout' => '../prototypes/_kit/layout'];
}

if (is_local_request()) {
  $routes['/development'] = ['page' => 'development', 'layout' => 'showcase'];
}

return $routes;
