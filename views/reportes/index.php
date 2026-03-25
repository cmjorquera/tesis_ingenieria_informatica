<?php

declare(strict_types=1);
?>
<section class="mb-4">
    <h1 class="h3 mb-1">Centro de reportes</h1>
    <p class="text-secondary mb-0">Espacio preparado para reportes ejecutivos, exportaciones y tableros consolidados.</p>
</section>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h2 class="h5">Resumen de integracion</h2>
                <p class="text-secondary">El servicio de reportes puede comenzar leyendo SIAE y luego consolidar informacion local.</p>
                <div class="border rounded p-3 bg-light">
                    <strong>Estado:</strong> <?php echo respuesta_api_ok($response) ? 'Disponible' : 'Sin conexion'; ?><br>
                    <strong>Mensaje:</strong> <?php echo e($response['mensaje'] ?? 'Sin informacion'); ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h2 class="h5">Lineas futuras</h2>
                <ul class="text-secondary mb-0">
                    <li>Reportes de alumnos en riesgo</li>
                    <li>Indicadores de asistencia critica</li>
                    <li>Alertas de morosidad</li>
                    <li>Resumen de nuevos alumnos potenciales</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="h5">Respuesta del servicio</h2>
        <?php echo depurar_arreglo($response, true); ?>
    </div>
</div>
