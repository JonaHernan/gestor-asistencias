<?php
header("Content-Type: application/json");
include("../config/db.php");

$fecha = date("Y-m-d");

// Total de empleados
$sql_empleados = "SELECT COUNT(*) AS total_empleados 
                  FROM usuarios 
                  WHERE rol = 'empleado'";
$resultado_empleados = $conexion->query($sql_empleados);
$total_empleados = $resultado_empleados->fetch_assoc()['total_empleados'];

// Asistencias de hoy
$sql_asistencias_hoy = "SELECT COUNT(*) AS asistencias_hoy 
                        FROM asistencias 
                        WHERE fecha = ?";
$stmt_asistencias = $conexion->prepare($sql_asistencias_hoy);
$stmt_asistencias->bind_param("s", $fecha);
$stmt_asistencias->execute();
$resultado_asistencias = $stmt_asistencias->get_result();
$asistencias_hoy = $resultado_asistencias->fetch_assoc()['asistencias_hoy'];

// Turnos activos (entrada registrada, salida nula)
$sql_turnos_activos = "SELECT COUNT(*) AS turnos_activos 
                       FROM asistencias 
                       WHERE fecha = ? AND hora_entrada IS NOT NULL AND hora_salida IS NULL";
$stmt_turnos = $conexion->prepare($sql_turnos_activos);
$stmt_turnos->bind_param("s", $fecha);
$stmt_turnos->execute();
$resultado_turnos = $stmt_turnos->get_result();
$turnos_activos = $resultado_turnos->fetch_assoc()['turnos_activos'];

// Reportes enviados hoy
$sql_reportes = "SELECT COUNT(*) AS reportes_hoy 
                 FROM asistencias 
                 WHERE fecha = ? AND reporte IS NOT NULL AND reporte <> ''";
$stmt_reportes = $conexion->prepare($sql_reportes);
$stmt_reportes->bind_param("s", $fecha);
$stmt_reportes->execute();
$resultado_reportes = $stmt_reportes->get_result();
$reportes_hoy = $resultado_reportes->fetch_assoc()['reportes_hoy'];

// Respuesta JSON
echo json_encode([
    "status" => "success",
    "message" => "Resumen obtenido correctamente",
    "fecha" => $fecha,
    "resumen" => [
        "total_empleados" => intval($total_empleados),
        "asistencias_hoy" => intval($asistencias_hoy),
        "turnos_activos" => intval($turnos_activos),
        "reportes_hoy" => intval($reportes_hoy)
    ]
]);

$stmt_asistencias->close();
$stmt_turnos->close();
$stmt_reportes->close();
$conexion->close();
?>