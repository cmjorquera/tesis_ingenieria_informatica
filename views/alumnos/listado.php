<?php

declare(strict_types=1);
?>
<section class="mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h3 mb-1">Listado de alumnos</h1>
            <p class="text-secondary mb-0">Vista base para consumir informacion desde SIAE y luego enriquecerla localmente.</p>
        </div>
        <a href="<?php echo e(BASE_URL); ?>/index.php" class="btn btn-outline-secondary">Volver al inicio</a>
    </div>
</section>

<?php if (!respuesta_api_ok($response)): ?>
    <div class="alert alert-warning">
        <strong>No fue posible obtener alumnos desde SIAE.</strong><br>
        <?php echo e($response['mensaje'] ?? 'No hay detalle del error.'); ?>
    </div>
<?php else: ?>
    <div class="alert alert-success">
        Consulta completada correctamente. Codigo HTTP: <?php echo e((string) ($response['codigo'] ?? 0)); ?>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="h5">Respuesta inicial</h2>
        <p class="text-secondary">Mientras se define el contrato real con SIAE, aqui se muestra la estructura devuelta por el servicio.</p>
        <?php echo depurar_arreglo($response, true); ?>
    </div>
</div>
