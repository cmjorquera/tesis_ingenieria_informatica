<?php

declare(strict_types=1);

session_start();

define('BASE_PATH', dirname(__DIR__));

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$baseUrl = rtrim(str_replace('/ajax/sincronizar_siae.php', '', $scriptName), '/');
define('BASE_URL', $baseUrl === '' ? '' : $baseUrl);

$appConfig = require BASE_PATH . '/config/app.php';
require_once BASE_PATH . '/config/api.php';
$databaseConfig = require BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/helpers/funciones.php';

spl_autoload_register(static function (string $className): void {
    $directories = [
        BASE_PATH . '/controllers/',
        BASE_PATH . '/services/',
        BASE_PATH . '/models/',
    ];

    foreach ($directories as $directory) {
        $file = $directory . $className . '.php';

        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

header('Content-Type: application/json; charset=utf-8');

$alumnoService = new AlumnoService();
$response = $alumnoService->sincronizarDesdeSiae();

echo json_encode([
    'ok' => $response['ok'] ?? false,
    'codigo' => $response['codigo'] ?? 0,
    'mensaje' => $response['mensaje'] ?? 'Sin mensaje disponible.',
    'data' => $response['data'] ?? [],
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
