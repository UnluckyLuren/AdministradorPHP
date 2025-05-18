const ejecutarEliminar = (id) => {
  if (confirm("¿Seguro que deseas eliminar esta promoción?")) {
    $.ajax({
      url: './funciones_promociones/promociones_elimina.php',
      type: 'POST',
      data: { id: id },
      success: function() {
        // Actualizar contador
        const count = parseInt($('#numPromociones').text());
        $('#numPromociones').text(count - 1);
        // Eliminar fila
        $(`tr:has(td.ids:contains(${id}))`).remove();
      },
      error: function(xhr, status, error) {
        console.error("Error:", error);
        alert("Error al eliminar");
      }
    });
  }
};