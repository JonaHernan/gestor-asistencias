<?php
header("Content-Type: application/json");
include("../config/db.php");

// Consultar todas las asistencias con datos del usuario
$sql = "SELECT 
            asistencias.id,
            usuarios.nombre,
            usuarios.correo,
            asistencias.fecha,
            asistencias.hora_entrada,
            asistencias.hora_salida,
            asistencias.reporte
        FROM asistencias
        INNER JOIN usuarios ON asistencias.usuario_id = usuarios.id
        ORDER BY asistencias.fecha DESC, asistencias.id DESC";

$resultado = $conexion->query($sql);

$asistencias = [];

while ($fila = $resultado->fetch_assoc()) {
    $asistencias[] = $fila;
}

echo json_encode([
    "status" => "success",
    "message" => "Asistencias obtenidas correctamente",
    "total" => count($asistencias),
    "asistencias" => $asistencias
]);

$conexion->close();
?>