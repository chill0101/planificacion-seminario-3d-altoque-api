<?php
require "conexion.php";

$datos = json_decode(file_get_contents("php://input"), true);
$makerId    = $datos["maker_id"] ?? null;
$calle      = trim($datos["calle"] ?? "");
$altura     = trim($datos["altura"] ?? "");
$barrio     = trim($datos["barrio"] ?? "");
$localidad  = trim($datos["localidad"] ?? "");
$disponible = !empty($datos["disponible"]) ? 1 : 0;
$lat        = $datos["lat"] ?? null;
$lng        = $datos["lng"] ?? null;

if (!$makerId) {
    http_response_code(400);
    echo json_encode(["ok" => false, "mensaje" => "Falta el maker_id"]);
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM usuarios WHERE id = ? AND rol = 'maker'");
$stmt->execute([$makerId]);
if (!$stmt->fetch()) {
    http_response_code(404);
    echo json_encode(["ok" => false, "mensaje" => "Maker no encontrado"]);
    exit;
}

$lat = ($lat === "" || $lat === null) ? null : $lat;
$lng = ($lng === "" || $lng === null) ? null : $lng;

$stmt = $pdo->prepare(
    "INSERT INTO perfil_maker (usuario_id, calle, altura, barrio, localidad, disponible, lat, lng)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE
       calle = VALUES(calle),
       altura = VALUES(altura),
       barrio = VALUES(barrio),
       localidad = VALUES(localidad),
       disponible = VALUES(disponible),
       lat = VALUES(lat),
       lng = VALUES(lng)"
);
$stmt->execute([$makerId, $calle, $altura, $barrio, $localidad, $disponible, $lat, $lng]);

echo json_encode([
    "ok" => true,
    "mensaje" => "Perfil guardado",
    "perfil" => [
        "calle" => $calle, "altura" => $altura,
        "barrio" => $barrio, "localidad" => $localidad,
        "disponible" => $disponible, "lat" => $lat, "lng" => $lng,
    ],
]);