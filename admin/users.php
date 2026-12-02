<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/seed_check.php';
require_once dirname(__DIR__) . '/app/uploads.php';

require_role('admin');

$admin_title = 'Usuários e cargos';
$active = 'usuarios';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['acao'] ?? '';
    $meId = (int) $_SESSION['admin_id'];

    if ($action === 'criar_usuario') {
        $username = trim((string) ($_POST['username'] ?? ''));
        $name = trim((string) ($_POST['name'] ?? ''));
        $role = ($_POST['role'] ?? '') === 'editor' ? 'editor' : 'admin';
        $password = (string) ($_POST['password'] ?? '');

        $errors = [];
        if (!preg_match('/^[a-zA-Z0-9._-]{3,30}$/', $username)) {
            $errors[] = 'Usuário deve ter 3 a 30 caracteres (letras, números, ponto, hífen ou underline).';
        }
        if (mb_strlen($name) > 80) {
            $errors[] = 'Nome muito longo (máximo 80 caracteres).';
        }
        if (strlen($password) < 10) {
            $errors[] = 'A senha deve ter pelo menos 10 caracteres.';
        }
        if ($errors === []) {
            $dup = db()->prepare('SELECT COUNT(*) FROM users WHERE username = :u');
            $dup->execute([':u' => $username]);
            if ((int) $dup->fetchColumn() > 0) {
                $errors[] = 'Já existe um usuário com esse nome de acesso.';
            }
        }
        if ($errors === []) {
            $ins = db()->prepare('INSERT INTO users (username, password_hash, name, role) VALUES (:u, :h, :n, :r)');
            $ins->execute([':u' => $username, ':h' => password_hash($password, PASSWORD_DEFAULT), ':n' => $name, ':r' => $role]);
            flash_set('ok', 'Usuário criado com sucesso.');
        } else {
            flash_set('erro', implode(' ', $errors));
        }
        redirect('admin/users.php');
    }

    if ($action === 'editar_usuario') {
        $id = (int) ($_POST['id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        $role = ($_POST['role'] ?? '') === 'editor' ? 'editor' : 'admin';
        $password = (string) ($_POST['password'] ?? '');

        $stmt = db()->prepare('SELECT id, role FROM users WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $target = $stmt->fetch();
        if ($target === false) {
            flash_set('erro', 'Usuário não encontrado.');
            redirect('admin/users.php');
        }

        if ($target['role'] === 'admin' && $role !== 'admin') {
            $admins = db()->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
            if ((int) $admins <= 1) {
                flash_set('erro', 'O site precisa ter pelo menos um administrador.');
                redirect('admin/users.php');
            }
        }

        $upd = db()->prepare('UPDATE users SET name = :n, role = :r WHERE id = :id');
        $upd->execute([':n' => $name, ':r' => $role, ':id' => $id]);

        if ($password !== '') {
            if (strlen($password) >= 10) {
                $up = db()->prepare('UPDATE users SET password_hash = :h WHERE id = :id');
                $up->execute([':h' => password_hash($password, PASSWORD_DEFAULT), ':id' => $id]);
                flash_set('ok', 'Usuário atualizado, senha redefinida.');
            } else {
                flash_set('ok', 'Usuário atualizado. A senha não foi alterada (precisa ter 10+ caracteres).');
            }
        } else {
            flash_set('ok', 'Usuário atualizado.');
        }
        redirect('admin/users.php');
    }

    if ($action === 'excluir_usuario') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id === $meId) {
            flash_set('erro', 'Você não pode excluir o seu próprio usuário.');
            redirect('admin/users.php');
        }
        $stmt = db()->prepare('SELECT role FROM users WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $target = $stmt->fetch();
        if ($target === false) {
            flash_set('erro', 'Usuário não encontrado.');
            redirect('admin/users.php');
        }
        if ($target['role'] === 'admin') {
            $admins = db()->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
            if ((int) $admins <= 1) {
                flash_set('erro', 'O site precisa ter pelo menos um administrador.');
                redirect('admin/users.php');
            }
        }
        $del = db()->prepare('DELETE FROM users WHERE id = :id');
        $del->execute([':id' => $id]);
        flash_set('ok', 'Usuário excluído.');
        redirect('admin/users.php');
    }
}

$users = db()->query('SELECT id, username, name, role, created_at FROM users ORDER BY created_at ASC, id ASC')->fetchAll();

require __DIR__ . '/inc/header.php';
?>

<div class="admin-head">
  <h1>Usuários e cargos</h1>
</div>
<p class="muted">Cada pessoa do time deve ter o próprio usuário e senha. <strong>Administrador</strong> tem acesso total (incluindo usuários e configurações); <strong>Editor</strong> cuida do conteúdo (notícias, galeria, programação, vídeos, expositores e mensagens).</p>

<div class="admin-cols">
  <section class="panel">
    <h2>Time do site</h2>
    <table class="table wide">
      <tr><th>Nome</th><th>Acesso</th><th>Cargo</th><th>Desde</th><th>Ações</th></tr>
      <?php foreach ($users as $user): ?>
        <tr>
          <td>
            <strong><?= e($user['name'] !== '' ? $user['name'] : $user['username']) ?></strong>
            <?php if ($user['name'] !== ''): ?><br><small class="muted">@<?= e($user['username']) ?></small><?php endif; ?>
          </td>
          <td>@<?= e($user['username']) ?></td>
          <td><span class="pill <?= $user['role'] === 'admin' ? 'ok' : 'warn' ?>"><?= $user['role'] === 'admin' ? 'Administrador' : 'Editor' ?></span></td>
          <td><?= e(format_date($user['created_at'])) ?></td>
          <td class="actions">
            <?php if ((int) $user['id'] !== (int) $_SESSION['admin_id']): ?>
            <form method="post" action="<?= e(url('admin/users.php')) ?>" onsubmit="return confirm('Excluir este usuário?');">
              <?= csrf_field() ?>
              <input type="hidden" name="acao" value="excluir_usuario">
              <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">
              <button class="btn small danger" type="submit">Excluir</button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
    <p class="muted small">Para alterar nome, cargo ou senha de alguém, use o formulário abaixo.</p>
  </section>

  <section class="panel">
    <h2>Novo usuário</h2>
    <form class="admin-form" method="post" action="<?= e(url('admin/users.php')) ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="acao" value="criar_usuario">
      <label>Nome de acesso (usuário)
        <input type="text" name="username" required maxlength="30" pattern="[a-zA-Z0-9._\-]{3,30}" autocomplete="off">
      </label>
      <label>Nome de exibição
        <input type="text" name="name" maxlength="80" autocomplete="off">
      </label>
      <label>Cargo
        <select name="role">
          <option value="editor">Editor — conteúdo do site</option>
          <option value="admin">Administrador — acesso total</option>
        </select>
      </label>
      <label>Senha (mínimo 10 caracteres)
        <input type="password" name="password" required minlength="10" autocomplete="new-password">
      </label>
      <button class="btn primary" type="submit">Criar usuário</button>
    </form>
  </section>
</div>

<section class="panel">
  <h2>Editar usuário existente</h2>
  <form class="admin-form" method="post" action="<?= e(url('admin/users.php')) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="acao" value="editar_usuario">
    <div class="form-grid">
      <label>Escolha o usuário
        <select name="id">
          <?php foreach ($users as $user): ?>
            <option value="<?= (int) $user['id'] ?>"><?= e(($user['name'] !== '' ? $user['name'] : $user['username']) . ' (@' . $user['username'] . ')') ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Nome de exibição (opcional)
        <input type="text" name="name" maxlength="80" placeholder="Deixe em branco para manter o atual">
      </label>
      <label>Cargo
        <select name="role">
          <option value="editor">Editor — conteúdo do site</option>
          <option value="admin">Administrador — acesso total</option>
        </select>
      </label>
      <label>Nova senha (opcional, 10+ caracteres)
        <input type="password" name="password" minlength="10" autocomplete="new-password" placeholder="Deixe em branco para manter a atual">
      </label>
    </div>
    <button class="btn primary" type="submit">Salvar alterações</button>
  </form>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
