<?php
require_once __DIR__ . '/app/bootstrap.php';
require_once __DIR__ . '/app/seed_check.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT * FROM posts WHERE id = :id AND status = 'publicado'");
$stmt->execute([':id' => $id]);
$post = $stmt->fetch();

if ($post === false) {
    http_response_code(404);
    $page_title = 'Notícia não encontrada';
    require __DIR__ . '/app/partials/header.php';
    echo '<section class="section container"><h1>Notícia não encontrada</h1><p class="muted">O conteúdo pode ter sido removido ou o endereço está incorreto.</p><p><a class="btn ghost" href="' . e(url('noticias.php')) . '">← Voltar às notícias</a></p></section>';
    require __DIR__ . '/app/partials/footer.php';
    exit;
}

$page_title = $post['title'];
$active = 'noticias';

$related = db()->prepare("SELECT * FROM posts WHERE status = 'publicado' AND id != :id ORDER BY published_at DESC LIMIT 3");
$related->execute([':id' => $post['id']]);
$relatedPosts = $related->fetchAll();

require __DIR__ . '/app/partials/header.php';
?>

<article class="section container article">
  <header class="article-head">
    <time><?= e(format_date($post['published_at'], 'd/m/Y \à\s H\h\i')) ?></time>
    <h1><?= e($post['title']) ?></h1>
  </header>

  <?php if ($post['cover'] !== ''): ?>
    <img class="article-cover" src="<?= e(url($post['cover'])) ?>" alt="<?= e($post['title']) ?>">
  <?php endif; ?>

  <div class="article-body">
    <?php foreach (explode("\n\n", $post['content']) as $paragraph): ?>
      <p><?= nl2br(e($paragraph)) ?></p>
    <?php endforeach; ?>
  </div>

  <?php if ($post['source_url'] !== ''): ?>
    <p class="source">Fonte: <a href="<?= e($post['source_url']) ?>" rel="noopener" target="_blank"><?= e($post['source_label'] !== '' ? $post['source_label'] : $post['source_url']) ?></a></p>
  <?php endif; ?>

  <p><a class="btn ghost" href="<?= e(url('noticias.php')) ?>">← Todas as notícias</a></p>
</article>

<?php if ($relatedPosts !== []): ?>
<section class="section alt">
  <div class="container">
    <h2>Leia também</h2>
    <div class="cards">
      <?php foreach ($relatedPosts as $other): ?>
        <article class="card">
          <?php if ($other['cover'] !== ''): ?>
            <a href="<?= e(url('noticia.php?id=' . (int) $other['id'])) ?>"><img class="card-cover" src="<?= e(url($other['cover'])) ?>" alt=""></a>
          <?php else: ?>
            <a href="<?= e(url('noticia.php?id=' . (int) $other['id'])) ?>"><div class="card-cover placeholder"><img src="<?= e(url(setting('logo_url') !== '' ? setting('logo_url') : 'assets/img/logo-feira.png')) ?>" alt=""></div></a>
          <?php endif; ?>
          <div class="card-body">
            <time><?= e(format_date($other['published_at'])) ?></time>
            <h3><a href="<?= e(url('noticia.php?id=' . (int) $other['id'])) ?>"><?= e($other['title']) ?></a></h3>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/app/partials/footer.php'; ?>
