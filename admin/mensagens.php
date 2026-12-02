<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/seed_check.php';
require_once dirname(__DIR__) . '/app/uploads.php';

require_admin();

$admin_title = 'Mensagens de contato';
$active = 'mensagens';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['acao'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'marcar_lida') {
        $upd = db()->prepare('UPDATE messages SET is_read = 1 WHERE id = :id');
        $upd->execute([':id' => $id]);
        flash_set('ok', 'Mensagem marcada como lida.');
    } elseif ($action === 'excluir') {
        $del = db()->prepare('DELETE FROM messages WHERE id = :id');
        $del->execute([':id' => $id]);
        flash_set('ok', 'Mensagem excluída.');
    }
    redirect('admin/mensagens.php');
}

$messages = db()->query('SELECT * FROM messages ORDER BY is_read ASC, id DESC')->fetchAll();

require __DIR__ . '/inc/header.php';
?>

<div class="admin-head">
  <h1>Mensagens de contato</h1>
  <a class="btn ghost" href="<?= e(url('contato.php')) ?>" target="_blank">Ver página de contato ↗</a>
</div>

<?php foreach ($messages as $msg): ?>
  <article class="panel message <?= (int) $msg['is_read'] === 0 ? 'unread' : '' ?>" id="msg<?= (int) $msg['id'] ?>">
    <header class="message-head">
      <div>
        <strong><?= e($msg['name']) ?></strong>
        <<?= e($msg['email']) ?>>
        <?php if ($msg['phone'] !== ''): ?><span class="muted"> · <?= e($msg['phone']) ?></span><?php endif; ?>
      </div>
      <div class="muted small"><?= e(format_date($msg['created_at'], 'd/m/Y H:i')) ?></div>
    </header>
    <?php if ($msg['subject'] !== ''): ?>
      <p class="message-subject"><strong>Assunto:</strong> <?= e($msg['subject']) ?></p>
    <?php endif; ?>
    <p class="message-body"><?= nl2br(e($msg['message'])) ?></p>
    <div class="message-actions">
      <a class="btn small ghost" href="mailto:<?= e($msg['email']) ?>">Responder por e-mail</a>
      <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="acao" value="marcar_lida">
        <input type="hidden" name="id" value="<?= (int) $msg['id'] ?>">
        <button class="btn small ghost" type="submit" <?= (int) $msg['is_read'] === 1 ? 'disabled' : '' ?>><?= (int) $msg['is_read'] === 1 ? 'Lida ✓' : 'Marcar como lida' ?></button>
      </form>
      <form method="post" onsubmit="return confirm('Excluir esta mensagem?');">
        <?= csrf_field() ?>
        <input type="hidden" name="acao" value="excluir">
        <input type="hidden" name="id" value="<?= (int) $msg['id'] ?>">
        <button class="btn small danger" type="submit">Excluir</button>
      </form>
    </div>
  </article>
<?php endforeach; ?>

<?php if ($messages === []): ?>
  <p class="muted">Nenhuma mensagem recebida ainda.</p>
<?php endif; ?>

<?php require __DIR__ . '/inc/footer.php'; ?>
