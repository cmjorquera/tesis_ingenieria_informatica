<?php

declare(strict_types=1);
?>
<aside class="sidebar-system">
    <div class="sidebar-brand">
        <div class="sidebar-brand-mark">
            <i class="bi bi-buildings"></i>
        </div>
        <div class="sidebar-brand-copy">
            <div class="sidebar-brand-title"><?php echo e($appConfig['name'] ?? APP_NAME); ?></div>
            <div class="sidebar-brand-subtitle">Gestion institucional</div>
        </div>
    </div>

    <?php echo $htmlMenu; ?>
</aside>
