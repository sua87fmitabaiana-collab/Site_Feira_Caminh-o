<?php
require_once __DIR__ . '/app/bootstrap.php';
require_once __DIR__ . '/app/seed_check.php';

$page_title = 'Notícias';
$active = 'noticias';

$perPage = 9;
$page = max(1, (int) ($_GET['pagina'] ?? 1));
$total = (int) db()->query("SELECT COUNT(*) FROM posts WHERE status = 'publicado'")->fetchColumn();
$totalPages = max(1, (int) ceil($total / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$stmt = db()->prepare("SELECT * FROM posts WHERE status = 'publicado' ORDER BY published_at DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();

require __DIR__ . '/app/partials/header.php';
?>

<section class="page-hero">
  <div class="container">
    <h1>Notícias</h1>
    <p>Fique por dentro de tudo sobre a <?= e(setting('edition')) ?></p>
  </div>
</section>

<section class="section container">
<img class="ornament-divider" src="<?= e(url('assets/img/ornament-navy.png')) ?>" alt="" aria-hidden="true">
  <?php if ($posts === []): ?>
    <p class="muted">Nenhuma notícia publicada ainda.</p>
  <?php else: ?>
    <div class="cards">
      <?php foreach ($posts as $post): ?>
        <article class="card">
          <?php if ($post['cover'] !== ''): ?>
            <a href="<?= e(url('noticia.php?id=' . (int) $post['id'])) ?>"><img class="card-cover" src="<?= e(url($post['cover'])) ?>" alt=""></a>
          <?php else: ?>
            <a href="<?= e(url('noticia.php?id=' . (int) $post['id'])) ?>"><div class="card-cover placeholder"><img src="<?= e(url(setting('logo_url') !== '' ? setting('logo_url') : 'assets/img/logo-feira.png')) ?>" alt=""></div></a>
          <?php endif; ?>
          <div class="card-body">
            <time><?= e(format_date($post['published_at'])) ?></time>
            <h3><a href="<?= e(url('noticia.php?id=' . (int) $post['id'])) ?>"><?= e($post['title']) ?></a></h3>
            <p><?= e(excerpt($post['excerpt'] !== '' ? $post['excerpt'] : $post['content'])) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <?php if ($totalPages > 1): ?>
      <nav class="pagination">
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
          <?php if ($p === $page): ?>
            <span class="current"><?= $p ?></span>
          <?php else: ?>
            <a href="<?= e(url('noticias.php?pagina=' . $p)) ?>"><?= $p ?></a>
          <?php endif; ?>
        <?php endfor; ?>
      </nav>
    <?php endif; ?>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/app/partials/footer.php'; ?>
