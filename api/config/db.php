<?php
$host = "localhost";
$usuario = "root";
$contrasena = "";
$basedatos = "control_asistencia";

$conexion = new mysqli($host, $usuario, $contrasena, $basedatos);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>