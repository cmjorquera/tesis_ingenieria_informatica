<?php

declare(strict_types=1);

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('depurar_arreglo')) {
    function depurar_arreglo(array $data, bool $return = false): ?string
    {
        $output = '<pre>' . print_r($data, true) . '</pre>';

        if ($return) {
            return $output;
        }

        echo $output;
        return null;
    }
}

if (!function_exists('respuesta_api_ok')) {
    function respuesta_api_ok(array $response): bool
    {
        return isset($response['ok']) && $response['ok'] === true;
    }
}
