<?php
header("Content-Type: application/json");
include("../config/db.php");

// Consultar empleados
$sql = "SELECT id, nombre, correo, rol, creado_en
        FROM usuarios
        WHERE rol = 'empleado'
        ORDER BY id DESC";

$resultado = $conexion->query($sql);

$empleados = [];

while ($fila = $resultado->fetch_assoc()) {
    $empleados[] = $fila;
}

echo json_encode([
    "status" => "success",
    "message" => "Empleados obtenidos correctamente",
    "total" => count($empleados),
    "empleados" => $empleados
]);

$conexion->close();
?>