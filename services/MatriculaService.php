<?php

declare(strict_types=1);

class MatriculaService
{
    private SiaeApiService $apiService;

    public function __construct()
    {
        $this->apiService = new SiaeApiService();
    }

    public function obtenerDashboard(): array
    {
        return $this->apiService->get('/matriculas/dashboard');
    }
}
