<nav class="menu">
  <ul>
    <li class="flex-1">
      <h1>
        <?php $class = $page->isHomePage() ? 'active' : ''; ?>
        <a class="<?= $class ?>" href="<?= $site->url() ?>">
          <?= $site->title() ?>
        </a>
      </h1>
    </li>
    <li class="font-l">
      <?php if ($page->intendedTemplate()->name() === 'list'): ?>
        <a href="<?= $site->url() ?>">Grid</a>
      <?php else: ?>
        <a href="<?= $site->url() ?>/liste">Liste</a>
      <?php endif; ?>
    </li>
    <?php foreach ($site->children()->listed() as $child): ?>
      <?php $class = $child->isActive() ? 'active' : ''; ?>
      <li class="font-l">
        <a class="<?= $class ?>" href="<?= $child->url() ?>">
          <?= $child->title() ?>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
</nav>  