<?php
require_once __DIR__ . '/app/bootstrap.php';
require_once __DIR__ . '/app/seed_check.php';

$page_title = 'Início';
$active = 'inicio';

$latest = db()->query("SELECT * FROM posts WHERE status = 'publicado' ORDER BY published_at DESC LIMIT 3")->fetchAll();
$days = db()->query('SELECT * FROM program_days ORDER BY sort_order ASC')->fetchAll();
$itemsByDay = [];
$stmt = db()->query('SELECT * FROM program_items ORDER BY day_id ASC, sort_order ASC');
foreach ($stmt->fetchAll() as $item) {
    $itemsByDay[(int) $item['day_id']][] = $item;
}
$galleryCount = (int) db()->query('SELECT COUNT(*) FROM gallery')->fetchColumn();
$galleryPreview = $galleryCount > 0 ? db()->query('SELECT * FROM gallery ORDER BY created_at DESC, id DESC LIMIT 6')->fetchAll() : [];

require __DIR__ . '/app/partials/header.php';
?>

<section class="hero">
  <div class="hero-overlay container">
    <p class="hero-kicker"><?= e(setting('edition')) ?></p>
    <h1>A maior festa do transporte do Brasil é <span class="accent">em Itabaiana</span></h1>
    <p class="hero-dates">
      <strong><?= e(setting('event_dates')) ?></strong> · <?= e(setting('fair_dates')) ?>
    </p>
    <div class="hero-actions">
      <a class="btn primary" href="<?= e(url('programacao.php')) ?>">Ver programação</a>
      <a class="btn ghost" href="<?= e(url('noticias.php')) ?>">Últimas notícias</a>
    </div>
  </div>
</section>

<section class="strip">
  <div class="container strip-grid">
    <div><strong>59ª</strong><span>edição do evento</span></div>
    <div><strong>8 dias</strong><span>de programação</span></div>
    <div><strong>10</strong><span>quadrilhas juninas</span></div>
    <div><strong>Grátis</strong><span>todos os shows</span></div>
  </div>
</section>

<section class="section container">
  <div class="section-head">
    <h2>Últimas notícias</h2>
    <a class="link-more" href="<?= e(url('noticias.php')) ?>">Ver todas →</a>
  </div>
  <div class="cards">
    <?php if ($latest === []): ?>
      <p class="muted">As notícias serão publicadas em breve. Acompanhe!</p>
    <?php endif; ?>
    <?php foreach ($latest as $post): ?>
      <article class="card">
        <?php if ($post['cover'] !== ''): ?>
          <a href="<?= e(url('noticia.php?id=' . (int) $post['id'])) ?>"><img class="card-cover" src="<?= e(url($post['cover'])) ?>" alt=""></a>
        <?php else: ?>
          <a href="<?= e(url('noticia.php?id=' . (int) $post['id'])) ?>"><div class="card-cover placeholder">🚛</div></a>
        <?php endif; ?>
        <div class="card-body">
          <time><?= e(format_date($post['published_at'])) ?></time>
          <h3><a href="<?= e(url('noticia.php?id=' . (int) $post['id'])) ?>"><?= e($post['title']) ?></a></h3>
          <p><?= e(excerpt($post['excerpt'] !== '' ? $post['excerpt'] : $post['content'])) ?></p>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <div class="section-head">
      <h2>Sobre a feira</h2>
    </div>
    <div class="about-grid">
      <div>
        <?php foreach (explode("\n\n", setting('about_text')) as $paragraph): ?>
          <p><?= nl2br(e($paragraph)) ?></p>
        <?php endforeach; ?>
      </div>
      <div class="about-side">
        <h3>Onde e quando</h3>
        <p><strong><?= e(setting('edition')) ?></strong></p>
        <p><?= e(setting('event_dates')) ?></p>
        <p><?= e(setting('fair_dates')) ?></p>
        <p><?= e(setting('contact_address')) ?></p>
        <a class="btn primary" href="<?= e(url('exposicao.php')) ?>">Quer expor sua empresa?</a>
      </div>
    </div>
  </div>
</section>

<section class="section container">
  <div class="section-head">
    <h2>Programação</h2>
    <a class="link-more" href="<?= e(url('programacao.php')) ?>">Programação completa →</a>
  </div>
  <div class="days-grid">
    <?php foreach ($days as $day): ?>
      <?php $dayItems = $itemsByDay[(int) $day['id']] ?? []; ?>
      <div class="day-card">
        <h3><?= e($day['label']) ?></h3>
        <ul>
          <?php foreach (array_slice($dayItems, 0, 3) as $item): ?>
            <li><span class="time"><?= e($item['time']) ?></span> <?= e(excerpt($item['title'], 70)) ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="muted"><?= count($dayItems) ?> atração(ões) neste dia</p>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php if ($galleryPreview !== []): ?>
<section class="section alt">
  <div class="container">
    <div class="section-head">
      <h2>Galeria</h2>
      <a class="link-more" href="<?= e(url('galeria.php')) ?>">Ver galeria completa →</a>
    </div>
    <div class="gallery-grid">
      <?php foreach ($galleryPreview as $photo): ?>
        <figure class="photo">
          <img src="<?= e(url($photo['filename'])) ?>" alt="<?= e($photo['caption']) ?>" loading="lazy">
          <?php if ($photo['caption'] !== ''): ?><figcaption><?= e($photo['caption']) ?></figcaption><?php endif; ?>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/app/partials/footer.php'; ?>
