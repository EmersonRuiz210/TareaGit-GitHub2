<?php
header('Content-Type: application/json');
require_once 'conexion.php';

$data = json_decode(file_get_contents('php://input'), true);

$id_usuario = $data['id_usuario'];
$id_recurso = $data['id_recurso'];
$fecha = $data['fecha'];
$hora_inicio = $data['hora_inicio'];
$hora_fin = $data['hora_fin'];

// Validar solapamiento
$sql = "SELECT * FROM Reservas 
        WHERE id_recurso = $id_recurso 
        AND fecha = '$fecha'
        AND estado IN ('pendiente', 'aprobada')
        AND (
            ('$hora_inicio' BETWEEN hora_inicio AND hora_fin) OR
            ('$hora_fin' BETWEEN hora_inicio AND hora_fin) OR
            (hora_inicio BETWEEN '$hora_inicio' AND '$hora_fin')
        )";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'El recurso no está disponible en ese horario']);
} else {
    $sql2 = "INSERT INTO Reservas (id_usuario, id_recurso, fecha, hora_inicio, hora_fin, estado) 
             VALUES ($id_usuario, $id_recurso, '$fecha', '$hora_inicio', '$hora_fin', 'pendiente')";
    
    if ($conn->query($sql2)) {
        echo json_encode(['success' => true, 'message' => 'Reserva creada exitosamente (pendiente de aprobación)']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al guardar la reserva']);
    }
}
?>