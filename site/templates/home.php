<?php layout() ?>
<?php snippet('masonry', slots: true); ?>
<?php snippet('site-title'); ?>

<?php
$images = [];
$group = null;

foreach (page('bilder')->files() as $image) {
  if ($group) {
    array_push($group, $image);
  } elseif (
    $image
      ->content()
      ->group()
      ->toBool()
  ) {
    array_push($images, [$image]);
    $group = &$images[count($images) - 1];
  } else {
    $group = null;
    array_push($images, $image);
  }
}

function addImage($image) {
  $project = $image
    ->content()
    ->project()
    ->toPage();
  if ($project) {
    snippet('project-image', ['image' => $image, 'project' => $project]);
  }
}

shuffle($images);
foreach ($images as $item) {
  if (is_array($item)) {
    foreach ($item as $image) {
      addImage($image);
    }
  } else {
    addImage($item);
  }
}
?>

<?php endsnippet(); // masonry ?>