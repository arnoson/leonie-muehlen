<?php

use Kirby\Cms\Page;

\Beebmx\KirbyEnv::load(dirname(__DIR__, 2), ".env.production");

return [
  'slugs' => 'de',
  'smartypants' => true,

  'cache' => [
    'pages' => [
      'active' => true,
      'ignore' => fn ($page) => $page->isHomePage(),
      'type'   => 'static',
      'root'   => 'staticache',
    ]
  ],

  'arnoson.kirby-deploy' => ['token' => env("TOKEN")],

  'distantnative.retour' => ['deleteAfter' => 1],

  'tobimori.seo' => [
    'lang' => 'de_DE',
    'robots' => ['index' => true],
  ],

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
