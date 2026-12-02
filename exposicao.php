<?php
require_once __DIR__ . '/app/bootstrap.php';
require_once __DIR__ . '/app/seed_check.php';

$page_title = 'Exposição';
$active = 'exposicao';

$exhibitors = db()->query('SELECT * FROM exhibitors ORDER BY sort_order ASC, name ASC')->fetchAll();

require __DIR__ . '/app/partials/header.php';
?>

<section class="page-hero">
  <div class="container">
    <h1>Exposição</h1>
    <p>Sua empresa na Arena Peixoto durante a <?= e(setting('edition')) ?></p>
  </div>
</section>

<section class="section container">
<img class="ornament-divider" src="<?= e(url('assets/img/ornament-navy.png')) ?>" alt="" aria-hidden="true">
  <div class="about-grid">
    <div>
      <h2>Por que expor</h2>
      <?php foreach (explode("\n\n", setting('about_text')) as $paragraph): ?>
        <p><?= nl2br(e($paragraph)) ?></p>
      <?php endforeach; ?>
      <h2>Como participar</h2>
      <?php foreach (explode("\n\n", setting('how_to_exhibit')) as $paragraph): ?>
        <p><?= nl2br(e($paragraph)) ?></p>
      <?php endforeach; ?>
      <a class="btn primary" href="<?= e(url('contato.php')) ?>">Solicitar informações</a>
    </div>
    <aside class="about-side">
      <h3>Informações</h3>
      <p><?= e(setting('fair_dates')) ?></p>
      <p>Estandes abertos ao público das 14h às 21h.</p>
      <p><?= e(setting('contact_address')) ?></p>
      <p><?= e(setting('contact_phone')) ?></p>
    </aside>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <h2>Expositores confirmados</h2>
    <?php if ($exhibitors === []): ?>
      <p class="muted">A lista de expositores será publicada em breve.</p>
    <?php else: ?>
      <div class="cards">
        <?php foreach ($exhibitors as $exhibitor): ?>
          <article class="card compact">
            <div class="card-body">
              <?php if ($exhibitor['logo'] !== ''): ?>
                <img class="exhibitor-logo" src="<?= e(url($exhibitor['logo'])) ?>" alt="">
              <?php endif; ?>
              <h3><?= e($exhibitor['name']) ?></h3>
              <?php if ($exhibitor['category'] !== ''): ?><p class="tag"><?= e($exhibitor['category']) ?></p><?php endif; ?>
              <p><?= e($exhibitor['description']) ?></p>
              <?php if ($exhibitor['site_url'] !== ''): ?>
                <a class="link-more" href="<?= e($exhibitor['site_url']) ?>" rel="noopener" target="_blank">Site oficial →</a>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/app/partials/footer.php'; ?>
