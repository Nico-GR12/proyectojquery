<!DOCTYPE html>

<div class="modal fade" id="modalAgregarProducto" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formAgregarProducto" method="POST" enctype="multipart/form-data">
                <!--begin::Body-->
                <div class="modal-header">
                    <h5 class="modal-title">Agregar Producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-header">
                    <div class="card-body">
                        <div class="input-group mb-3">
                            <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Nombre" />
                        </div>
                        <div class="input-group mb-3">
                            <input type="text" id="descripcion" name="descripcion" class="form-control" placeholder="Descripcion" />
                        </div>
                        <div class="input-group mb-3">
                            <input type="number" id="precio" name="precio" class="form-control" placeholder="Precio" />
                        </div>
                        <div class="input-group mb-3">
                            <input type="number" id="stock" name="stock" class="form-control" placeholder="Stock" />
                        </div>
                        <div class="input-group mb-3">
                            <select name="categoria" id="categoria" class="form-control">
                                <option value="">Categoría</option>
                                <?php
                                    include_once("../config/conexion.php");
                                    $sql = "SELECT id, nombre FROM categorias ORDER BY nombre ASC";
                                    $result = $conn->query($sql);
                                    while($row = $result->fetch_assoc()) {
                                        echo "<option value='".$row['id']."'>".$row['nombre']."</option>";
                                    };
                                ?>
                            </select>
                        </div>
                        <div class="foto ">
                            <label for="foto">Foto</label>
                            <div class="prevPhoto">
                                <span class="delPhoto notBlock">X</span>
                                <label for="foto"></label>
                            </div>
                            <div class="upimg">
                                <input type="file" name="foto" id="foto">
                            </div>
                            <div id="form_alert"></div>
                        </div>
                        <div class="col-12 m-3 text-center">
                            <input type="submit" id="btnAgregarProducto" name="btnAgregarProducto" class="btn btn-primary col-6" value="Agregar" />
                            <input type="hidden" name="accion" id="accion" value="agregar">
                        </div>
                    </div>
                        
                </div>
        </div>
                <!--end::Footer-->
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditarProducto" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formEditarProducto">
                <input type="hidden" name="id" id="editId">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="nombre" id="editNombre" class="form-control mb-2" required>
                    <input type="text" name="descripcion" id="editDescripcion" class="form-control mb-2" required>
                    <input type="number" name="precio" id="editPrecio" class="form-control mb-2" required>
                    <input type="number" name="stock" id="editStock" class="form-control mb-2" required>
                    <input type="hidden" name="accion" id="accion" value="editarProducto">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                </div>
                </form>
            </div>
        </div>
  </div>

</body>
    
</html>