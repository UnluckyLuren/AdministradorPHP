// Objetos
const $formularioRegistro = $("#formularioRegistro");
const $formularioIniciar = $("#formularioIniciar");
const $mainChange = $("#mainChange");
const $subInput = $("#subInput");
const $subInputRe = $("#subInputRe");

// Funciones
const redireccion = () => {
    window.location.href = "../../administrador/bienvenida.php";
};

const metPostJX = (docPedido, val) => {
    // Obtener los datos del formulario
    const formData = val ? new FormData($formularioIniciar[0]) : new FormData($formularioRegistro[0]);

    $.ajax({
        url: `../../administrador/funciones/${docPedido}.php`,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(mensaje) {
            // Estilos de la ventana emergente
            $mainChange.css("display", "block").html(mensaje);

            const h2Elem = $mainChange.find('h2');

            if (h2Elem.length === 0) {
                redireccion();
            }

            setTimeout(() => {
                $mainChange.css("opacity", 0);
                setTimeout(() => {
                    $mainChange.html("").css({
                        "opacity": 1,
                        "display": "none"
                    });
                }, 1000);
            }, 5000);
        },
        error: function(xhr, status, error) {
            console.error("Error en la petición AJAX:", error);
        }
    });
};

// Eventos
$formularioIniciar.on("submit", e => {
    e.preventDefault();
});

$formularioRegistro.on("submit", e => {
    e.preventDefault();
});

$subInput.on("click", () => {
    let valido = true;
    
    $formularioIniciar.find('input, select, textarea').each(function() {
        const $campo = $(this);
        
        // Ignorar campos disabled, hidden, o de tipo button/submit/reset/file
        if ($campo.prop('disabled') || $campo.attr('type') === 'hidden' ||
            ['button', 'submit', 'reset', 'file', 'password'].includes($campo.attr('type'))) {
            return;
        }

        if ($.trim($campo.val()) === '') {
            valido = false;
        }
    });

    
    metPostJX('code_login', true);
});

$subInputRe.on("click", () => {
    metPostJX('code_registrarse', false);
});