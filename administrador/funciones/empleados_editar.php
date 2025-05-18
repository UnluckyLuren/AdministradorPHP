<?php
require_once "./conecta.php";
$con = conecta();

// Prevención de inyección SQL
$id = $_POST["id"] ?? 0;
$id = intval($id);

// Consulta preparada
$sql = "SELECT * FROM empleados WHERE id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $empleado = $result->fetch_assoc();
    
    // Validación y ruta de la foto
    $foto = !empty($empleado["archivo_nombre"]) ? './archivos/'.$empleado["archivo_nombre"] : '../assets/img/2.png';
    
    // Generamos el formulario de edición
    echo '
    <div class="container mt-4">
        <h2 class="mb-4">Editar Empleado</h2>
        
        <form  class="needs-validation" id="formEditarEmpleado" enctype="multipart/form-data">
            <input type="hidden" name="id" value="'.$id.'">
            
            <div class="row mb-4">
                <div class="col-md-4 text-center contImg">
                    <img src="'.$foto.'" alt="Foto de perfil" class="img-thumbnail mb-3 imgEdicion" style="max-width: 200px;">
                    <div class="form-group">
                        <label for="foto">Cambiar foto</label>
                        <input type="file" class="form-control-file" id="foto" name="foto">
                    </div>
                </div>
                
                <div class="col-md-8">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="nombre">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" 
                                   value="'.htmlspecialchars($empleado["nombre"]).'">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="apellidos">Apellidos</label>
                            <input type="text" class="form-control" id="apellidos" name="apellidos" 
                                   value="'.htmlspecialchars($empleado["apellidos"]).'">
                        </div>
                    </div>
                    
                    <div class="form-group" id="errcorreo">
                        <label for="correo">Correo electrónico</label>
                        <input type="email" class="form-control" id="correo" name="correo" 
                               value="'.htmlspecialchars($empleado["correo"]).'">
                    </div>
                    
                    <div class="form-group">
                        <label for="pass">Contraseña</label>
                        <input type="password" class="form-control" id="pass" name="pass">
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="rol">Rol</label>
                            <select class="form-control" id="rol" name="rol">
                                <option value="1" '.($empleado["rol"] == 1 ? 'selected' : '').'>Gerente</option>
                                <option value="2" '.($empleado["rol"] == 2 ? 'selected' : '').'>Ejecutivo</option>
                                <option value="3" '.($empleado["rol"] == 3 ? 'selected' : '').'>Usuario</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="status">Status</label>
                            <select class="form-control" id="status" name="eliminado">
                                <option value="0" '.($empleado["eliminado"] == 0 ? 'selected' : '').'>Activo</option>
                                <option value="1" '.($empleado["eliminado"] == 1 ? 'selected' : '').'>Inactivo</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="form-group text-right btns">
                <button type="button" class="btn btn-secondary mr-2" onclick="location.reload()">Regresar</button>
                <button type="submit" class="btn btn-primary" value="'.$id.'" id="btnEditVal">Guardar Cambios</button>
            </div>
        </form>
    </div> 
    
      ';
    
} else {
    echo '<div class="alert alert-danger">No se encontró el empleado</div>';
}

$stmt->close();
$con->close();
?>