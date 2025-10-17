$(document).ready(function(){
    $("#formIngresar").submit(function(e) {
        e.preventDefault();
        $.post("api/login.php", $(this).serialize(), function(res) {
            if(res === "Ok"){
                window.location.href="pages/productos.php";
            }else{
                alert("Usuario o contraseña no validos");
            };
        });
    });
    
});

