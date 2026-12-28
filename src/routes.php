<?php

// URL => page file in pages/ and layout file in layouts/.
// {slug} matches lowercase letters, numbers and hyphens, and is available as $route_params['slug'].
return [
  '/'                         => ['page' => 'site/home', 'layout' => 'site'],
  '/home-2'                   => ['page' => 'site/home-2', 'layout' => 'site'],
  '/hero'                     => ['page' => 'site/hero', 'layout' => 'hero'],
  '/hero-{number}'            => ['page' => 'site/hero', 'layout' => 'hero'],
  '/assessment-quiz'          => ['page' => 'site/assessment-quiz', 'layout' => 'assessment'],
  '/assessment-quiz-register' => ['page' => 'site/assessment-quiz-register', 'layout' => 'assessment'],
  '/assessment-quiz-complete' => ['page' => 'site/assessment-quiz-complete', 'layout' => 'site'],
  '/doctors'                  => ['page' => 'site/doctors', 'layout' => 'site'],
  '/contact'                  => ['page' => 'site/contact', 'layout' => 'site'],
  '/shop'                     => ['page' => 'site/shop', 'layout' => 'site'],
  '/product'                  => ['page' => 'site/product', 'layout' => 'site'],
  '/treatments'               => ['page' => 'site/treatments', 'layout' => 'site'],
  '/treatments/{slug}'        => ['page' => 'site/treatment', 'layout' => 'site'],
  '/cart'                     => ['page' => 'site/cart', 'layout' => 'site'],
  '/checkout'                 => ['page' => 'site/checkout', 'layout' => 'site'],
  '/checkout/payment'         => ['page' => 'site/checkout-payment', 'layout' => 'site'],
  '/checkout/complete'        => ['page' => 'site/checkout-complete', 'layout' => 'site'],
  '/login'                    => ['page' => 'site/login', 'layout' => 'site'],
  '/register'                 => ['page' => 'site/register', 'layout' => 'site'],
  '/account'                  => ['page' => 'site/account', 'layout' => 'site'],
  '/flows'                    => ['page' => 'site/flows', 'layout' => 'site'],
  '/flows/{slug}'             => ['page' => 'site/flow', 'layout' => 'site'],
  '/dashboard'                => ['page' => 'dashboard/index', 'layout' => 'dashboard'],
  '/dashboard/example-form'   => ['page' => 'dashboard/example-form', 'layout' => 'dashboard'],
  '/docs'                     => ['page' => 'docs/index', 'layout' => 'docs'],
  '/docs/overview'            => ['page' => 'docs/overview', 'layout' => 'docs'],
  '/docs/foundations'         => ['page' => 'docs/foundations', 'layout' => 'docs'],
  '/docs/foundations/{slug}'  => ['page' => 'docs/foundation', 'layout' => 'docs'],
  '/docs/components'          => ['page' => 'docs/components', 'layout' => 'docs'],
  '/docs/components/{slug}'   => ['page' => 'docs/component', 'layout' => 'docs'],
] + (is_dir(APP_ROOT . '/prototypes/_kit') ? [
  // Local UI prototypes. The folder is not in git, so the route exists only where the kit does.
  '/prototypes/{slug}'        => ['page' => '../prototypes/_kit/page', 'layout' => '../prototypes/_kit/layout'],
] : []);
