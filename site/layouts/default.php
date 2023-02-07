<?php
$template ??= $page->intendedTemplate(); ?>

<!DOCTYPE html>
<html lang="de">

<head>
  <meta charset="UTF-8">
  <meta
    http-equiv="X-UA-Compatible"
    content="IE=edge"
  >
  <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
  >
  <meta
    name="template"
    content="<?= $template ?>"
  >
  <title>Kirby Vite Basic</title>
  <?= vite()->css('site/scripts/index.ts') ?>
  <?= js('assets/setup.js') ?>
  <?= vite()->js('site/scripts/index.ts', ['defer' => true]) ?>
</head>

<body data-template="<?= $template ?>"><?= $slot ?></body>

</html>