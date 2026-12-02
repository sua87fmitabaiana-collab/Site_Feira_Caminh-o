<?php
require_once __DIR__ . '/app/bootstrap.php';
require_once __DIR__ . '/app/seed_check.php';

$page_title = 'Vídeos e entrevistas';
$active = 'videos';

$videos = db()->query('SELECT * FROM videos WHERE published = 1 ORDER BY sort_order ASC, created_at DESC, id DESC')->fetchAll();

require __DIR__ . '/app/partials/header.php';
?>

<section class="page-hero">
  <div class="container">
    <h1><?= e(setting('videos_heading')) ?></h1>
    <p><?= e(setting('videos_subheading')) ?></p>
  </div>
</section>

<section class="section container">
<img class="ornament-divider" src="<?= e(url('assets/img/ornament-navy.png')) ?>" alt="" aria-hidden="true">
  <?php if ($videos === []): ?>
    <p class="muted">Os vídeos serão publicados aqui. Envie pelo painel de administração.</p>
  <?php else: ?>
    <div class="videos-grid">
      <?php foreach ($videos as $video): ?>
        <article class="video-card reveal" data-youtube="<?= e($video['youtube_id']) ?>">
          <button class="video-thumb" type="button" aria-label="Assistir: <?= e($video['title']) ?>">
            <img src="https://i.ytimg.com/vi/<?= e($video['youtube_id']) ?>/hqdefault.jpg"
                 alt="<?= e($video['title']) ?>" loading="lazy">
            <span class="video-play" aria-hidden="true">&#9654;</span>
          </button>
          <div class="video-info">
            <h3><?= e($video['title']) ?></h3>
            <?php if ($video['description'] !== ''): ?><p><?= e($video['description']) ?></p><?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/app/partials/footer.php'; ?>
