<!DOCTYPE html>

    <div class="modal fade" id="modalEditarUsuarios" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formEditarUsuario">
                <input type="hidden" name="id" id="editId">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="nombre" id="editNombre" class="form-control mb-2" required>
                    <input type="email" name="email" id="editEmail" class="form-control mb-2" required>
                    <input type="number" name="rol_id" id="editRolId" class="form-control mb-2" required>
                    <input type="number" name="activo" id="editActivo" class="form-control mb-2" required>
                    <input type="number" name="telefono" id="editTelefono" class="form-control mb-2" required>
                    <input type="hidden" name="accion" id="accion" value="editar">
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