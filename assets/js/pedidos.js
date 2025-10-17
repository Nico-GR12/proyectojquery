$(document).ready(function() {
    // Inicializar DataTable para pedidos
    let pedidosTable = $('#tablaPedidos').DataTable({
        ajax: {
            url: '../api/pedidos.php?accion=leer',
            dataSrc: '',
            error: function(xhr, error, thrown) {
                console.error('Error loading data:', xhr.responseText);
                Swal.fire({
                    title: "Error",
                    text: "No se pudieron cargar los pedidos",
                    icon: "error"
                });
            }
        },
        columns: [
            { 
                data: 'acciones',
                orderable: false,
                searchable: false
            },
            { data: 'id' },
            { data: 'cliente' },
            { data: 'fecha_pedido' },
            { 
                data: 'estado',
                render: function(data, type, row) {
                    let badgeClass = 'secondary';
                    switch(data) {
                        case 'pendiente': badgeClass = 'warning'; break;
                        case 'procesando': badgeClass = 'info'; break;
                        case 'enviado': badgeClass = 'primary'; break;
                        case 'entregado': badgeClass = 'success'; break;
                        case 'cancelado': badgeClass = 'danger'; break;
                    }
                    return '<span class="badge bg-' + badgeClass + '">' + data.charAt(0).toUpperCase() + data.slice(1) + '</span>';
                }
            },
            { 
                data: 'total',
                render: function(data, type, row) {
                    return '$' + parseFloat(data).toLocaleString('es-CO');
                }
            },
            { data: 'telefono_contacto' },
            { 
                data: 'direccion_envio',
                render: function(data, type, row) {
                    return data ? (data.length > 50 ? data.substring(0, 50) + '...' : data) : 'N/A';
                }
            }
        ],
        layout: {
            topStart: {
                buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
            }
        },
        language: { 
            url: 'https://cdn.datatables.net/plug-ins/2.0.3/i18n/es-ES.json'
        }
    });

    // Guardar nuevo pedido
    $("#btnGuardarPedido").click(function() {
        let formData = $("#formAgregarPedido").serialize();
        
        $.post("../api/pedidos.php", formData, function(res) {
            if(res === "exito"){
                Swal.fire({
                    title: "¡Éxito!",
                    text: "Pedido creado correctamente",
                    icon: "success"
                });
                $("#modalAgregarPedido").modal("hide");
                $("#formAgregarPedido")[0].reset();
                pedidosTable.ajax.reload(null, false);
            } else {
                Swal.fire({
                    title: "Error",
                    text: "Error al crear pedido: " + res,
                    icon: "error"
                });
            }
        }).fail(function() {
            Swal.fire({
                title: "Error de conexión",
                text: "No se pudo conectar al servidor",
                icon: "error"
            });
        });
    });

    // Editar pedido (abrir modal con datos)
    $(document).on("click", ".btnEditarPedido", function() {
        let id = $(this).data("id");
        let estado = $(this).data("estado");
        let total = $(this).data("total");
        let direccion = $(this).data("direccion");
        let telefono = $(this).data("telefono");
        let notas = $(this).data("notas");

        $("#editId").val(id);
        $("#editEstado").val(estado);
        $("#editTotal").val(total);
        $("#editDireccion").val(direccion);
        $("#editTelefono").val(telefono);
        $("#editNotas").val(notas || '');

        $("#modalEditarPedido").modal("show");
    });

    // Actualizar pedido
    $("#btnActualizarPedido").click(function() {
        let formData = $("#formEditarPedido").serialize();
        
        $.post("../api/pedidos.php", formData, function(res) {
            if(res === "exito"){
                Swal.fire({
                    title: "¡Éxito!",
                    text: "Pedido actualizado correctamente",
                    icon: "success"
                });
                $("#modalEditarPedido").modal("hide");
                pedidosTable.ajax.reload(null, false);
            } else {
                Swal.fire({
                    title: "Error",
                    text: "Error al actualizar pedido: " + res,
                    icon: "error"
                });
            }
        }).fail(function() {
            Swal.fire({
                title: "Error de conexión",
                text: "No se pudo conectar al servidor",
                icon: "error"
            });
        });
    });

    // Eliminar pedido
    $(document).on("click", ".btnEliminarPedido", function() {
        let id = $(this).data("id");
        let cliente = $(this).closest('tr').find('td:eq(2)').text();
        
        Swal.fire({
            title: "¿Está seguro?",
            text: "¿Desea eliminar el pedido #" + id + " del cliente " + cliente + "?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Sí, eliminar",
            cancelButtonText: "Cancelar",
            confirmButtonColor: "#d33",
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                $.get("../api/pedidos.php?accion=eliminar&id=" + id, function(res) {
                    if(res === "exito") {
                        Swal.fire({
                            title: "Eliminado!",
                            text: "El pedido ha sido eliminado.",
                            icon: "success"
                        });
                        pedidosTable.ajax.reload(null, false);
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: "No se pudo eliminar el pedido: " + res,
                            icon: "error"
                        });
                    }
                }).fail(function() {
                    Swal.fire({
                        title: "Error de conexión",
                        text: "No se pudo conectar al servidor",
                        icon: "error"
                    });
                });
            }
        });
    });

    // Ver detalles del pedido
    $(document).on("click", ".btnVerPedido", function() {
        let id = $(this).data("id");
        // Aquí puedes implementar la funcionalidad para ver detalles completos
        Swal.fire({
            title: "Detalles del Pedido",
            text: "Funcionalidad para ver detalles del pedido #" + id,
            icon: "info"
        });
    });
});