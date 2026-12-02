<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/seed_check.php';
require_once dirname(__DIR__) . '/app/uploads.php';

if (auth_check()) {
    redirect('admin/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $username = trim((string) ($_POST['usuario'] ?? ''));
    $password = (string) ($_POST['senha'] ?? '');
    if (auth_login($username, $password)) {
        redirect('admin/index.php');
    }
}

$active = 'login';
$admin_title = 'Entrar no painel';
$admin_body_class = 'login-page';
require __DIR__ . '/inc/header.php';
?>

<div class="login-box">
  <img src="<?= e(url(setting('logo_url') !== '' ? setting('logo_url') : 'assets/img/logo-feira.png')) ?>" alt="Logo da Feira do Caminhão" class="login-logo">
  <h1>Painel administrativo</h1>
  <p class="muted"><?= e(setting('site_title')) ?></p>
  <?= flash_render() ?>
  <form method="post" action="<?= e(url('admin/login.php')) ?>">
    <?= csrf_field() ?>
    <label>Usuário
      <input type="text" name="usuario" required maxlength="60" autocomplete="username" autofocus>
    </label>
    <label>Senha
      <input type="password" name="senha" required autocomplete="current-password">
    </label>
    <button class="btn primary full" type="submit">Entrar</button>
  </form>
  <p class="muted small">Acesso restrito. Tentativas de login são registradas e limitadas.</p>
</div>

<?php require __DIR__ . '/inc/footer.php'; ?>
