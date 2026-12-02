<?php
/*
 * Página de diagnóstico — use apenas para testar a instalação.
 * Abra http://localhost/feira/diagnostico.php (ajuste a pasta se necessário).
 * Após resolver o problema, apague este arquivo do servidor.
 */

require_once __DIR__ . '/app/bootstrap.php';
require_once __DIR__ . '/app/seed_check.php';
header('Content-Type: text/html; charset=UTF-8');

$repairError = null;
try {
    ensure_installed();
} catch (Throwable $repairException) {
    $repairError = $repairException->getMessage();
}

function check(bool $ok, string $label, string $detail = ''): string
{
    $icon = $ok ? '[OK]' : '[X]';
    return '<tr><td>' . $icon . '</td><td><strong>' . e($label) . '</strong></td><td>' . e($detail) . '</td></tr>';
}

$rows = [];

$rows[] = check($repairError === null, 'Reparo/instalação do banco', $repairError === null ? 'executado com sucesso' : 'FALHOU: ' . $repairError);

$rows[] = check(PHP_VERSION_ID >= 80000, 'Versão do PHP', PHP_VERSION . (PHP_VERSION_ID >= 80000 ? ' (ok)' : ' — o site precisa de PHP 8.0+'));

$drivers = PDO::getAvailableDrivers();
$rows[] = check(in_array('sqlite', $drivers, true), 'PDO SQLite disponível', $drivers === [] ? 'nenhum driver PDO' : implode(', ', $drivers));

$rows[] = check(extension_loaded('fileinfo'), 'Extensão fileinfo', extension_loaded('fileinfo') ? 'ok' : 'necessária para upload de imagens');
$rows[] = check(extension_loaded('mbstring'), 'Extensão mbstring', extension_loaded('mbstring') ? 'ok' : 'necessária para textos');

$rows[] = check(is_dir(DATA_DIR), 'Pasta data/ existe', DATA_DIR);
$writableData = is_dir(DATA_DIR) && is_writable(DATA_DIR);
$rows[] = check($writableData, 'Pasta data/ gravável (banco de dados)', $writableData ? 'ok — o banco pode ser criado' : 'SEM PERMISSÃO DE ESCRITA — causa mais comum de tela em branco');

$rows[] = check(is_dir(UPLOADS_DIR) && is_writable(UPLOADS_DIR), 'Pasta uploads/ gravável', is_writable(UPLOADS_DIR) ? 'ok — fotos podem ser enviadas' : 'SEM PERMISSÃO DE ESCRITA');

$rows[] = check(db_installed(), 'Banco de dados criado', db_installed() ? 'ok — site já instalado' : 'ainda não instalado — acesse install.php');
$faltandoTabelas = missing_schema_tables(db());
$rows[] = check($faltandoTabelas === [], 'Estrutura do banco completa (todas as tabelas)', $faltandoTabelas === [] ? 'ok — 9 tabelas presentes' : 'FALTANDO: ' . implode(', ', $faltandoTabelas) . ' — abra qualquer página do site que o sistema repara sozinho');

$rows[] = check(defined('BASE_URL'), 'URL base detectada', BASE_URL === '' ? 'raiz (http://localhost/)' : BASE_URL . ' — use ' . ($_SERVER['REQUEST_SCHEME'] ?? 'http') . '://localhost' . BASE_URL . '/');

$required = ['index.php', 'admin/login.php', 'app/bootstrap.php', 'assets/css/style.css', 'data/.htaccess'];
$faltando = array_filter($required, fn($f) => !is_file(APP_ROOT . '/' . $f));
$rows[] = check($faltando === [], 'Arquivos essenciais presentes', $faltando === [] ? 'ok' : 'faltando: ' . implode(', ', $faltando));

$rows[] = check(is_file(APP_ROOT . '/install.php'), 'install.php ainda existe', is_file(APP_ROOT . '/install.php') ? 'ok para instalar (apagar depois)' : 'removido');

$adminSenha = DATA_DIR . '/admin-senha.txt';
$rows[] = check(is_file($adminSenha), 'Senha provisória em data/admin-senha.txt', is_file($adminSenha) ? 'presente' : 'não encontrada (já trocou a senha ou instalou via install.php)');

$https = (($_SERVER['HTTPS'] ?? '') === 'on');
$rows[] = check(true, 'Protocolo', $https ? 'https' : 'http (localhost, ok para teste)');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Diagnóstico · Feira do Caminhão</title>
<style>
  body { font-family: system-ui, sans-serif; background: #0d0f12; color: #e8eaf0; margin: 2rem auto; max-width: 860px; padding: 0 1rem; }
  h1 { color: #f59e0b; }
  table { width: 100%; border-collapse: collapse; margin: 1.2rem 0; }
  td { padding: .55rem .7rem; border-bottom: 1px solid #2a2f3a; vertical-align: top; }
  td:first-child { width: 34px; font-size: 1.1rem; }
  .box { background: #16191f; border: 1px solid #2a2f3a; border-radius: 12px; padding: 1.2rem 1.5rem; }
  .tip { background: rgba(245,158,11,.08); border: 1px solid rgba(245,158,11,.4); border-radius: 12px; padding: 1rem 1.4rem; margin-top: 1.4rem; line-height: 1.6; }
  code { background: #1d2129; padding: .1rem .4rem; border-radius: 6px; }
  a { color: #f59e0b; }
</style>
</head>
<body>
<h1>Diagnóstico da instalação</h1>
<div class="box">
<table><?= implode('', $rows) ?></table>
</div>
<div class="tip">
  <strong>Se algo apareceu com [X]:</strong>
  <ul>
    <li><strong>data/ não gravável</strong> → no Windows, clique com o botão direito na pasta <code>feira</code> → Propriedades → desmarque "Somente leitura" (aplicar para subpastas). Se vier de um .zip, extraia de novo sem proteção.</li>
    <li><strong>PHP antigo</strong> → use XAMPP com PHP 8.2+.</li>
    <li><strong>URL base estranha</strong> → a pasta do projeto está em outro lugar; use o endereço indicado acima.</li>
  </ul>
  Se tudo estiver [OK] e mesmo assim o site não abrir, edite <code>app/config.php</code>, mude <code>DEBUG</code> para <code>true</code>, recarregue a página e me envie o erro exato que aparecer.
</div>
<p><a href="install.php">← Instalar o site</a> · <a href="index.php">Abrir o site</a> · <a href="admin/login.php">Abrir o painel</a></p>
</body>
</html>
