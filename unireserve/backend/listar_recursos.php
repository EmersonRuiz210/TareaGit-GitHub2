<?php
header('Content-Type: application/json');
require_once 'conexion.php';

$sql = "SELECT * FROM Recursos ORDER BY tipo, nombre";
$result = $conn->query($sql);

$recursos = [];
while ($row = $result->fetch_assoc()) {
    $recursos[] = $row;
}

echo json_encode($recursos);
?>