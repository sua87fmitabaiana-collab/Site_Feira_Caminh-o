<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/seed_check.php';
require_once dirname(__DIR__) . '/app/uploads.php';

require_admin();

$admin_title = 'Notícias';
$active = 'posts';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'excluir') {
    csrf_verify();
    $id = (int) ($_POST['id'] ?? 0);
    $stmt = db()->prepare('SELECT cover FROM posts WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $cover = $stmt->fetchColumn();
    if ($cover !== false) {
        delete_upload((string) $cover);
        $del = db()->prepare('DELETE FROM posts WHERE id = :id');
        $del->execute([':id' => $id]);
        flash_set('ok', 'Notícia excluída.');
    }
    redirect('admin/posts.php');
}

$posts = db()->query('SELECT * FROM posts ORDER BY published_at DESC, id DESC')->fetchAll();

require __DIR__ . '/inc/header.php';
?>

<div class="admin-head">
  <h1>Notícias</h1>
  <a class="btn primary" href="<?= e(url('admin/post.php')) ?>">+ Nova notícia</a>
</div>

<table class="table wide">
  <tr><th>Título</th><th>Publicado em</th><th>Status</th><th>Ações</th></tr>
  <?php foreach ($posts as $post): ?>
    <tr>
      <td><a href="<?= e(url('admin/post.php?id=' . (int) $post['id'])) ?>"><?= e($post['title']) ?></a></td>
      <td><?= e(format_date($post['published_at'], 'd/m/Y H:i')) ?></td>
      <td><span class="pill <?= $post['status'] === 'publicado' ? 'ok' : '' ?>"><?= e($post['status']) ?></span></td>
      <td class="actions">
        <a class="btn small ghost" href="<?= e(url('noticia.php?id=' . (int) $post['id'])) ?>" target="_blank">Ver</a>
        <a class="btn small ghost" href="<?= e(url('admin/post.php?id=' . (int) $post['id'])) ?>">Editar</a>
        <form method="post" action="<?= e(url('admin/posts.php')) ?>" onsubmit="return confirm('Excluir esta notícia?');">
          <?= csrf_field() ?>
          <input type="hidden" name="acao" value="excluir">
          <input type="hidden" name="id" value="<?= (int) $post['id'] ?>">
          <button class="btn small danger" type="submit">Excluir</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if ($posts === []): ?>
    <tr><td colspan="4" class="muted">Nenhuma notícia cadastrada.</td></tr>
  <?php endif; ?>
</table>

<?php require __DIR__ . '/inc/footer.php'; ?>
