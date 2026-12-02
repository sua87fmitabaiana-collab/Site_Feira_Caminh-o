<?php
declare(strict_types=1);

/*
 * Garante que o site está instalado e com a estrutura completa.
 * Se o banco não existir OU faltarem tabelas (instalação interrompida),
 * recria/repara automaticamente e gera senha provisória para o painel em
 * data/admin-senha.txt (pasta protegida — troque a senha no painel depois).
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

    if (missing_schema_tables($db) !== []) {
        seed_database($db);
        $missing = missing_schema_tables($db);
        if ($missing !== []) {
            http_response_code(500);
            exit('Erro na instalação: não foi possível criar as tabelas do banco ('
                . implode(', ', $missing) . '). Verifique se a pasta data/ tem permissão de escrita.');
        }
    }

    ensure_admin_password($db);

    /* Consolidar o banco em arquivo único (evita depender dos arquivos -wal/-shm). */
    $db->exec('PRAGMA wal_checkpoint(TRUNCATE)');
}
