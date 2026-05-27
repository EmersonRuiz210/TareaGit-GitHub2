<?php
header('Content-Type: application/json');
require_once 'conexion.php';

$id_usuario = isset($_GET['id_usuario']) ? $_GET['id_usuario'] : null;

if ($id_usuario) {
    $sql = "SELECT r.*, rec.nombre as nombre_recurso 
            FROM Reservas r
            JOIN Recursos rec ON r.id_recurso = rec.id_recurso
            WHERE r.id_usuario = $id_usuario
            ORDER BY r.fecha DESC, r.hora_inicio DESC";
} else {
    $sql = "SELECT r.*, rec.nombre as nombre_recurso, u.nombre, u.apellido, u.correo
            FROM Reservas r
            JOIN Recursos rec ON r.id_recurso = rec.id_recurso
            JOIN Usuarios u ON r.id_usuario = u.id_usuario
            ORDER BY r.fecha DESC, r.hora_inicio DESC";
}

$result = $conn->query($sql);
$reservas = [];
while ($row = $result->fetch_assoc()) {
    $reservas[] = $row;
}

echo json_encode($reservas);
?>