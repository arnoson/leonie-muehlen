<?php

\Beebmx\KirbyEnv::load(dirname(__DIR__, 2), ".env.development");

return [
  'debug' => true,
  'cache' => ['pages' => false],
  'arnoson.kirby-deploy' => ['token' => env("TOKEN")],
];