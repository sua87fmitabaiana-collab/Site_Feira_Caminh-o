<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/seed_check.php';
require_once dirname(__DIR__) . '/app/uploads.php';

require_admin();

$admin_title = 'Configurações';
$active = 'config';

$textSettings = [
    'site_title'       => 'Nome do site',
    'site_tagline'     => 'Frase de destaque (topo)',
    'edition'          => 'Edição do evento',
    'event_dates'      => 'Datas do evento',
    'fair_dates'       => 'Datas e local da feira',
    'contact_phone'    => 'Telefone',
    'contact_whatsapp' => 'WhatsApp (só números, com DDI e DDD — ex.: 5579999999999)',
    'contact_email'    => 'E-mail de contato',
    'contact_address'  => 'Endereço',
    'facebook_url'     => 'Link do Facebook',
    'instagram_url'    => 'Link do Instagram',
    'youtube_url'      => 'Link do YouTube',
    'footer_note'      => 'Nota do rodapé',
];
$textareaSettings = [
    'about_text'     => 'Sobre a feira (parágrafos separados por linha em branco)',
    'how_to_exhibit' => 'Como expor (parágrafos separados por linha em branco)',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['acao'] ?? '';

    if ($action === 'salvar_config') {
        $upd = db()->prepare('INSERT INTO settings (key, value) VALUES (:key, :value)
                              ON CONFLICT(key) DO UPDATE SET value = :value');
        foreach (array_merge(array_keys($textSettings), array_keys($textareaSettings)) as $key) {
            $value = trim((string) ($_POST[$key] ?? ''));
            $upd->execute([':key' => $key, ':value' => mb_substr($value, 0, 5000)]);
        }
        flash_set('ok', 'Configurações salvas.');
        redirect('admin/config.php');
    }

    if ($action === 'alterar_senha') {
        $current = (string) ($_POST['senha_atual'] ?? '');
        $new = (string) ($_POST['senha_nova'] ?? '');
        $confirm = (string) ($_POST['senha_confirma'] ?? '');

        $stmt = db()->prepare('SELECT password_hash FROM users WHERE id = :id');
        $stmt->execute([':id' => (int) $_SESSION['admin_id']]);
        $hash = (string) ($stmt->fetchColumn() ?: '');

        $errors = [];
        if (!password_verify($current, $hash)) {
            $errors[] = 'A senha atual está incorreta.';
        }
        if (strlen($new) < 10) {
            $errors[] = 'A nova senha deve ter pelo menos 10 caracteres.';
        }
        if ($new !== $confirm) {
            $errors[] = 'A confirmação da nova senha não confere.';
        }

        if ($errors === []) {
            $upd = db()->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
            $upd->execute([':hash' => password_hash($new, PASSWORD_DEFAULT), ':id' => (int) $_SESSION['admin_id']]);
            session_regenerate_id(true);
            flash_set('ok', 'Senha alterada com sucesso.');
        } else {
            flash_set('erro', implode(' ', $errors));
        }
        redirect('admin/config.php');
    }
}

require __DIR__ . '/inc/header.php';
?>

<div class="admin-head">
  <h1>Configurações</h1>
</div>

<div class="admin-cols">
  <section class="panel">
    <h2>Dados do site e do evento</h2>
    <form class="admin-form" method="post" action="<?= e(url('admin/config.php')) ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="acao" value="salvar_config">
      <?php foreach ($textSettings as $key => $label): ?>
        <label><?= e($label) ?>
          <input type="<?= str_contains($key, 'url') ? 'url' : 'text' ?>" name="<?= e($key) ?>" maxlength="300" value="<?= e(setting($key)) ?>">
        </label>
      <?php endforeach; ?>
      <?php foreach ($textareaSettings as $key => $label): ?>
        <label><?= e($label) ?>
          <textarea name="<?= e($key) ?>" rows="5"><?= e(setting($key)) ?></textarea>
        </label>
      <?php endforeach; ?>
      <button class="btn primary" type="submit">Salvar configurações</button>
    </form>
  </section>

  <section class="panel">
    <h2>Segurança da conta</h2>
    <p class="muted">Use uma senha longa e única. Ela protege todo o conteúdo do site.</p>
    <form class="admin-form" method="post" action="<?= e(url('admin/config.php')) ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="acao" value="alterar_senha">
      <label>Senha atual
        <input type="password" name="senha_atual" required autocomplete="current-password">
      </label>
      <label>Nova senha (mínimo 10 caracteres)
        <input type="password" name="senha_nova" required minlength="10" autocomplete="new-password">
      </label>
      <label>Confirmar nova senha
        <input type="password" name="senha_confirma" required minlength="10" autocomplete="new-password">
      </label>
      <button class="btn primary" type="submit">Alterar senha</button>
    </form>

    <hr>
    <h2>Checklist de segurança da hospedagem</h2>
    <ul class="checklist">
      <li>Ativar HTTPS gratuito (Let's Encrypt) no painel da hospedagem.</li>
      <li>Manter backups automáticos habilitados.</li>
      <li>Apagar o arquivo <code>install.php</code> do servidor após a instalação.</li>
      <li>Manter a pasta <code>data/</code> protegida (o .htaccess enviado já faz isso).</li>
      <li>Não compartilhar a senha do painel; cada pessoa deve ter o próprio usuário.</li>
    </ul>
  </section>
</div>

<?php require __DIR__ . '/inc/footer.php'; ?>
