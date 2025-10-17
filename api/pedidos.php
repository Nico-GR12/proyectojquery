<?php
session_start();
require_once("../config/conexion.php");

// Verificar si la sesión está iniciada
if (!isset($_SESSION['sesion_iniciada']) || $_SESSION['sesion_iniciada'] != 1) {
    http_response_code(401);
    echo json_encode(["error" => "No autorizado"]);
    exit;
}

$accion = isset($_REQUEST['accion']) ? $_REQUEST['accion'] : '';

if($accion == "leer"){
    $out = [];
    try {
        $res = $conn->query("SELECT 
                    pedidos.id, 
                    pedidos.fecha_pedido,
                    pedidos.estado,
                    pedidos.total,
                    pedidos.direccion_envio,
                    pedidos.telefono_contacto,
                    pedidos.notas,
                    usuarios.nombre as cliente
                FROM pedidos 
                INNER JOIN usuarios  ON pedidos.usuario_id = usuarios.id
                ORDER BY pedidos.fecha_pedido DESC");
        
        if($res) {
            while($row = $res->fetch_assoc()){
                $row['acciones'] = "
                    <button class='btn btn-warning btn-sm btnEditarPedido' 
                        data-id='".$row['id']."' 
                        data-estado='".$row['estado']."' 
                        data-total='".$row['total']."' 
                        data-direccion='".$row['direccion_envio']."' 
                        data-telefono='".$row['telefono_contacto']."' 
                        data-notas='".$row['notas']."'
                        title='Editar'>
                        <i class='bi bi-pencil'></i>
                    </button>
                    <button class='btn btn-danger btn-sm btnEliminarPedido' data-id='".$row['id']."' title='Eliminar'>
                        <i class='bi bi-trash'></i>
                    </button>
                ";
                $out[] = $row;
            }
            
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($out);
            
        } else {
            throw new Exception("Error en la consulta: " . $conn->error);
        }
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["error" => $e->getMessage()]);
    }
    exit;
}

if($accion == "agregar"){
    try {
        $usuario_id = $_REQUEST['usuario_id'];
        $estado = $_REQUEST['estado'];
        $total = $_REQUEST['total'];
        $direccion_envio = $_REQUEST['direccion_envio'];
        $telefono_contacto = $_REQUEST['telefono_contacto'];
        $notas = $_REQUEST['notas'];

        $sql = "INSERT INTO pedidos (usuario_id, estado, total, direccion_envio, telefono_contacto, notas) 
                VALUES ('$usuario_id', '$estado', '$total', '$direccion_envio', '$telefono_contacto', '$notas')";
        
        if ($conn->query($sql)){
            echo "exito";
        } else {
            echo "error: " . $conn->error;
        }
    } catch (Exception $e) {
        echo "error: " . $e->getMessage();
    }
    exit;
}

if($accion == "editar"){
    try {
        $id = $_REQUEST['id'];
        $estado = $_REQUEST['estado'];
        $total = $_REQUEST['total'];
        $direccion_envio = $_REQUEST['direccion_envio'];
        $telefono_contacto = $_REQUEST['telefono_contacto'];
        $notas = $_REQUEST['notas'];

        $sql = "UPDATE pedidos SET 
                estado = '$estado',
                total = '$total',
                direccion_envio = '$direccion_envio',
                telefono_contacto = '$telefono_contacto',
                notas = '$notas'
                WHERE id = $id";
        
        if ($conn->query($sql)){
            echo "exito";
        } else {
            echo "error: " . $conn->error;
        }
    } catch (Exception $e) {
        echo "error: " . $e->getMessage();
    }
    exit;
}

if($accion == "eliminar"){
    try {
        $id = $_REQUEST['id'];
        
        $sql_pedido = "DELETE FROM pedidos WHERE id = $id";
        
        if($conn->query($sql_pedido)){
            echo "exito";
        } else {
            echo "error: " . $conn->error;
        }
    } catch (Exception $e) {
        echo "error: " . $e->getMessage();
    }
    exit;
}

// Si no hay acción válida
http_response_code(400);
echo json_encode(["error" => "Acción no válida"]);
?>