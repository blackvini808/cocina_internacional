<?php
header("Content-Type: application/json");
require_once "conexion.php";

if (isset($_GET['id']) && isset($_GET['tipo'])) {
    $id = intval($_GET['id']);
    $tipo = $_GET['tipo'];

    // Verifica qué tabla consultar
    if ($tipo === "platillo") {
        $tabla = "platillo";
        $id_columna = "id_platillo";
        $nombre_columna = "nombre_platillo";
    } else if ($tipo === "postre") {
        $tabla = "postre";
        $id_columna = "id_postre";
        $nombre_columna = "nombre_postre";
    } else {
        echo json_encode(["success" => false, "message" => "Tipo no válido"]);
        exit;
    }

    $sql = "SELECT $nombre_columna AS nombre, ingredientes, preparacion FROM $tabla WHERE $id_columna = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $row = $resultado->fetch_assoc();
        echo json_encode([
            "success" => true,
            "nombre" => $row["nombre"],
            "ingredientes" => $row["ingredientes"],
            "preparacion" => $row["preparacion"]
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "No se encontró el registro"]);
    }

    $stmt->close();
    $conexion->close();
} else {
    echo json_encode(["success" => false, "message" => "Parámetros incompletos"]);
}
?>