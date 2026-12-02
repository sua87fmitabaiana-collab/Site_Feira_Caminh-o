<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/seed_check.php';
require_once dirname(__DIR__) . '/app/uploads.php';

require_admin();

$id = (int) ($_GET['id'] ?? 0);
$editing = $id > 0;
$admin_title = $editing ? 'Editar notícia' : 'Nova notícia';
$active = 'posts';

$post = [
    'title' => '', 'excerpt' => '', 'content' => '', 'cover' => '',
    'source_label' => '', 'source_url' => '', 'status' => 'publicado',
    'published_at' => date('Y-m-d H:i'),
];

if ($editing) {
    $stmt = db()->prepare('SELECT * FROM posts WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $found = $stmt->fetch();
    if ($found === false) {
        flash_set('erro', 'Notícia não encontrada.');
        redirect('admin/posts.php');
    }
    $post = array_merge($post, $found);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $title = trim((string) ($_POST['titulo'] ?? ''));
    $excerpt = trim((string) ($_POST['resumo'] ?? ''));
    $content = trim((string) ($_POST['conteudo'] ?? ''));
    $sourceLabel = trim((string) ($_POST['fonte_nome'] ?? ''));
    $sourceUrl = trim((string) ($_POST['fonte_url'] ?? ''));
    $status = ($_POST['status'] ?? '') === 'rascunho' ? 'rascunho' : 'publicado';
    $publishedAt = trim((string) ($_POST['data'] ?? ''));
    $ts = strtotime($publishedAt);
    $publishedAt = $ts === false ? date('Y-m-d H:i') : date('Y-m-d H:i:s', $ts);

    if ($title === '' || $content === '') {
        flash_set('erro', 'Título e conteúdo são obrigatórios.');
    } elseif ($sourceUrl !== '' && !filter_var($sourceUrl, FILTER_VALIDATE_URL)) {
        flash_set('erro', 'A URL da fonte não é válida (use http:// ou https://).');
    } else {
        $cover = $post['cover'];
        if (!empty($_FILES['capa']['name'])) {
            try {
                $newCover = handle_image_upload($_FILES['capa']);
                delete_upload($cover !== '' ? $cover : null);
                $cover = $newCover;
            } catch (RuntimeException $e) {
                flash_set('erro', 'Imagem de capa: ' . $e->getMessage());
                redirect('admin/post.php' . ($editing ? '?id=' . $id : ''));
            }
        }

        $fields = [
            ':title' => $title, ':excerpt' => $excerpt, ':content' => $content,
            ':cover' => $cover, ':slabel' => $sourceLabel, ':surl' => $sourceUrl,
            ':status' => $status, ':published' => $publishedAt,
        ];

        if ($editing) {
            $fields[':slug'] = unique_slug($title, 'posts', $id);
            $fields[':id'] = $id;
            $upd = db()->prepare('UPDATE posts SET title = :title, slug = :slug, excerpt = :excerpt, content = :content,
                                  cover = :cover, source_label = :slabel, source_url = :surl, status = :status,
                                  published_at = :published WHERE id = :id');
            $upd->execute($fields);
            flash_set('ok', 'Notícia atualizada.');
        } else {
            $fields[':slug'] = unique_slug($title, 'posts');
            $ins = db()->prepare('INSERT INTO posts (title, slug, excerpt, content, cover, source_label, source_url, status, published_at)
                                  VALUES (:title, :slug, :excerpt, :content, :cover, :slabel, :surl, :status, :published)');
            $ins->execute($fields);
            $id = (int) db()->lastInsertId();
            flash_set('ok', 'Notícia publicada!');
        }
        redirect('admin/posts.php');
    }
}

require __DIR__ . '/inc/header.php';
?>

<div class="admin-head">
  <h1><?= $editing ? 'Editar notícia' : 'Nova notícia' ?></h1>
  <a class="btn ghost" href="<?= e(url('admin/posts.php')) ?>">← Voltar</a>
</div>

<form class="admin-form panel" method="post" action="<?= e(url('admin/post.php' . ($editing ? '?id=' . $id : ''))) ?>" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <label>Título *
    <input type="text" name="titulo" required maxlength="200" value="<?= e($post['title']) ?>">
  </label>
  <label>Resumo (aparece nos cards)
    <textarea name="resumo" rows="2" maxlength="400"><?= e($post['excerpt']) ?></textarea>
  </label>
  <label>Contúdo *
    <textarea name="conteudo" rows="12" required><?= e($post['content']) ?></textarea>
    <small class="muted">Separe os parágrafos com uma linha em branco.</small>
  </label>
  <div class="form-grid">
    <label>Imagem de capa (JPG, PNG, WEBP ou GIF — até 8 MB)
      <input type="file" name="capa" accept="image/jpeg,image/png,image/webp,image/gif">
    </label>
    <?php if ($post['cover'] !== ''): ?>
      <div class="current-cover">
        <img src="<?= e(url($post['cover'])) ?>" alt="" height="70">
        <small class="muted">Capa atual</small>
      </div>
    <?php endif; ?>
  </div>
  <div class="form-grid">
    <label>Fonte (nome)
      <input type="text" name="fonte_nome" maxlength="120" value="<?= e($post['source_label']) ?>" placeholder="Ex.: Prefeitura de Itabaiana">
    </label>
    <label>Fonte (link)
      <input type="url" name="fonte_url" maxlength="400" value="<?= e($post['source_url']) ?>" placeholder="https://...">
    </label>
  </div>
  <div class="form-grid">
    <label>Data de publicação
      <input type="datetime-local" name="data" value="<?= e(date('Y-m-d\TH:i', strtotime($post['published_at']) ?: time())) ?>">
    </label>
    <label>Status
      <select name="status">
        <option value="publicado" <?= $post['status'] === 'publicado' ? 'selected' : '' ?>>Publicado</option>
        <option value="rascunho" <?= $post['status'] === 'rascunho' ? 'selected' : '' ?>>Rascunho (só o painel vê)</option>
      </select>
    </label>
  </div>
  <button class="btn primary" type="submit"><?= $editing ? 'Salvar alterações' : 'Publicar notícia' ?></button>
</form>

<?php require __DIR__ . '/inc/footer.php'; ?>
