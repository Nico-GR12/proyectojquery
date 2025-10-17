$(document).ready(function() {
      // Cargar usuarios
 
    let usuariosTable = $('#tablaUsuarios').DataTable({
    ajax: {
        url: '../api/usuario.php?accion=leer',
        dataSrc: ''
    },
    columns: [
        { data: 'acciones' },
        { data: 'id' },
        { data: 'nombre' },
        { data: 'email' },
        { data: 'rol_nombre' },
        { data: 'activo' },
        { data: 'telefono' },
        { data: 'fecha_creacion' },
        { data: 'ultimo_login' }
    ],

    layout: {
        topStart: {
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
        }
    },
  
    columnDefs: [{ orderable: false, targets: 0 }],
        language: { url: 'https://cdn.datatables.net/plug-ins/2.0.3/i18n/es-ES.json'}
    });


    // Editar usuario (abrir modal con datos)
    $(document).on("click", ".btnEditar", function() {
        let id = $(this).data("id");
        let nombre = $(this).data("nombre");
        let email = $(this).data("email");
        let telefono = $(this).data("telefono");
        let rol_id = $(this).data("rol_id");
        let activo = $(this).data("activo");

        $("#editId").val(id);
        $("#editNombre").val(nombre);
        $("#editEmail").val(email);
        $("#editTelefono").val(telefono);
        $("#editRolId").val(rol_id);
        $("#editActivo").val(activo);

        $("#modalEditarUsuarios").modal("show");
    });

    // Actualizar usuario
    $("#formEditarUsuario").submit(function(e) {
        e.preventDefault();
        $.post("../api/usuario.php", $(this).serialize(), function(res) {

            if(res === "error"){
                Swal.fire({
                    title: "Advertencia - No se pudo actualizar",
                    icon: "warning",
                    draggable: true
                });
            }else if(res === 'exito'){
                Swal.fire({
                    title: "Muy bien - Usuario actualizado",
                    icon: "success",
                    draggable: true
                });
                $("#modalAgregarUsuario").modal("hide")
                usuariosTable.ajax.reload(null, false);
            }
            $("#modalEditarUsuarios").modal("hide");
            usuariosTable.ajax.reload(null, false);;
        });
    });

    // Eliminar usuario
    $(document).on("click", ".btnEliminar", function() {
        // if (confirm("¿Seguro que deseas eliminar este usuario?")) {
        //     let id = $(this).data("id");
        //     $.get("api/eliminar.php?id=" + id, function() {
        //         usuariosTable.ajax.reload(null, false);;
        //     });
        // }
        const swalWithBootstrapButtons = Swal.mixin({
            customClass: {
                confirmButton: "btn btn-success",
                cancelButton: "btn btn-danger"
            },
            buttonsStyling: false
            });
            swalWithBootstrapButtons.fire({
            title: "¿Desea eliminar el registro?",
            text: "No se puede luego recuperar!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Si, Deseo eliminar!",
            cancelButtonText: "No, Cancelar!",
            reverseButtons: true
            }).then((result) => {
            if (result.isConfirmed) {
                let id = $(this).data("id");
                $.get("../api/usuario.php?accion=eliminar&id=" + id, function() {
                    usuariosTable.ajax.reload(null, false);;
                });
                // swalWithBootstrapButtons.fire({
                // title: "Deleted!",
                // text: "Your file has been deleted.",
                // icon: "success"
                // });
            } else if (
                /* Read more about handling dismissals below */
                result.dismiss === Swal.DismissReason.cancel
            ){
                swalWithBootstrapButtons.fire({
                title: "Cancelled",
                text: "Your imaginary file is safe :)",
                icon: "error"
                });
            }
        });
    });
});