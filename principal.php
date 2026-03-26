<?php

declare(strict_types=1);

session_start();

if (!isset($_SESSION['id_usuario']) && !isset($_SESSION['auth']['id_usuario'])) {
    header('Location: ./index.php');
    exit;
}

define('BASE_PATH', __DIR__);

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$baseUrl = rtrim(str_replace('/principal.php', '', $scriptName), '/');
define('BASE_URL', $baseUrl === '' ? '' : $baseUrl);

$appConfig = require BASE_PATH . '/config/app.php';
require_once BASE_PATH . '/config/api.php';
$databaseConfig = require BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/helpers/funciones.php';
require_once BASE_PATH . '/helpers/menu_dinamico.php';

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

date_default_timezone_set($appConfig['timezone']);

$module = trim((string) ($_GET['modulo'] ?? $appConfig['default_module']));
$action = trim((string) ($_GET['accion'] ?? $appConfig['default_action']));

$routes = [
    'home' => HomeController::class,
    'alumno' => AlumnoController::class,
    'alumnos' => AlumnoController::class,
    'matricula' => MatriculaController::class,
    'matriculas' => MatriculaController::class,
    'reporte' => ReporteController::class,
    'reportes' => ReporteController::class,
];

if (!isset($routes[$module])) {
    http_response_code(404);
    echo '<h1>404</h1><p>El modulo solicitado no existe.</p>';
    exit;
}

$controllerClass = $routes[$module];
$controller = new $controllerClass($appConfig, $databaseConfig);

if (!method_exists($controller, $action)) {
    http_response_code(404);
    echo '<h1>404</h1><p>La accion solicitada no existe.</p>';
    exit;
}

$controller->{$action}();
