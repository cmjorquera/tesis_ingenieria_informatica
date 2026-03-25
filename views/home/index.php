<?php

declare(strict_types=1);
?>
<section class="mb-4">
    <div class="p-4 p-lg-5 bg-white border rounded-4 shadow-sm">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge text-bg-primary mb-3">Integracion inicial con SIAE</span>
                <h1 class="display-6 fw-bold mb-3">Panel base para consultar, analizar y escalar informacion academica</h1>
                <p class="lead text-secondary mb-0">
                    Este proyecto parte conectado a APIs externas de SIAE y queda listo para sumar cache,
                    almacenamiento local, dashboards, reportes y nuevos modulos especializados.
                </p>
            </div>
            <div class="col-lg-4">
                <div class="bg-light border rounded-4 p-4">
                    <h2 class="h5">Siguientes modulos preparados</h2>
                    <ul class="mb-0 text-secondary">
                        <li>Alumnos en riesgo</li>
                        <li>Bullying</li>
                        <li>Asistencia critica</li>
                        <li>Morosidad</li>
                        <li>Dashboard de matricula</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="row g-4">
        <div class="col-md-6 col-xl-3">
            <div class="card h-100 shadow-sm border-0 card-acceso">
                <div class="card-body">
                    <h3 class="h5">Ver alumnos</h3>
                    <p class="text-secondary">Consulta listados y prepara analisis futuros por perfil y riesgo.</p>
                    <a href="<?php echo e(BASE_URL); ?>/index.php?modulo=alumnos&accion=listado" class="btn btn-primary">Ir a alumnos</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card h-100 shadow-sm border-0 card-acceso">
                <div class="card-body">
                    <h3 class="h5">Ver matriculas</h3>
                    <p class="text-secondary">Visualiza informacion general para construir el dashboard de matricula.</p>
                    <a href="<?php echo e(BASE_URL); ?>/index.php?modulo=matriculas&accion=dashboard" class="btn btn-primary">Ir a matriculas</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card h-100 shadow-sm border-0 card-acceso">
                <div class="card-body">
                    <h3 class="h5">Ver reportes</h3>
                    <p class="text-secondary">Centraliza vistas ejecutivas y deja espacio para reportes descargables.</p>
                    <a href="<?php echo e(BASE_URL); ?>/index.php?modulo=reportes&accion=index" class="btn btn-primary">Ir a reportes</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card h-100 shadow-sm border-0 card-acceso">
                <div class="card-body">
                    <h3 class="h5">Sincronizar con SIAE</h3>
                    <p class="text-secondary">Ejemplo simple para disparar una consulta a SIAE desde AJAX.</p>
                    <button type="button" class="btn btn-outline-primary btn-sincronizar-siae">Sincronizar</button>
                    <div id="resultado-sincronizacion" class="small mt-3 text-secondary"></div>
                </div>
            </div>
        </div>
    </div>
</section>
