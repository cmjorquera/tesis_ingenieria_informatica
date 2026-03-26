<?php

declare(strict_types=1);

session_start();

define('BASE_PATH', dirname(__DIR__));

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$baseUrl = rtrim(str_replace('/ajax/obtener_info_registro_civil.php', '', $scriptName), '/');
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

$filters = [
    'anio_desde' => $_REQUEST['anio_desde'] ?? 2015,
    'anio_hasta' => $_REQUEST['anio_hasta'] ?? date('Y'),
    'region' => $_REQUEST['region'] ?? 'Todas',
    'comuna' => $_REQUEST['comuna'] ?? 'Todas',
    'rango_etario' => $_REQUEST['rango_etario'] ?? '0-18',
];

try {
    $service = new RegistroCivilService();
    $response = $service->obtenerAnalisis($filters);
} catch (Throwable $exception) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'mensaje' => 'No fue posible obtener informacion demografica en este momento.',
        'indicadores' => [],
        'resumen' => [],
        'detalle' => [
            'error' => $exception->getMessage(),
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

echo json_encode([
    'ok' => $response['ok'] ?? false,
    'mensaje' => $response['mensaje'] ?? 'Sin mensaje disponible.',
    'indicadores' => $response['indicadores'] ?? [],
    'resumen' => $response['resumen'] ?? [],
    'detalle' => $response['detalle'] ?? [],
    'filtros' => $response['filtros'] ?? $filters,
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
