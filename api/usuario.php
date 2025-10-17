<?php
    session_start();
    require_once("../config/conexion.php");
    $accion = $_REQUEST['accion'];

    
    
    if ($_SESSION['sesion_iniciada'] == 1){
        if($accion == "leer"){
            $out = [];
            $res = $conn->query("SELECT usuarios.id, usuarios.nombre, usuarios.email, usuarios.rol_id, usuarios.activo, roles.nombre as rol_nombre, usuarios.telefono, 
            usuarios.fecha_creacion, usuarios.ultimo_login FROM usuarios INNER JOIN roles ON usuarios.rol_id = roles.id");
            while($row = $res->fetch_assoc()){
                $row['acciones'] = "<button class='btn btn-warning btn-sm btnEditar' 
                data-id='".$row['id']."' data-nombre='".$row['nombre']."' data-email='".$row['email']."' 
                data-rol_id='".$row['rol_id']."' data-activo='".$row['activo']."'><i class='bi bi-pencil'></i></button> 
                <button class='btn btn-danger btn-sm btnEliminar' data-id='".$row['id']."'><i class='bi bi-trash'></i></button>";
                $out[] = $row;
            }
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($out);
            exit;
        }
    

        if($accion == "editar"){
            $id = $_REQUEST['id'];
            $nombre = $_REQUEST['nombre'];
            $email = $_REQUEST['email'];
            $telefono = $_REQUEST['telefono'];
    
            $sql = "UPDATE usuarios SET nombre='$nombre', email='$email', telefono='$telefono' WHERE id=$id";
            
            if ($conn->query($sql)){
                echo "exito";
            } else {
                echo "error";
            }
        }

        if($accion == "eliminar"){
            $id = $_REQUEST['id'];
            $sql = "DELETE FROM usuarios WHERE id=$id";
            $conn->query($sql);
        }
    }
?>