<?php

declare(strict_types=1);

class AlumnoController extends BaseController
{
    private AlumnoService $alumnoService;

    public function __construct(array $appConfig = [], array $databaseConfig = [])
    {
        parent::__construct($appConfig, $databaseConfig);
        $this->alumnoService = new AlumnoService();
    }

    public function listado(): void
    {
        $response = $this->alumnoService->obtenerListado();

        $this->render('alumnos/listado', [
            'pageTitle' => 'Listado de alumnos',
            'response' => $response,
        ]);
    }
}
