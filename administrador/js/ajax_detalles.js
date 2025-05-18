// Objetos
const $btnDet = $("#detallesUser");
const $btnChan = $("#mainChange");
const $btnNewRe = $("#btnNuevoRe");

// Funciones
const metPostJX = (docPedido, pos) => {
    const $ids = $(".ids");
    const id = $ids.eq(pos).text();

    $.ajax({
        url: `./funciones/${docPedido}.php`,
        type: 'POST',
        data: { id: encodeURIComponent(id) },
        dataType: 'html',
        success: function(mensaje) {
            // Estilos de la ventana emergente
            $btnChan.removeClass('containerTabla');
            $btnNewRe.hide();
            $btnChan.html(mensaje);
        },
        error: function(xhr, status, error) {
            console.error("Error en la petición AJAX:", error);
        }
    });
};

// Eventos
const ejecutar = (pos) => {
    metPostJX('empleados_detalles', pos);
};