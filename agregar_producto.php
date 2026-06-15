<?php
require "conexion.php";

$datos = json_decode(file_get_contents("php://input"), true);

$makerId     = $datos["maker_id"] ?? null;
$nombre      = trim($datos["nombre"] ?? "");
$descripcion = trim($datos["descripcion"] ?? "");
$precio      = $datos["precio"] ?? null;

if (!$makerId || $nombre === "" || $precio === null || $precio === "") {
    http_response_code(400);
    echo json_encode(["ok" => false, "mensaje" => "Faltan datos obligatorios"]);
    exit;
}

if (!is_numeric($precio) || $precio < 0) {
    http_response_code(400);
    echo json_encode(["ok" => false, "mensaje" => "El precio no es válido"]);
    exit;
}

$stmt = $pdo->prepare(
    "INSERT INTO productos (maker_id, nombre, descripcion, precio) VALUES (?, ?, ?, ?)"
);
$stmt->execute([$makerId, $nombre, $descripcion, $precio]);

echo json_encode([
    "ok" => true,
    "mensaje" => "Producto agregado",
    "producto" => [
        "id"          => $pdo->lastInsertId(),
        "nombre"      => $nombre,
        "descripcion" => $descripcion,
        "precio"      => $precio,
    ],
]);