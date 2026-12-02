<?php
declare(strict_types=1);

/*
 * Upload de imagens com validação rigorosa:
 * - lista branca de tipos reais (finfo), não confia na extensão enviada
 * - nome aleatório gerado pelo servidor
 * - limite de tamanho
 */

function uploads_rel_dir(): string
{
    $rel = 'uploads/' . date('Y') . '/' . date('m');
    $abs = APP_ROOT . '/' . $rel;
    if (!is_dir($abs) && !mkdir($abs, 0755, true) && !is_dir($abs)) {
        throw new RuntimeException('Não foi possível criar a pasta de uploads.');
    }
    return $rel;
}

/**
 * @return string caminho relativo (ex.: uploads/2026/06/ab12cd34.jpg)
 * @throws RuntimeException em caso de erro
 */
function handle_image_upload(array $file): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Falha no envio do arquivo (código ' . (int) ($file['error'] ?? -1) . ').');
    }
    if (($file['size'] ?? 0) <= 0 || $file['size'] > UPLOADS_MAX_BYTES) {
        throw new RuntimeException('Arquivo muito grande. O limite é 8 MB.');
    }
    if (!is_uploaded_file($file['tmp_name'] ?? '')) {
        throw new RuntimeException('Arquivo inválido.');
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']) ?: '';
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Formato não permitido. Envie JPG, PNG, WEBP ou GIF.');
    }

    $info = @getimagesize($file['tmp_name']);
    if ($info === false) {
        throw new RuntimeException('O arquivo não é uma imagem válida.');
    }

    $rel = uploads_rel_dir() . '/' . bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
    $dest = APP_ROOT . '/' . $rel;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new RuntimeException('Não foi possível salvar o arquivo.');
    }
    @chmod($dest, 0644);

    return $rel;
}

function delete_upload(?string $relative): void
{
    if ($relative === null || $relative === '') {
        return;
    }
    $abs = APP_ROOT . '/' . ltrim($relative, '/');
    $real = realpath($abs);
    $uploadsReal = realpath(UPLOADS_DIR);
    if ($real !== false && $uploadsReal !== false && str_starts_with($real, $uploadsReal) && is_file($real)) {
        unlink($real);
    }
}
