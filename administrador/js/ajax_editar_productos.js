// Objetos
const $btnDetalles = $('#detallesProducto');
const $mainChange = $('#mainChange');
const $btnNuevoRe = $('#btnNuevoRe');

// Funciones
const metPostJXEditar = (docPedido, pos, editar, id, formDatos) => {
    const $ids = $(".ids");
    const finalId = !editar ? $ids.eq(pos).text() : id;
    const dataToSend = !editar ? { id: encodeURIComponent(finalId) } : formDatos;

    $.ajax({
        url: `./funciones_productos/${docPedido}.php`,
        type: 'POST',
        data: dataToSend,
        processData: !(formDatos instanceof FormData),
        contentType: !(formDatos instanceof FormData) ? 'application/x-www-form-urlencoded' : false,
        dataType: 'text'
    })
        .done(function (mensaje) {
            if (!editar) {
                $mainChange.removeClass('containerTabla');
                $btnNuevoRe.hide();
                $mainChange.html(mensaje);
            } else {
                
                if (mensaje === "success") {
                    window.location.href = "./productos_lista.php";
                } else {
                    const $errcodigo = $('#errcodigo');
                    // Crear elemento de error si no existe
                    if ($errcodigo.find('.error-message').length === 0) {
                        $errcodigo.append(
                            $('<p>').addClass('error-message').css({
                                'color': 'red'
                            })
                        );
                    }
                    // Mostrar mensaje
                    $errcodigo.find('.error-message')
                        .text(mensaje.match(/Error: (.+)/)[1]) // Extrae solo el mensaje
                        .stop().fadeIn(200);
                    // Ocultar después de 5 segundos
                    setTimeout(() => {
                        $errcodigo.find('.error-message').fadeOut(200, function () {
                            $(this).text('');
                        });
                    }, 5000);
                }
            }
        })
        .fail(function (xhr, status, error) {
            console.error("Error en la petición AJAX:", error);
            alert("Error al procesar la solicitud");
        });
};

// Eventos
const ejecutarEditar = (pos) => {
    metPostJXEditar('productos_editar', pos, false, -1);
};

// Manejo de formularios dinámicos
$(document).on('submit', '#formEditarProducto', function (e) {
    e.preventDefault();
    const $form = $(this);
    const formDatos = new FormData(this);
    const id = $('#btnEditVal').val();
    const $ventana = $('#ventana');

    let valido = true;

    $form.find('input, select, textarea').each(function () {
        const $campo = $(this);

        if ($campo.prop('disabled') || $campo.attr('type') === 'hidden' ||
            ['button', 'submit', 'reset', 'file'].includes($campo.attr('type'))) {
            return;
        }

        if ($campo.prop('tagName') === 'SELECT') {
            if ($campo.val() === '') valido = false;
        } else {
            if ($.trim($campo.val()) === '') valido = false;
        }
    });

    // Validación adicional para campos numéricos
    // const costo = parseFloat($('#costo').val());
    // const stock = parseInt($('#stock').val());

    // if (isNaN(costo)) {
    //     valido = false;
    //     alert("El precio debe ser un número válido");
    // }

    // if (isNaN(stock)) {
    //     valido = false;
    //     alert("El stock debe ser un número entero válido");
    // }

    if (valido) {
        metPostJXEditar('productos_actualizar', -1, true, id, formDatos);
    } else {
        $ventana.html("<h2>Error: Faltan campos por llenar o datos inválidos</h2>");
        setTimeout(() => $ventana.empty(), 5000);
    }
});