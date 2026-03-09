<?php
header("Content-Type: application/json");
include("../config/db.php");
// Leer datos JSON
$data = json_decode(file_get_contents("php://input"), true);

// Validar usuario_id
if (!isset($data['usuario_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Falta el usuario_id"
    ]);
    exit();
}

$usuario_id = intval($data['usuario_id']);

// Consultar historial
$sql = "SELECT id, fecha, hora_entrada, hora_salida, reporte
        FROM asistencias
        WHERE usuario_id = ?
        ORDER BY fecha DESC, id DESC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$resultado = $stmt->get_result();

$historial = [];

while ($fila = $resultado->fetch_assoc()) {
    $historial[] = $fila;
}

echo json_encode([
    "status" => "success",
    "message" => "Historial obtenido correctamente",
    "total" => count($historial),
    "historial" => $historial
]);

$stmt->close();
$conexion->close();
?>