<?php
require "conexion.php";

// Leemos el JSON que manda React
$datos = json_decode(file_get_contents("php://input"), true);

$nombre   = trim($datos["nombre"] ?? "");
$email    = trim($datos["email"] ?? "");
$password = $datos["password"] ?? "";
$rol      = $datos["rol"] ?? "";

// Validaciones básicas
if ($nombre === "" || $email === "" || $password === "" || $rol === "") {
    http_response_code(400);
    echo json_encode(["ok" => false, "mensaje" => "Faltan datos obligatorios"]);
    exit;
}

if (!in_array($rol, ["maker", "comprador"], true)) {
    http_response_code(400);
    echo json_encode(["ok" => false, "mensaje" => "Rol inválido"]);
    exit;
}

// Verificamos que el email no exista ya
$stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    http_response_code(409);
    echo json_encode(["ok" => false, "mensaje" => "Ese email ya está registrado"]);
    exit;
}

// Hasheamos la contraseña (NUNCA se guarda en texto plano)
$hash = password_hash($password, PASSWORD_DEFAULT);

// Insertamos con consulta preparada (a prueba de inyección SQL)
$stmt = $pdo->prepare(
    "INSERT INTO usuarios (nombre, email, password, rol) VALUES (?, ?, ?, ?)"
);
$stmt->execute([$nombre, $email, $hash, $rol]);

echo json_encode([
    "ok" => true,
    "mensaje" => "Usuario registrado con éxito",
    "usuario" => [
        "id"     => $pdo->lastInsertId(),
        "nombre" => $nombre,
        "email"  => $email,
        "rol"    => $rol,
    ],
]);