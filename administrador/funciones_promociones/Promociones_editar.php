<?php
require_once "./conecta.php";
$con = conecta();

$id = intval($_POST["id"] ?? 0);
$sql = "SELECT * FROM promociones WHERE id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $promocion = $result->fetch_assoc();
    $imagen = !empty($promocion["archivo"]) ? './archivos/'.$promocion["archivo"] : '../assets/img/default_promo.png';
    
    echo '
    <div class="container mt-4">
        <h2 class="mb-4">Editar Promoción</h2>
        
        <form class="needs-validation" id="formEditarPromocion" enctype="multipart/form-data">
            <input type="hidden" name="id" value="'.$id.'">
            
            <div class="row mb-4">
                <div class="col-md-4 text-center contImg">
                    <img src="'.$imagen.'" alt="Imagen de promoción" class="img-thumbnail mb-3 imgEdicion" style="max-width: 200px;">
                    <div class="form-group">
                        <label for="archivo">Cambiar imagen</label>
                        <input type="file" class="form-control-file" id="archivo" name="archivo">
                    </div>
                </div>
                
                <div class="col-md-8">
                    <div class="form-group" id="errcodigo">
                        <label for="nombre">Nombre de la Promoción</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" 
                               value="'.htmlspecialchars($promocion["nombre"]).'">
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Estado</label>
                        <select class="form-control" id="status" name="status">
                            <option value="1" '.($promocion["eliminado"] == 0 ? 'selected' : '').'>Activo</option>
                            <option value="0" '.($promocion["eliminado"] == 1 ? 'selected' : '').'>Inactivo</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="form-group text-right btns">
                <button type="button" class="btn btn-secondary mr-2" onclick="location.reload()">Regresar</button>
                <button type="submit" class="btn btn-primary" value="'.$id.'" id="btnEditVal">Guardar Cambios</button>
            </div>
        </form>
    </div>';
} else {
    echo '<div class="alert alert-danger">Promoción no encontrada</div>';
}

$stmt->close();
$con->close();
?>