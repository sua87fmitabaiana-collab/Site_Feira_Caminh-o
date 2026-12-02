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
    <img src="<?= e(url($siteLogo)) ?>" alt="">
    <span class="page-loader-bar"></span>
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
      <a href="<?= e(url('index.php')) ?>" <?= $active === 'inicio' ? 'class="active"' : '' ?>>Início</a>
      <a href="<?= e(url('programacao.php')) ?>" <?= $active === 'programacao' ? 'class="active"' : '' ?>>Programação</a>
      <a href="<?= e(url('noticias.php')) ?>" <?= $active === 'noticias' ? 'class="active"' : '' ?>>Notícias</a>
      <a href="<?= e(url('galeria.php')) ?>" <?= $active === 'galeria' ? 'class="active"' : '' ?>>Galeria</a>
      <a href="<?= e(url('videos.php')) ?>" <?= $active === 'videos' ? 'class="active"' : '' ?>>Vídeos</a>
      <a href="<?= e(url('exposicao.php')) ?>" <?= $active === 'exposicao' ? 'class="active"' : '' ?>>Exposição</a>
      <a href="<?= e(url('contato.php')) ?>" <?= $active === 'contato' ? 'class="active"' : '' ?>>Contato</a>
      <a class="nav-cta" href="<?= e(url('exposicao.php')) ?>">Seja um expositor</a>
    </nav>
  </div>
</header>
<main id="conteudo">
