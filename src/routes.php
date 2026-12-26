<?php

// URL => page file in pages/ and layout file in layouts/.
// {slug} matches lowercase letters, numbers and hyphens, and is available as $route_params['slug'].
return [
  '/'                         => ['page' => 'site/home', 'layout' => 'site'],
  '/assessment-quiz'          => ['page' => 'site/assessment-quiz', 'layout' => 'assessment'],
  '/assessment-quiz-register' => ['page' => 'site/assessment-quiz-register', 'layout' => 'assessment'],
  '/dashboard'                => ['page' => 'dashboard/index', 'layout' => 'dashboard'],
  '/dashboard/example-form'   => ['page' => 'dashboard/example-form', 'layout' => 'dashboard'],
  '/docs'                     => ['page' => 'docs/index', 'layout' => 'docs'],
  '/docs/overview'            => ['page' => 'docs/overview', 'layout' => 'docs'],
  '/docs/foundations'         => ['page' => 'docs/foundations', 'layout' => 'docs'],
  '/docs/foundations/{slug}'  => ['page' => 'docs/foundation', 'layout' => 'docs'],
  '/docs/components'          => ['page' => 'docs/components', 'layout' => 'docs'],
  '/docs/components/{slug}'   => ['page' => 'docs/component', 'layout' => 'docs'],
];
