<?php
/** @var string $admin_title */
/** @var string $active */
$admin_title = $admin_title ?? 'Painel';
$active = $active ?? '';
$admin_body_class = $admin_body_class ?? '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($admin_title) ?> · Painel · <?= e(setting('site_title')) ?></title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" type="image/png" href="<?= e(url('assets/img/logo-feira.png')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800;900&display=swap">
<link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(url('admin/assets/admin.css')) ?>">
</head>
<body class="admin-body <?= e($admin_body_class) ?>">
<?php if ($admin_body_class !== 'login-page'): ?>
<div class="admin-shell">
  <aside class="admin-side">
    <div class="admin-brand">
      <img src="<?= e(url('assets/img/logo-feira.png')) ?>" alt="" height="38">
      <strong>Painel · Feira do Caminhão</strong>
    </div>
    <nav>
      <a href="<?= e(url('admin/index.php')) ?>" <?= $active === 'dashboard' ? 'class="active"' : '' ?>>📊 Visão geral</a>
      <a href="<?= e(url('admin/posts.php')) ?>" <?= $active === 'posts' ? 'class="active"' : '' ?>>📰 Notícias</a>
      <a href="<?= e(url('admin/galeria.php')) ?>" <?= $active === 'galeria' ? 'class="active"' : '' ?>>🖼️ Galeria</a>
      <a href="<?= e(url('admin/programacao.php')) ?>" <?= $active === 'programacao' ? 'class="active"' : '' ?>>🗓️ Programação</a>
      <a href="<?= e(url('admin/expositores.php')) ?>" <?= $active === 'expositores' ? 'class="active"' : '' ?>>🏢 Expositores</a>
      <a href="<?= e(url('admin/mensagens.php')) ?>" <?= $active === 'mensagens' ? 'class="active"' : '' ?>>✉️ Mensagens</a>
      <a href="<?= e(url('admin/config.php')) ?>" <?= $active === 'config' ? 'class="active"' : '' ?>>⚙️ Configurações</a>
      <hr>
      <a href="<?= e(url('index.php')) ?>" target="_blank">🌐 Ver o site ↗</a>
      <a href="<?= e(url('admin/logout.php')) ?>">🚪 Sair</a>
    </nav>
  </aside>
  <main class="admin-main">
    <?= flash_render() ?>
<?php else: ?>
<div class="login-wrap">
<?php endif; ?>
