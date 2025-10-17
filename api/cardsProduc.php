<?php
require_once("../config/conexion.php");

// Consulta para obtener productos con información de categoría
$sql = "SELECT p.*, c.nombre as categoria_nombre 
        FROM productos p 
        LEFT JOIN categorias c ON p.categoria_id = c.id 
        ORDER BY p.id DESC";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($producto = $result->fetch_assoc()) {
        $imagen = !empty($producto['imagen']) ? '../assets/img/uploads/' . $producto['imagen'] : '../assets/img/uploads/img_producto.png';
        $precio = number_format($producto['precio'], 2);
        ?>
        
        <div class="col-md-4 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm">

                <img src="<?php echo $imagen; ?>" 
                        class="card-img-top" 
                        alt="<?php echo htmlspecialchars($producto['nombre']); ?>"
                        style="height: 200px; object-fit: cover;">
                
                <div class="card-body d-flex flex-column">

                    <h5 class="card-title"><?php echo htmlspecialchars($producto['nombre']); ?></h5>
                    

                    <p class="card-text flex-grow-1"><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                    

                    <p class="card-text">
                        <small class="text-muted">Categoría: <?php echo htmlspecialchars($producto['categoria_nombre']); ?></small>
                    </p>
                    

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="h5 text-success mb-0">$<?php echo $precio; ?></span>
                        <span class="badge bg-<?php echo ($producto['stock'] > 0) ? 'success' : 'danger'; ?>">
                            Stock: <?php echo $producto['stock']; ?>
                        </span>
                    </div>
                </div>
                
                <div class="card-footer bg-transparent">
                    <div class="btn-group w-100" role="group">
                        <button class="btn btn-outline-primary btn-sm btnEditarProducto" 
                                data-id="<?php echo $producto['id']; ?>"
                                data-nombre="<?php echo htmlspecialchars($producto['nombre']); ?>"
                                data-descripcion="<?php echo htmlspecialchars($producto['descripcion']); ?>"
                                data-precio="<?php echo $producto['precio']; ?>"
                                data-stock="<?php echo $producto['stock']; ?>"><i class='bi bi-pencil'></i></button>
                        <button type="button" class="btn btn-outline-danger btn-sm btnEliminarProducto" 
                                data-id="<?php echo $producto['id']; ?>"
                                data-nombre="<?php echo htmlspecialchars($producto['nombre']); ?>"><i class='bi bi-trash'></i></button>
                    </div>
                </div>
            </div>
        </div>
        
        <?php
    }
} else {
    echo '<div class="col-12 text-center py-5">
            <div class="alert alert-info">
                <h4>No hay productos registrados</h4>
                <p class="mb-0">Agrega tu primer producto haciendo clic en el botón "Agregar Producto"</p>
            </div>
          </div>';
}
?>