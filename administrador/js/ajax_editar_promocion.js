const ejecutarEditar = (id) => {
  $.ajax({
    url: './funciones_promociones/promociones_editar.php',
    type: 'POST',
    data: { id: id },
    success: function (response) {
      $('#mainChange').removeClass('containerTabla');
      $('#mainChange').html(response);
      $('#btnNuevoRe').hide();
    },
    error: function (xhr, status, error) {
      console.error("Error:", error);
      alert("Error al cargar la edición");
    }
  });
};

$(document).on('submit', '#formEditarPromocion', function (e) {
  e.preventDefault();
  const formData = new FormData(this);

  if (formData.get('nombre').trim() === '') {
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
      .text('Error:  Escribe un nombre') // Extrae solo el mensaje
      .stop().fadeIn(200);
    // Ocultar después de 5 segundos
    setTimeout(() => {
      $errcodigo.find('.error-message').fadeOut(200, function () {
        $(this).text('');
      });
    }, 5000);
    return;
  }

  $.ajax({
    url: './funciones_promociones/promociones_actualizar.php',
    type: 'POST',
    data: formData,
    processData: false,
    contentType: false,
    success: function (response) {
      if (response === "success") {
        window.location.href = "./promociones_lista.php";
      } else {
        alert(response);
      }
    },
    error: function (xhr, status, error) {
      console.error("Error:", error);
      alert("Error al actualizar");
    }
  });
});