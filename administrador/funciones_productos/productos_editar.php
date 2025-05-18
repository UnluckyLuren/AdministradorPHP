<?php
require_once "./conecta.php";
$con = conecta();

// Prevención de inyección SQL
$id = $_POST["id"] ?? 0;
$id = intval($id);

// Consulta preparada
$sql = "SELECT * FROM productos WHERE id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $producto = $result->fetch_assoc();
    
    // Validación y ruta de la imagen
    $imagen = !empty($producto["archivo_n"]) ? './archivos/'.$producto["archivo_n"] : '../assets/img/default_product.png';
    
    // Generamos el formulario de edición
    echo '
    <div class="container mt-4">
        <h2 class="mb-4">Editar Producto</h2>
        
        <form class="needs-validation" id="formEditarProducto" enctype="multipart/form-data">
            <input type="hidden" name="id" value="'.$id.'">
            
            <div class="row mb-4">
                <div class="col-md-4 text-center contImg">
                    <img src="'.$imagen.'" alt="Imagen del producto" class="img-thumbnail mb-3 imgEdicion" style="max-width: 200px;">
                    <div class="form-group">
                        <label for="imagen">Cambiar imagen</label>
                        <input type="file" class="form-control-file" id="imagen" name="imagen">
                    </div>
                </div>
                
                <div class="col-md-8">
                    <div class="form-group">
                        <label for="nombre">Nombre del Producto</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" 
                               value="'.htmlspecialchars($producto["nombre"]).'">
                    </div>
                    
                    <div class="form-group" id="errcodigo">
                        <label for="codigo">Código</label>
                        <input type="text" class="form-control" id="codigo" name="codigo" 
                               value="'.htmlspecialchars($producto["codigo"]).'">
                    </div>
                    
                    <div class="form-group">
                        <label for="descripcion">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3">'
                               .htmlspecialchars($producto["descripcion"]).'</textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="costo">Precio</label>
                            <input type="number" step="0.01" class="form-control" id="costo" name="costo" 
                                   value="'.htmlspecialchars($producto["costo"]).'">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="stock">Stock</label>
                            <input type="number" class="form-control" id="stock" name="stock" 
                                   value="'.htmlspecialchars($producto["stock"]).'">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="status">Estado</label>
                            <select class="form-control" id="status" name="status">
                                <option value="1" '.($producto["status"] == 1 ? 'selected' : '').'>Activo</option>
                                <option value="0" '.($producto["status"] == 0 ? 'selected' : '').'>Inactivo</option>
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
    </div>';
    
} else {
    echo '<div class="alert alert-danger">No se encontró el producto</div>';
}

$stmt->close();
$con->close();
?>