<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/seed_check.php';
require_once dirname(__DIR__) . '/app/uploads.php';

require_admin();

$admin_title = 'Visão geral';
$active = 'dashboard';

$stats = [
    'noticias'   => (int) db()->query('SELECT COUNT(*) FROM posts')->fetchColumn(),
    'fotos'      => (int) db()->query('SELECT COUNT(*) FROM gallery')->fetchColumn(),
    'expositores' => (int) db()->query('SELECT COUNT(*) FROM exhibitors')->fetchColumn(),
    'mensagens'  => (int) db()->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn(),
];
$lastMessages = db()->query('SELECT * FROM messages ORDER BY id DESC LIMIT 5')->fetchAll();
$lastPosts = db()->query('SELECT * FROM posts ORDER BY id DESC LIMIT 5')->fetchAll();

require __DIR__ . '/inc/header.php';
?>

<h1>Visão geral</h1>
<p class="muted">Olá, <strong><?= e(current_admin_name()) ?></strong>. Bem-vindo ao painel da feira.</p>

<div class="stats-grid">
  <a class="stat" href="<?= e(url('admin/posts.php')) ?>"><strong><?= $stats['noticias'] ?></strong><span>Notícias</span></a>
  <a class="stat" href="<?= e(url('admin/galeria.php')) ?>"><strong><?= $stats['fotos'] ?></strong><span>Fotos na galeria</span></a>
  <a class="stat" href="<?= e(url('admin/expositores.php')) ?>"><strong><?= $stats['expositores'] ?></strong><span>Expositores</span></a>
  <a class="stat <?= $stats['mensagens'] > 0 ? 'attention' : '' ?>" href="<?= e(url('admin/mensagens.php')) ?>"><strong><?= $stats['mensagens'] ?></strong><span>Mensagens não lidas</span></a>
</div>

<div class="admin-cols">
  <section class="panel">
    <h2>Últimas notícias</h2>
    <table class="table">
      <tr><th>Título</th><th>Data</th><th>Status</th></tr>
      <?php foreach ($lastPosts as $post): ?>
        <tr>
          <td><a href="<?= e(url('admin/post.php?id=' . (int) $post['id'])) ?>"><?= e($post['title']) ?></a></td>
          <td><?= e(format_date($post['published_at'])) ?></td>
          <td><?= e($post['status']) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
    <p><a class="btn ghost" href="<?= e(url('admin/post.php')) ?>">+ Nova notícia</a></p>
  </section>

  <section class="panel">
    <h2>Últimas mensagens de contato</h2>
    <?php if ($lastMessages === []): ?>
      <p class="muted">Nenhuma mensagem recebida ainda.</p>
    <?php else: ?>
      <table class="table">
        <tr><th>De</th><th>Assunto</th><th>Data</th></tr>
        <?php foreach ($lastMessages as $msg): ?>
          <tr>
            <td><a href="<?= e(url('admin/mensagens.php#msg' . (int) $msg['id'])) ?>"><?= e($msg['name']) ?></a></td>
            <td><?= e($msg['subject'] !== '' ? $msg['subject'] : '(sem assunto)') ?></td>
            <td><?= e(format_date($msg['created_at'], 'd/m H:i')) ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php endif; ?>
  </section>
</div>

<?php require __DIR__ . '/inc/footer.php'; ?>
