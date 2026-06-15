<?php
require "conexion.php";

$datos = json_decode(file_get_contents("php://input"), true);
$id      = $datos["id"] ?? null;
$makerId = $datos["maker_id"] ?? null;

if (!$id || !$makerId) {
    http_response_code(400);
    echo json_encode(["ok" => false, "mensaje" => "Faltan datos"]);
    exit;
}

// Traemos la foto actual y verificamos que el producto sea de este maker
$stmt = $pdo->prepare("SELECT foto FROM productos WHERE id = ? AND maker_id = ?");
$stmt->execute([$id, $makerId]);
$fila = $stmt->fetch();

if (!$fila) {
    http_response_code(404);
    echo json_encode(["ok" => false, "mensaje" => "Producto no encontrado o no es tuyo"]);
    exit;
}

// Borramos el archivo físico del disco si existe
if (!empty($fila["foto"])) {
    $ruta = __DIR__ . "/uploads/" . $fila["foto"];
    if (is_file($ruta)) {
        unlink($ruta);
    }
}

// Dejamos la columna en NULL
$stmt = $pdo->prepare("UPDATE productos SET foto = NULL WHERE id = ?");
$stmt->execute([$id]);

echo json_encode(["ok" => true, "mensaje" => "Foto eliminada"]);