<?php snippet('header'); ?>

<?php snippet('masonry', slots: true); ?>
<?php snippet('site-title'); ?>
<?php foreach (page('projekte')->children() as $project) {
  foreach ($project->images() as $image) {
    snippet('project-image', ['image' => $image, 'project' => $project]);
  }
} ?>
<?php endsnippet(); ?>

<?php snippet('footer'); ?>
