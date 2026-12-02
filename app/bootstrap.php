<?php
declare(strict_types=1);

/* Bootstrap: carrega o núcleo, endurece a sessão e envia cabeçalhos de segurança. */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth.php';

/* URL base detectada automaticamente (funciona na raiz ou em subpasta). */
$docRoot = rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? ''), '/');
$appPath = str_replace('\\', '/', APP_ROOT);
$base = ($docRoot !== '' && str_starts_with($appPath, $docRoot)) ? substr($appPath, strlen($docRoot)) : '';
define('BASE_URL', rtrim($base, '/'));

/* Erros: nunca exibidos ao público, apenas registrados. */
ini_set('display_errors', DEBUG ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', DATA_DIR . '/php-errors.log');
error_reporting(E_ALL);

if (!is_dir(DATA_DIR)) {
    mkdir(DATA_DIR, 0750, true);
}

/* Sessão endurecida (usada pelo painel e mensagens flash). */
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.sid_length', '48');
    session_name('FCSITESESSID');
    $isHttps = (($_SERVER['HTTPS'] ?? '') === 'on')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => BASE_URL === '' ? '/' : BASE_URL,
        'domain' => '',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/* Cabeçalhos de segurança em todas as páginas. */
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header_remove('X-Powered-By');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data: https://i.ytimg.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; script-src 'self'; font-src 'self' https://fonts.gstatic.com; connect-src 'self'; frame-src https://www.youtube-nocookie.com; frame-ancestors 'none'; base-uri 'self'; form-action 'self'");
