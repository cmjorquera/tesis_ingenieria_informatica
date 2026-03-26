<?php

declare(strict_types=1);

$appName = $appConfig['name'] ?? APP_NAME ?? 'Panel Integrador SIAE';
$sidebarSubtitle = 'Gestion institucional';
?>
<aside class="sidebar-system">
    <div class="sidebar-brand">
        <button
            type="button"
            class="sidebar-brand-mark sidebar-brand-toggle"
            data-sidebar-toggle="true"
            aria-label="Expandir o contraer menu lateral"
            title="Expandir o contraer menu lateral"
        >
            <i class="bi bi-layout-sidebar-inset"></i>
        </button>

        <div class="sidebar-brand-copy">
            <div class="sidebar-brand-title"><?php echo e($appName); ?></div>
            <div class="sidebar-brand-subtitle"><?php echo e($sidebarSubtitle); ?></div>
        </div>
    </div>

    <div class="sidebar-group">
        <span class="sidebar-group-label">Acceso rapido</span>
        <ul class="sidebar-nav">
            <li class="sidebar-nav-item">
                <a href="<?php echo e(BASE_URL); ?>/principal.php" class="sidebar-link">
                    <i class="bi bi-house-door"></i>
                    <span>Inicio</span>
                </a>
            </li>
        </ul>
    </div>

    <?php echo $htmlMenu; ?>
</aside>
