<?php

declare(strict_types=1);

class ColegioService
{
    private array $databaseConfig;
    private array $excludedSchools = [11, 12, 13, 14, 31, 10, 21, 41, 9];

    public function __construct(array $databaseConfig = [])
    {
        $this->databaseConfig = $databaseConfig ?: (require BASE_PATH . '/config/database.php');
    }

    public function obtenerResumenColegiosConCursos(): array
    {
        try {
            $connection = $this->createConnection();
            $summaryRows = $this->fetchSchoolSummary($connection);
            $courseRows = $this->fetchCourseBreakdown($connection);
            $sectionRows = $this->fetchSectionBreakdown($connection);

            return $this->buildResponse($summaryRows, $courseRows, $sectionRows, false, 'Consulta ejecutada correctamente.');
        } catch (Throwable $exception) {
            $mock = $this->getMockData();

            return $this->buildResponse(
                $mock['colegios'],
                $mock['cursos'],
                $mock['secciones'],
                true,
                'No fue posible consultar la base en este entorno. Se muestran datos de ejemplo para la visualizacion.'
            ) + [
                'error_tecnico' => $exception->getMessage(),
            ];
        }
    }

    private function fetchSchoolSummary(PDO $connection): array
    {
        $excludedList = implode(', ', $this->excludedSchools);

        $sql = "
            SELECT
                c.cod_colegio,
                c.nom_colegio,
                c.act_colegio,
                COUNT(cu.id_alumno) AS total_alumnos
            FROM colegio c
            LEFT JOIN cursando cu
                ON cu.cod_colegio = c.cod_colegio
            WHERE c.cod_colegio NOT IN ($excludedList)
            GROUP BY c.cod_colegio, c.nom_colegio, c.act_colegio
            ORDER BY total_alumnos DESC, c.nom_colegio ASC
        ";

        $statement = $connection->query($sql);
        return $statement ? $statement->fetchAll(PDO::FETCH_ASSOC) : [];
    }

    private function fetchCourseBreakdown(PDO $connection): array
    {
        $excludedList = implode(', ', $this->excludedSchools);

        $sql = "
            SELECT
                c.cod_colegio,
                c.nom_colegio,
                c.act_colegio,
                cu.cod_curso,
                COALESCE(cr.nom_curso, CONCAT('Curso ', cu.cod_curso)) AS nom_curso,
                COUNT(cu.id_alumno) AS total_alumnos
            FROM colegio c
            INNER JOIN cursando cu
                ON cu.cod_colegio = c.cod_colegio
            LEFT JOIN curso cr
                ON cr.cod_curso = cu.cod_curso
            WHERE c.cod_colegio NOT IN ($excludedList)
            GROUP BY c.cod_colegio, c.nom_colegio, c.act_colegio, cu.cod_curso, cr.nom_curso
            ORDER BY c.nom_colegio ASC, total_alumnos DESC, nom_curso ASC
        ";

        $statement = $connection->query($sql);
        return $statement ? $statement->fetchAll(PDO::FETCH_ASSOC) : [];
    }

    private function fetchSectionBreakdown(PDO $connection): array
    {
        $excludedList = implode(', ', $this->excludedSchools);

        $sql = "
            SELECT
                cu.cod_colegio,
                cu.cod_curso,
                cu.ano_cursando,
                cu.let_cursando,
                COALESCE(cr.nom_curso, CONCAT('Curso ', cu.cod_curso)) AS nom_curso,
                COUNT(cu.id_alumno) AS total_alumnos
            FROM cursando cu
            LEFT JOIN curso cr
                ON cr.cod_curso = cu.cod_curso
            WHERE cu.cod_colegio NOT IN ($excludedList)
            GROUP BY cu.cod_colegio, cu.cod_curso, cu.ano_cursando, cu.let_cursando, cr.nom_curso
            ORDER BY cu.cod_colegio ASC, cu.cod_curso ASC, cu.ano_cursando DESC, cu.let_cursando ASC
        ";

        $statement = $connection->query($sql);
        return $statement ? $statement->fetchAll(PDO::FETCH_ASSOC) : [];
    }

    private function buildResponse(array $summaryRows, array $courseRows, array $sectionRows, bool $mockMode, string $message): array
    {
        $schools = array_map([$this, 'mapColegioRow'], $summaryRows);
        $detailsBySchool = [];
        $sectionsBySchoolCourse = [];

        foreach ($courseRows as $row) {
            $schoolCode = (string) ($row['cod_colegio'] ?? '');

            if (!isset($detailsBySchool[$schoolCode])) {
                $detailsBySchool[$schoolCode] = [];
            }

            $detailsBySchool[$schoolCode][] = [
                'cod_curso' => (string) ($row['cod_curso'] ?? ''),
                'nom_curso' => (string) ($row['nom_curso'] ?? 'Sin curso'),
                'total_alumnos' => (int) ($row['total_alumnos'] ?? 0),
            ];
        }

        foreach ($sectionRows as $row) {
            $schoolCode = (string) ($row['cod_colegio'] ?? '');
            $courseCode = (string) ($row['cod_curso'] ?? '');
            $key = $schoolCode . '|' . $courseCode;

            if (!isset($sectionsBySchoolCourse[$key])) {
                $sectionsBySchoolCourse[$key] = [];
            }

            $sectionsBySchoolCourse[$key][] = [
                'ano_cursando' => (string) ($row['ano_cursando'] ?? ''),
                'let_cursando' => trim((string) ($row['let_cursando'] ?? 'Sin letra')),
                'total_alumnos' => (int) ($row['total_alumnos'] ?? 0),
                'etiqueta' => trim((string) ($row['ano_cursando'] ?? '')) . ' - ' . trim((string) ($row['let_cursando'] ?? 'Sin letra')),
            ];
        }

        foreach ($schools as &$school) {
            $schoolCode = $school['cod_colegio'];
            $total = max(1, $school['total_alumnos']);
            $school['cursos'] = array_map(function (array $course) use ($total, $schoolCode, $sectionsBySchoolCourse): array {
                $courseKey = $schoolCode . '|' . $course['cod_curso'];
                $course['porcentaje'] = round(($course['total_alumnos'] / $total) * 100, 1);
                $course['secciones'] = $sectionsBySchoolCourse[$courseKey] ?? [];
                return $course;
            }, $detailsBySchool[$schoolCode] ?? []);
        }
        unset($school);

        return [
            'ok' => true,
            'mensaje' => $message,
            'modo_mock' => $mockMode,
            'colegios' => $schools,
            'sql_resumen' => "SELECT c.cod_colegio, c.nom_colegio, c.act_colegio, COUNT(cu.id_alumno) AS total_alumnos FROM colegio c LEFT JOIN cursando cu ON cu.cod_colegio = c.cod_colegio WHERE c.cod_colegio NOT IN (11, 12, 13, 14, 31, 10, 21, 41, 9) GROUP BY c.cod_colegio, c.nom_colegio, c.act_colegio ORDER BY total_alumnos DESC, c.nom_colegio ASC",
            'sql_detalle' => "SELECT c.cod_colegio, c.nom_colegio, cu.cod_curso, COALESCE(cr.nom_curso, CONCAT('Curso ', cu.cod_curso)) AS nom_curso, COUNT(cu.id_alumno) AS total_alumnos FROM colegio c INNER JOIN cursando cu ON cu.cod_colegio = c.cod_colegio LEFT JOIN curso cr ON cr.cod_curso = cu.cod_curso WHERE c.cod_colegio NOT IN (11, 12, 13, 14, 31, 10, 21, 41, 9) GROUP BY c.cod_colegio, c.nom_colegio, cu.cod_curso, cr.nom_curso",
            'sql_secciones' => "SELECT cu.cod_colegio, cu.cod_curso, cu.ano_cursando, cu.let_cursando, COUNT(cu.id_alumno) AS total_alumnos FROM cursando cu WHERE cu.cod_colegio NOT IN (11, 12, 13, 14, 31, 10, 21, 41, 9) GROUP BY cu.cod_colegio, cu.cod_curso, cu.ano_cursando, cu.let_cursando",
        ];
    }

    private function createConnection(): PDO
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $this->databaseConfig['host'],
            $this->databaseConfig['port'],
            $this->databaseConfig['database'],
            $this->databaseConfig['charset']
        );

        return new PDO(
            $dsn,
            $this->databaseConfig['username'],
            $this->databaseConfig['password'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }

    private function mapColegioRow(array $row): array
    {
        return [
            'cod_colegio' => (string) ($row['cod_colegio'] ?? ''),
            'nom_colegio' => (string) ($row['nom_colegio'] ?? 'Sin nombre'),
            'act_colegio' => (string) ($row['act_colegio'] ?? '0'),
            'estado' => ((string) ($row['act_colegio'] ?? '0')) === '1' ? 'Activo' : 'Inactivo',
            'total_alumnos' => (int) ($row['total_alumnos'] ?? 0),
        ];
    }

    private function getMockData(): array
    {
        return [
            'colegios' => [
                ['cod_colegio' => '2', 'nom_colegio' => 'Colegio Tabancura', 'act_colegio' => '1', 'total_alumnos' => 1429],
                ['cod_colegio' => '1', 'nom_colegio' => 'Colegio Los Andes', 'act_colegio' => '0', 'total_alumnos' => 975],
                ['cod_colegio' => '5', 'nom_colegio' => 'Colegio Los Alerces', 'act_colegio' => '0', 'total_alumnos' => 941],
            ],
            'cursos' => [
                ['cod_colegio' => '2', 'cod_curso' => '1', 'nom_curso' => 'Pre Kinder', 'total_alumnos' => 60],
                ['cod_colegio' => '2', 'cod_curso' => '2', 'nom_curso' => 'Kinder', 'total_alumnos' => 72],
                ['cod_colegio' => '2', 'cod_curso' => '5', 'nom_curso' => '3ro Basico', 'total_alumnos' => 50],
                ['cod_colegio' => '2', 'cod_curso' => '8', 'nom_curso' => '6to Basico', 'total_alumnos' => 58],
                ['cod_colegio' => '1', 'cod_curso' => '1', 'nom_curso' => 'Pre Kinder', 'total_alumnos' => 45],
                ['cod_colegio' => '1', 'cod_curso' => '2', 'nom_curso' => 'Kinder', 'total_alumnos' => 53],
                ['cod_colegio' => '1', 'cod_curso' => '6', 'nom_curso' => '4to Basico', 'total_alumnos' => 49],
                ['cod_colegio' => '5', 'cod_curso' => '1', 'nom_curso' => 'Pre Kinder', 'total_alumnos' => 40],
                ['cod_colegio' => '5', 'cod_curso' => '3', 'nom_curso' => '1ro Basico', 'total_alumnos' => 61],
                ['cod_colegio' => '5', 'cod_curso' => '5', 'nom_curso' => '3ro Basico', 'total_alumnos' => 56],
            ],
            'secciones' => [
                ['cod_colegio' => '2', 'cod_curso' => '1', 'ano_cursando' => '2021', 'let_cursando' => 'A', 'total_alumnos' => 28],
                ['cod_colegio' => '2', 'cod_curso' => '1', 'ano_cursando' => '2021', 'let_cursando' => 'B', 'total_alumnos' => 32],
                ['cod_colegio' => '2', 'cod_curso' => '5', 'ano_cursando' => '2021', 'let_cursando' => 'A', 'total_alumnos' => 24],
                ['cod_colegio' => '2', 'cod_curso' => '5', 'ano_cursando' => '2021', 'let_cursando' => 'B', 'total_alumnos' => 26],
                ['cod_colegio' => '1', 'cod_curso' => '14', 'ano_cursando' => '2021', 'let_cursando' => 'A', 'total_alumnos' => 34],
                ['cod_colegio' => '1', 'cod_curso' => '14', 'ano_cursando' => '2021', 'let_cursando' => 'B', 'total_alumnos' => 41],
                ['cod_colegio' => '1', 'cod_curso' => '14', 'ano_cursando' => '2021', 'let_cursando' => 'P', 'total_alumnos' => 29],
                ['cod_colegio' => '5', 'cod_curso' => '3', 'ano_cursando' => '2021', 'let_cursando' => 'A', 'total_alumnos' => 31],
                ['cod_colegio' => '5', 'cod_curso' => '3', 'ano_cursando' => '2021', 'let_cursando' => 'B', 'total_alumnos' => 30],
            ],
        ];
    }
}
