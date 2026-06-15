<?php
require "conexion.php";

$datos = json_decode(file_get_contents("php://input"), true);
$id             = $datos["usuario_id"] ?? null;
$nombreCompleto = trim($datos["nombre_completo"] ?? "");
$calle          = trim($datos["calle"] ?? "");
$altura         = trim($datos["altura"] ?? "");
$barrio         = trim($datos["barrio"] ?? "");
$localidad      = trim($datos["localidad"] ?? "");
$lat            = $datos["lat"] ?? null;
$lng            = $datos["lng"] ?? null;

if (!$id) {
    http_response_code(400);
    echo json_encode(["ok" => false, "mensaje" => "Falta el usuario_id"]);
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM usuarios WHERE id = ? AND rol = 'comprador'");
$stmt->execute([$id]);
if (!$stmt->fetch()) {
    http_response_code(404);
    echo json_encode(["ok" => false, "mensaje" => "Comprador no encontrado"]);
    exit;
}

$lat = ($lat === "" || $lat === null) ? null : $lat;
$lng = ($lng === "" || $lng === null) ? null : $lng;

$stmt = $pdo->prepare(
    "INSERT INTO perfil_comprador (usuario_id, nombre_completo, calle, altura, barrio, localidad, lat, lng)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE
       nombre_completo = VALUES(nombre_completo),
       calle = VALUES(calle),
       altura = VALUES(altura),
       barrio = VALUES(barrio),
       localidad = VALUES(localidad),
       lat = VALUES(lat),
       lng = VALUES(lng)"
);
$stmt->execute([$id, $nombreCompleto, $calle, $altura, $barrio, $localidad, $lat, $lng]);

echo json_encode([
    "ok" => true,
    "mensaje" => "Perfil guardado",
    "perfil" => [
        "nombre_completo" => $nombreCompleto,
        "calle" => $calle, "altura" => $altura,
        "barrio" => $barrio, "localidad" => $localidad,
        "lat" => $lat, "lng" => $lng,
    ],
]);