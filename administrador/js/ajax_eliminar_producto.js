// Funciones
const metPostJXElim = (docPedido, pos) => {
    const $ids = $(".ids");
    const id = $ids.eq(pos).text();

    $.ajax({
        url: `./funciones_productos/${docPedido}.php`,
        type: 'POST',
        data: { id: encodeURIComponent(id) },
        dataType: 'text',
        success: function(mensaje) {
            const $misTR = $('.misTR');
            
            if (confirm("¿Seguro de eliminar el usuario?")) {
                $misTR.eq(pos).remove();
                const $numEmpleados = $('#numProductos');
                let textEm = parseInt($numEmpleados.text());
                $numEmpleados.text(textEm - 1);
            }
        },
        error: function(xhr, status, error) {
            console.error("Error en la petición AJAX:", error);
        }
    });
};
// Eventos
const ejecutarEliminar = (pos) => {
    metPostJXElim('elimina_producto', pos);
};