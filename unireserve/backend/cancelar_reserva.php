<?php
header('Content-Type: application/json');
require_once 'conexion.php';

$data = json_decode(file_get_contents('php://input'), true);
$id_reserva = $data['id_reserva'];
$id_usuario = $data['id_usuario'];

// Verificar que la reserva pertenezca al usuario
$sql = "SELECT estado FROM Reservas WHERE id_reserva = $id_reserva AND id_usuario = $id_usuario";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Reserva no encontrada']);
    exit;
}

$row = $result->fetch_assoc();
if ($row['estado'] === 'cancelada') {
    echo json_encode(['success' => false, 'message' => 'La reserva ya está cancelada']);
    exit;
}

$sql2 = "UPDATE Reservas SET estado = 'cancelada' WHERE id_reserva = $id_reserva";
if ($conn->query($sql2)) {
    echo json_encode(['success' => true, 'message' => 'Reserva cancelada exitosamente']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al cancelar la reserva']);
}
?>