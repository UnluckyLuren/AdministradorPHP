const form = document.getElementById("miFormAlta");
const mainChange = document.getElementById("mainChange");

// Funciones
const validarForm = () => {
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


form.addEventListener("submit", e => {
  e.preventDefault();
  
  if (form.nombre.value.trim() === '') {
    mainChange.innerHTML = "<h2>Error: El nombre es requerido</h2>";
    setTimeout(() => mainChange.innerHTML = "", 5000);
    return;
  } else if(!validarForm()) {
    mainChange.innerHTML = "<h2>Error: La imagen es requerida</h2>";
    setTimeout(() => mainChange.innerHTML = "", 5000);
    return;
  }

  const formData = new FormData(form);
  fetch('./funciones_promociones/promociones_salva.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.text())
  .then(result => {
    if (result === "True") {
      window.location.href = "./promociones_lista.php";
    } else {
      mainChange.innerHTML = "<h2>"+result+"</h2>";
      setTimeout(() => mainChange.innerHTML = "", 5000);
    }
  })
  .catch(error => {
    mainChange.innerHTML = "<h2>Error en el servidor</h2>";
    setTimeout(() => mainChange.innerHTML = "", 5000);
  });
});