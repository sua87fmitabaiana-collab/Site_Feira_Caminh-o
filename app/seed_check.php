<?php
declare(strict_types=1);

/*
 * Garante que o site está instalado. Se o banco não existir, cria a estrutura
 * e o conteúdo inicial, e gera uma senha provisória para o painel em
 * data/admin-senha.txt (pasta protegida — troque a senha no painel depois).
 */

require_once __DIR__ . '/seed.php';

function ensure_installed(): void
{
    if (db_installed()) {
        return;
    }

    $db = db();
    seed_database($db);

    $password = bin2hex(random_bytes(8));
    $upd = $db->prepare('UPDATE users SET password_hash = :hash WHERE username = "admin"');
    $upd->execute([':hash' => password_hash($password, PASSWORD_DEFAULT)]);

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
