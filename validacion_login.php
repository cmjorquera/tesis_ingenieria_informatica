<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers/auth.php';

auth_bootstrap(__DIR__);
[$appConfig, $databaseConfig] = auth_load_configs();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    auth_redirect('index.php');
}

$usuarioIngresado = trim((string) filter_input(INPUT_POST, 'usuario', FILTER_UNSAFE_RAW));
$claveIngresada = (string) filter_input(INPUT_POST, 'clave', FILTER_UNSAFE_RAW);

$invalidFields = [];

if ($usuarioIngresado === '') {
    $invalidFields[] = 'usuario';
}

if (trim($claveIngresada) === '') {
    $invalidFields[] = 'clave';
}

if ($invalidFields !== []) {
    auth_old_input_set([
        'usuario' => $usuarioIngresado,
    ]);
    auth_mark_invalid_fields($invalidFields);
    auth_flash_set('login', [
        'type' => 'warning',
        'icon' => 'bi-exclamation-circle',
        'message' => 'Completa los campos requeridos para iniciar sesión.',
    ]);
    auth_redirect('index.php');
}

$connection = auth_create_connection($databaseConfig);

if (!$connection instanceof PDO) {
    auth_old_input_set([
        'usuario' => $usuarioIngresado,
    ]);
    auth_flash_set('login', [
        'type' => 'danger',
        'icon' => 'bi-plug',
        'message' => 'No fue posible conectar con la base de datos. Revisa la configuración en config/database.php.',
    ]);
    auth_redirect('index.php');
}

$sqlUsuario = "
    SELECT
        id_usuario,
        usuario,
        clave,
        correo,
        estado,
        intento_fallido
    FROM usuarios
    WHERE usuario = :usuario
    LIMIT 1
";

/*
 * Si tu tabla o columnas tienen otro nombre, adapta únicamente el SELECT anterior
 * y los UPDATE de más abajo. La lógica del flujo ya quedó separada para facilitarlo.
 */

$statement = $connection->prepare($sqlUsuario);
$statement->execute([
    'usuario' => $usuarioIngresado,
]);
$usuario = $statement->fetch();

if (!$usuario) {
    auth_old_input_set([
        'usuario' => $usuarioIngresado,
    ]);
    auth_flash_set('login', [
        'type' => 'danger',
        'icon' => 'bi-person-x',
        'message' => 'No se encontró el usuario o las credenciales ingresadas no son válidas.',
    ]);
    auth_redirect('index.php');
}

if (auth_is_blocked_state($usuario['estado'] ?? '')) {
    auth_flash_set('login', [
        'type' => 'warning',
        'icon' => 'bi-lock-fill',
        'message' => 'Tu cuenta se encuentra bloqueada. Usa la opción de recuperación de clave o contacta al administrador.',
    ]);
    auth_redirect('index.php');
}

$claveGuardada = (string) ($usuario['clave'] ?? '');

/*
 * Prioriza password_hash/password_verify.
 * Si el sistema legacy guarda la clave en texto plano, la segunda comparación permite
 * seguir operando mientras migras usuarios al hash seguro.
 */
$passwordValido = $claveGuardada !== ''
    && (
        password_verify($claveIngresada, $claveGuardada)
        || hash_equals($claveGuardada, $claveIngresada)
    );

if ($passwordValido) {
    $resetStatement = $connection->prepare("
        UPDATE usuarios
        SET intento_fallido = 0
        WHERE id_usuario = :id_usuario
    ");
    $resetStatement->execute([
        'id_usuario' => (int) $usuario['id_usuario'],
    ]);

    if (password_needs_rehash($claveGuardada, PASSWORD_DEFAULT)) {
        $rehashStatement = $connection->prepare("
            UPDATE usuarios
            SET clave = :clave
            WHERE id_usuario = :id_usuario
        ");
        $rehashStatement->execute([
            'clave' => password_hash($claveIngresada, PASSWORD_DEFAULT),
            'id_usuario' => (int) $usuario['id_usuario'],
        ]);
    }

    session_regenerate_id(true);

    $_SESSION['id_usuario'] = (int) $usuario['id_usuario'];
    $_SESSION['nombre'] = (string) ($usuario['usuario'] ?? 'Usuario');
    $_SESSION['auth'] = [
        'id_usuario' => (int) $usuario['id_usuario'],
        'nombre' => (string) ($usuario['usuario'] ?? 'Usuario'),
        'usuario' => (string) ($usuario['usuario'] ?? ''),
        'correo' => (string) ($usuario['correo'] ?? ''),
        'login_at' => date('Y-m-d H:i:s'),
    ];

    auth_redirect('principal.php');
}

$intentosActuales = max(0, (int) ($usuario['intento_fallido'] ?? 0));
$nuevosIntentos = $intentosActuales + 1;

if ($nuevosIntentos >= 3) {
    $bloqueoStatement = $connection->prepare("
        UPDATE usuarios
        SET intento_fallido = 3,
            estado = :estado
        WHERE id_usuario = :id_usuario
    ");
    $bloqueoStatement->execute([
        'estado' => 'bloqueado',
        'id_usuario' => (int) $usuario['id_usuario'],
    ]);

    auth_flash_set('login', [
        'type' => 'warning',
        'icon' => 'bi-shield-lock-fill',
        'message' => 'La cuenta fue bloqueada por demasiados intentos fallidos. Recupera tu clave para volver a ingresar.',
    ]);
    auth_redirect('index.php');
}

$falloStatement = $connection->prepare("
    UPDATE usuarios
    SET intento_fallido = :intento_fallido
    WHERE id_usuario = :id_usuario
");
$falloStatement->execute([
    'intento_fallido' => $nuevosIntentos,
    'id_usuario' => (int) $usuario['id_usuario'],
]);

auth_old_input_set([
    'usuario' => $usuarioIngresado,
]);
auth_flash_set('login', [
    'type' => 'danger',
    'icon' => 'bi-key-fill',
    'message' => 'La contraseña ingresada es incorrecta. Intento ' . $nuevosIntentos . ' de 3.',
]);
auth_redirect('index.php');
