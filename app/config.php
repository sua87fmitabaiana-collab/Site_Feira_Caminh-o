<?php
declare(strict_types=1);

/*
 * Configurações da aplicação — Feira do Caminhão de Itabaiana
 * Ajuste aqui apenas se souber o que está fazendo.
 */

define('APP_ROOT', dirname(__DIR__));
define('DATA_DIR', APP_ROOT . '/data');
define('DB_PATH', DATA_DIR . '/feiradocaminhao.sqlite');
define('UPLOADS_DIR', APP_ROOT . '/uploads');
define('UPLOADS_MAX_BYTES', 8 * 1024 * 1024); // 8 MB por imagem
define('SESSION_IDLE_TIMEOUT', 7200); // 2 horas sem atividade encerra a sessão do painel
define('LOGIN_MAX_ATTEMPTS', 5);      // tentativas por IP na janela abaixo
define('LOGIN_WINDOW_SECONDS', 900);  // 15 minutos
define('DEBUG', false);               // NUNCA deixe true em produção

date_default_timezone_set('America/Sao_Paulo');
