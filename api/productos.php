<?php
    require_once("../config/conexion.php");
    $accion = $_REQUEST['accion'];

    if(!isset($_REQUEST['accion'])) {
        echo "error: No se especificó acción";
        exit;
    }

    $accion = $_REQUEST['accion'];
    $accion = trim($accion); // Limpiar espacios

    if ($accion == 'agregar'){
        $nombre = $_REQUEST['nombre'];
        $decripcion = $_REQUEST['descripcion'];
        $precio = $_REQUEST['precio'];
        $stock = $_REQUEST['stock'];
        $categoria = $_REQUEST['categoria'];
        $foto = $_FILES['foto'];
        $nombre_foto = $foto['name'];
        $tipo = $foto['type'];
        $url_temp = $foto['tmp_name'];

        $imgProducto = 'img_producto.png';

        if ($nombre_foto !=''){
            $destino = '../assets/img/uploads/';
            $img_nombre = 'img_'.md5(date('d-m-Y H:m:s'));
            $imgProducto = $img_nombre.'.jpg';
            $src = $destino.$imgProducto;
        }

        $sql = "INSERT INTO productos (nombre, descripcion, precio, imagen, stock, categoria_id) 
        VALUES ('$nombre', '$decripcion', $precio, '$imgProducto', $stock, $categoria)";

        $query = $conn->query($sql);
        if ($query){
            if ($nombre_foto !=''){
                move_uploaded_file($url_temp, $src);
            }
            echo "exito";
        } else {
            echo "error";
        }
    }      

    if($accion == "editarProducto"){
        $id = $_REQUEST['id'];
        $nombre = $_REQUEST['nombre'];
        $descripcion = $_REQUEST['descripcion'];
        $precio = $_REQUEST['precio'];
        $stock = $_REQUEST['stock'];

        


    
        $sql = "UPDATE productos SET nombre=?, descripcion=?, precio=?, stock=? WHERE id=?";
    
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ssdii", $nombre, $descripcion, $precio, $stock, $id);
            
            if ($stmt->execute()){
                echo "exito";
            } else {
                echo "error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "error: " . $conn->error;
        }
    }

    if($accion == "eliminarProducto"){
        $id = $_REQUEST['id'];
        
        // Validar que el ID existe
        if(empty($id) || !is_numeric($id)) {
            echo "error: ID inválido";
            exit;
        }
        
        $sql = "DELETE FROM productos WHERE id = ?";
        $stmt = $conn->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()){
                echo "exito";
            } else {
                echo "error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "error: " . $conn->error;
        }
    }




?>