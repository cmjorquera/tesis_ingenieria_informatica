<?php

declare(strict_types=1);

session_start();

define('BASE_PATH', dirname(__DIR__));

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$baseUrl = rtrim(str_replace('/public/dashboard-demo.php', '', $scriptName), '/');
define('BASE_URL', $baseUrl === '' ? '' : $baseUrl);

$appConfig = require BASE_PATH . '/config/app.php';
$databaseConfig = require BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/helpers/funciones.php';
require_once BASE_PATH . '/helpers/menu_dinamico.php';

$pageTitle = 'Dashboard demo';
$pageSubtitle = 'Vista institucional de referencia';

require BASE_PATH . '/views/layouts/header.php';
?>
<section class="page-header">
    <div>
        <h1>Dashboard institucional</h1>
        <p>Vista base para monitoreo, seguimiento operativo y análisis conectado a SIAE.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button class="btn-system btn-system-light"><i class="bi bi-funnel"></i>Filtros</button>
        <button class="btn-system btn-system-secondary"><i class="bi bi-arrow-repeat"></i>Sincronizar</button>
        <button class="btn-system btn-system-primary"><i class="bi bi-download"></i>Exportar reporte</button>
    </div>
</section>

<section class="system-grid system-grid-kpi mb-4">
    <article class="card-system card-kpi">
        <div class="card-kpi-icon"><i class="bi bi-people"></i></div>
        <div class="card-kpi-label">Total alumnos</div>
        <div class="card-kpi-value">1.284</div>
        <div class="card-kpi-trend"><i class="bi bi-arrow-up-right"></i>4.8% vs mes anterior</div>
    </article>
    <article class="card-system card-kpi">
        <div class="card-kpi-icon"><i class="bi bi-journal-check"></i></div>
        <div class="card-kpi-label">Matrículas activas</div>
        <div class="card-kpi-value">946</div>
        <div class="card-kpi-trend"><i class="bi bi-dash"></i>Estable esta semana</div>
    </article>
    <article class="card-system card-kpi">
        <div class="card-kpi-icon"><i class="bi bi-person-exclamation"></i></div>
        <div class="card-kpi-label">Riesgo académico</div>
        <div class="card-kpi-value">73</div>
        <div class="card-kpi-trend"><i class="bi bi-arrow-down-right"></i>2.1% menos alertas</div>
    </article>
    <article class="card-system card-kpi">
        <div class="card-kpi-icon"><i class="bi bi-cash-coin"></i></div>
        <div class="card-kpi-label">Morosidad</div>
        <div class="card-kpi-value">8.4%</div>
        <div class="card-kpi-trend"><i class="bi bi-arrow-up-right"></i>Seguimiento prioritario</div>
    </article>
</section>

<section class="system-grid system-grid-main">
    <div class="panel-stack">
        <article class="card-system">
            <div class="card-system-header">
                <div>
                    <h2 class="card-system-title">Filtros operativos</h2>
                    <p class="card-system-subtitle">Selecciona una vista resumida para el tablero principal.</p>
                </div>
                <div class="chip-group">
                    <button class="chip-filter active" type="button"><i class="bi bi-grid"></i>Resumen</button>
                    <button class="chip-filter" type="button"><i class="bi bi-mortarboard"></i>Académico</button>
                    <button class="chip-filter" type="button"><i class="bi bi-person-badge"></i>Convivencia</button>
                    <button class="chip-filter" type="button"><i class="bi bi-cash"></i>Financiero</button>
                </div>
            </div>
            <div class="card-system-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="form-group-system">
                            <label for="periodo">Periodo</label>
                            <select id="periodo" class="form-select">
                                <option>2026 - Primer semestre</option>
                                <option>2025 - Segundo semestre</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group-system">
                            <label for="sede">Sede</label>
                            <select id="sede" class="form-select">
                                <option>Todas las sedes</option>
                                <option>Sede Centro</option>
                                <option>Sede Norte</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group-system">
                            <label for="busqueda">Búsqueda rápida</label>
                            <input id="busqueda" type="text" class="form-control" placeholder="Rut, nombre o curso">
                            <div class="form-help-system">Filtra sin salir del dashboard.</div>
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
<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
