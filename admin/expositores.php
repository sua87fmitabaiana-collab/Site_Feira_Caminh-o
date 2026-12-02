<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/seed_check.php';
require_once dirname(__DIR__) . '/app/uploads.php';

require_admin();

$admin_title = 'Expositores';
$active = 'expositores';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['acao'] ?? '';

    if ($action === 'salvar') {
        $id = (int) ($_POST['id'] ?? 0);
        $name = trim((string) ($_POST['nome'] ?? ''));
        $category = trim((string) ($_POST['categoria'] ?? ''));
        $description = trim((string) ($_POST['descricao'] ?? ''));
        $siteUrl = trim((string) ($_POST['site'] ?? ''));
        $logo = '';

        if ($id > 0) {
            $stmt = db()->prepare('SELECT logo FROM exhibitors WHERE id = :id');
            $stmt->execute([':id' => $id]);
            $logo = (string) ($stmt->fetchColumn() ?: '');
        }

        if ($name === '') {
            flash_set('erro', 'O nome do expositor é obrigatório.');
        } elseif ($siteUrl !== '' && !filter_var($siteUrl, FILTER_VALIDATE_URL)) {
            flash_set('erro', 'A URL do site não é válida.');
        } else {
            if (!empty($_FILES['logo']['name'])) {
                try {
                    $newLogo = handle_image_upload($_FILES['logo']);
                    delete_upload($logo !== '' ? $logo : null);
                    $logo = $newLogo;
                } catch (RuntimeException $e) {
                    flash_set('erro', 'Logo: ' . $e->getMessage());
                    redirect('admin/expositores.php');
                }
            }

            if ($id > 0) {
                $upd = db()->prepare('UPDATE exhibitors SET name = :name, category = :category, description = :description,
                                      site_url = :site, logo = :logo WHERE id = :id');
                $upd->execute([':name' => $name, ':category' => $category, ':description' => $description,
                               ':site' => $siteUrl, ':logo' => $logo, ':id' => $id]);
                flash_set('ok', 'Expositor atualizado.');
            } else {
                $max = db()->prepare('SELECT COALESCE(MAX(sort_order), 0) FROM exhibitors');
                $ins = db()->prepare('INSERT INTO exhibitors (name, category, description, site_url, logo, sort_order)
                                      VALUES (:name, :category, :description, :site, :logo, :sort)');
                $ins->execute([':name' => $name, ':category' => $category, ':description' => $description,
                               ':site' => $siteUrl, ':logo' => $logo, ':sort' => (int) $max->fetchColumn() + 1]);
                flash_set('ok', 'Expositor adicionado.');
            }
        }
        redirect('admin/expositores.php');
    }

    if ($action === 'excluir') {
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = db()->prepare('SELECT logo FROM exhibitors WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $logo = $stmt->fetchColumn();
        if ($logo !== false) {
            delete_upload((string) $logo);
            $del = db()->prepare('DELETE FROM exhibitors WHERE id = :id');
            $del->execute([':id' => $id]);
            flash_set('ok', 'Expositor removido.');
        }
        redirect('admin/expositores.php');
    }
}

$editExhibitor = null;
$editId = (int) ($_GET['editar'] ?? 0);
if ($editId > 0) {
    $stmt = db()->prepare('SELECT * FROM exhibitors WHERE id = :id');
    $stmt->execute([':id' => $editId]);
    $editExhibitor = $stmt->fetch() ?: null;
}

$exhibitors = db()->query('SELECT * FROM exhibitors ORDER BY sort_order ASC, name ASC')->fetchAll();

require __DIR__ . '/inc/header.php';
?>

<div class="admin-head">
  <h1>Expositores</h1>
  <a class="btn ghost" href="<?= e(url('exposicao.php')) ?>" target="_blank">Ver no site ↗</a>
</div>

<div class="admin-cols">
  <section class="panel">
    <h2>Expositores cadastrados</h2>
    <table class="table">
      <tr><th>Nome</th><th>Categoria</th><th>Ações</th></tr>
      <?php foreach ($exhibitors as $exhibitor): ?>
        <tr>
          <td><?= e($exhibitor['name']) ?></td>
          <td><?= e($exhibitor['category']) ?></td>
          <td class="actions">
            <a class="btn small ghost" href="<?= e(url('admin/expositores.php?editar=' . (int) $exhibitor['id'])) ?>">Editar</a>
            <form method="post" onsubmit="return confirm('Excluir este expositor?');">
              <?= csrf_field() ?>
              <input type="hidden" name="acao" value="excluir">
              <input type="hidden" name="id" value="<?= (int) $exhibitor['id'] ?>">
              <button class="btn small danger" type="submit">Excluir</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if ($exhibitors === []): ?>
        <tr><td colspan="3" class="muted">Nenhum expositor cadastrado.</td></tr>
      <?php endif; ?>
    </table>
  </section>

  <section class="panel">
    <h2><?= $editExhibitor !== null ? 'Editar expositor' : 'Adicionar expositor' ?></h2>
    <form class="admin-form" method="post" action="<?= e(url('admin/expositores.php')) ?>" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" name="acao" value="salvar">
      <?php if ($editExhibitor !== null): ?>
        <input type="hidden" name="id" value="<?= (int) $editExhibitor['id'] ?>">
      <?php endif; ?>
      <label>Nome / Empresa *
        <input type="text" name="nome" required maxlength="150" value="<?= e($editExhibitor['name'] ?? '') ?>">
      </label>
      <label>Categoria
        <input type="text" name="categoria" maxlength="100" placeholder="Ex.: Concessionária, Peças, Alimentação" value="<?= e($editExhibitor['category'] ?? '') ?>">
      </label>
      <label>Descrição
        <textarea name="descricao" rows="3" maxlength="600"><?= e($editExhibitor['description'] ?? '') ?></textarea>
      </label>
      <label>Site
        <input type="url" name="site" maxlength="300" placeholder="https://..." value="<?= e($editExhibitor['site_url'] ?? '') ?>">
      </label>
      <label>Logo (JPG, PNG, WEBP ou GIF — até 8 MB)
        <input type="file" name="logo" accept="image/jpeg,image/png,image/webp,image/gif">
      </label>
      <?php if (($editExhibitor['logo'] ?? '') !== ''): ?>
        <img src="<?= e(url($editExhibitor['logo'])) ?>" alt="" height="50">
      <?php endif; ?>
      <button class="btn primary" type="submit"><?= $editExhibitor !== null ? 'Salvar' : 'Adicionar' ?></button>
      <?php if ($editExhibitor !== null): ?>
        <a class="btn ghost" href="<?= e(url('admin/expositores.php')) ?>">Cancelar edição</a>
      <?php endif; ?>
    </form>
  </section>
</div>

<?php require __DIR__ . '/inc/footer.php'; ?>
