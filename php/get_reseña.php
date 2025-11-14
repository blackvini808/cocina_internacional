<?php
header('Content-Type: application/json');
require 'conexion.php';

// Obtener el offset del parámetro GET
$offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
$limit = 4; // Siempre 4 reseñas

$sql = "SELECT c.id, u.nombre_usuario, c.tipo, c.comentario, c.calificacion,
               p.nombre_platillo AS nombre_item, po.nombre_postre AS nombre_postre
        FROM comentario c
        JOIN usuario u ON c.matricula = u.matricula
        LEFT JOIN platillo p ON c.id_platillo = p.id_platillo
        LEFT JOIN postre po ON c.id_postre = po.id_postre
        ORDER BY c.id DESC
        LIMIT ? OFFSET ?";

// Preparar la consulta con parámetros
$stmt = $conexion->prepare($sql);
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

$reseñas = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $item = $row['nombre_item'] ?? $row['nombre_postre'] ?? "";
        $reseñas[] = [
            "usuario" => $row['nombre_usuario'],
            "tipo" => $row['tipo'],
            "item" => $item,
            "comentario" => $row['comentario'],
            "calificacion" => $row['calificacion']
        ];
    }
    
    echo json_encode([
        "success" => true,
        "reseñas" => $reseñas
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error en la consulta"
    ]);
}

$stmt->close();
$conexion->close();
?>