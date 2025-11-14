<?php
session_start();
header("Content-Type: application/json");

if (!isset($_SESSION["matricula"]) || !isset($_SESSION["nombre_usuario"])) {
    echo json_encode(["success" => false, "message" => "Debes iniciar sesión para enviar una reseña"]);
    exit;
}

require_once "conexion.php";

$tipo = $_POST["tipo"] ?? '';
$item_id = $_POST["item"] ?? '';
$comentario = $_POST["comentario"] ?? '';
$calificacion = $_POST["calificacion"] ?? 0;

if (empty($tipo) || empty($item_id) || empty($comentario) || $calificacion == 0) {
    echo json_encode(["success" => false, "message" => "Todos los campos son obligatorios"]);
    exit;
}

if (!in_array($tipo, ['platillo', 'postre'])) {
    echo json_encode(["success" => false, "message" => "Tipo inválido"]);
    exit;
}

try {
    $id_platillo = ($tipo === 'platillo') ? $item_id : NULL;
    $id_postre = ($tipo === 'postre') ? $item_id : NULL;
    
    $matricula = $_SESSION["matricula"];
    $nombre_usuario = $_SESSION["nombre_usuario"];
    
    $sql = "INSERT INTO comentario (matricula, nombre_usuario, tipo, comentario, id_platillo, id_postre, calificacion) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssssiii", $matricula, $nombre_usuario, $tipo, $comentario, $id_platillo, $id_postre, $calificacion);
    
    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Reseña guardada correctamente"]);
    } else {
        throw new Exception("Error al guardar en la base de datos: " . $stmt->error);
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    echo json_encode([
        "success" => false, 
        "message" => "Error: " . $e->getMessage()
    ]);
}

$conexion->close();
?>