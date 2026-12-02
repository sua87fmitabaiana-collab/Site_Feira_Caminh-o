<?php
declare(strict_types=1);

/* Conexão única com o banco SQLite (PDO com consultas parametrizadas). */

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0750, true);
    }

    $pdo = new PDO('sqlite:' . DB_PATH, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA journal_mode = WAL');
    $pdo->exec('PRAGMA foreign_keys = ON');

    return $pdo;
}

function db_schema_statements(): array
{
    return [
        'CREATE TABLE IF NOT EXISTS settings (
            key   TEXT PRIMARY KEY,
            value TEXT NOT NULL DEFAULT ""
        )',
        'CREATE TABLE IF NOT EXISTS users (
            id            INTEGER PRIMARY KEY AUTOINCREMENT,
            username      TEXT NOT NULL UNIQUE,
            password_hash TEXT NOT NULL,
            created_at    TEXT NOT NULL DEFAULT (datetime(\'now\', \'localtime\'))
        )',
        'CREATE TABLE IF NOT EXISTS posts (
            id           INTEGER PRIMARY KEY AUTOINCREMENT,
            title        TEXT NOT NULL,
            slug         TEXT NOT NULL UNIQUE,
            cover        TEXT NOT NULL DEFAULT "",
            excerpt      TEXT NOT NULL DEFAULT "",
            content      TEXT NOT NULL DEFAULT "",
            source_label TEXT NOT NULL DEFAULT "",
            source_url   TEXT NOT NULL DEFAULT "",
            status       TEXT NOT NULL DEFAULT "publicado",
            published_at TEXT NOT NULL DEFAULT (datetime(\'now\', \'localtime\')),
            created_at   TEXT NOT NULL DEFAULT (datetime(\'now\', \'localtime\'))
        )',
        'CREATE TABLE IF NOT EXISTS gallery (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            filename   TEXT NOT NULL,
            caption    TEXT NOT NULL DEFAULT "",
            created_at TEXT NOT NULL DEFAULT (datetime(\'now\', \'localtime\'))
        )',
        'CREATE TABLE IF NOT EXISTS program_days (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            label      TEXT NOT NULL,
            sort_order INTEGER NOT NULL DEFAULT 0
        )',
        'CREATE TABLE IF NOT EXISTS program_items (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            day_id     INTEGER NOT NULL REFERENCES program_days(id) ON DELETE CASCADE,
            time       TEXT NOT NULL DEFAULT "",
            title      TEXT NOT NULL,
            location   TEXT NOT NULL DEFAULT "",
            sort_order INTEGER NOT NULL DEFAULT 0
        )',
        'CREATE TABLE IF NOT EXISTS exhibitors (
            id          INTEGER PRIMARY KEY AUTOINCREMENT,
            name        TEXT NOT NULL,
            category    TEXT NOT NULL DEFAULT "",
            description TEXT NOT NULL DEFAULT "",
            logo        TEXT NOT NULL DEFAULT "",
            site_url    TEXT NOT NULL DEFAULT "",
            sort_order  INTEGER NOT NULL DEFAULT 0
        )',
        'CREATE TABLE IF NOT EXISTS messages (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            name       TEXT NOT NULL,
            email      TEXT NOT NULL,
            phone      TEXT NOT NULL DEFAULT "",
            subject    TEXT NOT NULL DEFAULT "",
            message    TEXT NOT NULL,
            is_read    INTEGER NOT NULL DEFAULT 0,
            created_at TEXT NOT NULL DEFAULT (datetime(\'now\', \'localtime\'))
        )',
        'CREATE TABLE IF NOT EXISTS login_attempts (
            id           INTEGER PRIMARY KEY AUTOINCREMENT,
            ip           TEXT NOT NULL,
            username     TEXT NOT NULL DEFAULT "",
            attempted_at INTEGER NOT NULL
        )',
        'CREATE TABLE IF NOT EXISTS videos (
            id          INTEGER PRIMARY KEY AUTOINCREMENT,
            title       TEXT NOT NULL,
            description TEXT NOT NULL DEFAULT "",
            youtube_id  TEXT NOT NULL,
            published   INTEGER NOT NULL DEFAULT 1,
            sort_order  INTEGER NOT NULL DEFAULT 0,
            created_at  TEXT NOT NULL DEFAULT (datetime(\'now\', \'localtime\'))
        )',
        'CREATE INDEX IF NOT EXISTS idx_posts_published ON posts(status, published_at DESC)',
        'CREATE INDEX IF NOT EXISTS idx_attempts_ip ON login_attempts(ip, attempted_at)',
    ];
}

/* Cria a estrutura executando cada comando separadamente. */
function db_schema(PDO $db): void
{
    foreach (db_schema_statements() as $statement) {
        $db->exec($statement);
    }
}

function db_installed(): bool
{
    return is_file(DB_PATH);
}
