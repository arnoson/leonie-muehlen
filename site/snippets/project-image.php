<?php
/** 
 * @var Kirby\Image\Image $image
 * @var Kirby\Cms\Page $project
 * */

$ratio = $image->ratio();
$isPortrait = $image->orientation() === 'portrait';
$scale = randomFloat(0, 1);

$paddingTopScale =  randomFloat(0, 1);
$paddingBottomScale = randomFloat(0, 1);
$paddingLeftScale = randomFloat(0, 1);
$paddingRightScale = randomFloat(0, 1);

$extraSpace = $scale <= 0.8 && probability(0.1);
$fullWidth = !$isPortrait && probability(0.1);
?>

<div
  data-simple-component="project-image"
  class="<?= classList([
    'masonry-cell',
    // 'extra-space' => $extraSpace,
    // 'full-width' => $fullWidth
  ]) ?>"
  style="<?= style([
    '--ratio' => $ratio,
    '--scale' => $scale,
    '--padding-top-scale' => $paddingTopScale,
    '--padding-right-scale' => $paddingRightScale,
    '--padding-bottom-scale' => $paddingBottomScale,
    '--padding-left-scale' => $paddingLeftScale,
  ]) ?>"
>
  <a href="<?= $project->url() ?>">
    <img
      class="project-image masonry-cell-content"
      data-src="<?= $image->url() ?>"
      data-sizes="auto"
      data-simple-permanent
      data-lazyload
    />
  </a>
</div>