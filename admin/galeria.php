<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/seed_check.php';
require_once dirname(__DIR__) . '/app/uploads.php';

require_admin();

$admin_title = 'Galeria';
$active = 'galeria';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['acao'] ?? '';

    if ($action === 'enviar') {
        $caption = trim((string) ($_POST['legenda'] ?? ''));
        $files = $_FILES['fotos'] ?? null;
        $sent = 0;
        $failed = 0;

        if ($files !== null && is_array($files['name'])) {
            $count = count($files['name']);
            for ($i = 0; $i < $count; $i++) {
                $single = [
                    'name' => $files['name'][$i], 'type' => $files['type'][$i],
                    'tmp_name' => $files['tmp_name'][$i], 'error' => $files['error'][$i],
                    'size' => $files['size'][$i],
                ];
                if (($single['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                try {
                    $path = handle_image_upload($single);
                    $ins = db()->prepare('INSERT INTO gallery (filename, caption) VALUES (:filename, :caption)');
                    $ins->execute([':filename' => $path, ':caption' => $sent === 0 ? $caption : '']);
                    $sent++;
                } catch (RuntimeException $e) {
                    $failed++;
                }
            }
        }

        if ($sent > 0) {
            flash_set('ok', $sent . ' foto(s) enviada(s) com sucesso.' . ($failed > 0 ? " {$failed} arquivo(s) rejeitado(s)." : ''));
        } else {
            flash_set('erro', 'Nenhuma foto enviada. Verifique o formato (JPG, PNG, WEBP, GIF) e o tamanho (máx. 8 MB).');
        }
        redirect('admin/galeria.php');
    }

    if ($action === 'excluir') {
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = db()->prepare('SELECT filename FROM gallery WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $filename = $stmt->fetchColumn();
        if ($filename !== false) {
            delete_upload((string) $filename);
            $del = db()->prepare('DELETE FROM gallery WHERE id = :id');
            $del->execute([':id' => $id]);
            flash_set('ok', 'Foto excluída.');
        }
        redirect('admin/galeria.php');
    }
}

$photos = db()->query('SELECT * FROM gallery ORDER BY created_at DESC, id DESC')->fetchAll();

require __DIR__ . '/inc/header.php';
?>

<div class="admin-head">
  <h1>Galeria de fotos</h1>
  <a class="btn ghost" href="<?= e(url('galeria.php')) ?>" target="_blank">Ver no site ↗</a>
</div>

<form class="admin-form panel" method="post" action="<?= e(url('admin/galeria.php')) ?>" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <input type="hidden" name="acao" value="enviar">
  <label>Legenda (aplicada à primeira foto enviada)
    <input type="text" name="legenda" maxlength="200" placeholder="Ex.: Abertura da Feira do Caminhão 2026">
  </label>
  <label>Selecione as fotos (pode escolher várias)
    <input type="file" name="fotos[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple required>
  </label>
  <button class="btn primary" type="submit">Enviar fotos</button>
</form>

<div class="photo-manager">
  <?php foreach ($photos as $photo): ?>
    <div class="photo-tile">
      <img src="<?= e(url($photo['filename'])) ?>" alt="">
      <form method="post" action="<?= e(url('admin/galeria.php')) ?>" onsubmit="return confirm('Excluir esta foto?');">
        <?= csrf_field() ?>
        <input type="hidden" name="acao" value="excluir">
        <input type="hidden" name="id" value="<?= (int) $photo['id'] ?>">
        <button class="btn small danger" type="submit">Excluir</button>
      </form>
      <?php if ($photo['caption'] !== ''): ?>
        <p class="muted small"><?= e($photo['caption']) ?></p>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>
<?php if ($photos === []): ?>
  <p class="muted">Nenhuma foto na galeria ainda.</p>
<?php endif; ?>

<?php require __DIR__ . '/inc/footer.php'; ?>
