<?php
header('Content-Type: application/json');
require_once 'conexion.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $sql = "SELECT id_usuario, nombre, apellido, correo, rol, estado FROM Usuarios";
    $result = $conn->query($sql);
    $usuarios = [];
    while ($row = $result->fetch_assoc()) {
        $usuarios[] = $row;
    }
    echo json_encode($usuarios);
    
} elseif ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $nombre = $data['nombre'];
    $apellido = $data['apellido'];
    $correo = $data['correo'];
    $password = md5($data['password']);
    $rol = $data['rol'];
    
    $sql = "INSERT INTO Usuarios (nombre, apellido, correo, contrasena, rol) VALUES ('$nombre', '$apellido', '$correo', '$password', '$rol')";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Usuario creado']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
    }
    
} elseif ($method === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'];
    $estado = $data['estado'];
    $sql = "UPDATE Usuarios SET estado = '$estado' WHERE id_usuario = $id";
    echo json_encode(['success' => $conn->query($sql), 'message' => 'Estado actualizado']);
    
} elseif ($method === 'DELETE') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'];
    $sql = "DELETE FROM Usuarios WHERE id_usuario = $id";
    echo json_encode(['success' => $conn->query($sql), 'message' => 'Usuario eliminado']);
}
?>