<?php

declare(strict_types=1);

class RegistroCivilService
{
    private bool $mockMode = true;

    /**
     * Punto de entrada principal del módulo.
     * Centraliza nacimientos, padres/madres y resúmenes analíticos.
     *
     * Cuando exista una integración real autorizada, este método puede seguir siendo
     * el contrato interno del sistema y reemplazar solo la fuente de datos.
     */
    public function obtenerAnalisis(array $filters = []): array
    {
        $normalizedFilters = $this->normalizeFilters($filters);
        $births = $this->consultarNacimientos($normalizedFilters);
        $guardians = $this->consultarPadresMadres($normalizedFilters);

        return $this->buildAnalysis($normalizedFilters, $births, $guardians);
    }

    /**
     * Consulta nacimientos desde una fuente externa o desde un mock local.
     *
     * Integracion real esperada:
     * - URL base: https://api.fuente-oficial.gob/registro-civil
     * - Autenticacion: Bearer token, API key o credenciales institucionales
     * - Parametros: fecha_desde, fecha_hasta, region, comuna, sexo
     * - Validaciones: HTTP code, estructura JSON, datos obligatorios
     * - Errores: timeout, token invalido, endpoint no disponible, datos incompletos
     * - Reemplazo de mock: cambiar el bloque interno por una llamada cURL o Guzzle
     */
    public function consultarNacimientos(array $filters = []): array
    {
        if ($this->mockMode) {
            return $this->getMockBirths($filters);
        }

        return $this->consultarNacimientosDesdeApiReal($filters);
    }

    /**
     * Segunda linea de analisis: padres, madres o jefes de hogar detectados.
     *
     * Integracion real esperada:
     * - Endpoint dedicado o enriquecimiento cruzado con otras fuentes autorizadas
     * - Puede consumir datos agregados, no necesariamente datos personales directos
     * - Debe contemplar anonimización, permisos y gobernanza del dato
     */
    public function consultarPadresMadres(array $filters = []): array
    {
        if ($this->mockMode) {
            return $this->getMockGuardians($filters);
        }

        return $this->consultarPadresMadresDesdeApiReal($filters);
    }

    private function consultarNacimientosDesdeApiReal(array $filters): array
    {
        /**
         * Ejemplo conceptual para integrar una API real:
         *
         * 1. Construir URL con query params:
         *    /nacimientos?anio_desde=2015&anio_hasta=2026&region=Metropolitana
         *
         * 2. Incluir autenticacion:
         *    Authorization: Bearer TU_TOKEN
         *
         * 3. Ejecutar cURL:
         *    - validar timeout
         *    - validar codigo HTTP 200
         *    - decodificar JSON
         *    - mapear respuesta externa al formato interno del sistema
         *
         * 4. Si falla:
         *    - registrar log tecnico
         *    - devolver estructura vacia controlada
         */
        return [];
    }

    private function consultarPadresMadresDesdeApiReal(array $filters): array
    {
        /**
         * Mismo principio que la integracion real de nacimientos.
         * Este metodo se deja separado para facilitar:
         * - usar otro endpoint
         * - cruzar otra API
         * - enriquecer por zona territorial
         * - sumar reglas de negocio mas adelante
         */
        return [];
    }

    private function buildAnalysis(array $filters, array $births, array $guardians): array
    {
        $groupedZones = [];
        $ageRanges = [
            '0-3' => 0,
            '4-5' => 0,
            '6-10' => 0,
            '11-14' => 0,
            '15-18' => 0,
        ];
        $sexSummary = [
            'F' => 0,
            'M' => 0,
        ];
        $yearSummary = [];

        $totalBirths = 0;
        $potentialStudents = 0;

        foreach ($births as $row) {
            $key = $row['region'] . '|' . $row['comuna'];

            if (!isset($groupedZones[$key])) {
                $groupedZones[$key] = [
                    'region' => $row['region'],
                    'comuna' => $row['comuna'],
                    'nacimientos' => 0,
                    'potencial_alumnos' => 0,
                    'padres_madres' => 0,
                    'indice_potencial' => 0.0,
                    'estado' => 'En analisis',
                ];
            }

            $totalBirths += $row['total'];
            $potentialStudents += $row['potencial_alumnos'];

            $groupedZones[$key]['nacimientos'] += $row['total'];
            $groupedZones[$key]['potencial_alumnos'] += $row['potencial_alumnos'];

            if (!isset($yearSummary[$row['anio_nacimiento']])) {
                $yearSummary[$row['anio_nacimiento']] = [
                    'anio' => $row['anio_nacimiento'],
                    'nacimientos' => 0,
                    'potencial_alumnos' => 0,
                ];
            }

            $yearSummary[$row['anio_nacimiento']]['nacimientos'] += $row['total'];
            $yearSummary[$row['anio_nacimiento']]['potencial_alumnos'] += $row['potencial_alumnos'];

            if (isset($ageRanges[$row['rango_etario']])) {
                $ageRanges[$row['rango_etario']] += $row['potencial_alumnos'];
            }

            if (isset($sexSummary[$row['sexo']])) {
                $sexSummary[$row['sexo']] += $row['total'];
            }
        }

        $guardiansByZone = [];
        $totalGuardians = 0;

        foreach ($guardians as $guardian) {
            $key = $guardian['region'] . '|' . $guardian['comuna'];
            $guardiansByZone[$key] = ($guardiansByZone[$key] ?? 0) + $guardian['total_familias'];
            $totalGuardians += $guardian['total_familias'];
        }

        foreach ($groupedZones as $key => $zone) {
            $groupedZones[$key]['padres_madres'] = $guardiansByZone[$key] ?? 0;
            $groupedZones[$key]['indice_potencial'] = round(
                ($zone['potencial_alumnos'] * 0.7) + (($guardiansByZone[$key] ?? 0) * 0.3),
                1
            );

            $groupedZones[$key]['estado'] = match (true) {
                $groupedZones[$key]['indice_potencial'] >= 600 => 'Alto potencial',
                $groupedZones[$key]['indice_potencial'] >= 420 => 'Potencial medio',
                default => 'Seguimiento',
            };
        }

        usort($groupedZones, static function (array $a, array $b): int {
            return $b['indice_potencial'] <=> $a['indice_potencial'];
        });

        $topZone = $groupedZones[0] ?? [
            'comuna' => 'Sin datos',
            'region' => '',
        ];

        $observations = [
            'La estimacion prioriza nacimientos entre 2015 y la fecha actual, considerando el tramo 0 a 18 años como poblacion objetivo.',
            'El potencial de captacion aumenta cuando una comuna concentra nacimientos y familias detectadas en el mismo periodo.',
            'Este modulo queda listo para cruzar informacion territorial, historico de matricula SIAE, mapas y modelos predictivos.',
        ];

        return [
            'ok' => true,
            'mensaje' => $this->mockMode
                ? 'Consulta realizada en modo mock. La estructura esta lista para integrar una API externa autorizada.'
                : 'Consulta realizada correctamente sobre la fuente externa.',
            'filtros' => $filters,
            'indicadores' => [
                'total_nacimientos' => $totalBirths,
                'total_potenciales_alumnos' => $potentialStudents,
                'total_padres_madres' => $totalGuardians,
                'comuna_mayor_potencial' => $topZone['comuna'],
                'region_mayor_potencial' => $topZone['region'],
                'modo_mock' => $this->mockMode,
            ],
            'resumen' => [
                'por_zona' => $groupedZones,
                'por_rango_etario' => array_map(
                    static fn (string $range, int $value): array => [
                        'rango' => $range,
                        'total' => $value,
                    ],
                    array_keys($ageRanges),
                    $ageRanges
                ),
                'por_anio' => array_values($yearSummary),
                'por_sexo' => [
                    ['sexo' => 'Femenino', 'total' => $sexSummary['F']],
                    ['sexo' => 'Masculino', 'total' => $sexSummary['M']],
                ],
            ],
            'detalle' => [
                'nacimientos' => $births,
                'padres_madres' => $guardians,
                'observaciones' => $observations,
            ],
        ];
    }

    private function normalizeFilters(array $filters): array
    {
        $currentYear = (int) date('Y');
        $yearFrom = max(2015, (int) ($filters['anio_desde'] ?? 2015));
        $yearTo = min($currentYear, (int) ($filters['anio_hasta'] ?? $currentYear));

        if ($yearFrom > $yearTo) {
            [$yearFrom, $yearTo] = [$yearTo, $yearFrom];
        }

        return [
            'anio_desde' => $yearFrom,
            'anio_hasta' => $yearTo,
            'region' => trim((string) ($filters['region'] ?? 'Todas')),
            'comuna' => trim((string) ($filters['comuna'] ?? 'Todas')),
            'rango_etario' => trim((string) ($filters['rango_etario'] ?? '0-18')),
        ];
    }

    private function getMockBirths(array $filters): array
    {
        $zones = [
            ['region' => 'Metropolitana', 'comuna' => 'Puente Alto', 'factor' => 1.24],
            ['region' => 'Metropolitana', 'comuna' => 'Maipu', 'factor' => 1.16],
            ['region' => 'Valparaiso', 'comuna' => 'Quilpue', 'factor' => 0.92],
            ['region' => 'Valparaiso', 'comuna' => 'Villa Alemana', 'factor' => 0.88],
            ['region' => 'Biobio', 'comuna' => 'Los Angeles', 'factor' => 0.82],
            ['region' => 'Biobio', 'comuna' => 'San Pedro de la Paz', 'factor' => 0.76],
        ];

        $data = [];
        $currentYear = (int) date('Y');

        for ($year = $filters['anio_desde']; $year <= $filters['anio_hasta']; $year++) {
            foreach ($zones as $index => $zone) {
                if ($filters['region'] !== 'Todas' && $filters['region'] !== $zone['region']) {
                    continue;
                }

                if ($filters['comuna'] !== 'Todas' && $filters['comuna'] !== $zone['comuna']) {
                    continue;
                }

                $base = 210 + (($year - 2015) * 13) + ($index * 19);
                $total = (int) round($base * $zone['factor']);
                $age = $currentYear - $year;
                $range = $this->resolveAgeRange($age);

                if ($filters['rango_etario'] !== '0-18' && $filters['rango_etario'] !== $range) {
                    continue;
                }

                $female = (int) round($total * 0.49);
                $male = $total - $female;

                $data[] = [
                    'anio_nacimiento' => $year,
                    'edad_actual_estimada' => $age,
                    'rango_etario' => $range,
                    'region' => $zone['region'],
                    'comuna' => $zone['comuna'],
                    'sexo' => 'F',
                    'total' => $female,
                    'potencial_alumnos' => $age <= 18 ? $female : 0,
                ];

                $data[] = [
                    'anio_nacimiento' => $year,
                    'edad_actual_estimada' => $age,
                    'rango_etario' => $range,
                    'region' => $zone['region'],
                    'comuna' => $zone['comuna'],
                    'sexo' => 'M',
                    'total' => $male,
                    'potencial_alumnos' => $age <= 18 ? $male : 0,
                ];
            }
        }

        return $data;
    }

    private function getMockGuardians(array $filters): array
    {
        $zones = [
            ['region' => 'Metropolitana', 'comuna' => 'Puente Alto', 'familias' => 930],
            ['region' => 'Metropolitana', 'comuna' => 'Maipu', 'familias' => 870],
            ['region' => 'Valparaiso', 'comuna' => 'Quilpue', 'familias' => 620],
            ['region' => 'Valparaiso', 'comuna' => 'Villa Alemana', 'familias' => 590],
            ['region' => 'Biobio', 'comuna' => 'Los Angeles', 'familias' => 560],
            ['region' => 'Biobio', 'comuna' => 'San Pedro de la Paz', 'familias' => 510],
        ];

        $yearSpan = max(1, ($filters['anio_hasta'] - $filters['anio_desde']) + 1);
        $growthFactor = 0.78 + ($yearSpan / 20);
        $result = [];

        foreach ($zones as $zone) {
            if ($filters['region'] !== 'Todas' && $filters['region'] !== $zone['region']) {
                continue;
            }

            if ($filters['comuna'] !== 'Todas' && $filters['comuna'] !== $zone['comuna']) {
                continue;
            }

            $estimatedFamilies = (int) round($zone['familias'] * $growthFactor);

            $result[] = [
                'region' => $zone['region'],
                'comuna' => $zone['comuna'],
                'periodo_desde' => $filters['anio_desde'],
                'periodo_hasta' => $filters['anio_hasta'],
                'total_familias' => $estimatedFamilies,
                'tipo_fuente' => 'Estimacion mock',
            ];
        }

        return $result;
    }

    private function resolveAgeRange(int $age): string
    {
        return match (true) {
            $age <= 3 => '0-3',
            $age <= 5 => '4-5',
            $age <= 10 => '6-10',
            $age <= 14 => '11-14',
            default => '15-18',
        };
    }
}
