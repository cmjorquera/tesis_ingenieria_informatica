document.addEventListener('DOMContentLoaded', function () {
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
