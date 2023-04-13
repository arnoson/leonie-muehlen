<?php layout(); ?>

<?php slot('header'); ?>
<nav class="flex font-l justify-end">
  <a class="close" href="<?= page('home')->url() ?>">
    <svg viewBox="0 0 10 10">
      <line x1="0" y1="0" x2="10" y2="10" />
      <line x1="10" y1="0" x2="0" y2="10" />
    </svg>
  </a>
</nav>
<?php endslot(); ?>

<?php slot(); ?>
<main class="project">
  <h2 class="flex-1"><?= $page->title() ?></h2>
  <div class="project-text">qui soluta consectetur dolorum et quasi iusto illum vitae iusto incidunt impedit aliquid
    iste
    facere et veniam
    atque reprehenderit quo magnam eos accusantium ut iusto voluptas adipisci iste ut et praesentium placeat quod
    culpa
    libero amet architecto alias hic sunt ea maxime quia perspiciatis rem inventore tempore incidunt vitae provident
    rerum
    sed nostrum sit consequuntur dolores adipisci unde maiores sit qui eos aut in est voluptatem saepe voluptas
    dolor
    impedit laborum quia quidem eaque veritatis dolorem animi ipsum veniam ut id unde at consectetur voluptatibus
    quia
    odit inventore excepturi perferendis perspiciatis impedit consequatur consectetur magni optio occaecati unde
    aliquid
    qui</div>
  <div class="project-gallery">
  <?php foreach ($page->images() as $image): ?>
  <figure class="project-gallery-image">
    <?php snippet('picture', ['file' => $image]); ?>
  </figure>
  <?php endforeach; ?>
  </div>
</main>
<?php endslot(); ?>
