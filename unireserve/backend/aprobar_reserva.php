<?php
header('Content-Type: application/json');
require_once 'conexion.php';

$data = json_decode(file_get_contents('php://input'), true);
$id_reserva = $data['id_reserva'];
$nuevo_estado = $data['estado']; // 'aprobada' o 'rechazada'

$sql = "UPDATE Reservas SET estado = '$nuevo_estado' WHERE id_reserva = $id_reserva";
if ($conn->query($sql)) {
    echo json_encode(['success' => true, 'message' => 'Reserva ' . $nuevo_estado]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al actualizar']);
}
?>