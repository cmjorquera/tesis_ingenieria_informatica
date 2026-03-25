<?php

declare(strict_types=1);

class ReporteController extends BaseController
{
    private ReporteService $reporteService;

    public function __construct(array $appConfig = [], array $databaseConfig = [])
    {
        parent::__construct($appConfig, $databaseConfig);
        $this->reporteService = new ReporteService();
    }

    public function index(): void
    {
        $response = $this->reporteService->obtenerResumen();

        $this->render('reportes/index', [
            'pageTitle' => 'Reportes',
            'response' => $response,
        ]);
    }
}
