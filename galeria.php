<?php
require_once __DIR__ . '/app/bootstrap.php';
require_once __DIR__ . '/app/seed_check.php';

$page_title = 'Galeria de fotos';
$active = 'galeria';

$photos = db()->query('SELECT * FROM gallery ORDER BY created_at DESC, id DESC')->fetchAll();

require __DIR__ . '/app/partials/header.php';
?>

<section class="page-hero">
  <div class="container">
    <h1>Galeria de fotos</h1>
    <p>Momentos da <?= e(setting('edition')) ?></p>
  </div>
</section>

<section class="section container">
  <?php if ($photos === []): ?>
    <p class="muted">As fotos do evento serão publicadas aqui. Envie pelo painel de administração.</p>
  <?php else: ?>
    <div class="gallery-grid">
      <?php foreach ($photos as $photo): ?>
        <figure class="photo">
          <a href="<?= e(url($photo['filename'])) ?>" class="lightbox" data-caption="<?= e($photo['caption']) ?>">
            <img src="<?= e(url($photo['filename'])) ?>" alt="<?= e($photo['caption']) ?>" loading="lazy">
          </a>
          <?php if ($photo['caption'] !== ''): ?><figcaption><?= e($photo['caption']) ?></figcaption><?php endif; ?>
        </figure>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<div class="lightbox-overlay" id="lightbox" hidden>
  <button class="lightbox-close" id="lightboxClose" aria-label="Fechar">×</button>
  <img src="" alt="" id="lightboxImg">
  <p id="lightboxCaption"></p>
</div>

<?php require __DIR__ . '/app/partials/footer.php'; ?>
