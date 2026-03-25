<?php

declare(strict_types=1);
?>
<section class="mb-4">
    <div class="hero-soft p-4 p-lg-5">
        <div class="row align-items-center g-4">
            <div class="col-xl-8">
                <div class="hero-soft-copy">
                    <span class="eyebrow-system mb-3">
                        <i class="bi bi-stars"></i>
                        Plataforma institucional
                    </span>
                    <h1 class="mb-4">Software de gestión académica conectado a SIAE</h1>
                    <p class="fs-4 text-soft mb-0">
                        Un entorno claro, profesional y tranquilo para consultar información, seguir indicadores
                        y construir nuevos módulos sin perder consistencia visual ni orden técnico.
                    </p>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="card-system">
                    <div class="card-system-body">
                        <h2 class="card-system-title mb-3">Líneas preparadas para crecer</h2>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge-system badge-system-primary">Alumnos en riesgo</span>
                            <span class="badge-system badge-system-info">Bullying</span>
                            <span class="badge-system badge-system-warning">Asistencia crítica</span>
                            <span class="badge-system badge-system-neutral">Dashboard matrícula</span>
                            <span class="badge-system badge-system-danger">Morosidad</span>
                        </div>
                        <p class="text-soft mt-3 mb-0">
                            El proyecto parte consultando APIs externas y queda listo para sumar cache,
                            persistencia local, reportes y tableros especializados.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="system-grid system-grid-kpi mb-4">
    <article class="card-system card-kpi card-acceso">
        <div class="card-kpi-icon">
            <i class="bi bi-people"></i>
        </div>
        <div class="card-kpi-label">Módulo operativo</div>
        <div class="card-kpi-value">Alumnos</div>
        <p class="text-soft mb-3">Consulta listados y prepara análisis por perfil, riesgo y seguimiento.</p>
        <a href="<?php echo e(BASE_URL); ?>/index.php?modulo=alumnos&accion=listado" class="btn-system btn-system-primary">
            <i class="bi bi-arrow-right"></i>
            Ver alumnos
        </a>
    </article>

    <article class="card-system card-kpi card-acceso">
        <div class="card-kpi-icon">
            <i class="bi bi-journal-check"></i>
        </div>
        <div class="card-kpi-label">Seguimiento</div>
        <div class="card-kpi-value">Matrículas</div>
        <p class="text-soft mb-3">Visualiza el estado general para construir un dashboard institucional sólido.</p>
        <a href="<?php echo e(BASE_URL); ?>/index.php?modulo=matriculas&accion=dashboard" class="btn-system btn-system-primary">
            <i class="bi bi-arrow-right"></i>
            Ver matrículas
        </a>
    </article>

    <article class="card-system card-kpi card-acceso">
        <div class="card-kpi-icon">
            <i class="bi bi-bar-chart-line"></i>
        </div>
        <div class="card-kpi-label">Análisis</div>
        <div class="card-kpi-value">Reportes</div>
        <p class="text-soft mb-3">Centraliza indicadores ejecutivos y prepara exportaciones para gestión.</p>
        <a href="<?php echo e(BASE_URL); ?>/index.php?modulo=reportes&accion=index" class="btn-system btn-system-primary">
            <i class="bi bi-arrow-right"></i>
            Ver reportes
        </a>
    </article>

    <article class="card-system card-kpi card-acceso">
        <div class="card-kpi-icon">
            <i class="bi bi-arrow-repeat"></i>
        </div>
        <div class="card-kpi-label">Integración</div>
        <div class="card-kpi-value">SIAE</div>
        <p class="text-soft mb-3">Dispara una sincronización inicial para validar conexión y respuesta del servicio.</p>
        <button type="button" class="btn-system btn-system-secondary btn-sincronizar-siae">
            <i class="bi bi-cloud-arrow-down"></i>
            Sincronizar
        </button>
        <div id="resultado-sincronizacion" class="small mt-3 text-soft"></div>
    </article>
</section>

<section class="system-grid system-grid-main">
    <div class="panel-stack">
        <article class="card-system">
            <div class="card-system-header">
                <div>
                    <h2 class="card-system-title">Panel base del sistema</h2>
                    <p class="card-system-subtitle">La interfaz ya está lista para mantener una experiencia consistente en nuevas pantallas.</p>
                </div>
            </div>
            <div class="card-system-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="widget-quick">
                            <div class="widget-quick-icon">
                                <i class="bi bi-diagram-3"></i>
                            </div>
                            <div>
                                <h3 class="widget-quick-title">Arquitectura clara</h3>
                                <p class="widget-quick-text">Controladores, servicios, vistas y helpers con responsabilidades separadas.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="widget-quick">
                            <div class="widget-quick-icon">
                                <i class="bi bi-palette"></i>
                            </div>
                            <div>
                                <h3 class="widget-quick-title">Diseño consistente</h3>
                                <p class="widget-quick-text">Botones, cards, tablas y formularios reutilizables para crecer sin desorden.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="widget-quick">
                            <div class="widget-quick-icon">
                                <i class="bi bi-database-check"></i>
                            </div>
                            <div>
                                <h3 class="widget-quick-title">Integración primero</h3>
                                <p class="widget-quick-text">El núcleo parte consultando APIs de SIAE antes de incorporar persistencia propia.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="widget-quick">
                            <div class="widget-quick-icon">
                                <i class="bi bi-columns-gap"></i>
                            </div>
                            <div>
                                <h3 class="widget-quick-title">Escalabilidad real</h3>
                                <p class="widget-quick-text">Queda preparado para dashboards, alertas, KPIs y nuevos módulos especializados.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </article>
    </div>

    <aside class="panel-stack">
        <article class="card-system">
            <div class="card-system-header">
                <div>
                    <h2 class="card-system-title">Estado inicial</h2>
                    <p class="card-system-subtitle">Referencia rápida para el arranque del proyecto.</p>
                </div>
            </div>
            <div class="card-system-body">
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Diseño base</span>
                        <span class="badge-system badge-system-success">Listo</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Integración SIAE</span>
                        <span class="badge-system badge-system-warning">En conexión</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Persistencia local</span>
                        <span class="badge-system badge-system-neutral">Futuro</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Dashboards</span>
                        <span class="badge-system badge-system-info">Preparado</span>
                    </div>
                </div>
            </div>
        </article>
    </aside>
</section>
