<?php

declare(strict_types=1);

session_start();

define('BASE_PATH', dirname(__DIR__));

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$baseUrl = rtrim(str_replace('/ajax/obtener_alumnos_por_colegio.php', '', $scriptName), '/');
define('BASE_URL', $baseUrl === '' ? '' : $baseUrl);

$appConfig = require BASE_PATH . '/config/app.php';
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

try {
    $service = new ColegioService($databaseConfig);
    $response = $service->obtenerResumenColegiosConCursos();

    $totalAlumnos = array_sum(array_column($response['colegios'], 'total_alumnos'));
    $totalColegios = count($response['colegios']);

    echo json_encode([
        'ok' => $response['ok'] ?? false,
        'mensaje' => $response['mensaje'] ?? 'Sin mensaje disponible.',
        'modo_mock' => $response['modo_mock'] ?? false,
        'indicadores' => [
            'total_colegios' => $totalColegios,
            'total_alumnos' => $totalAlumnos,
            'promedio_por_colegio' => $totalColegios > 0 ? round($totalAlumnos / $totalColegios, 1) : 0,
        ],
        'detalle' => $response['colegios'] ?? [],
        'sql_resumen' => $response['sql_resumen'] ?? '',
        'sql_detalle' => $response['sql_detalle'] ?? '',
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} catch (Throwable $exception) {
    http_response_code(500);

    echo json_encode([
        'ok' => false,
        'mensaje' => 'No fue posible obtener la informacion de colegios.',
        'modo_mock' => false,
        'indicadores' => [],
        'detalle' => [],
        'error' => $exception->getMessage(),
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
