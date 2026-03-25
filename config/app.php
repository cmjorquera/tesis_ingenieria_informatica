<?php

declare(strict_types=1);

if (!defined('APP_NAME')) {
    define('APP_NAME', 'Panel Integrador SIAE');
}

return [
    'name' => APP_NAME,
    'env' => 'development',
    'timezone' => 'America/Santiago',
    'default_module' => 'home',
    'default_action' => 'index',
    'storage_logs_path' => BASE_PATH . '/storage/logs',
    'future_modules' => [
        'alumnos_riesgo',
        'bullying',
        'nuevos_alumnos_potenciales',
        'asistencia_critica',
        'morosidad',
        'dashboard_matricula',
    ],
];
