<?php

declare(strict_types=1);

class MatriculaController extends BaseController
{
    private MatriculaService $matriculaService;

    public function __construct(array $appConfig = [], array $databaseConfig = [])
    {
        parent::__construct($appConfig, $databaseConfig);
        $this->matriculaService = new MatriculaService();
    }

    public function dashboard(): void
    {
        $response = $this->matriculaService->obtenerDashboard();

        $this->render('matriculas/dashboard', [
            'pageTitle' => 'Dashboard de matriculas',
            'response' => $response,
        ]);
    }
}
