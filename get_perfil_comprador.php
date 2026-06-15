<?php
require "conexion.php";

$id = $_GET["usuario_id"] ?? null;
if (!$id) {
    http_response_code(400);
    echo json_encode(["ok" => false, "mensaje" => "Falta el usuario_id"]);
    exit;
}

$stmt = $pdo->prepare(
    "SELECT nombre_completo, calle, altura, barrio, localidad, lat, lng
     FROM perfil_comprador WHERE usuario_id = ?"
);
$stmt->execute([$id]);
$perfil = $stmt->fetch();

if (!$perfil) {
    $perfil = [
        "nombre_completo" => "",
        "calle" => "", "altura" => "", "barrio" => "", "localidad" => "",
        "lat" => null, "lng" => null,
    ];
}

echo json_encode(["ok" => true, "perfil" => $perfil]);