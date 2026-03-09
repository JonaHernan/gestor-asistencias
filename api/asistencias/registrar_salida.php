<?php
header("Content-Type: application/json");
include("../config/db.php");
// Leer datos enviados en JSON
$data = json_decode(file_get_contents("php://input"), true);

// Validar que venga usuario_id
if (!isset($data['usuario_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Falta el usuario_id"
    ]);
    exit();
}

$usuario_id = intval($data['usuario_id']);
$fecha = date("Y-m-d");
$hora_salida = date("H:i:s");

// Buscar registro de hoy
$sql_buscar = "SELECT id, hora_entrada, hora_salida 
               FROM asistencias 
               WHERE usuario_id = ? AND fecha = ?";
$stmt_buscar = $conexion->prepare($sql_buscar);
$stmt_buscar->bind_param("is", $usuario_id, $fecha);
$stmt_buscar->execute();
$resultado = $stmt_buscar->get_result();

if ($resultado->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "No existe una entrada registrada hoy"
    ]);
    exit();
}

$asistencia = $resultado->fetch_assoc();

// Validar si ya tiene salida
if (!empty($asistencia['hora_salida'])) {
    echo json_encode([
        "status" => "error",
        "message" => "La salida ya fue registrada"
    ]);
    exit();
}

// Actualizar salida
$sql_actualizar = "UPDATE asistencias SET hora_salida = ? WHERE id = ?";
$stmt_actualizar = $conexion->prepare($sql_actualizar);
$stmt_actualizar->bind_param("si", $hora_salida, $asistencia['id']);

if ($stmt_actualizar->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Salida registrada correctamente",
        "fecha" => $fecha,
        "hora_entrada" => $asistencia['hora_entrada'],
        "hora_salida" => $hora_salida
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "No se pudo registrar la salida"
    ]);
}

$stmt_buscar->close();
$stmt_actualizar->close();
$conexion->close();
?>