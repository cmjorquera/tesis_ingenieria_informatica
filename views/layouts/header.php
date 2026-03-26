<?php

declare(strict_types=1);

$pageTitle = $pageTitle ?? 'Panel Integrador SIAE';
$pageSubtitle = $pageSubtitle ?? 'Gestion institucional';
$idUsuarioSesion = obtener_id_usuario_sesion();
$menusPermitidos = $idUsuarioSesion !== null ? obtener_menus_permitidos_por_usuario($idUsuarioSesion, $databaseConfig ?? []) : [];
$arbolMenu = construir_arbol_menus($menusPermitidos);

if ($arbolMenu === []) {
    $arbolMenu = obtener_menu_base_sidebar();
}

$htmlMenu = renderizar_html_menu($arbolMenu);
$nombreUsuarioSesion = obtener_nombre_usuario_sesion();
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
<body class="system-shell">
<div class="system-wrapper">
    <?php require BASE_PATH . '/views/layouts/sidebar.php'; ?>

    <main class="system-main">
        <div class="content-area">
            <header class="topbar-system">
                <div class="topbar-left">
                    <button class="topbar-icon-action d-lg-none" type="button" data-sidebar-toggle="true" aria-label="Mostrar menu">
                        <i class="bi bi-list"></i>
                    </button>
                    <div>
                        <strong><?php echo e($pageTitle); ?></strong>
                        <div class="text-soft small"><?php echo e($pageSubtitle); ?></div>
                    </div>
                </div>
                <div class="topbar-right">
                    <div class="topbar-profile">
                        <div>
                            <strong><?php echo e($nombreUsuarioSesion); ?></strong>
                            <small>Perfil institucional</small>
                        </div>
                        <div class="topbar-avatar"><?php echo e(strtoupper(substr($nombreUsuarioSesion, 0, 2))); ?></div>
                    </div>
                </div>
            </header>
