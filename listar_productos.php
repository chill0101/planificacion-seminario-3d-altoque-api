<?php
require "conexion.php";

$makerId = $_GET["maker_id"] ?? null;

if (!$makerId) {
    http_response_code(400);
    echo json_encode(["ok" => false, "mensaje" => "Falta el maker_id"]);
    exit;
}

$stmt = $pdo->prepare(
    "SELECT id, nombre, descripcion, precio, foto
     FROM productos
     WHERE maker_id = ?
     ORDER BY creado_en DESC"
);
$stmt->execute([$makerId]);
$productos = $stmt->fetchAll();

echo json_encode(["ok" => true, "productos" => $productos]);