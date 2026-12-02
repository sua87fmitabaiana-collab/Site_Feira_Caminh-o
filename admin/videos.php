<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/seed_check.php';
require_once dirname(__DIR__) . '/app/uploads.php';

require_admin();

$admin_title = 'Vídeos e entrevistas';
$active = 'videos';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['acao'] ?? '';

    if ($action === 'adicionar_video') {
        $title = trim((string) ($_POST['title'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $ytId = youtube_id((string) ($_POST['youtube_url'] ?? ''));

        $errors = [];
        if ($title === '') {
            $errors[] = 'Informe o título do vídeo.';
        }
        if ($ytId === '') {
            $errors[] = 'Link do YouTube inválido. Cole o endereço completo do vídeo (watch, youtu.be ou shorts).';
        }
        if ($errors === []) {
            $dup = db()->prepare('SELECT COUNT(*) FROM videos WHERE youtube_id = :id');
            $dup->execute([':id' => $ytId]);
            if ((int) $dup->fetchColumn() > 0) {
                $errors[] = 'Esse vídeo já foi adicionado.';
            }
        }
        if ($errors === []) {
            $ins = db()->prepare('INSERT INTO videos (title, description, youtube_id, published, sort_order) VALUES (:t, :d, :y, 1, 0)');
            $ins->execute([':t' => mb_substr($title, 0, 160), ':d' => mb_substr($description, 0, 500), ':y' => $ytId]);
            flash_set('ok', 'Vídeo adicionado e já visível no site.');
        } else {
            flash_set('erro', implode(' ', $errors));
        }
        redirect('admin/videos.php');
    }

    if ($action === 'publicar_video') {
        $id = (int) ($_POST['id'] ?? 0);
        $upd = db()->prepare('UPDATE videos SET published = 1 - published WHERE id = :id');
        $upd->execute([':id' => $id]);
        flash_set('ok', 'Status do vídeo atualizado.');
        redirect('admin/videos.php');
    }

    if ($action === 'excluir_video') {
        $id = (int) ($_POST['id'] ?? 0);
        $del = db()->prepare('DELETE FROM videos WHERE id = :id');
        $del->execute([':id' => $id]);
        flash_set('ok', 'Vídeo excluído.');
        redirect('admin/videos.php');
    }
}

$videos = db()->query('SELECT * FROM videos ORDER BY created_at DESC, id DESC')->fetchAll();

require __DIR__ . '/inc/header.php';
?>

<div class="admin-head">
  <h1>Vídeos e entrevistas</h1>
</div>
<p class="muted">Envie o vídeo ao YouTube como <strong>não listado</strong> e cole o link aqui. Ele não aparece nas buscas do YouTube, mas fica disponível para quem acessa esta página do site.</p>

<div class="admin-cols">
  <section class="panel">
    <h2>Vídeos cadastrados</h2>
    <?php if ($videos === []): ?>
      <p class="muted">Nenhum vídeo ainda. Adicione o primeiro ao lado.</p>
    <?php else: ?>
      <table class="table">
        <tr><th>Vídeo</th><th>Status</th><th>Ações</th></tr>
        <?php foreach ($videos as $video): ?>
          <tr>
            <td>
              <div class="video-admin-row">
                <img src="https://i.ytimg.com/vi/<?= e($video['youtube_id']) ?>/default.jpg" alt="" width="90" height="51">
                <div>
                  <strong><?= e($video['title']) ?></strong>
                  <?php if ($video['description'] !== ''): ?><br><small class="muted"><?= e($video['description']) ?></small><?php endif; ?>
                </div>
              </div>
            </td>
            <td><span class="pill <?= (int) $video['published'] === 1 ? 'ok' : 'warn' ?>"><?= (int) $video['published'] === 1 ? 'No site' : 'Oculto' ?></span></td>
            <td class="actions">
              <form method="post" action="<?= e(url('admin/videos.php')) ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="acao" value="publicar_video">
                <input type="hidden" name="id" value="<?= (int) $video['id'] ?>">
                <button class="btn small ghost" type="submit"><?= (int) $video['published'] === 1 ? 'Ocultar' : 'Publicar' ?></button>
              </form>
              <form method="post" action="<?= e(url('admin/videos.php')) ?>" onsubmit="return confirm('Excluir este vídeo?');">
                <?= csrf_field() ?>
                <input type="hidden" name="acao" value="excluir_video">
                <input type="hidden" name="id" value="<?= (int) $video['id'] ?>">
                <button class="btn small danger" type="submit">Excluir</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php endif; ?>
  </section>

  <section class="panel">
    <h2>Adicionar vídeo</h2>
    <form class="admin-form" method="post" action="<?= e(url('admin/videos.php')) ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="acao" value="adicionar_video">
      <label>Link do YouTube
        <input type="url" name="youtube_url" required maxlength="300" placeholder="https://www.youtube.com/watch?v=...">
      </label>
      <label>Título
        <input type="text" name="title" required maxlength="160" placeholder="Ex.: Entrevista com o presidente da feira">
      </label>
      <label>Descrição curta (opcional)
        <textarea name="description" rows="3" maxlength="500"></textarea>
      </label>
      <button class="btn primary" type="submit">Adicionar vídeo</button>
    </form>
    <hr>
    <p class="muted small"><strong>Dica:</strong> no YouTube, marque o vídeo como "Não listado" ao enviar. Assim ele não aparece no canal nem nas buscas — só quem tem o link (neste caso, os visitantes do site) consegue assistir.</p>
  </section>
</div>

<?php require __DIR__ . '/inc/footer.php'; ?>
