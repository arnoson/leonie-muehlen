<?php snippet('header'); ?>

<?php beginComponent('masonry'); ?>
<?php component('site-title'); ?>
<?php foreach (page('projekte')->children() as $project) {
  foreach ($project->images() as $image) {
    component('project-image', ['image' => $image, 'project' => $project]);
  }
} ?>
<?php endComponent(); ?>

<?php snippet('footer'); ?>