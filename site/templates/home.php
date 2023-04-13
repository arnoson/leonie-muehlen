<?php layout('default', ['stickyHeader' => true]); ?>

<?php
slot('header');
snippet('menu');
endslot();
?>

<?php
slot();
snippet('masonry', slots: true);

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
// for ($i = 0; $i < 10; $i++) {
foreach ($images as $item) {
  if (is_array($item)) {
    foreach ($item as $image) {
      addImage($image);
    }
  } else {
    addImage($item);
  }
}
// }

endsnippet(); // masonry
endslot(); // default slot


?>
