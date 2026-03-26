<?php

declare(strict_types=1);

session_start();

define('BASE_PATH', __DIR__);

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$baseUrl = rtrim(str_replace('/alumnos_por_colegio.php', '', $scriptName), '/');
define('BASE_URL', $baseUrl === '' ? '' : $baseUrl);

$appConfig = require BASE_PATH . '/config/app.php';
$databaseConfig = require BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/helpers/funciones.php';
require_once BASE_PATH . '/helpers/menu_dinamico.php';

$pageTitle = 'Alumnos por colegio';
$pageSubtitle = 'Distribucion de matricula por establecimiento';

require BASE_PATH . '/views/layouts/header.php';
?>
        <section class="hero-soft p-4 p-lg-5 mb-4">
            <div class="row align-items-center g-4">
                <div class="col-xl-8">
                    <span class="eyebrow-system mb-3">
                        <i class="bi bi-buildings"></i>
                        Matrícula por colegio y curso
                    </span>
                    <h1 class="mb-3">Distribución de alumnos por establecimiento</h1>
                    <p class="fs-4 text-soft mb-0">
                        La consulta agrupa colegios excluyendo los códigos indicados y dentro de cada pestaña
                        muestra cómo se reparte la matrícula por curso, por ejemplo: de 500 alumnos, 60 en Pre Kinder y 50 en 3ro Básico.
                    </p>
                </div>
                <div class="col-xl-4">
                    <div class="card-system">
                        <div class="card-system-body">
                            <h2 class="card-system-title mb-2">Filtro aplicado</h2>
                            <p class="text-soft mb-0 small">
                                Se excluyen los colegios con código 11, 12, 13, 14, 31, 10, 21, 41 y 9,
                                y luego se cruza `colegio.cod_colegio` con `cursando.cod_colegio`.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card-system card-kpi">
                    <div class="card-kpi-icon"><i class="bi bi-buildings"></i></div>
                    <div class="card-kpi-label">Total colegios</div>
                    <div class="card-kpi-value" id="kpi-colegios">-</div>
                    <div class="card-kpi-trend">Con matrícula asociada</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-system card-kpi">
                    <div class="card-kpi-icon"><i class="bi bi-people"></i></div>
                    <div class="card-kpi-label">Total alumnos</div>
                    <div class="card-kpi-value" id="kpi-alumnos">-</div>
                    <div class="card-kpi-trend">Suma global de cursando</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-system card-kpi">
                    <div class="card-kpi-icon"><i class="bi bi-calculator"></i></div>
                    <div class="card-kpi-label">Promedio por colegio</div>
                    <div class="card-kpi-value" id="kpi-promedio">-</div>
                    <div class="card-kpi-trend" id="estado-fuente">Consultando</div>
                </div>
            </div>
        </section>

        <section class="row g-4">
            <div class="col-xl-8">
                <div class="card-system mb-4">
                    <div class="card-system-header">
                        <div>
                            <h2 class="card-system-title">Gráfico general por colegio</h2>
                            <p class="card-system-subtitle">Vista comparativa del total de alumnos por establecimiento.</p>
                        </div>
                        <span class="badge-system badge-system-info" id="badge-modo">Pendiente</span>
                    </div>
                    <div class="card-system-body">
                        <canvas id="grafico-colegios" height="120"></canvas>
                    </div>
                </div>

                <div class="card-system">
                    <div class="card-system-header">
                        <div>
                            <h2 class="card-system-title">Detalle por colegio</h2>
                            <p class="card-system-subtitle">Pestañas dinámicas con el desglose de cursos y su porcentaje dentro del total.</p>
                        </div>
                    </div>
                    <div class="card-system-body">
                        <ul class="nav nav-pills chip-group mb-4" id="tabs-colegios" role="tablist">
                            <li class="text-soft">Cargando colegios...</li>
                        </ul>
                        <div class="tab-content" id="tabs-colegios-contenido">
                            <div class="text-soft">Cargando detalle por curso...</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card-system mb-4">
                    <div class="card-system-header">
                        <div>
                            <h2 class="card-system-title">Consulta utilizada</h2>
                            <p class="card-system-subtitle">Resumen de la lógica aplicada.</p>
                        </div>
                    </div>
                    <div class="card-system-body">
                        <ul class="mb-0 text-soft">
                            <li>Se cuenta `id_alumno` desde la tabla `cursando`.</li>
                            <li>La unión principal se hace por `cod_colegio`.</li>
                            <li>El detalle interno se agrupa por `cod_curso` y `nom_curso`.</li>
                            <li>La tabla `curso` permite mostrar nombres legibles como Pre Kinder, Kinder o 3ro Básico.</li>
                        </ul>
                    </div>
                </div>

                <div class="card-system">
                    <div class="card-system-header">
                        <div>
                            <h2 class="card-system-title">Lo que puedes ver aquí</h2>
                            <p class="card-system-subtitle">Lectura práctica del total por establecimiento.</p>
                        </div>
                    </div>
                    <div class="card-system-body panel-stack">
                        <div class="widget-quick">
                            <div class="widget-quick-icon"><i class="bi bi-list-ol"></i></div>
                            <div>
                                <h3 class="widget-quick-title">Total por colegio</h3>
                                <p class="widget-quick-text">Cuántos alumnos tiene cada establecimiento en total.</p>
                            </div>
                        </div>
                        <div class="widget-quick">
                            <div class="widget-quick-icon"><i class="bi bi-mortarboard"></i></div>
                            <div>
                                <h3 class="widget-quick-title">Distribución por curso</h3>
                                <p class="widget-quick-text">Cuántos van en Pre Kinder, Kinder, 1ro, 2do, 3ro y así sucesivamente.</p>
                            </div>
                        </div>
                        <div class="widget-quick">
                            <div class="widget-quick-icon"><i class="bi bi-percent"></i></div>
                            <div>
                                <h3 class="widget-quick-title">Peso porcentual</h3>
                                <p class="widget-quick-text">Qué porcentaje representa cada curso dentro del total del colegio.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
<?php ob_start(); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    window.ALUMNOS_COLEGIO_CONFIG = {
        ajaxUrl: '<?php echo e(BASE_URL); ?>/ajax/obtener_alumnos_por_colegio.php'
    };
</script>
<script>
    (function () {
        let chartInstance = null;

        const formatNumber = function (value) {
            return new Intl.NumberFormat('es-CL').format(Number(value || 0));
        };

        const getBadgeClass = function (state) {
            return state === 'Activo'
                ? 'badge-system badge-system-success'
                : 'badge-system badge-system-neutral';
        };

        const renderChart = function (rows) {
            const ctx = document.getElementById('grafico-colegios');

            if (chartInstance) {
                chartInstance.destroy();
            }

            chartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: rows.map(function (row) { return row.nom_colegio; }),
                    datasets: [{
                        label: 'Total de alumnos',
                        data: rows.map(function (row) { return row.total_alumnos; }),
                        backgroundColor: 'rgba(53, 88, 184, 0.72)',
                        borderColor: '#3558b8',
                        borderWidth: 1,
                        borderRadius: 10,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                color: '#5f6e85'
                            },
                            grid: {
                                display: false
                            }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: '#5f6e85'
                            },
                            grid: {
                                color: 'rgba(216, 224, 238, 0.8)'
                            }
                        }
                    }
                }
            });
        };

        const createSectionChart = function (canvasId, sections) {
            const canvas = document.getElementById(canvasId);

            if (!canvas || !sections.length) {
                return;
            }

            new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: sections.map(function (section) { return section.etiqueta; }),
                    datasets: [{
                        label: 'Alumnos por letra',
                        data: sections.map(function (section) { return section.total_alumnos; }),
                        backgroundColor: 'rgba(75, 121, 216, 0.7)',
                        borderColor: '#3558b8',
                        borderWidth: 1,
                        borderRadius: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                color: '#5f6e85'
                            },
                            grid: {
                                display: false
                            }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: '#5f6e85'
                            },
                            grid: {
                                color: 'rgba(216, 224, 238, 0.8)'
                            }
                        }
                    }
                }
            });
        };

        const renderTabs = function (schools) {
            const tabsContainer = document.getElementById('tabs-colegios');
            const contentContainer = document.getElementById('tabs-colegios-contenido');

            if (!schools.length) {
                tabsContainer.innerHTML = '<li class="text-soft">No hay colegios disponibles.</li>';
                contentContainer.innerHTML = '<div class="text-soft">No hay detalle por cursos disponible.</div>';
                return;
            }

            tabsContainer.innerHTML = schools.map(function (school, index) {
                const activeClass = index === 0 ? 'active' : '';
                const selected = index === 0 ? 'true' : 'false';

                return `
                    <li class="nav-item" role="presentation">
                        <button
                            class="chip-filter nav-link ${activeClass}"
                            id="tab-${school.cod_colegio}"
                            data-bs-toggle="pill"
                            data-bs-target="#panel-${school.cod_colegio}"
                            type="button"
                            role="tab"
                            aria-controls="panel-${school.cod_colegio}"
                            aria-selected="${selected}"
                        >
                            ${school.nom_colegio}
                            <span class="badge-system badge-system-primary">${formatNumber(school.total_alumnos)}</span>
                        </button>
                    </li>
                `;
            }).join('');

            contentContainer.innerHTML = schools.map(function (school, index) {
                const activeClass = index === 0 ? 'show active' : '';
                const courses = school.cursos || [];

                const rows = courses.length
                    ? courses.map(function (course) {
                        const accordionId = `accordion-${school.cod_colegio}-${course.cod_curso}`;
                        const collapseId = `collapse-${school.cod_colegio}-${course.cod_curso}`;
                        const headingId = `heading-${school.cod_colegio}-${course.cod_curso}`;
                        const chartId = `chart-${school.cod_colegio}-${course.cod_curso}`;
                        const sectionRows = (course.secciones || []).length
                            ? course.secciones.map(function (section) {
                                return `
                                    <tr>
                                        <td>${section.ano_cursando}</td>
                                        <td>${section.let_cursando}</td>
                                        <td>${formatNumber(section.total_alumnos)}</td>
                                    </tr>
                                `;
                            }).join('')
                            : '<tr><td colspan="3" class="text-center text-soft">No hay letras asociadas para este curso.</td></tr>';

                        return `
                            <tr>
                                <td>${course.cod_curso}</td>
                                <td><strong>${course.nom_curso}</strong></td>
                                <td>${formatNumber(course.total_alumnos)}</td>
                                <td>${course.porcentaje}%</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="bg-white">
                                    <div class="accordion" id="${accordionId}">
                                        <div class="accordion-item border-0">
                                            <h2 class="accordion-header" id="${headingId}">
                                                <button
                                                    class="accordion-button collapsed shadow-none rounded-3"
                                                    type="button"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#${collapseId}"
                                                    aria-expanded="false"
                                                    aria-controls="${collapseId}"
                                                >
                                                    Ver distribución por letra y año de ${course.nom_curso}
                                                </button>
                                            </h2>
                                            <div
                                                id="${collapseId}"
                                                class="accordion-collapse collapse"
                                                aria-labelledby="${headingId}"
                                                data-bs-parent="#${accordionId}"
                                            >
                                                <div class="accordion-body px-0 pb-0">
                                                    <div class="row g-3">
                                                        <div class="col-lg-6">
                                                            <div class="card-system">
                                                                <div class="card-system-body">
                                                                    <h4 class="card-system-title mb-3">Gráfico por letra</h4>
                                                                    <div style="height: 260px;">
                                                                        <canvas id="${chartId}"></canvas>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="card-system">
                                                                <div class="card-system-body p-0">
                                                                    <div class="table-system-wrap">
                                                                        <table class="table-system">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>Año</th>
                                                                                    <th>Letra</th>
                                                                                    <th>Total alumnos</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                ${sectionRows}
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        `;
                    }).join('')
                    : '<tr><td colspan="4" class="text-center text-soft">No hay cursos asociados para este colegio.</td></tr>';

                return `
                    <div class="tab-pane fade ${activeClass}" id="panel-${school.cod_colegio}" role="tabpanel" aria-labelledby="tab-${school.cod_colegio}">
                        <div class="row g-3 mb-3">
                            <div class="col-md-8">
                                <div class="card-system">
                                    <div class="card-system-body">
                                        <h3 class="card-system-title mb-1">${school.nom_colegio}</h3>
                                        <p class="text-soft mb-0">Codigo ${school.cod_colegio} · Estado ${school.estado}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card-system">
                                    <div class="card-system-body">
                                        <div class="card-kpi-label">Total colegio</div>
                                        <div class="card-kpi-value fs-2">${formatNumber(school.total_alumnos)}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-system-wrap">
                            <table class="table-system">
                                <thead>
                                    <tr>
                                        <th>Código curso</th>
                                        <th>Curso</th>
                                        <th>Total alumnos</th>
                                        <th>% del colegio</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${rows}
                                </tbody>
                            </table>
                        </div>
                    </div>
                `;
            }).join('');

            schools.forEach(function (school) {
                (school.cursos || []).forEach(function (course) {
                    const collapseId = `collapse-${school.cod_colegio}-${course.cod_curso}`;
                    const chartId = `chart-${school.cod_colegio}-${course.cod_curso}`;
                    const collapseElement = document.getElementById(collapseId);

                    if (!collapseElement) {
                        return;
                    }

                    collapseElement.addEventListener('shown.bs.collapse', function () {
                        if (collapseElement.dataset.chartLoaded === '1') {
                            return;
                        }

                        createSectionChart(chartId, course.secciones || []);
                        collapseElement.dataset.chartLoaded = '1';
                    });
                });
            });
        };

        fetch(window.ALUMNOS_COLEGIO_CONFIG.ajaxUrl, {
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
                    throw new Error(data.mensaje || 'No fue posible obtener la informacion.');
                }

                document.getElementById('kpi-colegios').textContent = formatNumber(data.indicadores.total_colegios);
                document.getElementById('kpi-alumnos').textContent = formatNumber(data.indicadores.total_alumnos);
                document.getElementById('kpi-promedio').textContent = formatNumber(data.indicadores.promedio_por_colegio);
                document.getElementById('estado-fuente').textContent = data.modo_mock ? 'Fuente mock' : 'Fuente real';
                document.getElementById('badge-modo').className = data.modo_mock
                    ? 'badge-system badge-system-warning'
                    : 'badge-system badge-system-success';
                document.getElementById('badge-modo').textContent = data.modo_mock ? 'Modo mock' : 'Base real';

                renderChart(data.detalle || []);
                renderTabs(data.detalle || []);
            })
            .catch(function (error) {
                document.getElementById('badge-modo').className = 'badge-system badge-system-danger';
                document.getElementById('badge-modo').textContent = 'Error';
                document.getElementById('tabs-colegios').innerHTML = '<li class="text-soft">' + error.message + '</li>';
                document.getElementById('tabs-colegios-contenido').innerHTML = '<div class="text-soft">' + error.message + '</div>';
            });
    }());
</script>
<?php
$extraScripts = ob_get_clean();
require BASE_PATH . '/views/layouts/footer.php';
?>
