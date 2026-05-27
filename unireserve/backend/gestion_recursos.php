<?php
header('Content-Type: application/json');
require_once 'conexion.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $sql = "SELECT * FROM Recursos";
    $result = $conn->query($sql);
    $recursos = [];
    while ($row = $result->fetch_assoc()) {
        $recursos[] = $row;
    }
    echo json_encode($recursos);
    
} elseif ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $nombre = $data['nombre'];
    $tipo = $data['tipo'];
    $ubicacion = $data['ubicacion'];
    $capacidad = $data['capacidad'];
    
    $sql = "INSERT INTO Recursos (nombre, tipo, ubicacion, capacidad) VALUES ('$nombre', '$tipo', '$ubicacion', $capacidad)";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Recurso creado']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
    }
    
} elseif ($method === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'];
    $estado = $data['estado'];
    $sql = "UPDATE Recursos SET estado = '$estado' WHERE id_recurso = $id";
    echo json_encode(['success' => $conn->query($sql), 'message' => 'Estado actualizado']);
    
} elseif ($method === 'DELETE') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'];
    $sql = "DELETE FROM Recursos WHERE id_recurso = $id";
    echo json_encode(['success' => $conn->query($sql), 'message' => 'Recurso eliminado']);
}
?>