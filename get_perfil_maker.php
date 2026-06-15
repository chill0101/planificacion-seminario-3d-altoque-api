<?php
require "conexion.php";

$makerId = $_GET["maker_id"] ?? null;
if (!$makerId) {
    http_response_code(400);
    echo json_encode(["ok" => false, "mensaje" => "Falta el maker_id"]);
    exit;
}

$stmt = $pdo->prepare(
    "SELECT calle, altura, barrio, localidad, disponible, lat, lng
     FROM perfil_maker WHERE usuario_id = ?"
);
$stmt->execute([$makerId]);
$perfil = $stmt->fetch();

if (!$perfil) {
    $perfil = [
        "calle" => "", "altura" => "", "barrio" => "", "localidad" => "",
        "disponible" => 0, "lat" => null, "lng" => null,
    ];
}

echo json_encode(["ok" => true, "perfil" => $perfil]);