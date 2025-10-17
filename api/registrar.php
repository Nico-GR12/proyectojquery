<?php
    require_once("../config/conexion.php");
    $accion = $_REQUEST['accion'];

    if ($accion == 'registrar'){
            $nombre = $_REQUEST['nombre'];
            $email = $_REQUEST['correo'];
            $tel = $_REQUEST['tel'];
            $id_rol = $_REQUEST['id_rol'];
            $password = $_REQUEST['password'];

            $validar_existencia = "SELECT * FROM usuarios WHERE email = '$email'";
            $result = $conn->query($validar_existencia);

            if ($result->num_rows > 0) {
                echo "existe";
                
            }else{
                $sql = "INSERT INTO usuarios (nombre, email, password, rol_id, telefono ) VALUES ('$nombre', '$email', '$password', '$id_rol', '$tel')";
                $conn->query($sql);
                echo "exito";
            }
        }