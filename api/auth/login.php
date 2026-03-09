<?php
header("Content-Type: application/json");
include("../config/db.php");
// Leer datos JSON
$data = json_decode(file_get_contents("php://input"), true);

// Validar campos
if (!isset($data['correo']) || !isset($data['password'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Faltan datos: correo o password"
    ]);
    exit();
}

$correo = trim($data['correo']);
$password = trim($data['password']);

// Buscar usuario por correo
$sql = "SELECT id, nombre, correo, password, rol FROM usuarios WHERE correo = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Usuario no encontrado"
    ]);
    exit();
}

$usuario = $resultado->fetch_assoc();

// Validar contraseña
if ($password !== $usuario['password']) {
    echo json_encode([
        "status" => "error",
        "message" => "Contraseña incorrecta"
    ]);
    exit();
}

// Respuesta exitosa
echo json_encode([
    "status" => "success",
    "message" => "Inicio de sesión correcto",
    "usuario" => [
        "id" => $usuario['id'],
        "nombre" => $usuario['nombre'],
        "correo" => $usuario['correo'],
        "rol" => $usuario['rol']
    ]
]);

$stmt->close();
$conexion->close();
?>