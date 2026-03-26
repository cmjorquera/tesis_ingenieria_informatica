<?php

declare(strict_types=1);

if (!function_exists('obtener_id_usuario_sesion')) {
    function obtener_id_usuario_sesion(): ?int
    {
        $sessionKeys = [
            'id_usuario',
            'usuario_id',
            'user_id',
        ];

        foreach ($sessionKeys as $key) {
            if (isset($_SESSION[$key]) && is_numeric($_SESSION[$key])) {
                return (int) $_SESSION[$key];
            }
        }

        $nestedPaths = [
            ['usuario', 'id_usuario'],
            ['usuario', 'usuario_id'],
            ['auth', 'id_usuario'],
            ['auth', 'usuario_id'],
            ['user', 'id_usuario'],
            ['user', 'id'],
        ];

        foreach ($nestedPaths as $path) {
            $value = $_SESSION;

            foreach ($path as $segment) {
                if (!is_array($value) || !array_key_exists($segment, $value)) {
                    $value = null;
                    break;
                }

                $value = $value[$segment];
            }

            if (is_numeric($value)) {
                return (int) $value;
            }
        }

        return null;
    }
}

if (!function_exists('obtener_nombre_usuario_sesion')) {
    function obtener_nombre_usuario_sesion(): string
    {
        $sources = [
            $_SESSION['nombre'] ?? null,
            $_SESSION['usuario']['nombre'] ?? null,
            $_SESSION['auth']['nombre'] ?? null,
            $_SESSION['user']['nombre'] ?? null,
        ];

        foreach ($sources as $value) {
            if (is_string($value) && trim($value) !== '') {
                return trim($value);
            }
        }

        return 'Usuario';
    }
}

if (!function_exists('obtener_perfiles_usuario')) {
    function obtener_perfiles_usuario(int $idUsuario, array $databaseConfig = []): array
    {
        $connection = menu_dinamico_crear_conexion($databaseConfig);

        if (!$connection instanceof PDO) {
            return [];
        }

        $sql = "
            SELECT DISTINCT
                p.id_perfil,
                p.nombre_perfil,
                p.descripcion,
                p.estado
            FROM usuario_perfil up
            INNER JOIN perfiles p
                ON p.id_perfil = up.id_perfil
            WHERE up.id_usuario = :id_usuario
              AND (p.estado = 1 OR p.estado = '1' OR p.estado = 'activo' OR p.estado = 'ACTIVO')
            ORDER BY p.nombre_perfil ASC
        ";

        $statement = $connection->prepare($sql);
        $statement->execute([
            'id_usuario' => $idUsuario,
        ]);

        return $statement->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
}

if (!function_exists('obtener_menus_permitidos_por_usuario')) {
    function obtener_menus_permitidos_por_usuario(int $idUsuario, array $databaseConfig = []): array
    {
        $connection = menu_dinamico_crear_conexion($databaseConfig);

        if (!$connection instanceof PDO) {
            return [];
        }

        $sql = "
            SELECT
                m.id_menu,
                m.nombre,
                m.url,
                m.icono,
                m.id_padre,
                m.orden,
                m.activo,
                m.visible,
                m.fecha_creacion,
                m.fecha_actualizacion,
                MAX(mp.ver) AS puede_ver,
                MAX(mp.crear) AS puede_crear,
                MAX(mp.editar) AS puede_editar,
                MAX(mp.eliminar) AS puede_eliminar
            FROM usuario_perfil up
            INNER JOIN menu_perfil mp
                ON mp.id_perfil = up.id_perfil
            INNER JOIN menus m
                ON m.id_menu = mp.id_menu
            WHERE up.id_usuario = :id_usuario
              AND mp.ver = 1
              AND m.activo = 1
              AND m.visible = 1
            GROUP BY
                m.id_menu,
                m.nombre,
                m.url,
                m.icono,
                m.id_padre,
                m.orden,
                m.activo,
                m.visible,
                m.fecha_creacion,
                m.fecha_actualizacion
            ORDER BY
                COALESCE(m.id_padre, 0) ASC,
                COALESCE(m.orden, 9999) ASC,
                m.nombre ASC
        ";

        $statement = $connection->prepare($sql);
        $statement->execute([
            'id_usuario' => $idUsuario,
        ]);

        $rows = $statement->fetchAll(PDO::FETCH_ASSOC) ?: [];

        return array_map(static function (array $row): array {
            return [
                'id_menu' => (int) ($row['id_menu'] ?? 0),
                'nombre' => trim((string) ($row['nombre'] ?? 'Sin nombre')),
                'url' => menu_dinamico_resolver_url((string) ($row['url'] ?? '')),
                'icono' => menu_dinamico_normalizar_icono((string) ($row['icono'] ?? '')),
                'id_padre' => isset($row['id_padre']) && $row['id_padre'] !== '' ? (int) $row['id_padre'] : null,
                'orden' => isset($row['orden']) ? (int) $row['orden'] : 9999,
                'activo' => (int) ($row['activo'] ?? 0),
                'visible' => (int) ($row['visible'] ?? 0),
                'puede_ver' => (int) ($row['puede_ver'] ?? 0),
                'puede_crear' => (int) ($row['puede_crear'] ?? 0),
                'puede_editar' => (int) ($row['puede_editar'] ?? 0),
                'puede_eliminar' => (int) ($row['puede_eliminar'] ?? 0),
            ];
        }, $rows);
    }
}

if (!function_exists('construir_arbol_menus')) {
    function construir_arbol_menus(array $menus): array
    {
        if ($menus === []) {
            return [];
        }

        $indexed = [];

        foreach ($menus as $menu) {
            $idMenu = (int) ($menu['id_menu'] ?? 0);

            if ($idMenu <= 0) {
                continue;
            }

            $indexed[$idMenu] = $menu + [
                'children' => [],
                '_active' => false,
                '_open' => false,
                '_normalized_url' => menu_dinamico_normalizar_url((string) ($menu['url'] ?? '')),
            ];
        }

        $tree = [];

        foreach ($indexed as $idMenu => $menu) {
            $idPadre = $menu['id_padre'] ?? null;

            if ($idPadre !== null && isset($indexed[(int) $idPadre])) {
                $indexed[(int) $idPadre]['children'][] = &$indexed[$idMenu];
                continue;
            }

            $tree[] = &$indexed[$idMenu];
        }

        menu_dinamico_ordenar_arbol($tree);

        $currentUrl = menu_dinamico_obtener_url_actual();

        foreach ($tree as &$node) {
            menu_dinamico_marcar_activo($node, $currentUrl);
        }
        unset($node);

        return $tree;
    }
}

if (!function_exists('obtener_menu_base_sidebar')) {
    function obtener_menu_base_sidebar(): array
    {
        return construir_arbol_menus([
            ['id_menu' => 1, 'nombre' => 'Principal', 'url' => '', 'icono' => '', 'id_padre' => null, 'orden' => 1],
            ['id_menu' => 2, 'nombre' => 'Dashboard', 'url' => 'principal.php?modulo=home&accion=index', 'icono' => 'bi-grid-1x2', 'id_padre' => 1, 'orden' => 1],
            ['id_menu' => 3, 'nombre' => 'Alumnos', 'url' => 'principal.php?modulo=alumnos&accion=listado', 'icono' => 'bi-people', 'id_padre' => 1, 'orden' => 2],
            ['id_menu' => 4, 'nombre' => 'Matriculas', 'url' => 'principal.php?modulo=matriculas&accion=dashboard', 'icono' => 'bi-journal-check', 'id_padre' => 1, 'orden' => 3],
            ['id_menu' => 5, 'nombre' => 'Reportes', 'url' => 'principal.php?modulo=reportes&accion=index', 'icono' => 'bi-bar-chart', 'id_padre' => 1, 'orden' => 4],
            ['id_menu' => 6, 'nombre' => 'Modulos futuros', 'url' => '', 'icono' => '', 'id_padre' => null, 'orden' => 2],
            ['id_menu' => 7, 'nombre' => 'Alumnos en riesgo', 'url' => '#', 'icono' => 'bi-exclamation-triangle', 'id_padre' => 6, 'orden' => 1],
            ['id_menu' => 8, 'nombre' => 'Bullying', 'url' => '#', 'icono' => 'bi-shield-check', 'id_padre' => 6, 'orden' => 2],
            ['id_menu' => 9, 'nombre' => 'Asistencia critica', 'url' => '#', 'icono' => 'bi-calendar2-check', 'id_padre' => 6, 'orden' => 3],
            ['id_menu' => 10, 'nombre' => 'Morosidad', 'url' => '#', 'icono' => 'bi-cash-stack', 'id_padre' => 6, 'orden' => 4],
            ['id_menu' => 11, 'nombre' => 'Analisis demografico', 'url' => 'info_registro_civil.php', 'icono' => 'bi-diagram-3', 'id_padre' => 6, 'orden' => 5],
            ['id_menu' => 12, 'nombre' => 'Alumnos por colegio', 'url' => 'alumnos_por_colegio.php', 'icono' => 'bi-buildings', 'id_padre' => 6, 'orden' => 6],
        ]);
    }
}

if (!function_exists('menu_dinamico_entry_script')) {
    function menu_dinamico_entry_script(): string
    {
        return '/principal.php';
    }
}

if (!function_exists('renderizar_html_menu')) {
    function renderizar_html_menu(array $menuTree, array $options = []): string
    {
        if ($menuTree === []) {
            return '';
        }

        $html = '';
        $groupedNodes = [];
        $ungroupedNodes = [];

        foreach ($menuTree as $node) {
            if (menu_dinamico_es_grupo($node)) {
                $groupedNodes[] = $node;
                continue;
            }

            $ungroupedNodes[] = $node;
        }

        foreach ($groupedNodes as $group) {
            $html .= '<div class="sidebar-group">';
            $html .= '<span class="sidebar-group-label">' . e($group['nombre']) . '</span>';
            $html .= '<ul class="sidebar-nav dynamic-menu sidebar-nav-level-0">';
            $html .= menu_dinamico_renderizar_items($group['children'] ?? [], 1);
            $html .= '</ul>';
            $html .= '</div>';
        }

        if ($ungroupedNodes !== []) {
            $defaultLabel = $options['default_group_label'] ?? 'Menu';
            $html .= '<div class="sidebar-group">';
            $html .= '<span class="sidebar-group-label">' . e((string) $defaultLabel) . '</span>';
            $html .= '<ul class="sidebar-nav dynamic-menu sidebar-nav-level-0">';
            $html .= menu_dinamico_renderizar_items($ungroupedNodes, 0);
            $html .= '</ul>';
            $html .= '</div>';
        }

        return $html;
    }
}

if (!function_exists('menu_dinamico_crear_conexion')) {
    function menu_dinamico_crear_conexion(array $databaseConfig = []): ?PDO
    {
        $config = $databaseConfig ?: (defined('BASE_PATH') && is_file(BASE_PATH . '/config/database.php')
            ? require BASE_PATH . '/config/database.php'
            : []);

        if ($config === []) {
            return null;
        }

        try {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $config['host'] ?? 'localhost',
                $config['port'] ?? '3306',
                $config['database'] ?? '',
                $config['charset'] ?? 'utf8mb4'
            );

            return new PDO(
                $dsn,
                (string) ($config['username'] ?? ''),
                (string) ($config['password'] ?? ''),
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (Throwable $exception) {
            return null;
        }
    }
}

if (!function_exists('menu_dinamico_ordenar_arbol')) {
    function menu_dinamico_ordenar_arbol(array &$nodes): void
    {
        usort($nodes, static function (array $left, array $right): int {
            $leftIsLogout = (int) ($left['id_menu'] ?? 0) === 71;
            $rightIsLogout = (int) ($right['id_menu'] ?? 0) === 71;

            if ($leftIsLogout && !$rightIsLogout) {
                return 1;
            }

            if (!$leftIsLogout && $rightIsLogout) {
                return -1;
            }

            $orderCompare = ($left['orden'] ?? 9999) <=> ($right['orden'] ?? 9999);

            if ($orderCompare !== 0) {
                return $orderCompare;
            }

            return strcmp((string) ($left['nombre'] ?? ''), (string) ($right['nombre'] ?? ''));
        });

        foreach ($nodes as &$node) {
            if (!empty($node['children'])) {
                menu_dinamico_ordenar_arbol($node['children']);
            }
        }
        unset($node);
    }
}

if (!function_exists('menu_dinamico_obtener_url_actual')) {
    function menu_dinamico_obtener_url_actual(): string
    {
        $requestUri = (string) ($_SERVER['REQUEST_URI'] ?? '');

        if ($requestUri === '') {
            $scriptName = (string) ($_SERVER['SCRIPT_NAME'] ?? '');
            $queryString = (string) ($_SERVER['QUERY_STRING'] ?? '');
            $requestUri = $scriptName . ($queryString !== '' ? '?' . $queryString : '');
        }

        return menu_dinamico_normalizar_url($requestUri);
    }
}

if (!function_exists('menu_dinamico_normalizar_url')) {
    function menu_dinamico_normalizar_url(string $url): string
    {
        $url = trim($url);

        if ($url === '' || $url === '#') {
            return '';
        }

        $parts = parse_url($url);

        if ($parts === false) {
            return '';
        }

        $path = str_replace('\\', '/', (string) ($parts['path'] ?? ''));
        $baseUrl = str_replace('\\', '/', (string) (defined('BASE_URL') ? BASE_URL : ''));

        if ($baseUrl !== '' && str_starts_with($path, $baseUrl)) {
            $path = substr($path, strlen($baseUrl));
        }

        $path = '/' . ltrim($path, '/');
        $path = preg_replace('#/+#', '/', $path) ?: '/';

        $query = [];
        parse_str((string) ($parts['query'] ?? ''), $query);
        ksort($query);
        $queryString = http_build_query($query);

        return $path . ($queryString !== '' ? '?' . $queryString : '');
    }
}

if (!function_exists('menu_dinamico_resolver_url')) {
    function menu_dinamico_resolver_url(string $url): string
    {
        $url = trim($url);

        if ($url === '' || $url === '#') {
            return '';
        }

        if (preg_match('#^(https?:)?//#i', $url) === 1) {
            return $url;
        }

        if ($url[0] === '?') {
            return (defined('BASE_URL') ? BASE_URL : '') . menu_dinamico_entry_script() . $url;
        }

        if ($url[0] === '/') {
            $baseUrl = defined('BASE_URL') ? BASE_URL : '';

            return $baseUrl !== '' && !str_starts_with($url, $baseUrl)
                ? $baseUrl . $url
                : $url;
        }

        if (str_starts_with($url, 'index.php?')) {
            $url = 'principal.php?' . substr($url, strlen('index.php?'));
        }

        return rtrim((string) (defined('BASE_URL') ? BASE_URL : ''), '/') . '/' . ltrim($url, '/');
    }
}

if (!function_exists('menu_dinamico_normalizar_icono')) {
    function menu_dinamico_normalizar_icono(string $icon): string
    {
        $icon = trim($icon);

        if ($icon === '') {
            return '';
        }

        if (str_starts_with($icon, 'bi ')) {
            return $icon;
        }

        if (str_starts_with($icon, 'bi-')) {
            return 'bi ' . $icon;
        }

        return $icon;
    }
}

if (!function_exists('menu_dinamico_coincide_url')) {
    function menu_dinamico_coincide_url(string $menuUrl, string $currentUrl): bool
    {
        if ($menuUrl === '' || $currentUrl === '') {
            return false;
        }

        if ($menuUrl === $currentUrl) {
            return true;
        }

        $menuParts = parse_url($menuUrl);
        $currentParts = parse_url($currentUrl);

        $menuPath = (string) ($menuParts['path'] ?? '');
        $currentPath = (string) ($currentParts['path'] ?? '');
        $menuQuery = (string) ($menuParts['query'] ?? '');
        $currentQuery = (string) ($currentParts['query'] ?? '');

        return $menuPath !== '' && $menuPath === $currentPath && $menuQuery === '' && $currentQuery === '';
    }
}

if (!function_exists('menu_dinamico_marcar_activo')) {
    function menu_dinamico_marcar_activo(array &$node, string $currentUrl): bool
    {
        $isActive = menu_dinamico_coincide_url((string) ($node['_normalized_url'] ?? ''), $currentUrl);
        $hasActiveDescendant = false;

        foreach ($node['children'] as &$child) {
            if (menu_dinamico_marcar_activo($child, $currentUrl)) {
                $hasActiveDescendant = true;
            }
        }
        unset($child);

        $node['_active'] = $isActive;
        $node['_open'] = $isActive || $hasActiveDescendant;

        return $node['_open'];
    }
}

if (!function_exists('menu_dinamico_es_grupo')) {
    function menu_dinamico_es_grupo(array $node): bool
    {
        return empty($node['url']) && empty($node['icono']) && !empty($node['children']);
    }
}

if (!function_exists('menu_dinamico_renderizar_items')) {
    function menu_dinamico_renderizar_items(array $items, int $level = 0): string
    {
        $html = '';

        foreach ($items as $item) {
            $html .= menu_dinamico_renderizar_item($item, $level);
        }

        return $html;
    }
}

if (!function_exists('menu_dinamico_renderizar_item')) {
    function menu_dinamico_renderizar_item(array $item, int $level = 0): string
    {
        $children = $item['children'] ?? [];
        $hasChildren = $children !== [];
        $isActive = !empty($item['_active']);
        $isOpen = !empty($item['_open']);
        $url = (string) ($item['url'] ?? '');
        $icon = (string) ($item['icono'] ?? '');
        $label = e((string) ($item['nombre'] ?? 'Menu'));
        $collapseId = 'menu-collapse-' . (int) ($item['id_menu'] ?? 0);
        $itemClasses = 'sidebar-nav-item';

        if ($hasChildren) {
            $itemClasses .= ' sidebar-nav-item-tree';
        }

        $html = '<li class="' . $itemClasses . '">';

        if ($hasChildren) {
            $html .= '<div class="sidebar-link-row">';

            if ($url !== '') {
                $html .= '<a href="' . e($url) . '" class="sidebar-link' . ($isActive ? ' active' : '') . '" title="' . $label . '">';
                $html .= menu_dinamico_renderizar_contenido_enlace($icon, $label);
                $html .= '</a>';
            } else {
                $html .= '<button class="sidebar-link sidebar-link-button' . ($isOpen ? ' active' : '') . '" type="button" data-bs-toggle="collapse" data-bs-target="#' . $collapseId . '" aria-expanded="' . ($isOpen ? 'true' : 'false') . '" aria-controls="' . $collapseId . '" title="' . $label . '">';
                $html .= menu_dinamico_renderizar_contenido_enlace($icon, $label, true, $isOpen);
                $html .= '</button>';
            }

            if ($url !== '') {
                $html .= '<button class="sidebar-link-toggle' . ($isOpen ? '' : ' collapsed') . '" type="button" data-bs-toggle="collapse" data-bs-target="#' . $collapseId . '" aria-expanded="' . ($isOpen ? 'true' : 'false') . '" aria-controls="' . $collapseId . '">';
                $html .= '<i class="bi bi-chevron-down"></i>';
                $html .= '</button>';
            }

            $html .= '</div>';
            $html .= '<div id="' . $collapseId . '" class="sidebar-submenu collapse' . ($isOpen ? ' show' : '') . '">';
            $html .= '<ul class="sidebar-nav sidebar-nav-sublevel sidebar-nav-level-' . ($level + 1) . '">';
            $html .= menu_dinamico_renderizar_items($children, $level + 1);
            $html .= '</ul>';
            $html .= '</div>';
            $html .= '</li>';

            return $html;
        }

        $finalUrl = $url !== '' ? $url : '#';
        $html .= '<a href="' . e($finalUrl) . '" class="sidebar-link' . ($isActive ? ' active' : '') . '" title="' . $label . '"' . ($isActive ? ' aria-current="page"' : '') . '>';
        $html .= menu_dinamico_renderizar_contenido_enlace($icon, $label);
        $html .= '</a>';
        $html .= '</li>';

        return $html;
    }
}

if (!function_exists('menu_dinamico_renderizar_contenido_enlace')) {
    function menu_dinamico_renderizar_contenido_enlace(string $icon, string $label, bool $withCaret = false, bool $isOpen = false): string
    {
        $html = '';

        if ($icon !== '') {
            $html .= '<i class="' . e($icon) . '"></i>';
        } else {
            $html .= '<i class="bi bi-circle"></i>';
        }

        $html .= '<span>' . $label . '</span>';

        if ($withCaret) {
            $html .= '<span class="sidebar-link-caret' . ($isOpen ? ' is-open' : '') . '"><i class="bi bi-chevron-down"></i></span>';
        }

        return $html;
    }
}
