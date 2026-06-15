<?php
require "conexion.php";

// OJO: esto NO es JSON, viene como multipart/form-data
$id      = $_POST["id"] ?? null;
$makerId = $_POST["maker_id"] ?? null;

if (!$id || !$makerId || !isset($_FILES["foto"])) {
    http_response_code(400);
    echo json_encode(["ok" => false, "mensaje" => "Faltan datos o la imagen"]);
    exit;
}

// El producto tiene que ser de este maker
$stmt = $pdo->prepare("SELECT id FROM productos WHERE id = ? AND maker_id = ?");
$stmt->execute([$id, $makerId]);
if (!$stmt->fetch()) {
    http_response_code(404);
    echo json_encode(["ok" => false, "mensaje" => "Producto no encontrado o no es tuyo"]);
    exit;
}

$archivo = $_FILES["foto"];

if ($archivo["error"] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(["ok" => false, "mensaje" => "Error al subir el archivo"]);
    exit;
}

// Límite de 2 MB
if ($archivo["size"] > 2 * 1024 * 1024) {
    http_response_code(400);
    echo json_encode(["ok" => false, "mensaje" => "La imagen no puede superar los 2 MB"]);
    exit;
}

// Validamos que sea una imagen DE VERDAD (no confiamos en la extensión del nombre)
$permitidos = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"];
$tipo = mime_content_type($archivo["tmp_name"]);
if (!isset($permitidos[$tipo])) {
    http_response_code(400);
    echo json_encode(["ok" => false, "mensaje" => "Solo se permiten imágenes JPG, PNG o WEBP"]);
    exit;
}

// Carpeta de subidas (se crea sola si no existe)
$carpeta = __DIR__ . "/uploads";
if (!is_dir($carpeta)) {
    mkdir($carpeta, 0775, true);
}

// Nombre único y extensión forzada según el tipo real
$nombreArchivo = "prod_" . $id . "_" . uniqid() . "." . $permitidos[$tipo];
$destino = $carpeta . "/" . $nombreArchivo;

if (!move_uploaded_file($archivo["tmp_name"], $destino)) {
    http_response_code(500);
    echo json_encode(["ok" => false, "mensaje" => "No se pudo guardar la imagen"]);
    exit;
}

// Guardamos solo el nombre del archivo en la base
$stmt = $pdo->prepare("UPDATE productos SET foto = ? WHERE id = ?");
$stmt->execute([$nombreArchivo, $id]);

echo json_encode([
    "ok" => true,
    "mensaje" => "Foto actualizada",
    "foto" => $nombreArchivo,
]);