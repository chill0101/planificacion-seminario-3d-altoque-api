<?php
require "conexion.php";

$datos = json_decode(file_get_contents("php://input"), true);

$id          = $datos["id"] ?? null;
$makerId     = $datos["maker_id"] ?? null;
$nombre      = trim($datos["nombre"] ?? "");
$descripcion = trim($datos["descripcion"] ?? "");
$precio      = $datos["precio"] ?? null;

if (!$id || !$makerId || $nombre === "" || $precio === null || $precio === "") {
    http_response_code(400);
    echo json_encode(["ok" => false, "mensaje" => "Faltan datos obligatorios"]);
    exit;
}

if (!is_numeric($precio) || $precio < 0) {
    http_response_code(400);
    echo json_encode(["ok" => false, "mensaje" => "El precio no es válido"]);
    exit;
}

// Chequeo de seguridad: el producto tiene que existir Y ser de este maker.
// Así un maker no puede editar productos de otro aunque manipule el front.
$stmt = $pdo->prepare("SELECT id FROM productos WHERE id = ? AND maker_id = ?");
$stmt->execute([$id, $makerId]);
if (!$stmt->fetch()) {
    http_response_code(404);
    echo json_encode(["ok" => false, "mensaje" => "No se encontró el producto o no es tuyo"]);
    exit;
}

$stmt = $pdo->prepare(
    "UPDATE productos SET nombre = ?, descripcion = ?, precio = ? WHERE id = ?"
);
$stmt->execute([$nombre, $descripcion, $precio, $id]);

echo json_encode([
    "ok" => true,
    "mensaje" => "Producto actualizado",
    "producto" => [
        "id"          => $id,
        "nombre"      => $nombre,
        "descripcion" => $descripcion,
        "precio"      => $precio,
    ],
]);