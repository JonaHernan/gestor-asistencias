<?php
header("Content-Type: application/json");
include("../config/db.php");

// Leer datos JSON
$data = json_decode(file_get_contents("php://input"), true);

// Validar campos
if (
    !isset($data['nombre']) ||
    !isset($data['correo']) ||
    !isset($data['password'])
) {
    echo json_encode([
        "status" => "error",
        "message" => "Faltan datos: nombre, correo o password"
    ]);
    exit();
}

$nombre = trim($data['nombre']);
$correo = trim($data['correo']);
$password = trim($data['password']);
$rol = "empleado";

// Validar que no estén vacíos
if ($nombre === "" || $correo === "" || $password === "") {
    echo json_encode([
        "status" => "error",
        "message" => "Ningún campo puede estar vacío"
    ]);
    exit();
}

// Verificar si el correo ya existe
$sql_verificar = "SELECT id FROM usuarios WHERE correo = ?";
$stmt_verificar = $conexion->prepare($sql_verificar);
$stmt_verificar->bind_param("s", $correo);
$stmt_verificar->execute();
$resultado = $stmt_verificar->get_result();

if ($resultado->num_rows > 0) {
    echo json_encode([
        "status" => "error",
        "message" => "El correo ya está registrado"
    ]);
    exit();
}

// Insertar empleado
$sql_insertar = "INSERT INTO usuarios (nombre, correo, password, rol) VALUES (?, ?, ?, ?)";
$stmt_insertar = $conexion->prepare($sql_insertar);
$stmt_insertar->bind_param("ssss", $nombre, $correo, $password, $rol);

if ($stmt_insertar->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Empleado creado correctamente",
        "empleado" => [
            "id" => $stmt_insertar->insert_id,
            "nombre" => $nombre,
            "correo" => $correo,
            "rol" => $rol
        ]
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "No se pudo crear el empleado"
    ]);
}

$stmt_verificar->close();
$stmt_insertar->close();
$conexion->close();
?>