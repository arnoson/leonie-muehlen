<nav class="menu">
  <ul>
    <li style="flex: 1;"><a href="<?= $site->url() ?>"><?= $site->title() ?></a></li>
    <?php foreach ($site->children()->listed() as $child): ?>
      <li><a href="<?= $child->url() ?>"><?= $child->title() ?></a></li>
    <?php endforeach; ?>
  </ul>
</nav>  