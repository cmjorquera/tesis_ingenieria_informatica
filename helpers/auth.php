<?php

declare(strict_types=1);

if (!function_exists('auth_bootstrap')) {
    function auth_bootstrap(string $basePath): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!defined('BASE_PATH')) {
            define('BASE_PATH', rtrim($basePath, DIRECTORY_SEPARATOR));
        }

        if (!defined('BASE_URL')) {
            $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
            $baseUrl = str_replace('\\', '/', dirname($scriptName));
            $baseUrl = $baseUrl === '/' || $baseUrl === '.' ? '' : rtrim($baseUrl, '/');
            define('BASE_URL', $baseUrl);
        }
    }
}

if (!function_exists('auth_load_configs')) {
    function auth_load_configs(): array
    {
        $appConfig = is_file(BASE_PATH . '/config/app.php')
            ? require BASE_PATH . '/config/app.php'
            : [];
        $databaseConfig = is_file(BASE_PATH . '/config/database.php')
            ? require BASE_PATH . '/config/database.php'
            : [];

        if (isset($appConfig['timezone']) && is_string($appConfig['timezone']) && $appConfig['timezone'] !== '') {
            date_default_timezone_set($appConfig['timezone']);
        }

        require_once BASE_PATH . '/helpers/funciones.php';

        return [$appConfig, $databaseConfig];
    }
}

if (!function_exists('auth_create_connection')) {
    function auth_create_connection(array $databaseConfig): ?PDO
    {
        if ($databaseConfig === []) {
            return null;
        }

        try {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $databaseConfig['host'] ?? 'localhost',
                $databaseConfig['port'] ?? '3306',
                $databaseConfig['database'] ?? '',
                $databaseConfig['charset'] ?? 'utf8mb4'
            );

            return new PDO(
                $dsn,
                (string) ($databaseConfig['username'] ?? ''),
                (string) ($databaseConfig['password'] ?? ''),
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (Throwable $exception) {
            return null;
        }
    }
}

if (!function_exists('auth_url')) {
    function auth_url(string $path = ''): string
    {
        $path = ltrim($path, '/');

        if ($path === '') {
            return BASE_URL !== '' ? BASE_URL : '.';
        }

        return rtrim(BASE_URL, '/') . '/' . $path;
    }
}

if (!function_exists('auth_redirect')) {
    function auth_redirect(string $path): void
    {
        header('Location: ' . auth_url($path));
        exit;
    }
}

if (!function_exists('auth_flash_set')) {
    function auth_flash_set(string $key, array $message): void
    {
        $_SESSION['_flash'][$key] = $message;
    }
}

if (!function_exists('auth_flash_get')) {
    function auth_flash_get(string $key): ?array
    {
        if (!isset($_SESSION['_flash'][$key]) || !is_array($_SESSION['_flash'][$key])) {
            return null;
        }

        $message = $_SESSION['_flash'][$key];
        unset($_SESSION['_flash'][$key]);

        return $message;
    }
}

if (!function_exists('auth_old_input_set')) {
    function auth_old_input_set(array $data): void
    {
        $_SESSION['_old_input'] = $data;
    }
}

if (!function_exists('auth_old_input_get')) {
    function auth_old_input_get(string $key, string $default = ''): string
    {
        $value = $_SESSION['_old_input'][$key] ?? $default;

        if (isset($_SESSION['_old_input']) && is_array($_SESSION['_old_input'])) {
            unset($_SESSION['_old_input'][$key]);

            if ($_SESSION['_old_input'] === []) {
                unset($_SESSION['_old_input']);
            }
        }

        return is_string($value) ? $value : $default;
    }
}

if (!function_exists('auth_mark_invalid_fields')) {
    function auth_mark_invalid_fields(array $fields): void
    {
        $_SESSION['_invalid_fields'] = array_values(array_unique($fields));
    }
}

if (!function_exists('auth_invalid_fields_get')) {
    function auth_invalid_fields_get(): array
    {
        $fields = $_SESSION['_invalid_fields'] ?? [];
        unset($_SESSION['_invalid_fields']);

        return is_array($fields) ? $fields : [];
    }
}

if (!function_exists('auth_is_blocked_state')) {
    function auth_is_blocked_state(mixed $state): bool
    {
        $normalized = strtolower(trim((string) $state));

        return in_array($normalized, ['bloqueado', 'block', 'blocked', '0'], true);
    }
}

if (!function_exists('auth_resolve_active_state')) {
    function auth_resolve_active_state(mixed $state): mixed
    {
        $normalized = strtolower(trim((string) $state));

        if ($normalized === 'bloqueado') {
            return 'activo';
        }

        if ($normalized === 'blocked') {
            return 'active';
        }

        if ($normalized === '0') {
            return 1;
        }

        return $state;
    }
}
