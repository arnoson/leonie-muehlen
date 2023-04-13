<?php

use Kirby\Cms\Page;

return [
  'slugs' => 'de',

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
