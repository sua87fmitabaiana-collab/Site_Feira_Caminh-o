<?php
declare(strict_types=1);

/* Escapa todo texto antes de imprimir (proteção contra XSS). */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/* Monta URLs respeitando a pasta onde o site está instalado. */
function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function redirect(string $path): void
{
    header('Location: ' . url($path), true, 302);
    exit;
}

/* ---------- CSRF: obrigatório em TODOS os formulários que alteram dados ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): void
{
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
        http_response_code(419);
        exit('Sessão expirada. Recarregue a página e tente novamente.');
    }
}

/* ---------- Mensagens flash entre páginas ---------- */

function flash_set(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function flash_get(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function flash_render(): string
{
    $flash = flash_get();
    if ($flash === null) {
        return '';
    }
    $class = $flash['type'] === 'erro' ? 'alert erro' : 'alert ok';
    return '<div class="' . $class . '">' . e($flash['message']) . '</div>';
}

/* ---------- Configurações do site (editáveis pelo painel) ---------- */

function setting(string $key, string $default = ''): string
{
    $db = db();
    $stmt = $db->prepare('SELECT value FROM settings WHERE key = :key');
    $stmt->execute([':key' => $key]);
    $value = $stmt->fetchColumn();
    return $value === false ? $default : (string) $value;
}

/* ---------- Utilidades ---------- */

function slugify(string $text): string
{
    $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text) ?: $text;
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    return trim($text, '-') ?: 'noticia';
}

function unique_slug(string $title, string $table, int $ignoreId = 0): string
{
    $db = db();
    $base = slugify($title);
    $slug = $base;
    $i = 2;
    while (true) {
        $stmt = $db->prepare("SELECT COUNT(*) FROM {$table} WHERE slug = :slug AND id != :id");
        $stmt->execute([':slug' => $slug, ':id' => $ignoreId]);
        if ((int) $stmt->fetchColumn() === 0) {
            return $slug;
        }
        $slug = $base . '-' . $i;
        $i++;
    }
}

function format_date(string $date, string $format = 'd/m/Y'): string
{
    $ts = strtotime($date);
    return $ts === false ? $date : date($format, $ts);
}

function excerpt(string $text, int $length = 180): string
{
    $text = trim(preg_replace('/\s+/', ' ', strip_tags($text)) ?? '');
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    return mb_substr($text, 0, mb_strrpos(mb_substr($text, 0, $length), ' ') ?: $length) . '…';
}

function youtube_id(string $url): string
{
    $url = trim($url);
    $patterns = [
        '#youtu\.be/([A-Za-z0-9_-]{6,20})#',
        '#youtube\.com/(?:watch\?v=|shorts/|embed/|live/)([A-Za-z0-9_-]{6,20})#',
    ];
    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $url, $m) === 1) {
            return $m[1];
        }
    }
    if (preg_match('/^[A-Za-z0-9_-]{6,20}$/', $url) === 1) {
        return $url;
    }
    return '';
}
