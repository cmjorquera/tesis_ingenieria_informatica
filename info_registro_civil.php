<?php

declare(strict_types=1);

session_start();

define('BASE_PATH', __DIR__);

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$baseUrl = rtrim(str_replace('/info_registro_civil.php', '', $scriptName), '/');
define('BASE_URL', $baseUrl === '' ? '' : $baseUrl);

$appConfig = require BASE_PATH . '/config/app.php';
require_once BASE_PATH . '/config/api.php';
$databaseConfig = require BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/helpers/funciones.php';
require_once BASE_PATH . '/helpers/menu_dinamico.php';

$currentYear = (int) date('Y');
$years = range($currentYear, 2015);
$regions = ['Todas', 'Metropolitana', 'Valparaiso', 'Biobio'];
$communes = ['Todas', 'Puente Alto', 'Maipu', 'Quilpue', 'Villa Alemana', 'Los Angeles', 'San Pedro de la Paz'];
$ageRanges = ['0-18', '0-3', '4-5', '6-10', '11-14', '15-18'];
$pageTitle = 'Info Registro Civil';
$pageSubtitle = 'Analisis demografico y captacion';

require BASE_PATH . '/views/layouts/header.php';
?>
        <section class="hero-soft p-4 p-lg-5 mb-4">
            <div class="row g-4 align-items-center">
                <div class="col-xl-8">
                    <span class="eyebrow-system mb-3">
                        <i class="bi bi-diagram-3"></i>
                        Analisis demografico y captacion
                    </span>
                    <h1 class="mb-3">Información demográfica para potenciales alumnos</h1>
                    <p class="fs-4 text-soft mb-0">
                        Este módulo permite estimar población objetivo en edad escolar y analizar concentración
                        demográfica de potenciales alumnos a partir de fuentes externas oficiales o integraciones autorizadas.
                    </p>
                </div>
                <div class="col-xl-4">
                    <div class="card-system">
                        <div class="card-system-body">
                            <h2 class="card-system-title mb-2">Objetivo del módulo</h2>
                            <p class="text-soft mb-0">
                                Preparar una base para estimar nacimientos, familias y zonas con mayor potencial
                                de matrícula, dejando lista la integración con mapas, dashboards e inteligencia artificial.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="card-system mb-4">
            <div class="card-system-header">
                <div>
                    <h2 class="card-system-title">Filtros de consulta</h2>
                    <p class="card-system-subtitle">Ajusta el periodo y el territorio para estimar población objetivo.</p>
                </div>
                <button type="button" class="btn-system btn-system-light" id="btn-exportar">
                    <i class="bi bi-download"></i>
                    Exportar
                </button>
            </div>
            <div class="card-system-body">
                <form id="form-registro-civil" class="row g-3">
                    <div class="col-md-6 col-xl-2">
                        <label for="anio_desde" class="form-label-system">Año desde</label>
                        <select name="anio_desde" id="anio_desde" class="form-select">
                            <?php foreach ($years as $year): ?>
                                <option value="<?php echo e((string) $year); ?>" <?php echo $year === 2015 ? 'selected' : ''; ?>>
                                    <?php echo e((string) $year); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 col-xl-2">
                        <label for="anio_hasta" class="form-label-system">Año hasta</label>
                        <select name="anio_hasta" id="anio_hasta" class="form-select">
                            <?php foreach ($years as $year): ?>
                                <option value="<?php echo e((string) $year); ?>" <?php echo $year === $currentYear ? 'selected' : ''; ?>>
                                    <?php echo e((string) $year); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 col-xl-2">
                        <label for="region" class="form-label-system">Región</label>
                        <select name="region" id="region" class="form-select">
                            <?php foreach ($regions as $region): ?>
                                <option value="<?php echo e($region); ?>"><?php echo e($region); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 col-xl-2">
                        <label for="comuna" class="form-label-system">Comuna</label>
                        <select name="comuna" id="comuna" class="form-select">
                            <?php foreach ($communes as $comuna): ?>
                                <option value="<?php echo e($comuna); ?>"><?php echo e($comuna); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 col-xl-2">
                        <label for="rango_etario" class="form-label-system">Rango etario</label>
                        <select name="rango_etario" id="rango_etario" class="form-select">
                            <?php foreach ($ageRanges as $range): ?>
                                <option value="<?php echo e($range); ?>"><?php echo e($range); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 col-xl-2 d-flex align-items-end">
                        <button type="submit" class="btn-system btn-system-primary w-100">
                            <i class="bi bi-search"></i>
                            Consultar
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <section class="system-grid system-grid-kpi mb-4" id="kpi-grid">
            <article class="card-system card-kpi">
                <div class="card-kpi-icon"><i class="bi bi-clipboard-data"></i></div>
                <div class="card-kpi-label">Total nacimientos consultados</div>
                <div class="card-kpi-value" id="kpi-nacimientos">-</div>
                <div class="card-kpi-trend">Base desde 2015</div>
            </article>
            <article class="card-system card-kpi">
                <div class="card-kpi-icon"><i class="bi bi-mortarboard"></i></div>
                <div class="card-kpi-label">Potenciales alumnos 0 a 18</div>
                <div class="card-kpi-value" id="kpi-potenciales">-</div>
                <div class="card-kpi-trend">Poblacion objetivo</div>
            </article>
            <article class="card-system card-kpi">
                <div class="card-kpi-icon"><i class="bi bi-people-fill"></i></div>
                <div class="card-kpi-label">Padres y madres detectados</div>
                <div class="card-kpi-value" id="kpi-guardians">-</div>
                <div class="card-kpi-trend">Familias estimadas</div>
            </article>
            <article class="card-system card-kpi">
                <div class="card-kpi-icon"><i class="bi bi-geo-alt"></i></div>
                <div class="card-kpi-label">Comuna con mayor potencial</div>
                <div class="card-kpi-value" id="kpi-comuna">-</div>
                <div class="card-kpi-trend" id="kpi-region">-</div>
            </article>
        </section>

        <section class="row g-4">
            <div class="col-xl-8">
                <div class="card-system mb-4">
                    <div class="card-system-header">
                        <div>
                            <h2 class="card-system-title">Resumen territorial por comuna o región</h2>
                            <p class="card-system-subtitle">Estimación de potencial de matrícula según nacimientos y familias detectadas.</p>
                        </div>
                        <span class="badge-system badge-system-info" id="estado-consulta">Pendiente</span>
                    </div>
                    <div class="card-system-body p-0">
                        <div class="table-system-wrap">
                            <table class="table-system">
                                <thead>
                                    <tr>
                                        <th>Región</th>
                                        <th>Comuna</th>
                                        <th>Nacimientos</th>
                                        <th>Potencial alumnos</th>
                                        <th>Padres / madres</th>
                                        <th>Índice potencial</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody id="tabla-zonas">
                                    <tr>
                                        <td colspan="7" class="text-center text-soft">Consulta pendiente.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card-system">
                    <div class="card-system-header">
                        <div>
                            <h2 class="card-system-title">Distribución por rango etario</h2>
                            <p class="card-system-subtitle">Bloque útil para análisis de captación presente y futura.</p>
                        </div>
                    </div>
                    <div class="card-system-body p-0">
                        <div class="table-system-wrap">
                            <table class="table-system">
                                <thead>
                                    <tr>
                                        <th>Rango</th>
                                        <th>Total estimado</th>
                                        <th>Lectura</th>
                                    </tr>
                                </thead>
                                <tbody id="tabla-rangos">
                                    <tr>
                                        <td colspan="3" class="text-center text-soft">Sin datos cargados.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card-system mb-4">
                    <div class="card-system-header">
                        <div>
                            <h2 class="card-system-title">¿Cómo se calcula el potencial alumno?</h2>
                        </div>
                    </div>
                    <div class="card-system-body">
                        <ul class="mb-0 text-soft">
                            <li>Se consideran personas entre 0 y 18 años.</li>
                            <li>Se agrupan por comuna y región.</li>
                            <li>Se estiman zonas de mayor concentración demográfica.</li>
                            <li>Los datos pueden complementarse con información territorial y matrícula histórica.</li>
                        </ul>
                    </div>
                </div>

                <div class="card-system mb-4">
                    <div class="card-system-header">
                        <div>
                            <h2 class="card-system-title">Observaciones analíticas</h2>
                            <p class="card-system-subtitle">Hallazgos rápidos y próximos usos del módulo.</p>
                        </div>
                    </div>
                    <div class="card-system-body">
                        <div id="observaciones-analiticas" class="d-flex flex-column gap-3">
                            <div class="text-soft">La consulta mostrará observaciones al recibir datos.</div>
                        </div>
                    </div>
                </div>

                <div class="card-system">
                    <div class="card-system-header">
                        <div>
                            <h2 class="card-system-title">Preparado para crecer</h2>
                            <p class="card-system-subtitle">Siguientes capas analíticas posibles.</p>
                        </div>
                    </div>
                    <div class="card-system-body panel-stack">
                        <div class="widget-quick">
                            <div class="widget-quick-icon"><i class="bi bi-map"></i></div>
                            <div>
                                <h3 class="widget-quick-title">Mapas territoriales</h3>
                                <p class="widget-quick-text">Visualizar concentración por comuna, barrio o zona de influencia.</p>
                            </div>
                        </div>
                        <div class="widget-quick">
                            <div class="widget-quick-icon"><i class="bi bi-bar-chart-line"></i></div>
                            <div>
                                <h3 class="widget-quick-title">Comparación con SIAE</h3>
                                <p class="widget-quick-text">Cruzar potencial demográfico con matrícula histórica y vacantes.</p>
                            </div>
                        </div>
                        <div class="widget-quick">
                            <div class="widget-quick-icon"><i class="bi bi-cpu"></i></div>
                            <div>
                                <h3 class="widget-quick-title">Modelos predictivos</h3>
                                <p class="widget-quick-text">Priorizar campañas, comunas objetivo y escenarios futuros de captación.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
<?php ob_start(); ?>
<script>
    window.REGISTRO_CIVIL_CONFIG = {
        ajaxUrl: '<?php echo e(BASE_URL); ?>/ajax/obtener_info_registro_civil.php'
    };
</script>
<script>
    (function () {
        const form = document.getElementById('form-registro-civil');
        const exportButton = document.getElementById('btn-exportar');
        const stateBadge = document.getElementById('estado-consulta');

        const formatNumber = function (value) {
            return new Intl.NumberFormat('es-CL').format(Number(value || 0));
        };

        const getBadgeClass = function (state) {
            if (state === 'Alto potencial') {
                return 'badge-system badge-system-success';
            }

            if (state === 'Potencial medio') {
                return 'badge-system badge-system-warning';
            }

            return 'badge-system badge-system-neutral';
        };

        const getRangeNote = function (range) {
            const notes = {
                '0-3': 'Captacion futura y seguimiento territorial temprano.',
                '4-5': 'Edad previa o inicial al ingreso escolar.',
                '6-10': 'Tramo clave para captacion activa y cobertura.',
                '11-14': 'Seguimiento de continuidad y oferta intermedia.',
                '15-18': 'Analisis de permanencia, continuidad y programas complementarios.'
            };

            return notes[range] || 'Sin observacion definida.';
        };

        const renderZones = function (zones) {
            const tbody = document.getElementById('tabla-zonas');

            if (!zones.length) {
                tbody.innerHTML = '<tr><td colspan="7" class="text-center text-soft">No hay datos para los filtros seleccionados.</td></tr>';
                return;
            }

            tbody.innerHTML = zones.map(function (row) {
                return `
                    <tr>
                        <td>${row.region}</td>
                        <td><strong>${row.comuna}</strong></td>
                        <td>${formatNumber(row.nacimientos)}</td>
                        <td>${formatNumber(row.potencial_alumnos)}</td>
                        <td>${formatNumber(row.padres_madres)}</td>
                        <td>${formatNumber(row.indice_potencial)}</td>
                        <td><span class="${getBadgeClass(row.estado)}">${row.estado}</span></td>
                    </tr>
                `;
            }).join('');
        };

        const renderRanges = function (ranges) {
            const tbody = document.getElementById('tabla-rangos');

            if (!ranges.length) {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center text-soft">No hay resumen etario disponible.</td></tr>';
                return;
            }

            tbody.innerHTML = ranges.map(function (row) {
                return `
                    <tr>
                        <td><strong>${row.rango}</strong></td>
                        <td>${formatNumber(row.total)}</td>
                        <td class="text-soft">${getRangeNote(row.rango)}</td>
                    </tr>
                `;
            }).join('');
        };

        const renderObservations = function (observations) {
            const container = document.getElementById('observaciones-analiticas');

            if (!observations.length) {
                container.innerHTML = '<div class="text-soft">Sin observaciones disponibles.</div>';
                return;
            }

            container.innerHTML = observations.map(function (item) {
                return `
                    <div class="widget-quick">
                        <div class="widget-quick-icon"><i class="bi bi-lightbulb"></i></div>
                        <div>
                            <h3 class="widget-quick-title">Lectura analitica</h3>
                            <p class="widget-quick-text">${item}</p>
                        </div>
                    </div>
                `;
            }).join('');
        };

        const updateKpis = function (indicators) {
            document.getElementById('kpi-nacimientos').textContent = formatNumber(indicators.total_nacimientos);
            document.getElementById('kpi-potenciales').textContent = formatNumber(indicators.total_potenciales_alumnos);
            document.getElementById('kpi-guardians').textContent = formatNumber(indicators.total_padres_madres);
            document.getElementById('kpi-comuna').textContent = indicators.comuna_mayor_potencial || 'Sin datos';
            document.getElementById('kpi-region').textContent = indicators.region_mayor_potencial || 'Sin región';
        };

        const fetchData = function () {
            const formData = new FormData(form);
            const params = new URLSearchParams(formData);

            stateBadge.className = 'badge-system badge-system-info';
            stateBadge.textContent = 'Consultando';

            fetch(window.REGISTRO_CIVIL_CONFIG.ajaxUrl + '?' + params.toString(), {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(function (response) {
                    return response.json();
                })
                .then(function (data) {
                    if (!data.ok) {
                        throw new Error(data.mensaje || 'No fue posible obtener datos.');
                    }

                    updateKpis(data.indicadores || {});
                    renderZones((data.resumen && data.resumen.por_zona) || []);
                    renderRanges((data.resumen && data.resumen.por_rango_etario) || []);
                    renderObservations((data.detalle && data.detalle.observaciones) || []);

                    stateBadge.className = (data.indicadores && data.indicadores.modo_mock)
                        ? 'badge-system badge-system-warning'
                        : 'badge-system badge-system-success';
                    stateBadge.textContent = (data.indicadores && data.indicadores.modo_mock)
                        ? 'Modo mock'
                        : 'Fuente externa';
                })
                .catch(function (error) {
                    stateBadge.className = 'badge-system badge-system-danger';
                    stateBadge.textContent = 'Error';
                    renderObservations([error.message || 'Ocurrio un error al consultar la informacion.']);
                });
        };

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            fetchData();
        });

        exportButton.addEventListener('click', function () {
            alert('La exportacion se deja visible como proximo paso del modulo.');
        });

        fetchData();
    }());
</script>
<?php
$extraScripts = ob_get_clean();
require BASE_PATH . '/views/layouts/footer.php';
?>
