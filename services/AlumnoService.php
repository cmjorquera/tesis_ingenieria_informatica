<?php

declare(strict_types=1);

class AlumnoService
{
    private SiaeApiService $apiService;

    public function __construct()
    {
        $this->apiService = new SiaeApiService();
    }

    public function obtenerListado(): array
    {
        return $this->apiService->get('/alumnos');
    }

    public function sincronizarDesdeSiae(): array
    {
        return $this->obtenerListado();
    }
}
