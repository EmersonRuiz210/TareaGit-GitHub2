<?php
header('Content-Type: application/json');
require_once 'conexion.php';

$tipo = isset($_GET['tipo']) ? $_GET['tipo'] : '';
$id_usuario = isset($_GET['id_usuario']) ? $_GET['id_usuario'] : null;

if ($tipo === 'estadisticas' && $id_usuario) {
    $sql_total = "SELECT COUNT(*) as total FROM Reservas WHERE id_usuario = $id_usuario";
    $sql_aprobadas = "SELECT COUNT(*) as aprobadas FROM Reservas WHERE id_usuario = $id_usuario AND estado = 'aprobada'";
    $sql_pendientes = "SELECT COUNT(*) as pendientes FROM Reservas WHERE id_usuario = $id_usuario AND estado = 'pendiente'";
    
    $total = $conn->query($sql_total)->fetch_assoc()['total'];
    $aprobadas = $conn->query($sql_aprobadas)->fetch_assoc()['aprobadas'];
    $pendientes = $conn->query($sql_pendientes)->fetch_assoc()['pendientes'];
    
    echo json_encode(['total_reservas' => $total, 'reservas_aprobadas' => $aprobadas, 'reservas_pendientes' => $pendientes]);
    
} elseif ($tipo === 'estadisticas_admin') {
    $sql_usuarios = "SELECT COUNT(*) as total FROM Usuarios WHERE estado = 'activo'";
    $sql_recursos = "SELECT COUNT(*) as total FROM Recursos";
    $sql_reservas_pendientes = "SELECT COUNT(*) as total FROM Reservas WHERE estado = 'pendiente'";
    
    $usuarios = $conn->query($sql_usuarios)->fetch_assoc()['total'];
    $recursos = $conn->query($sql_recursos)->fetch_assoc()['total'];
    $pendientes = $conn->query($sql_reservas_pendientes)->fetch_assoc()['total'];
    
    echo json_encode(['total_usuarios' => $usuarios, 'total_recursos' => $recursos, 'reservas_pendientes' => $pendientes]);
    
} elseif ($tipo === 'recursos_mas_usados') {
    $sql = "SELECT rec.nombre, COUNT(r.id_reserva) as total_reservas
            FROM Recursos rec
            LEFT JOIN Reservas r ON rec.id_recurso = r.id_recurso
            GROUP BY rec.id_recurso
            ORDER BY total_reservas DESC
            LIMIT 5";
    $result = $conn->query($sql);
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
} else {
    echo json_encode(['error' => 'Tipo de reporte no válido']);
}
?>