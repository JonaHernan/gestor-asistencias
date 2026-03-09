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
$hora_entrada = date("H:i:s");

// Verificar si ya existe registro de entrada hoy
$sql_verificar = "SELECT id FROM asistencias WHERE usuario_id = ? AND fecha = ?";
$stmt_verificar = $conexion->prepare($sql_verificar);
$stmt_verificar->bind_param("is", $usuario_id, $fecha);
$stmt_verificar->execute();
$resultado = $stmt_verificar->get_result();

if ($resultado->num_rows > 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Ya registraste entrada hoy"
    ]);
    exit();
}

// Insertar nueva entrada
$sql_insertar = "INSERT INTO asistencias (usuario_id, fecha, hora_entrada) VALUES (?, ?, ?)";
$stmt_insertar = $conexion->prepare($sql_insertar);
$stmt_insertar->bind_param("iss", $usuario_id, $fecha, $hora_entrada);

if ($stmt_insertar->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Entrada registrada correctamente",
        "fecha" => $fecha,
        "hora_entrada" => $hora_entrada
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "No se pudo registrar la entrada"
    ]);
}

$stmt_verificar->close();
$stmt_insertar->close();
$conexion->close();
?>