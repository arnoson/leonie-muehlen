<nav class="menu">
  <ul>
    <li class="flex-1">
      <h1>
        <?php $class = $page->isHomePage() ? 'active' : ''; ?>
        <a class="<?= $class ?>" href="<?= $site->url() ?>">
          <?= rotatingChars($site->title()) ?>
        </a>
      </h1>
    </li>
    <?php foreach ($site->children()->listed() as $child): ?>
      <?php $class = $child->isActive() ? 'active' : ''; ?>
      <li class="font-xl">
        <a class="<?= $class ?>"
          href="<?= $child->url() ?>"
        ><?= rotatingChars($child->title()) ?></a>
      </li>
    <?php endforeach; ?>
  </ul>
</nav>  