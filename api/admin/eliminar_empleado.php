<?php
header("Content-Type: application/json");
include("../config/db.php");

// Leer datos JSON
$data = json_decode(file_get_contents("php://input"), true);

// Validar id
if (!isset($data['id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Falta el id del empleado"
    ]);
    exit();
}

$id = intval($data['id']);

if ($id <= 0) {
    echo json_encode([
        "status" => "error",
        "message" => "ID inválido"
    ]);
    exit();
}

// Verificar que el empleado exista
$sql_verificar = "SELECT id FROM usuarios WHERE id = ? AND rol = 'empleado'";
$stmt_verificar = $conexion->prepare($sql_verificar);
$stmt_verificar->bind_param("i", $id);
$stmt_verificar->execute();
$resultado = $stmt_verificar->get_result();

if ($resultado->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Empleado no encontrado"
    ]);
    exit();
}

// Eliminar asistencias del empleado primero
$sql_asistencias = "DELETE FROM asistencias WHERE usuario_id = ?";
$stmt_asistencias = $conexion->prepare($sql_asistencias);
$stmt_asistencias->bind_param("i", $id);
$stmt_asistencias->execute();

// Eliminar empleado
$sql_eliminar = "DELETE FROM usuarios WHERE id = ?";
$stmt_eliminar = $conexion->prepare($sql_eliminar);
$stmt_eliminar->bind_param("i", $id);

if ($stmt_eliminar->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Empleado eliminado correctamente"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "No se pudo eliminar el empleado"
    ]);
}

$stmt_verificar->close();
$stmt_asistencias->close();
$stmt_eliminar->close();
$conexion->close();
?>