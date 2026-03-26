document.addEventListener('DOMContentLoaded', function () {
    inicializarMenuDinamico();
    inicializarSidebarSistema();

    var botonSincronizar = document.querySelector('.btn-sincronizar-siae');
    var contenedorResultado = document.getElementById('resultado-sincronizacion');

    if (!botonSincronizar || !contenedorResultado) {
        return;
    }

    botonSincronizar.addEventListener('click', function () {
        contenedorResultado.textContent = 'Consultando SIAE...';

        fetch(window.APP_BASE_URL + '/ajax/sincronizar_siae.php', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
            .then(function (response) {
                return response.json();
            })
            .then(function (data) {
                contenedorResultado.textContent = data.mensaje + ' (codigo: ' + data.codigo + ')';
            })
            .catch(function () {
                contenedorResultado.textContent = 'No fue posible completar la sincronizacion.';
            });
    });
});

function inicializarMenuDinamico() {
    var submenus = document.querySelectorAll('.dynamic-menu .dropdown-submenu > .dropdown-toggle');

    submenus.forEach(function (toggle) {
        toggle.addEventListener('click', function (event) {
            var submenu = toggle.nextElementSibling;

            if (!submenu || !submenu.classList.contains('dropdown-menu')) {
                return;
            }

            event.preventDefault();
            event.stopPropagation();

            var submenuAbierto = submenu.classList.contains('show');
            var contenedorActual = toggle.parentElement ? toggle.parentElement.parentElement : null;

            if (contenedorActual) {
                contenedorActual.querySelectorAll(':scope > .dropdown-submenu > .dropdown-menu.show').forEach(function (menuAbierto) {
                    if (menuAbierto !== submenu) {
                        menuAbierto.classList.remove('show');

                        if (menuAbierto.previousElementSibling) {
                            menuAbierto.previousElementSibling.setAttribute('aria-expanded', 'false');
                        }
                    }
                });
            }

            submenu.classList.toggle('show', !submenuAbierto);
            toggle.setAttribute('aria-expanded', submenuAbierto ? 'false' : 'true');
        });
    });

    document.querySelectorAll('.dynamic-menu .dropdown').forEach(function (dropdown) {
        dropdown.addEventListener('hidden.bs.dropdown', function () {
            dropdown.querySelectorAll('.dropdown-menu.show').forEach(function (submenu) {
                submenu.classList.remove('show');

                if (submenu.previousElementSibling) {
                    submenu.previousElementSibling.setAttribute('aria-expanded', 'false');
                }
            });
        });
    });
}

function inicializarSidebarSistema() {
    var toggle = document.querySelector('[data-sidebar-toggle="true"]');
    var sidebar = document.querySelector('.sidebar-system');
    var body = document.body;
    var storageKey = 'tesis_sidebar_collapsed';

    if (!toggle || !sidebar || !body) {
        return;
    }

    var aplicarEstado = function () {
        var isMobile = window.matchMedia('(max-width: 991.98px)').matches;
        var shouldCollapse = !isMobile && window.localStorage.getItem(storageKey) === '1';

        body.classList.toggle('sidebar-collapsed', shouldCollapse);

        if (isMobile) {
            sidebar.classList.remove('is-visible');
        }
    };

    toggle.addEventListener('click', function () {
        var isMobile = window.matchMedia('(max-width: 991.98px)').matches;

        if (isMobile) {
            sidebar.classList.toggle('is-visible');
            return;
        }

        var collapsed = !body.classList.contains('sidebar-collapsed');
        body.classList.toggle('sidebar-collapsed', collapsed);
        window.localStorage.setItem(storageKey, collapsed ? '1' : '0');
    });

    window.addEventListener('resize', aplicarEstado);
    aplicarEstado();
}
