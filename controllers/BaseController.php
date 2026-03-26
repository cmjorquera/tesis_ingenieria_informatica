<?php

declare(strict_types=1);

class BaseController
{
    protected array $appConfig;
    protected array $databaseConfig;

    public function __construct(array $appConfig = [], array $databaseConfig = [])
    {
        $this->appConfig = $appConfig;
        $this->databaseConfig = $databaseConfig;
    }

    protected function render(string $view, array $data = []): void
    {
        $viewPath = BASE_PATH . '/views/' . $view . '.php';

        if (!is_file($viewPath)) {
            http_response_code(404);
            echo '<h1>404</h1><p>La vista solicitada no existe.</p>';
            exit;
        }

        extract($data, EXTR_SKIP);
        $appConfig = $this->appConfig;
        $databaseConfig = $this->databaseConfig;

        require BASE_PATH . '/views/layouts/header.php';
        require $viewPath;
        require BASE_PATH . '/views/layouts/footer.php';
    }
}
