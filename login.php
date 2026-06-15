<?php
require "conexion.php";

$datos = json_decode(file_get_contents("php://input"), true);

$email    = trim($datos["email"] ?? "");
$password = $datos["password"] ?? "";

if ($email === "" || $password === "") {
    http_response_code(400);
    echo json_encode(["ok" => false, "mensaje" => "Faltan email o contraseña"]);
    exit;
}

// Buscamos el usuario por email
$stmt = $pdo->prepare("SELECT id, nombre, email, password, rol FROM usuarios WHERE email = ?");
$stmt->execute([$email]);
$usuario = $stmt->fetch();

// Verificamos que exista Y que la contraseña coincida con el hash guardado
if (!$usuario || !password_verify($password, $usuario["password"])) {
    http_response_code(401);
    echo json_encode(["ok" => false, "mensaje" => "Email o contraseña incorrectos"]);
    exit;
}

// No devolvemos el hash de la contraseña al front
unset($usuario["password"]);

echo json_encode([
    "ok" => true,
    "mensaje" => "Login exitoso",
    "usuario" => $usuario,
]);