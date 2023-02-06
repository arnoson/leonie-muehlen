<picture>
  <img
    <?= attr($attr ?? null) ?>
    style="--aspect-ratio: <?= $file->ratio() ?>;"
    alt="<?= $alt ?? '' ?>"
    <?php if ($lazy ?? true): ?>
    data-lazyload
    data-src="<?= $file->url() ?>"
    data-srcset="<?= $file->autoSrcset() ?>"
    data-sizes="auto"
    <?php else: ?>
    src="<?= $file->url() ?>"
    srcset="<?= $file->autoSrcset() ?>"
    <?php endif; ?>
  >
</picture>