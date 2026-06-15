<?php
require "conexion.php";

$lat = $_GET["lat"] ?? null;
$lng = $_GET["lng"] ?? null;

$stmt = $pdo->query(
    "SELECT u.id, u.nombre, u.foto_perfil, pm.barrio, pm.disponible, pm.lat, pm.lng
     FROM usuarios u
     LEFT JOIN perfil_maker pm ON pm.usuario_id = u.id
     WHERE u.rol = 'maker'
     ORDER BY u.nombre"
);
$makers = $stmt->fetchAll();

// ¿El comprador mandó su ubicación?
$tieneUbicacion = is_numeric($lat) && is_numeric($lng);

foreach ($makers as &$m) {
    if ($tieneUbicacion && is_numeric($m["lat"]) && is_numeric($m["lng"])) {
        $m["distancia_km"] = round(haversine($lat, $lng, $m["lat"], $m["lng"]), 1);
    } else {
        $m["distancia_km"] = null;
    }
    // Nunca exponemos la ubicación exacta del maker al comprador
    unset($m["lat"], $m["lng"]);
}
unset($m);

// Si hay ubicación, ordenamos por cercanía (los que no tienen coords van al final)
if ($tieneUbicacion) {
    usort($makers, function ($a, $b) {
        if ($a["distancia_km"] === null) return 1;
        if ($b["distancia_km"] === null) return -1;
        return $a["distancia_km"] <=> $b["distancia_km"];
    });
}

echo json_encode(["ok" => true, "makers" => $makers]);

// Distancia en km entre dos coordenadas (fórmula de Haversine)
function haversine($lat1, $lon1, $lat2, $lon2) {
    $r = 6371; // radio de la Tierra en km
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat / 2) ** 2 +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;
    return $r * 2 * atan2(sqrt($a), sqrt(1 - $a));
}