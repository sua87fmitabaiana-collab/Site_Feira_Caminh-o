<?php
/** @var string $admin_title */
/** @var string $active */
$admin_title = $admin_title ?? 'Painel';
$active = $active ?? '';
$admin_body_class = $admin_body_class ?? '';

$icon = function (string $paths): string {
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" '
        . 'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths . '</svg>';
};
$icons = [
    'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
    'posts' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/>',
    'galeria' => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/>',
    'programacao' => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
    'expositores' => '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>',
    'mensagens' => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
    'config' => '<line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/>',
    'site' => '<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
    'sair' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
    'videos' => '<polygon points="5 3 19 12 5 21 5 3"/>',
    'usuarios' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
];
$isEditor = current_admin_role() !== 'admin';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($admin_title) ?> · Painel · <?= e(setting('site_title')) ?></title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" type="image/png" href="<?= e(url(setting('logo_url') !== '' ? setting('logo_url') : 'assets/img/logo-feira.png')) ?>">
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
      <img src="<?= e(url(setting('logo_url') !== '' ? setting('logo_url') : 'assets/img/logo-feira.png')) ?>" alt="">
      <strong>Painel · Feira do Caminhão</strong>
    </div>
    <nav>
      <span class="nav-group">Conteúdo</span>
      <a href="<?= e(url('admin/index.php')) ?>" <?= $active === 'dashboard' ? 'class="active"' : '' ?>><?= $icon($icons['dashboard']) ?><span>Visão geral</span></a>
      <a href="<?= e(url('admin/posts.php')) ?>" <?= $active === 'posts' ? 'class="active"' : '' ?>><?= $icon($icons['posts']) ?><span>Notícias</span></a>
      <a href="<?= e(url('admin/galeria.php')) ?>" <?= $active === 'galeria' ? 'class="active"' : '' ?>><?= $icon($icons['galeria']) ?><span>Galeria</span></a>
      <a href="<?= e(url('admin/videos.php')) ?>" <?= $active === 'videos' ? 'class="active"' : '' ?>><?= $icon($icons['videos']) ?><span>Vídeos</span></a>
      <a href="<?= e(url('admin/programacao.php')) ?>" <?= $active === 'programacao' ? 'class="active"' : '' ?>><?= $icon($icons['programacao']) ?><span>Programação</span></a>
      <a href="<?= e(url('admin/expositores.php')) ?>" <?= $active === 'expositores' ? 'class="active"' : '' ?>><?= $icon($icons['expositores']) ?><span>Expositores</span></a>
      <a href="<?= e(url('admin/mensagens.php')) ?>" <?= $active === 'mensagens' ? 'class="active"' : '' ?>><?= $icon($icons['mensagens']) ?><span>Mensagens</span></a>
      <?php if (!$isEditor): ?>
      <span class="nav-group">Gestão</span>
      <a href="<?= e(url('admin/users.php')) ?>" <?= $active === 'usuarios' ? 'class="active"' : '' ?>><?= $icon($icons['usuarios']) ?><span>Usuários</span></a>
      <a href="<?= e(url('admin/config.php')) ?>" <?= $active === 'config' ? 'class="active"' : '' ?>><?= $icon($icons['config']) ?><span>Configurações</span></a>
      <?php endif; ?>
      <hr>
      <a href="<?= e(url('index.php')) ?>" target="_blank"><?= $icon($icons['site']) ?><span>Ver o site ↗</span></a>
      <a href="<?= e(url('admin/logout.php')) ?>"><?= $icon($icons['sair']) ?><span>Sair</span></a>
    </nav>
    <div class="side-note">
      Conectado como <strong><?= e(current_admin_name()) ?></strong>
    </div>
  </aside>
  <main class="admin-main">
    <?= flash_render() ?>
<?php else: ?>
<div class="login-wrap">
<?php endif; ?>
