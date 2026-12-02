<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/seed_check.php';
require_once dirname(__DIR__) . '/app/uploads.php';

require_role('admin');

$admin_title = 'Configurações';
$active = 'config';

$textSettings = [
    'site_title'         => 'Nome do site',
    'site_tagline'       => 'Frase de destaque (topo)',
    'edition'            => 'Edição do evento',
    'hero_title'         => 'Título principal da página inicial (parte 1)',
    'hero_title_accent'  => 'Título principal da página inicial (parte dourada)',
    'kicker_noticias'    => 'Selo da seção Notícias',
    'kicker_feira'       => 'Selo da seção A Feira',
    'kicker_programacao' => 'Selo da seção Programação',
    'kicker_galeria'     => 'Selo da seção Galeria',
    'videos_heading'     => 'Título da página de vídeos',
    'videos_subheading'  => 'Subtítulo da página de vídeos',
    'event_dates'        => 'Datas do evento',
    'fair_dates'         => 'Datas e local da feira',
    'contact_phone'      => 'Telefone',
    'contact_whatsapp'   => 'WhatsApp (só números, com DDI e DDD — ex.: 5579999999999)',
    'contact_email'      => 'E-mail de contato',
    'contact_address'    => 'Endereço',
    'facebook_url'       => 'Link do Facebook',
    'instagram_url'      => 'Link do Instagram',
    'youtube_url'        => 'Link do YouTube',
    'footer_note'        => 'Nota do rodapé',
];
$textareaSettings = [
    'about_text'     => 'Sobre a feira (parágrafos separados por linha em branco)',
    'how_to_exhibit' => 'Como expor (parágrafos separados por linha em branco)',
    'marquee_items'  => 'Letreiro de destaques (um por linha, rola animado na home)',
    'strip_items'    => 'Faixa de números da home — formato: número | texto (um por linha)',
    'realizadores'   => 'Realização — formato: Nome | caminho-da-logo | link (opcional), um por linha',
];
$toggleSettings = [
    'nav_inicio'      => 'Início',
    'nav_programacao' => 'Programação',
    'nav_noticias'    => 'Notícias',
    'nav_galeria'     => 'Galeria',
    'nav_videos'      => 'Vídeos',
    'nav_exposicao'   => 'Exposição',
    'nav_contato'     => 'Contato',
    'nav_cta'         => 'Botão "Seja um expositor"',
    'marquee_enabled' => 'Letreiro animado (home)',
    'strip_enabled'   => 'Faixa de números (home)',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['acao'] ?? '';

    if ($action === 'salvar_config') {
        $upd = db()->prepare('INSERT INTO settings (key, value) VALUES (:key, :value)
                              ON CONFLICT(key) DO UPDATE SET value = :value');
        $grupo = $_POST['grupo'] ?? 'geral';

        $grupos = [
            'geral'  => ['textos' => array_merge(array_keys($textSettings), array_diff(array_keys($textareaSettings), ['marquee_items', 'strip_items', 'realizadores'])), 'toggles' => []],
            'faixas' => ['textos' => ['marquee_items', 'strip_items', 'realizadores'], 'toggles' => ['marquee_enabled', 'strip_enabled']],
            'menu'   => ['textos' => [], 'toggles' => array_filter(array_keys($toggleSettings), fn ($k) => str_starts_with($k, 'nav_'))],
        ];
        $config = $grupos[$grupo] ?? $grupos['geral'];

        foreach ($config['textos'] as $key) {
            $value = trim((string) ($_POST[$key] ?? ''));
            $upd->execute([':key' => $key, ':value' => mb_substr($value, 0, 5000)]);
        }
        foreach ($config['toggles'] as $key) {
            $upd->execute([':key' => $key, ':value' => isset($_POST[$key]) ? '1' : '0']);
        }
        $msg = ['geral' => 'Configurações salvas.', 'faixas' => 'Faixas e realização atualizadas.', 'menu' => 'Menu atualizado.'][$grupo] ?? 'Configurações salvas.';
        flash_set('ok', $msg);
        redirect('admin/config.php');
    }

    if ($action === 'upload_imagem') {
        $campo = (string) ($_POST['campo'] ?? '');
        $camposPermitidos = ['logo_url' => 'Logotipo', 'hero_bg_url' => 'Imagem do topo', 'prefeitura_logo_url' => 'Selo de realização'];
        try {
            if (!isset($camposPermitidos[$campo])) {
                flash_set('erro', 'Imagem inválida.');
            } elseif (!empty($_POST['remover'])) {
                $upd = db()->prepare('UPDATE settings SET value = :value WHERE key = :key');
                $upd->execute([':value' => '', ':key' => $campo]);
                flash_set('ok', $camposPermitidos[$campo] . ': imagem padrão restaurada.');
            } elseif (($_FILES['imagem']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                flash_set('erro', 'Escolha um arquivo de imagem primeiro.');
            } else {
                $path = handle_image_upload($_FILES['imagem']);
                $upd = db()->prepare('INSERT INTO settings (key, value) VALUES (:key, :value)
                                      ON CONFLICT(key) DO UPDATE SET value = :value');
                $upd->execute([':key' => $campo, ':value' => $path]);
                flash_set('ok', $camposPermitidos[$campo] . ' atualizado com sucesso.');
            }
        } catch (RuntimeException $e) {
            flash_set('erro', $e->getMessage());
        }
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
    <h2>Logotipos e imagens do site</h2>
    <?php
    $imagens = [
        'logo_url'            => ['titulo' => 'Logotipo da feira', 'descricao' => 'Usado no topo, rodapé, carregamento, painel e ícone da aba.', 'formato' => 'PNG com fundo transparente, largura recomendada de 800px (altura livre, de preferência proporcional). Até 8 MB.', 'padrao' => 'assets/img/logo-feira.png'],
        'hero_bg_url'         => ['titulo' => 'Imagem de fundo da página inicial', 'descricao' => 'Foto grande atrás do título principal.', 'formato' => 'JPG ou PNG na horizontal, tamanho recomendado 1920×1080 (aceita também 1600×900). Até 8 MB.', 'padrao' => 'assets/img/hero-feira.jpg'],
        'prefeitura_logo_url' => ['titulo' => 'Selo de realização (rodapé)', 'descricao' => 'Imagem usada quando um realizador da lista não tem logo própria.', 'formato' => 'PNG (fundo transparente é o ideal) ou JPG, altura recomendada de 200px, largura até 500px. Até 8 MB.', 'padrao' => 'assets/img/prefeitura.png'],
        'footer_bg_url'       => ['titulo' => 'Imagem de fundo do rodapé (overlay)', 'descricao' => 'Foto exibida suavemente atrás do rodapé. Deixe o padrão para rodapé liso.', 'formato' => 'JPG na horizontal, tamanho recomendado 1600×600 (aceita também 1920×720). Até 8 MB.', 'padrao' => ''],
    ];
    foreach ($imagens as $campo => $info):
        $atual = setting($campo) !== '' ? setting($campo) : $info['padrao'];
    ?>
    <div class="image-manage">
      <div class="image-preview"><?php if ($atual !== ''): ?><img src="<?= e(url($atual)) ?>" alt=""><?php else: ?><span class="muted small">Sem imagem</span><?php endif; ?></div>
      <div class="image-fields">
        <h3><?= e($info['titulo']) ?></h3>
        <p class="muted small"><?= e($info['descricao']) ?></p>
        <p class="hint"><?= e($info['formato']) ?></p>
        <form class="admin-form" method="post" action="<?= e(url('admin/config.php')) ?>" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <input type="hidden" name="acao" value="upload_imagem">
          <input type="hidden" name="campo" value="<?= e($campo) ?>">
          <label class="small">Trocar imagem
            <input type="file" name="imagem" accept="image/png,image/jpeg,image/webp,image/gif">
          </label>
          <div class="inline-form">
            <button class="btn small primary" type="submit">Salvar</button>
            <button class="btn small ghost" type="submit" name="remover" value="1">Restaurar padrão</button>
          </div>
        </form>
      </div>
    </div>
    <hr>
    <?php endforeach; ?>
    <p class="muted small">Formatos aceitos em todos os campos: JPG, PNG, WebP ou GIF, com até 8 MB. Após trocar uma imagem, recarregue o site com Ctrl+F5 para ver a versão nova.</p>
  </section>

  <section class="panel">
    <h2>Dados do site e do evento</h2>
    <form class="admin-form" method="post" action="<?= e(url('admin/config.php')) ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="acao" value="salvar_config">
      <input type="hidden" name="grupo" value="geral">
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
    <h2>Faixas animadas da home</h2>
    <form class="admin-form" method="post" action="<?= e(url('admin/config.php')) ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="acao" value="salvar_config">
      <input type="hidden" name="grupo" value="faixas">
      <label class="check-line">
        <input type="checkbox" name="marquee_enabled" value="1" <?= setting('marquee_enabled') === '1' ? 'checked' : '' ?>>
        Exibir o letreiro animado de destaques
      </label>
      <label><?= e($textareaSettings['marquee_items']) ?>
        <textarea name="marquee_items" rows="5"><?= e(setting('marquee_items')) ?></textarea>
      </label>
      <label class="check-line">
        <input type="checkbox" name="strip_enabled" value="1" <?= setting('strip_enabled') === '1' ? 'checked' : '' ?>>
        Exibir a faixa de números com o caminhão
      </label>
      <label><?= e($textareaSettings['strip_items']) ?>
        <textarea name="strip_items" rows="5"><?= e(setting('strip_items')) ?></textarea>
      </label>
      <label><?= e($textareaSettings['realizadores']) ?>
        <textarea name="realizadores" rows="4"><?= e(setting('realizadores')) ?></textarea>
      </label>
      <button class="btn primary" type="submit">Salvar faixas e realização</button>
    </form>
  </section>

  <section class="panel">
    <h2>Menu do site</h2>
    <p class="muted small">Escolha quais páginas aparecem no menu do topo e no rodapé. As páginas continuam existindo — apenas ficam fora do menu.</p>
    <form class="admin-form" method="post" action="<?= e(url('admin/config.php')) ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="acao" value="salvar_config">
      <input type="hidden" name="grupo" value="menu">
      <?php foreach ($toggleSettings as $key => $label): ?>
      <?php if (!str_starts_with($key, 'nav_')) { continue; } ?>
      <label class="check-line">
        <input type="checkbox" name="<?= e($key) ?>" value="1" <?= setting($key) === '1' ? 'checked' : '' ?>>
        <?= e($label) ?>
      </label>
      <?php endforeach; ?>
      <button class="btn primary" type="submit">Salvar menu</button>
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
