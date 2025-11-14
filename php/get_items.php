<?php
require_once "conexion.php"; 
header("Content-Type: application/json");

if (!isset($_GET["tipo"])) {
    echo json_encode(["success" => false, "message" => "Tipo no especificado"]);
    exit;
}

$tipo = $_GET["tipo"];
$tabla = "";
$id_column = "";
$nombre_column = "";

if ($tipo === "platillo") {
    $tabla = "platillo";
    $id_column = "id_platillo";
    $nombre_column = "nombre_platillo";
} elseif ($tipo === "postre") {
    $tabla = "postre";
    $id_column = "id_postre";
    $nombre_column = "nombre_postre";
} else {
    echo json_encode(["success" => false, "message" => "Tipo inválido"]);
    exit;
}

try {
    $sql = "SELECT $id_column as id, $nombre_column as nombre FROM $tabla ORDER BY $nombre_column ASC";
    $stmt = $conexion->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();

    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }

    echo json_encode(["success" => true, "items" => $items]);
} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Error al obtener los datos: " . $e->getMessage()
    ]);
}
?>