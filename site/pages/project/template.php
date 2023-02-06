<?php snippet('header'); ?>

<main class="project">
  <h2><?= $page->title() ?></h2>
  <a href="<?= page('home')->url() ?>">Close</a>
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
  <?php foreach ($page->images() as $image): ?>
  <figure>
    <?php component('picture', ['file' => $image]); ?>
  </figure>
  <?php endforeach; ?>
</main>

<?php snippet('footer'); ?>