<?php

declare(strict_types=1);

$pageTitle = $pageTitle ?? 'Panel Integrador SIAE';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($pageTitle); ?> | <?php echo e($appConfig['name'] ?? APP_NAME); ?></title>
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
    <link rel="stylesheet" href="<?php echo e(BASE_URL); ?>/public/assets/css/system-ui.css">
    <link rel="stylesheet" href="<?php echo e(BASE_URL); ?>/public/assets/css/estilos.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="<?php echo e(BASE_URL); ?>/index.php">
            <?php echo e($appConfig['name'] ?? APP_NAME); ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPrincipal" aria-controls="navbarPrincipal" aria-expanded="false" aria-label="Mostrar navegacion">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarPrincipal">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(BASE_URL); ?>/index.php?modulo=home&accion=index">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(BASE_URL); ?>/index.php?modulo=alumnos&accion=listado">Alumnos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(BASE_URL); ?>/index.php?modulo=matriculas&accion=dashboard">Matriculas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(BASE_URL); ?>/index.php?modulo=reportes&accion=index">Reportes</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="py-4">
    <div class="container">
