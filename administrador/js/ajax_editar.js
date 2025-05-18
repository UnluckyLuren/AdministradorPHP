// Objetos
const $btnDetalles = $('#detallesUser');
const $mainChange = $('#mainChange');
const $btnNuevoRe = $('#btnNuevoRe');

// Funciones
const metPostJXEditar = (docPedido, pos, editar, id, formDatos) => {
    const $ids = $(".ids");
    const finalId = !editar ? $ids.eq(pos).text() : id;
    const dataToSend = !editar ? { id: encodeURIComponent(finalId) } : formDatos;

    $.ajax({
        url: `./funciones/${docPedido}.php`,
        type: 'POST',
        data: dataToSend,
        processData: !(formDatos instanceof FormData),
        contentType: !(formDatos instanceof FormData) ? 'application/x-www-form-urlencoded' : false,
        dataType: 'text'
    })
    .done(function(mensaje) {
        if (!editar) {
            $mainChange.removeClass('containerTabla');
            $btnNuevoRe.hide();
            $mainChange.html(mensaje);
        } else {
            if (mensaje === "success") {
                window.location.href = "./empleados_lista.php";
            } else {
                const $correo = $('#correo');
                const $errcorreo = $('#errcorreo').empty();
                $errcorreo.append(
                    $('<p>').css('color', 'red').text(`El correo: ${$correo.val()} ya existe`)
                );
                setTimeout(() => $errcorreo.empty(), 5000);
            }
        }
    })
    .fail(function(xhr, status, error) {
        console.error("Error en la petición AJAX:", error);
    });
};

// Eventos
const ejecutarEditar = (pos) => {
    metPostJXEditar('empleados_editar', pos, false, -1);
};

// Manejo de formularios dinámicos
$(document).on('submit', '#formEditarEmpleado', function(e) {
    e.preventDefault();
    const $form = $(this);
    const formDatos = new FormData(this);
    const id = $('#btnEditVal').val();
    const $ventana = $('#ventana');
    
    let valido = true;
    
    $form.find('input, select, textarea').each(function() {
        const $campo = $(this);
        
        if ($campo.prop('disabled') || $campo.attr('type') === 'hidden' || 
            ['button', 'submit', 'reset', 'file', 'password'].includes($campo.attr('type'))) {
            return;
        }

        if ($campo.prop('tagName') === 'SELECT') {
            if ($campo.val() === '') valido = false;
        } else {
            if ($.trim($campo.val()) === '') valido = false;
        }
    });

    if (valido) {
        metPostJXEditar('empleados_actualizar', -1, true, id, formDatos);
    } else {
        $ventana.html("<h2>Error: Faltan campos por llenar</h2>");
        setTimeout(() => $ventana.empty(), 5000);
    }
});

