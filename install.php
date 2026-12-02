<?php
/*
 * Instalação do site — Feira do Caminhão de Itabaiana
 *
 * 1. Envie todos os arquivos para a pasta pública da hospedagem (public_html).
 * 2. Acesse este arquivo uma única vez pelo navegador.
 * 3. GUARDE a senha gerada, troque-a no painel e APAGUE este arquivo.
 */

require_once __DIR__ . '/app/bootstrap.php';
require_once __DIR__ . '/app/seed_check.php';

header('Content-Type: text/html; charset=UTF-8');

if (db_installed()) {
    $passwordFile = DATA_DIR . '/admin-senha.txt';
    $note = '';
    if (is_file($passwordFile)) {
        $note = '<p class="ok">O site já está instalado. A senha provisória continua gravada em <code>data/admin-senha.txt</code> — faça login, troque a senha e apague esse arquivo.</p>';
    } else {
        $note = '<p class="ok">O site já está instalado e pronto para uso.</p>';
    }
    echo '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><title>Instalação</title></head>'
        . '<body style="font-family:system-ui;max-width:640px;margin:3rem auto;line-height:1.6">'
        . '<h1>Feira do Caminhão de Itabaiana</h1>' . $note
        . '<p><strong>Por segurança, apague o arquivo <code>install.php</code> do servidor agora.</strong></p>'
        . '<p><a href="admin/login.php">Ir para o painel →</a> · <a href="index.php">Ver o site</a></p>'
        . '</body></html>';
    exit;
}

ensure_installed();

$passwordFile = DATA_DIR . '/admin-senha.txt';
$password = '';
if (is_file($passwordFile)) {
    $content = file_get_contents($passwordFile);
    if (preg_match('/Senha provisória do painel:\s*([a-f0-9]+)/', $content, $m) === 1) {
        $password = $m[1];
    }
}

echo '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><title>Instalação concluída</title></head>'
    . '<body style="font-family:system-ui;max-width:640px;margin:3rem auto;line-height:1.6">'
    . '<h1>✅ Instalação concluída</h1>'
    . '<p>O site da Feira do Caminhão foi criado com a programação oficial, notícias iniciais e todas as páginas.</p>'
    . ($password !== ''
        ? '<div style="background:#fff7e6;border:1px solid #f5b940;border-radius:10px;padding:1rem 1.4rem">'
            . '<h2 style="margin-top:0">Dados de acesso ao painel</h2>'
            . '<p>Endereço do painel: <code>admin/login.php</code></p>'
            . '<p>Usuário: <strong>admin</strong></p>'
            . '<p>Senha provisória: <strong style="font-size:1.3rem;letter-spacing:.05em">' . htmlspecialchars($password, ENT_QUOTES) . '</strong></p>'
            . '<p>A mesma senha está em <code>data/admin-senha.txt</code> (pasta protegida).</p>'
            . '</div>'
            . '<p><strong>Próximos passos obrigatórios:</strong></p>'
            . '<ol><li>Faça login e troque a senha em <em>Configurações → Segurança da conta</em>.</li>'
            . '<li>Apague o arquivo <code>install.php</code> do servidor.</li></ol>'
        : '<p>Consulta a senha provisória em <code>data/admin-senha.txt</code>.</p>')
    . '<p><a href="admin/login.php">Abrir o painel →</a> · <a href="index.php">Ver o site</a></p>'
    . '</body></html>';
