<?php
/** @var string $page_title */
/** @var string $active */
$active = $active ?? '';
$page_title = $page_title ?? '';
$siteLogo = setting('logo_url') !== '' ? setting('logo_url') : 'assets/img/logo-feira.png';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($page_title !== '' ? $page_title . ' · ' : '') ?><?= e(setting('site_title')) ?></title>
<meta name="description" content="<?= e(setting('edition')) ?> — <?= e(setting('event_dates')) ?>, em Itabaiana/SE. <?= e(setting('site_tagline')) ?>.">
<link rel="icon" type="image/png" href="<?= e(url($siteLogo)) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800;900&display=swap">
<link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
<div class="preloader" id="preloader" aria-hidden="true">
  <svg class="preloader-network" viewBox="0 0 400 220" aria-hidden="true">
    <line x1="40" y1="40" x2="200" y2="110"/><line x1="200" y1="110" x2="360" y2="40"/>
    <line x1="200" y1="110" x2="120" y2="190"/><line x1="200" y1="110" x2="310" y2="180"/>
    <line x1="40" y1="40" x2="120" y2="190"/><line x1="360" y1="40" x2="310" y2="180"/>
    <circle cx="40" cy="40" r="4"/><circle cx="200" cy="110" r="6"/><circle cx="360" cy="40" r="4"/>
    <circle cx="120" cy="190" r="4"/><circle cx="310" cy="180" r="4"/>
  </svg>
  <div class="preloader-inner">
    <div class="preloader-emblem">
      <span class="preloader-ring"></span>
      <img class="preloader-logo" src="<?= e(url($siteLogo)) ?>" alt="">
    </div>
    <p class="preloader-title">Feira do Caminhão · Itabaiana/SE</p>
    <div class="preloader-bar"><span></span></div>
    <p class="preloader-text">Preparando a estrada…</p>
  </div>
</div>
<div class="page-loader" id="pageLoader" aria-hidden="true">
  <div class="page-loader-box">
    <svg class="pl-network" viewBox="0 0 300 150" aria-hidden="true">
      <line x1="40" y1="28" x2="150" y2="75"/><line x1="150" y1="75" x2="262" y2="26"/>
      <line x1="150" y1="75" x2="96" y2="128"/><line x1="150" y1="75" x2="232" y2="118"/>
      <line x1="40" y1="28" x2="96" y2="128"/><line x1="262" y1="26" x2="232" y2="118"/>
      <circle cx="40" cy="28" r="4"/><circle cx="150" cy="75" r="6"/><circle cx="262" cy="26" r="4"/>
      <circle cx="96" cy="128" r="4"/><circle cx="232" cy="118" r="4"/>
    </svg>
    <div class="pl-road">
      <svg class="pl-truck" viewBox="0 0 124 54" aria-hidden="true">
        <rect x="4" y="4" width="68" height="30" rx="4"/>
        <path d="M76 16h17l13 13v5H76z"/>
        <circle cx="26" cy="44" r="7"/><circle cx="46" cy="44" r="7"/><circle cx="98" cy="44" r="7"/>
      </svg>
      <span class="pl-lane"></span>
    </div>
    <p class="pl-text">Seguindo viagem…</p>
  </div>
</div>
<div class="scroll-progress" id="scrollProgress"></div>
<a class="skip-link" href="#conteudo">Ir para o conteúdo</a>
<header class="site-header" id="siteHeader">
  <div class="container header-inner">
    <a class="brand" href="<?= e(url('index.php')) ?>">
      <img class="brand-logo" src="<?= e(url($siteLogo)) ?>" alt="<?= e(setting('site_title')) ?>">
    </a>
    <button class="nav-toggle" id="navToggle" aria-label="Abrir menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
    <nav class="site-nav" id="siteNav">
      <?php if (setting('nav_inicio') === '1'): ?>
      <a href="<?= e(url('index.php')) ?>" <?= $active === 'inicio' ? 'class="active"' : '' ?>>Início</a>
      <?php endif; ?>
      <?php if (setting('nav_programacao') === '1'): ?>
      <a href="<?= e(url('programacao.php')) ?>" <?= $active === 'programacao' ? 'class="active"' : '' ?>>Programação</a>
      <?php endif; ?>
      <?php if (setting('nav_noticias') === '1'): ?>
      <a href="<?= e(url('noticias.php')) ?>" <?= $active === 'noticias' ? 'class="active"' : '' ?>>Notícias</a>
      <?php endif; ?>
      <?php if (setting('nav_galeria') === '1'): ?>
      <a href="<?= e(url('galeria.php')) ?>" <?= $active === 'galeria' ? 'class="active"' : '' ?>>Galeria</a>
      <?php endif; ?>
      <?php if (setting('nav_videos') === '1'): ?>
      <a href="<?= e(url('videos.php')) ?>" <?= $active === 'videos' ? 'class="active"' : '' ?>>Vídeos</a>
      <?php endif; ?>
      <?php if (setting('nav_exposicao') === '1'): ?>
      <a href="<?= e(url('exposicao.php')) ?>" <?= $active === 'exposicao' ? 'class="active"' : '' ?>>Exposição</a>
      <?php endif; ?>
      <?php if (setting('nav_contato') === '1'): ?>
      <a href="<?= e(url('contato.php')) ?>" <?= $active === 'contato' ? 'class="active"' : '' ?>>Contato</a>
      <?php endif; ?>
      <?php if (setting('nav_cta') === '1'): ?>
      <a class="nav-cta" href="<?= e(url('exposicao.php')) ?>">Seja um expositor</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main id="conteudo">
