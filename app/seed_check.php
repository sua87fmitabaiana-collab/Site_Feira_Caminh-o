<?php
declare(strict_types=1);

/*
 * Garante que o site está instalado e com a estrutura completa.
 * Executa automaticamente ao ser incluído por qualquer página:
 * se o banco não existir ou faltarem tabelas, recria/repara sozinho
 * e gera senha provisória para o painel em data/admin-senha.txt.
 */

require_once __DIR__ . '/seed.php';

function ensure_admin_password(PDO $db): void
{
    $stmt = $db->prepare('SELECT password_hash FROM users WHERE username = :username');
    $stmt->execute([':username' => 'admin']);
    $hash = $stmt->fetchColumn();

    if ($hash !== false && $hash !== 'PENDING') {
        return;
    }

    $password = bin2hex(random_bytes(8));
    $realHash = password_hash($password, PASSWORD_DEFAULT);

    if ($hash === false) {
        $db->prepare('DELETE FROM users WHERE username = :username')->execute([':username' => 'admin']);
        $ins = $db->prepare('INSERT INTO users (username, password_hash) VALUES (:username, :hash)');
        $ins->execute([':username' => 'admin', ':hash' => $realHash]);
    } else {
        $upd = $db->prepare('UPDATE users SET password_hash = :hash WHERE username = :username');
        $upd->execute([':hash' => $realHash, ':username' => 'admin']);
    }

    file_put_contents(
        DATA_DIR . '/admin-senha.txt',
        "Senha provisória do painel: {$password}\n"
        . "Usuário: admin\n\n"
        . "1) Faça login em /admin/login.php\n"
        . "2) Vá em Configurações > Alterar senha e defina uma senha forte\n"
        . "3) Apague este arquivo\n",
        LOCK_EX
    );
}

function ensure_installed(): void
{
    $db = db();
    $missing = missing_schema_tables($db);

    if ($missing !== []) {
        seed_database($db);
        $missing = missing_schema_tables($db);
        if ($missing !== []) {
            throw new RuntimeException('Não foi possível criar as tabelas do banco ('
                . implode(', ', $missing) . '). Verifique se a pasta data/ tem permissão de escrita.');
        }
    }

    ensure_admin_password($db);

    /* Consolidar o banco em arquivo único (evita depender dos arquivos -wal/-shm). */
    $db->exec('PRAGMA wal_checkpoint(TRUNCATE)');
}

/* Executa automaticamente em qualquer página que incluir este arquivo. */
try {
    ensure_installed();
} catch (Throwable $e) {
    if (DEBUG) {
        throw $e;
    }
    http_response_code(500);
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><title>Erro na instalação</title></head>'
        . '<body style="font-family:system-ui;max-width:640px;margin:3rem auto;line-height:1.7;color:#16222f">'
        . '<h1>🚛 O site precisa de um ajuste</h1>'
        . '<p>Não foi possível preparar o banco de dados:</p>'
        . '<p style="background:#f6f8fa;border:1px solid #dde4ec;border-radius:10px;padding:1rem">'
        . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>'
        . '<p><strong>Causa mais comum:</strong> a pasta <code>data/</code> está sem permissão de escrita.</p>'
        . '<ul><li>No XAMPP (Windows): botão direito na pasta <code>feira</code> → Propriedades → desmarque '
        . '"Somente leitura" → Aplicar em subpastas.</li>'
        . '<li>Na hospedagem: confirme permissão 755 na pasta do site e 775 em <code>data/</code>.</li></ul>'
        . '<p>Para ver o erro técnico completo, edite <code>app/config.php</code> e mude '
        . '<code>DEBUG</code> para <code>true</code>.</p>'
        . '</body></html>';
    exit;
}
