<?php
header("Content-Type: application/json");
include("../config/db.php");

// Leer datos JSON
$data = json_decode(file_get_contents("php://input"), true);

// Validar campos obligatorios
if (
    !isset($data['id']) ||
    !isset($data['nombre']) ||
    !isset($data['correo'])
) {
    echo json_encode([
        "status" => "error",
        "message" => "Faltan datos: id, nombre o correo"
    ]);
    exit();
}

$id = intval($data['id']);
$nombre = trim($data['nombre']);
$correo = trim($data['correo']);
$password = isset($data['password']) ? trim($data['password']) : "";

// Validar vacíos
if ($id <= 0 || $nombre === "" || $correo === "") {
    echo json_encode([
        "status" => "error",
        "message" => "Los campos obligatorios no pueden estar vacíos"
    ]);
    exit();
}

// Verificar que el empleado exista
$sql_verificar = "SELECT id FROM usuarios WHERE id = ? AND rol = 'empleado'";
$stmt_verificar = $conexion->prepare($sql_verificar);
$stmt_verificar->bind_param("i", $id);
$stmt_verificar->execute();
$resultado_verificar = $stmt_verificar->get_result();

if ($resultado_verificar->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Empleado no encontrado"
    ]);
    exit();
}

// Verificar que el correo no esté en uso por otro usuario
$sql_correo = "SELECT id FROM usuarios WHERE correo = ? AND id <> ?";
$stmt_correo = $conexion->prepare($sql_correo);
$stmt_correo->bind_param("si", $correo, $id);
$stmt_correo->execute();
$resultado_correo = $stmt_correo->get_result();

if ($resultado_correo->num_rows > 0) {
    echo json_encode([
        "status" => "error",
        "message" => "El correo ya está en uso por otro usuario"
    ]);
    exit();
}

// Actualizar con o sin contraseña
if ($password !== "") {
    $sql_actualizar = "UPDATE usuarios SET nombre = ?, correo = ?, password = ? WHERE id = ?";
    $stmt_actualizar = $conexion->prepare($sql_actualizar);
    $stmt_actualizar->bind_param("sssi", $nombre, $correo, $password, $id);
} else {
    $sql_actualizar = "UPDATE usuarios SET nombre = ?, correo = ? WHERE id = ?";
    $stmt_actualizar = $conexion->prepare($sql_actualizar);
    $stmt_actualizar->bind_param("ssi", $nombre, $correo, $id);
}

if ($stmt_actualizar->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Empleado actualizado correctamente",
        "empleado" => [
            "id" => $id,
            "nombre" => $nombre,
            "correo" => $correo
        ]
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "No se pudo actualizar el empleado"
    ]);
}

$stmt_verificar->close();
$stmt_correo->close();
$stmt_actualizar->close();
$conexion->close();
?>