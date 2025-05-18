// Objetos
const $btnDet = $("#detallesPromocion");
const $btnChan = $("#mainChange");
const $btnNewRe = $("#btnNuevoRe");

// Funciones
const metPostJX = (docPedido, pos) => {
    const $ids = $(".ids");
    const id = $ids.eq(pos).text();

    $.ajax({
        url: `./funciones_promociones/${docPedido}.php`,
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
            alert("Ocurrió un error al cargar los detalles de la promoción");
        }
    });
};

// Eventos
const ejecutar = (pos) => {
    metPostJX('promociones_detalles', pos);
};