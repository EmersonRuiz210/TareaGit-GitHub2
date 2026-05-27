<?php
header('Content-Type: application/json');
require_once 'conexion.php';

$data = json_decode(file_get_contents('php://input'), true);
$correo = $data['correo'];
$password = md5($data['password']);

$sql = "SELECT id_usuario, nombre, apellido, correo, rol FROM Usuarios 
        WHERE correo = '$correo' AND contrasena = '$password' AND estado = 'activo'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $usuario = $result->fetch_assoc();
    echo json_encode(['success' => true, 'usuario' => $usuario]);
} else {
    echo json_encode(['success' => false, 'message' => 'Correo o contraseña incorrectos']);
}
?>