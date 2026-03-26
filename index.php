<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers/auth.php';

auth_bootstrap(__DIR__);
[$appConfig, $databaseConfig] = auth_load_configs();

if (isset($_SESSION['id_usuario']) || isset($_SESSION['auth']['id_usuario'])) {
    auth_redirect('principal.php');
}

$flash = auth_flash_get('login');
$recoveryFlash = auth_flash_get('recovery');
$oldUsuario = auth_old_input_get('usuario');
$invalidFields = auth_invalid_fields_get();
$openRecoveryModal = $recoveryFlash !== null;

$pageTitle = 'Acceso al sistema';
$appName = $appConfig['name'] ?? 'Panel Integrador SIAE';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($pageTitle); ?> | <?php echo e($appName); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800&family=Source+Sans+3:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous"
    >
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >
    <link rel="stylesheet" href="<?php echo e(auth_url('public/assets/css/system-ui.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(auth_url('public/assets/css/estilos.css')); ?>">
</head>
<body class="login-screen">
<div class="login-shell">
    <div class="login-card">
        <div class="row g-0">
            <div class="col-lg-5">
                <section class="login-brand-panel d-flex flex-column justify-content-between">
                    <div>
                        <span class="eyebrow-system mb-4">
                            <i class="bi bi-shield-lock"></i>
                            Acceso institucional
                        </span>
                        <div class="login-brand-mark mb-4">
                            <i class="bi bi-buildings"></i>
                        </div>
                        <div class="login-copy">
                            <h1 class="mb-3"><?php echo e($appName); ?></h1>
                            <p class="mb-4 text-white-50">
                                Inicia sesión para acceder al panel institucional con una experiencia segura,
                                clara y coherente con el diseño actual del sistema.
                            </p>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-start gap-3">
                            <div class="topbar-avatar flex-shrink-0"><i class="bi bi-check2-circle"></i></div>
                            <div>
                                <strong class="d-block">Acceso protegido</strong>
                                <span class="text-white-50">Control de intentos fallidos y validación de sesión.</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <div class="topbar-avatar flex-shrink-0"><i class="bi bi-envelope-paper"></i></div>
                            <div>
                                <strong class="d-block">Recuperación por correo</strong>
                                <span class="text-white-50">Proceso listo para usar con PHPMailer desde la raíz del proyecto.</span>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <div class="col-lg-7">
                <section class="login-form-panel h-100 d-flex align-items-center">
                    <div class="card-system w-100">
                        <div class="card-system-body p-lg-4">
                            <div class="mb-4">
                                <span class="badge-system badge-system-primary mb-3">Autenticación</span>
                                <h2 class="mb-2">Bienvenido</h2>
                                <p class="card-system-subtitle mb-0">
                                    Ingresa tus credenciales para continuar al panel principal.
                                </p>
                            </div>

                            <?php if ($flash !== null): ?>
                                <div class="alert alert-<?php echo e($flash['type'] ?? 'danger'); ?> alert-login d-flex align-items-start gap-2" role="alert">
                                    <i class="bi <?php echo e($flash['icon'] ?? 'bi-exclamation-triangle'); ?> mt-1"></i>
                                    <div><?php echo e($flash['message'] ?? 'No fue posible iniciar sesión.'); ?></div>
                                </div>
                            <?php endif; ?>

                            <?php if ($recoveryFlash !== null): ?>
                                <div class="alert alert-<?php echo e($recoveryFlash['type'] ?? 'info'); ?> alert-login d-flex align-items-start gap-2" role="alert">
                                    <i class="bi <?php echo e($recoveryFlash['icon'] ?? 'bi-envelope-check'); ?> mt-1"></i>
                                    <div><?php echo e($recoveryFlash['message'] ?? 'Revisa tu bandeja de entrada.'); ?></div>
                                </div>
                            <?php endif; ?>

                            <form action="<?php echo e(auth_url('validacion_login.php')); ?>" method="post" novalidate>
                                <div class="form-group-system">
                                    <label for="usuario" class="form-label-system">Usuario</label>
                                    <div class="position-relative">
                                        <i class="bi bi-person login-field-icon"></i>
                                        <input
                                            id="usuario"
                                            name="usuario"
                                            type="text"
                                            class="form-control login-input<?php echo in_array('usuario', $invalidFields, true) ? ' is-invalid' : ''; ?>"
                                            placeholder="Ingresa tu usuario"
                                            value="<?php echo e($oldUsuario); ?>"
                                            maxlength="100"
                                            autocomplete="username"
                                            required
                                        >
                                        <div class="invalid-feedback">Completa tu usuario para continuar.</div>
                                    </div>
                                </div>

                                <div class="form-group-system">
                                    <label for="clave" class="form-label-system">Contraseña</label>
                                    <div class="position-relative">
                                        <i class="bi bi-lock login-field-icon"></i>
                                        <input
                                            id="clave"
                                            name="clave"
                                            type="password"
                                            class="form-control login-input pe-5<?php echo in_array('clave', $invalidFields, true) ? ' is-invalid' : ''; ?>"
                                            placeholder="Ingresa tu contraseña"
                                            autocomplete="current-password"
                                            required
                                        >
                                        <button
                                            type="button"
                                            class="password-toggle"
                                            data-password-toggle="true"
                                            data-target="#clave"
                                            aria-label="Mostrar contraseña"
                                            aria-pressed="false"
                                        >
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <div class="invalid-feedback">Completa tu contraseña para continuar.</div>
                                    </div>
                                </div>

                                <div class="login-helper-links mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="1" id="recordar" disabled>
                                        <label class="form-check-label text-soft" for="recordar">
                                            Sesión segura administrada por el sistema
                                        </label>
                                    </div>
                                    <button
                                        type="button"
                                        class="btn btn-link p-0 login-helper-link"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalRecuperarClave"
                                    >
                                        Recuperar clave
                                    </button>
                                </div>

                                <button type="submit" class="btn-system btn-system-primary btn-system-lg w-100">
                                    <i class="bi bi-box-arrow-in-right"></i>
                                    Iniciar sesión
                                </button>
                            </form>

                            <div class="login-divider my-4">Acceso serio, moderno y alineado al sistema actual</div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <article class="widget-quick h-100">
                                        <div class="widget-quick-icon"><i class="bi bi-shield-check"></i></div>
                                        <div>
                                            <h3 class="widget-quick-title">Control de seguridad</h3>
                                            <p class="widget-quick-text">La cuenta se bloquea automáticamente al tercer intento fallido.</p>
                                        </div>
                                    </article>
                                </div>
                                <div class="col-md-6">
                                    <article class="widget-quick h-100">
                                        <div class="widget-quick-icon"><i class="bi bi-envelope-at"></i></div>
                                        <div>
                                            <h3 class="widget-quick-title">Soporte de recuperación</h3>
                                            <p class="widget-quick-text">Puedes solicitar una clave temporal desde el mismo acceso.</p>
                                        </div>
                                    </article>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalRecuperarClave" tabindex="-1" aria-labelledby="modalRecuperarClaveLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content card-system border-0">
            <div class="card-system-header">
                <div>
                    <h2 class="card-system-title" id="modalRecuperarClaveLabel">Recuperar clave</h2>
                    <p class="card-system-subtitle">Ingresa tu usuario o correo institucional.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="card-system-body">
                <form action="<?php echo e(auth_url('recuperar_clave.php')); ?>" method="post" novalidate>
                    <div class="form-group-system">
                        <label for="identificador" class="form-label-system">Usuario o correo</label>
                        <input
                            id="identificador"
                            name="identificador"
                            type="text"
                            class="form-control"
                            maxlength="150"
                            placeholder="usuario@dominio.cl o nombre de usuario"
                            autocomplete="email"
                            required
                        >
                        <div class="form-help-system">
                            Si el registro existe, se enviará una clave temporal a su correo asociado.
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row gap-2 justify-content-end">
                        <button type="button" class="btn-system btn-system-light" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn-system btn-system-primary">
                            <i class="bi bi-send"></i>
                            Enviar recuperación
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"
></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-password-toggle="true"]').forEach(function (button) {
        var target = document.querySelector(button.getAttribute('data-target'));

        if (!target) {
            return;
        }

        button.addEventListener('click', function () {
            var isPassword = target.getAttribute('type') === 'password';
            target.setAttribute('type', isPassword ? 'text' : 'password');
            button.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
            button.setAttribute('aria-label', isPassword ? 'Ocultar contraseña' : 'Mostrar contraseña');
            button.innerHTML = '<i class="bi ' + (isPassword ? 'bi-eye-slash' : 'bi-eye') + '"></i>';
        });
    });

    document.querySelectorAll('form[novalidate]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }

            form.classList.add('was-validated');
        });
    });

    <?php if ($openRecoveryModal): ?>
    var recoveryModalElement = document.getElementById('modalRecuperarClave');
    if (recoveryModalElement) {
        var recoveryModal = new bootstrap.Modal(recoveryModalElement);
        recoveryModal.show();
    }
    <?php endif; ?>
});
</script>
</body>
</html>
