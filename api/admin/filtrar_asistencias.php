<?php
header("Content-Type: application/json");
include("../config/db.php");

// Leer datos JSON
$data = json_decode(file_get_contents("php://input"), true);

$fecha = isset($data['fecha']) ? trim($data['fecha']) : null;
$usuario_id = isset($data['usuario_id']) ? intval($data['usuario_id']) : null;

// Base de la consulta
$sql = "SELECT 
            asistencias.id,
            usuarios.id AS usuario_id,
            usuarios.nombre,
            usuarios.correo,
            asistencias.fecha,
            asistencias.hora_entrada,
            asistencias.hora_salida,
            asistencias.reporte
        FROM asistencias
        INNER JOIN usuarios ON asistencias.usuario_id = usuarios.id
        WHERE 1=1";

$parametros = [];
$tipos = "";

// Agregar filtros dinámicamente
if (!empty($fecha)) {
    $sql .= " AND asistencias.fecha = ?";
    $parametros[] = $fecha;
    $tipos .= "s";
}

if (!empty($usuario_id)) {
    $sql .= " AND usuarios.id = ?";
    $parametros[] = $usuario_id;
    $tipos .= "i";
}

$sql .= " ORDER BY asistencias.fecha DESC, asistencias.id DESC";

$stmt = $conexion->prepare($sql);

if (!empty($parametros)) {
    $stmt->bind_param($tipos, ...$parametros);
}

$stmt->execute();
$resultado = $stmt->get_result();

$asistencias = [];

while ($fila = $resultado->fetch_assoc()) {
    $asistencias[] = $fila;
}

echo json_encode([
    "status" => "success",
    "message" => "Consulta realizada correctamente",
    "filtros" => [
        "fecha" => $fecha,
        "usuario_id" => $usuario_id
    ],
    "total" => count($asistencias),
    "asistencias" => $asistencias
]);

$stmt->close();
$conexion->close();
?>