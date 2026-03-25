<?php

declare(strict_types=1);

class ReporteService
{
    private SiaeApiService $apiService;

    public function __construct()
    {
        $this->apiService = new SiaeApiService();
    }

    public function obtenerResumen(): array
    {
        return $this->apiService->get('/reportes/resumen');
    }
}
