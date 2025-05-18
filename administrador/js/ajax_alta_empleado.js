 // Objetos
const form = document.getElementById("miFormAlta");
const mainChange = document.getElementById("mainChange");
const correo = document.getElementById("correo");

// jquery

const $mainChan = $("#mainChange");
const $form1 = $("#miFormAlta");


//  Funciones

const validarForm = (formId) => {
  const campos = form.querySelectorAll('input, select, textarea');
  let valido = true;

  campos.forEach(campo => {
    // Ignorar campos disabled, hidden, o de tipo button/submit/reset
    if (campo.disabled || campo.type === 'hidden' ||
      ['button', 'submit', 'reset'].includes(campo.type)) {
      return;
    }

    // Validar según el tipo de campo
    if (campo.type === 'checkbox' || campo.type === 'radio') {
      if (!campo.checked) {
        valido = false;
      }
    } else if (campo.tagName === 'SELECT') {
      if (campo.value === '') {
        valido = false;
      }
    } else {
      if (campo.value.trim() === '') {
        valido = false;
      }
    }
  });

  return valido;
}


// Función para enviar datos via AJAX (convertida a jQuery)
const metPostJX = (docPedido) => {
    const formDatos = new FormData($form1[0]);

    $.ajax({
        url: `./funciones/${docPedido}.php`,
        type: 'POST',
        data: formDatos,
        processData: false,
        contentType: false,
        success: function(mensaje) {
            $mainChan.html(mensaje);

            if (mensaje === "True") {
                window.location.href = "./empleados_lista.php";
            } else {
                setTimeout(() => {
                    $mainChan.empty();
                }, 5000);
            }
        },
        error: function(xhr, status, error) {
            $mainChan.html("<h2>Error en el servidor</h2>")
                .delay(5000)
                .fadeOut(400, function() {
                    $(this).empty().show();
                });
        }
    });
};


// Eventos

miFormAlta.addEventListener("submit", e => {
  e.preventDefault();
  if (validarForm()) {
    metPostJX('empleados_salva');
  } else {
    mainChange.innerHTML = "<h2>Error: Faltan campos por llenar</h2>"
    setTimeout(() => {
      mainChange.innerHTML = "";
    }, 5000);
  }
});

correo.addEventListener("blur", () => {
  var xmlhttp;
  if (window.XMLHttpRequest) {
    xmlhttp = new XMLHttpRequest();
  } else {
    xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
  }

  xmlhttp.onreadystatechange = function () {
    if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
      var mensaje = xmlhttp.responseText;
      mainChange.innerHTML = mensaje;

      setTimeout(() => {
        mainChange.innerHTML = "";
      }, 5000);

    }
  }

  xmlhttp.open("POST", './funciones/valida_correo.php', true);
  xmlhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xmlhttp.send(`correo=${encodeURIComponent(correo.value)}`);
}); 