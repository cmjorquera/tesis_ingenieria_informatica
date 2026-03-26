<?php

declare(strict_types=1);

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

require_once __DIR__ . '/helpers/auth.php';

auth_bootstrap(__DIR__);
[$appConfig, $databaseConfig] = auth_load_configs();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    auth_redirect('index.php');
}

$identificador = trim((string) filter_input(INPUT_POST, 'identificador', FILTER_UNSAFE_RAW));

if ($identificador === '') {
    auth_flash_set('recovery', [
        'type' => 'warning',
        'icon' => 'bi-exclamation-circle',
        'message' => 'Ingresa un usuario o correo válido para recuperar la clave.',
    ]);
    auth_redirect('index.php');
}

$connection = auth_create_connection($databaseConfig);

if (!$connection instanceof PDO) {
    auth_flash_set('recovery', [
        'type' => 'danger',
        'icon' => 'bi-plug',
        'message' => 'No fue posible conectar con la base de datos para recuperar la clave.',
    ]);
    auth_redirect('index.php');
}

$buscarUsuario = $connection->prepare("
    SELECT
        id_usuario,
        usuario,
        correo,
        estado
    FROM usuarios
    WHERE usuario = :identificador
       OR correo = :identificador
    LIMIT 1
");
$buscarUsuario->execute([
    'identificador' => $identificador,
]);
$usuario = $buscarUsuario->fetch();

if (!$usuario || empty($usuario['correo'])) {
    auth_flash_set('recovery', [
        'type' => 'success',
        'icon' => 'bi-envelope-check',
        'message' => 'Si el usuario existe y tiene un correo asociado, se enviará una clave temporal.',
    ]);
    auth_redirect('index.php');
}

$claveTemporal = substr(str_replace(['/', '+', '='], '', base64_encode(random_bytes(9))), 0, 12);
$claveHash = password_hash($claveTemporal, PASSWORD_DEFAULT);
$estadoActual = $usuario['estado'] ?? null;
$nuevoEstado = auth_resolve_active_state($estadoActual);

if ($nuevoEstado !== $estadoActual) {
    $actualizarUsuario = $connection->prepare("
        UPDATE usuarios
        SET clave = :clave,
            intento_fallido = 0,
            estado = :estado
        WHERE id_usuario = :id_usuario
    ");
    $actualizarUsuario->execute([
        'clave' => $claveHash,
        'estado' => $nuevoEstado,
        'id_usuario' => (int) $usuario['id_usuario'],
    ]);
} else {
    $actualizarUsuario = $connection->prepare("
        UPDATE usuarios
        SET clave = :clave,
            intento_fallido = 0
        WHERE id_usuario = :id_usuario
    ");
    $actualizarUsuario->execute([
        'clave' => $claveHash,
        'id_usuario' => (int) $usuario['id_usuario'],
    ]);
}

require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

/*
 * Configura aquí tu SMTP institucional antes de pasar a producción.
 */
$smtpConfig = [
    'host' => 'smtp.tudominio.cl',
    'port' => 587,
    'username' => 'no-reply@tudominio.cl',
    'password' => 'cambiar-por-clave-real',
    'secure' => PHPMailer::ENCRYPTION_STARTTLS,
    'from_email' => 'no-reply@tudominio.cl',
    'from_name' => $appConfig['name'] ?? 'Sistema institucional',
];

try {
    $mail->CharSet = 'UTF-8';
    $mail->setLanguage('es', __DIR__ . '/PHPMailer/language/');
    $mail->isSMTP();
    $mail->Host = $smtpConfig['host'];
    $mail->Port = $smtpConfig['port'];
    $mail->SMTPAuth = true;
    $mail->Username = $smtpConfig['username'];
    $mail->Password = $smtpConfig['password'];
    $mail->SMTPSecure = $smtpConfig['secure'];

    $mail->setFrom($smtpConfig['from_email'], $smtpConfig['from_name']);
    $mail->addAddress((string) $usuario['correo'], (string) $usuario['usuario']);

    $mail->isHTML(true);
    $mail->Subject = 'Recuperación de acceso - ' . ($appConfig['name'] ?? 'Sistema');
    $mail->Body = '
        <div style="font-family: Arial, sans-serif; color: #22324a; line-height: 1.6;">
            <h2 style="color: #294796;">Recuperación de clave</h2>
            <p>Hola <strong>' . e((string) $usuario['usuario']) . '</strong>,</p>
            <p>Se ha generado una clave temporal para ingresar al sistema:</p>
            <p style="font-size: 22px; font-weight: bold; letter-spacing: 1px; color: #223754;">' . e($claveTemporal) . '</p>
            <p>Por seguridad, te recomendamos iniciar sesión y cambiar la clave en cuanto ingreses nuevamente.</p>
            <p>Si no solicitaste este correo, informa al administrador del sistema.</p>
        </div>
    ';
    $mail->AltBody = "Recuperacion de clave\n\nUsuario: " . (string) $usuario['usuario'] . "\nClave temporal: " . $claveTemporal;
    $mail->send();

    auth_flash_set('recovery', [
        'type' => 'success',
        'icon' => 'bi-envelope-check-fill',
        'message' => 'Se envió una clave temporal al correo registrado del usuario.',
    ]);
} catch (Exception $exception) {
    auth_flash_set('recovery', [
        'type' => 'danger',
        'icon' => 'bi-envelope-x',
        'message' => 'No fue posible enviar el correo de recuperación. Revisa la configuración SMTP en recuperar_clave.php.',
    ]);
}

auth_redirect('index.php');
