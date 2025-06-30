<?php

use Kirby\Cms\Page;

\Beebmx\KirbyEnv::load(dirname(__DIR__, 2), ".env.production");

return [
  'slugs' => 'de',
  'cache' => [
    'pages' => [
      'active' => true,
      'type'   => 'static',
      'root'   => 'staticache',
    ]
  ],

  'arnoson.kirby-deploy' => ['token' => env("TOKEN")],

  'routes' => [
    [
      'pattern' => 'liste',
      'action' => fn() => Page::factory([
        'title' => page('projekte')->title(),
        'slug' => 'liste',
        'template' => 'list',
      ]),
    ],
  ],
];
