<?php

declare(strict_types=1);
?>
<section class="mb-4">
    <h1 class="h3 mb-1">Dashboard de matriculas</h1>
    <p class="text-secondary mb-0">Base inicial para indicadores, crecimiento, renovaciones y seguimiento de matricula.</p>
</section>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <span class="text-uppercase small text-secondary">Estado de API</span>
                <h2 class="h4 mt-2"><?php echo respuesta_api_ok($response) ? 'Conectada' : 'Pendiente'; ?></h2>
                <p class="mb-0 text-secondary"><?php echo e($response['mensaje'] ?? 'Sin respuesta.'); ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <span class="text-uppercase small text-secondary">Codigo HTTP</span>
                <h2 class="h4 mt-2"><?php echo e((string) ($response['codigo'] ?? 0)); ?></h2>
                <p class="mb-0 text-secondary">Dato util para monitorear disponibilidad del endpoint.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <span class="text-uppercase small text-secondary">Proximo paso</span>
                <h2 class="h4 mt-2">KPIs y filtros</h2>
                <p class="mb-0 text-secondary">Aqui podras sumar graficos, tablas y comparativos historicos.</p>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="h5">Payload recibido</h2>
        <?php echo depurar_arreglo($response, true); ?>
    </div>
</div>
