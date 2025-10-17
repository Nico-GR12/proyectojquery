$(document).ready(function(){
    $("#formAgregarUsuario").submit(function(e) {
        e.preventDefault();
        
        let password = $('[name="password"]').val();
        let confirmar = $('[name="confirmar"]').val();

        if (password !== confirmar) {
            Swal.fire({
                title: "Error",
                text: "Las contraseñas no coinciden.",
                icon: "error",
                draggable: true
            });
            return false;
        }

        $.post("api/registrar.php", $(this).serialize(), function(res) {
            if(res === "existe"){
                Swal.fire({
                    title: "Advertencia - El usuario ya existe",
                    icon: "warning",
                    draggable: true
                });
            }else if(res === 'exito'){
                Swal.fire({
                    title: "Muy bien - Usuario agregado",
                    icon: "success",
                    draggable: true
                }).then(() => {
                    window.location.href = "index.php";
                });
            } else {
                Swal.fire({
                    title: "Error",
                    text: "Error al registrar: " + res,
                    icon: "error",
                    draggable: true
                });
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
});