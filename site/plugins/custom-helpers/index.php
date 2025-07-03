<?php

function mergeFiles() {
  $imagesPage = page('bilder');
  $images = $imagesPage
    ->content()
    ->images()
    ->toFiles();

  foreach (page('projekte')->children() as $project) {
    foreach ($project->images() as $image) {
      $images->add($image);
    }
  }

  $imagesPage->update([
    'images' => array_map(
      fn($image) => $image->uuid()->toString(),
      $images->values()
    ),
  ]);
}

function style(array $vars) {
  $pairs = [];

  foreach ($vars as $key => $value) {
    $value = strval($value);
    if (isset($value)) {
      array_push($pairs, "$key: " . strval($value));
    }
  }

  return implode('; ', $pairs);
}

function classList(array $list) {
  $names = [];
  foreach (array_filter($list) as $key => $value) {
    if (is_int($key)) {
      $names[] = $value;
    } elseif ($value) {
      $names[] = $key;
    }
  }
  return implode(' ', array_filter($names));
}

function randomFloat($min, $max) {
  return $min + lcg_value() * abs($max - $min);
}

function ease_in_cubic($x) {
  return $x * $x * $x;
}

function random_int_cubic($min, $max) {
  $value = ease_in_cubic(lcg_value());
  return round($min + ($max - $min) * $value);
}

function probability($propability) {
  return lcg_value() <= $propability;
}

function rotatingChars(string $text) {
  return implode(
    '',
    array_map(
      fn($char) => $char === ' '
        ? ' '
        : "<span class=\"rotating-char\">$char</span>",
      mb_str_split($text)
    )
  );
}

function obfuscateEmail(string $html) {
  return preg_replace_callback('/<\s*a([^>]*)href="mailto:([^"]+)"([^>]*)>(.*?)<\s*\/\s*a>/', function($matches) {
    $before = $matches[1];
    $email = $matches[2];
    $after = $matches[3];
    $encoded = str_rot13($email);
    return "<a data-simple-component=\"mailto\" $before $after data-mailto=\"$encoded\"><noscript> [aktiviere JavaScript um die E-Mail Adresse zu sehen]</noscript></a>";
  }, $html);
}

function extractParagraph(string $text) {
  $paragraph = preg_match('/<p>(.*?)<\/p>/s', $text, $matches) ? strip_tags($matches[1]) : '';
  return strip_tags($paragraph);
}