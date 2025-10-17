
$(document).ready(function(){
    $("#formAgregarProducto").submit(function(e) {
        e.preventDefault();
        
        let formData = new FormData(this);
        $.ajax({
            url: '../api/productos.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(res) {
                if(res === "error"){
                    Swal.fire({
                        title: "Advertencia - No se pudo agregar",
                        icon: "warning",
                        draggable: true
                    });
                }else if(res === 'exito'){
                    Swal.fire({
                        title: "Muy bien - Producto agregado",
                        icon: "success",
                        draggable: true
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        title: "Error",
                        text: "Error al agregar: " + res,
                        icon: "error",
                        draggable: true
                    }); 

                }
            }
        }).fail(function() {
            Swal.fire({
                title: "Error de conexión",
                text: "No se pudo conectar al servidor",
                icon: "error",
                draggable: true
            });
        });

    });

    $(document).on("click", ".btnEditarProducto", function() {
        let id = $(this).data("id");
        let nombre = $(this).data("nombre");
        let descripcion = $(this).data("descripcion");
        let precio = $(this).data("precio");
        let stock = $(this).data("stock");
        
        console.log("Datos a editar:", {id, nombre, descripcion, precio, stock});

        $("#editId").val(id);
        $("#editNombre").val(nombre);
        $("#editDescripcion").val(descripcion);
        $("#editPrecio").val(precio);
        $("#editStock").val(stock);

        $("#modalEditarProducto").modal("show");
    });

    // Formulario Editar
    $("#formEditarProducto").submit(function(e) {
        e.preventDefault();
        
        let formData = $(this).serialize();
        console.log("Datos a enviar:", formData);
        
        $.ajax({
            url: '../api/productos.php',
            type: 'POST',
            data: formData,
            success: function(res) {
                console.log("Respuesta editar:", res);
                if(res.includes("error")){
                    Swal.fire({
                        title: "Error al editar",
                        text: res,
                        icon: "error",
                        draggable: true
                    });
                }else if(res === 'exito'){
                    Swal.fire({
                        title: "¡Éxito!",
                        text: "Producto actualizado correctamente",
                        icon: "success",
                        draggable: true
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        title: "Respuesta inesperada",
                        text: "El servidor respondió: " + res,
                        icon: "warning",
                        draggable: true
                    });
                }
            }
        }).fail(function(xhr, status, error) {
            console.log("Error AJAX editar:", error);
            Swal.fire({
                title: "Error de conexión",
                text: "No se pudo conectar al servidor",
                icon: "error",
                draggable: true
            });
        });
    });

    $(document).on("click", ".btnEliminarProducto", function() {
    let id = $(this).data("id");
    let nombre = $(this).data("nombre"); // Si tienes el nombre del producto
    
    Swal.fire({
        title: '¿Desea eliminar el registro?',
        text: "¡No se puede luego recuperar!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, Deseo eliminar!',
        cancelButtonText: 'No, Cancelar!',
        reverseButtons: true,
        customClass: {
            confirmButton: 'btn btn-danger',
            cancelButton: 'btn btn-secondary'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Si el usuario confirma la eliminación
            $.ajax({
                url: '../api/productos.php',
                type: 'GET',
                data: { id: id, accion: 'eliminarProducto' },
                success: function(res) {
                    console.log("Respuesta eliminar:", res);
                    res = res.trim();
                    
                    if(res.includes("error")){
                        Swal.fire({
                            title: "Error al eliminar",
                            text: res,
                            icon: "error",
                            draggable: true
                        });
                    } else if(res === 'exito'){
                        Swal.fire({
                            title: "¡Éxito!",
                            text: "Producto eliminado correctamente",
                            icon: "success",
                            draggable: true
                        }).then(() => {
                            location.reload();
                        }); 
                    } else {
                        Swal.fire({
                            title: "Respuesta inesperada",
                            text: "El servidor respondió: " + res,
                            icon: "warning",
                            draggable: true
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.log("Error AJAX eliminar:", error);
                    Swal.fire({
                        title: "Error de conexión",
                        text: "No se pudo conectar al servidor",
                        icon: "error",
                        draggable: true
                    });
                }
            });
        }
    });
});
});