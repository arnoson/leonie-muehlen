<?php

use Kirby\Cms\Page;
use Kirby\Toolkit\Str;

class ProjectPage extends Page {
  public function metaDefaults(string $lang = null): array {
    $content = $this->content($lang);

    return [
      'metaDescription' => Str::short(extractParagraph($content->text()), 150),
    ];
  }
}