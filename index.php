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
$countdownYear = '';
if (preg_match('/(\\d{4})/', setting('edition'), $m)) {
    $countdownYear = $m[1];
}

require __DIR__ . '/app/partials/header.php';
?>

<section class="hero"<?= setting('hero_bg_url') !== '' ? ' style="background-image: url(' . e(url(setting('hero_bg_url'))) . ')"' : '' ?>>
  <div class="hero-overlay">
    <div class="container hero-grid">
      <div class="hero-text reveal">
        <p class="hero-kicker"><?= e(setting('edition')) ?></p>
        <h1><?= e(setting('hero_title')) ?> <span class="accent-gold"><?= e(setting('hero_title_accent')) ?></span></h1>
        <p class="hero-dates">
          <strong><?= e(setting('event_dates')) ?></strong><br>
          <?= e(setting('fair_dates')) ?>
        </p>
        <div class="hero-actions">
          <a class="btn gold" href="<?= e(url('programacao.php')) ?>">Ver programação</a>
          <a class="btn ghost-light" href="<?= e(url('noticias.php')) ?>">Últimas notícias</a>
        </div>
      </div>
      <div class="hero-logo reveal delay-2">
        <img src="<?= e(url(setting('logo_url') !== '' ? setting('logo_url') : 'assets/img/logo-feira.png')) ?>" alt="Logo oficial da Feira do Caminhão de Itabaiana">
      </div>
    </div>
  </div>
</section>

<?php if (setting('marquee_enabled') === '1' && trim(setting('marquee_items')) !== ''): ?>
<div class="marquee" aria-hidden="true">
  <div class="marquee-track">
    <?php $marqueeSet = array_filter(array_map('trim', explode("\n", setting('marquee_items'))));
    for ($pass = 0; $pass < 2; $pass++): foreach ($marqueeSet as $item): ?>
    <span><?= e($item) ?></span><i>★</i>
    <?php endforeach; endfor; ?>
  </div>
</div>
<?php endif; ?>

<?php if ($countdownYear !== ''): ?>
<section class="countdown" id="countdown" data-target="<?= e($countdownYear) ?>-06-06T00:00:00-03:00">
  <div class="container countdown-grid">
    <div class="cd-label">
      <strong>Contagem regressiva</strong>
      <span>Faltam apenas para a abertura da <?= e(setting('edition')) ?></span>
    </div>
    <div class="cd-cells">
      <div class="cd-cell"><strong id="cdD">--</strong><span>dias</span></div>
      <div class="cd-cell"><strong id="cdH">--</strong><span>horas</span></div>
      <div class="cd-cell"><strong id="cdM">--</strong><span>min</span></div>
      <div class="cd-cell"><strong id="cdS">--</strong><span>seg</span></div>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (setting('strip_enabled') === '1' && trim(setting('strip_items')) !== ''):
    $stripLines = array_values(array_filter(array_map('trim', explode("\n", setting('strip_items')))));
?>
<section class="strip reveal">
  <svg class="strip-truck" viewBox="0 0 124 54" aria-hidden="true">
    <rect x="4" y="4" width="68" height="30" rx="4"/>
    <path d="M76 16h17l13 13v5H76z"/>
    <circle cx="26" cy="44" r="7"/><circle cx="46" cy="44" r="7"/><circle cx="98" cy="44" r="7"/>
  </svg>
  <div class="container strip-grid">
    <?php foreach ($stripLines as $i => $line):
        [$num, $label] = array_pad(explode('|', $line, 2), 2, '');
        $num = trim($num); $label = trim($label);
        preg_match('/^(\d+)(.*)$/u', $num, $m);
    ?>
    <div class="strip-item" style="--i: <?= $i ?>">
      <strong><?php if ($m !== []): ?><span data-count="<?= (int) $m[1] ?>">0</span><?= e($m[2]) ?><?php else: ?><?= e($num) ?><?php endif; ?></strong>
      <span><?= e($label) ?></span>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<section class="section container">
  <div class="section-head reveal">
    <img class="ornament-divider" src="<?= e(url('assets/img/ornament-navy.png')) ?>" alt="" aria-hidden="true">
    <p class="kicker"><?= e(setting('kicker_noticias')) ?></p>
    <h2>Últimas <span class="accent">notícias</span></h2>
    <a class="link-more" href="<?= e(url('noticias.php')) ?>">Ver todas →</a>
  </div>
  <div class="cards">
    <?php if ($latest === []): ?>
      <p class="muted">As notícias serão publicadas em breve. Acompanhe!</p>
    <?php endif; ?>
    <?php foreach ($latest as $post): ?>
      <article class="card reveal">
        <?php if ($post['cover'] !== ''): ?>
          <a href="<?= e(url('noticia.php?id=' . (int) $post['id'])) ?>"><img class="card-cover" src="<?= e(url($post['cover'])) ?>" alt=""></a>
        <?php else: ?>
          <a href="<?= e(url('noticia.php?id=' . (int) $post['id'])) ?>"><div class="card-cover placeholder"><img src="<?= e(url(setting('hero_bg_url') !== '' ? setting('hero_bg_url') : 'assets/img/hero-feira.jpg')) ?>" alt=""></div></a>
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

<section class="section section-about">
  <div class="container">
    <div class="section-head reveal">
      <img class="ornament-divider" src="<?= e(url('assets/img/ornament-navy.png')) ?>" alt="" aria-hidden="true">
      <p class="kicker"><?= e(setting('kicker_feira')) ?></p>
      <h2>A <span class="accent">feira</span></h2>
    </div>
    <div class="about-grid">
      <div class="reveal">
        <?php foreach (explode("\n\n", setting('about_text')) as $paragraph): ?>
          <p><?= nl2br(e($paragraph)) ?></p>
        <?php endforeach; ?>
      </div>
      <aside class="about-side reveal delay-2">
        <h3>Onde e quando</h3>
        <p><strong><?= e(setting('edition')) ?></strong></p>
        <p><?= e(setting('event_dates')) ?></p>
        <p><?= e(setting('fair_dates')) ?></p>
        <p><?= e(setting('contact_address')) ?></p>
        <a class="btn primary full" href="<?= e(url('exposicao.php')) ?>">Quer expor sua empresa?</a>
      </aside>
    </div>
  </div>
</section>

<section class="section container">
  <div class="section-head reveal">
    <img class="ornament-divider" src="<?= e(url('assets/img/ornament-navy.png')) ?>" alt="" aria-hidden="true">
    <p class="kicker"><?= e(setting('kicker_programacao')) ?></p>
    <h2>Programação <span class="accent">por dia</span></h2>
    <a class="link-more" href="<?= e(url('programacao.php')) ?>">Programação completa →</a>
  </div>
  <div class="days-grid">
    <?php foreach ($days as $day): ?>
      <?php $dayItems = $itemsByDay[(int) $day['id']] ?? []; ?>
      <div class="day-card reveal">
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
<section class="section section-gallery">
  <div class="container">
    <div class="section-head reveal">
      <img class="ornament-divider" src="<?= e(url('assets/img/ornament.png')) ?>" alt="" aria-hidden="true">
      <p class="kicker"><?= e(setting('kicker_galeria')) ?></p>
      <h2>Galeria <span class="accent-gold">da feira</span></h2>
      <a class="link-more" href="<?= e(url('galeria.php')) ?>">Ver galeria completa →</a>
    </div>
    <div class="gallery-grid">
      <?php foreach ($galleryPreview as $photo): ?>
        <figure class="photo reveal">
          <a href="<?= e(url($photo['filename'])) ?>" class="lightbox" data-caption="<?= e($photo['caption']) ?>">
            <img src="<?= e(url($photo['filename'])) ?>" alt="<?= e($photo['caption']) ?>" loading="lazy">
          </a>
          <?php if ($photo['caption'] !== ''): ?><figcaption><?= e($photo['caption']) ?></figcaption><?php endif; ?>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/app/partials/lightbox.php'; ?>

<?php require __DIR__ . '/app/partials/footer.php'; ?>
