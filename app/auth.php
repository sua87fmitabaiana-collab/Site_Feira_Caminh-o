<?php
declare(strict_types=1);

/* Autenticação do painel: senhas com hash, sessão endurecida e limite de tentativas. */

function current_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function attempts_count(string $ip): int
{
    $db = db();
    $stmt = $db->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip = :ip AND attempted_at > :since');
    $stmt->execute([':ip' => $ip, ':since' => time() - LOGIN_WINDOW_SECONDS]);
    return (int) $stmt->fetchColumn();
}

function attempts_register(string $ip, string $username): void
{
    $db = db();
    $stmt = $db->prepare('INSERT INTO login_attempts (ip, username, attempted_at) VALUES (:ip, :username, :at)');
    $stmt->execute([':ip' => $ip, ':username' => mb_substr($username, 0, 100), ':at' => time()]);
    $db->exec('DELETE FROM login_attempts WHERE attempted_at < ' . (time() - (LOGIN_WINDOW_SECONDS * 24)));
}

function auth_login(string $username, string $password): bool
{
    $ip = current_ip();

    if (attempts_count($ip) >= LOGIN_MAX_ATTEMPTS) {
        flash_set('erro', 'Muitas tentativas de acesso. Aguarde 15 minutos e tente novamente.');
        return false;
    }

    usleep(300000);

    $stmt = db()->prepare('SELECT * FROM users WHERE username = :username');
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch();

    if ($user === false || !password_verify($password, $user['password_hash'])) {
        attempts_register($ip, $username);
        flash_set('erro', 'Usuário ou senha inválidos.');
        return false;
    }

    if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
        $upd = db()->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
        $upd->execute([':hash' => password_hash($password, PASSWORD_DEFAULT), ':id' => $user['id']]);
    }

    session_regenerate_id(true);
    $_SESSION['admin_id'] = (int) $user['id'];
    $_SESSION['admin_name'] = ($user['name'] ?? '') !== '' ? $user['name'] : $user['username'];
    $_SESSION['admin_role'] = ($user['role'] ?? '') !== '' ? $user['role'] : 'admin';
    $_SESSION['admin_last_seen'] = time();
    attempts_register_clear($ip);

    return true;
}

function attempts_register_clear(string $ip): void
{
    $stmt = db()->prepare('DELETE FROM login_attempts WHERE ip = :ip');
    $stmt->execute([':ip' => $ip]);
}

function auth_logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function auth_check(): bool
{
    if (empty($_SESSION['admin_id'])) {
        return false;
    }
    $lastSeen = (int) ($_SESSION['admin_last_seen'] ?? 0);
    if ($lastSeen > 0 && (time() - $lastSeen) > SESSION_IDLE_TIMEOUT) {
        auth_logout();
        return false;
    }
    $_SESSION['admin_last_seen'] = time();
    return true;
}

function require_admin(): void
{
    if (!auth_check()) {
        redirect('admin/login.php');
    }
}

function require_role(string $role): void
{
    require_admin();
    if (current_admin_role() !== $role) {
        flash_set('erro', 'Apenas administradores podem acessar esta área.');
        redirect('admin/index.php');
    }
}

function current_admin_name(): string
{
    return (string) ($_SESSION['admin_name'] ?? '');
}

function current_admin_role(): string
{
    $role = (string) ($_SESSION['admin_role'] ?? '');
    return $role !== '' ? $role : 'admin';
}
