<?php
header("Content-Type: application/json");
include("../config/db.php");

// Leer datos JSON
$data = json_decode(file_get_contents("php://input"), true);

// Validar datos
if (!isset($data['usuario_id']) || !isset($data['reporte'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Faltan datos: usuario_id o reporte"
    ]);
    exit();
}

$usuario_id = intval($data['usuario_id']);
$reporte = trim($data['reporte']);
$fecha = date("Y-m-d");

// Validar que el reporte no esté vacío
if ($reporte === "") {
    echo json_encode([
        "status" => "error",
        "message" => "El reporte no puede estar vacío"
    ]);
    exit();
}

// Buscar asistencia de hoy
$sql_buscar = "SELECT id FROM asistencias WHERE usuario_id = ? AND fecha = ?";
$stmt_buscar = $conexion->prepare($sql_buscar);
$stmt_buscar->bind_param("is", $usuario_id, $fecha);
$stmt_buscar->execute();
$resultado = $stmt_buscar->get_result();

if ($resultado->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "No existe una asistencia registrada hoy"
    ]);
    exit();
}

$asistencia = $resultado->fetch_assoc();

// Actualizar reporte
$sql_actualizar = "UPDATE asistencias SET reporte = ? WHERE id = ?";
$stmt_actualizar = $conexion->prepare($sql_actualizar);
$stmt_actualizar->bind_param("si", $reporte, $asistencia['id']);

if ($stmt_actualizar->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Reporte guardado correctamente",
        "fecha" => $fecha,
        "reporte" => $reporte
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "No se pudo guardar el reporte"
    ]);
}

$stmt_buscar->close();
$stmt_actualizar->close();
$conexion->close();
?>