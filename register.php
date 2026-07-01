<?php

header("Content-Type: application/json");

require_once "config/database.php";
require_once "config/helpers.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {

    http_response_code(405);

    echo json_encode([
        "mensaje" => "Método no permitido"
    ]);

    exit;
}

$datos = json_decode(file_get_contents("php://input"), true);

if (!$datos) {

    http_response_code(400);

    echo json_encode([
        "mensaje" => "JSON inválido"
    ]);

    exit;
}

$usuario = limpiarTexto($datos["usuario"] ?? "");
$password = limpiarTexto($datos["password"] ?? "");

if ($usuario == "" || $password == "") {

    http_response_code(400);

    echo json_encode([
        "mensaje" => "Debe enviar usuario y contraseña"
    ]);

    exit;
}

if (strlen($usuario) < 3 || strlen($password) < 6) {

    http_response_code(400);

    echo json_encode([
        "mensaje" => "El usuario debe tener al menos 3 caracteres y la contraseña 6"
    ]);

    exit;
}

$db = new Database();
$con = $db->conectar();

/* Verificar si el usuario ya existe */

$sql = "SELECT id FROM usuarios WHERE usuario=?";

$stmt = $con->prepare($sql);

$stmt->execute([$usuario]);

if ($stmt->fetch()) {

    http_response_code(409);

    echo json_encode([
        "mensaje" => "El usuario ya existe"
    ]);

    exit;
}

/* Encriptar contraseña */

$hash = password_hash($password, PASSWORD_BCRYPT);

/* Insertar usuario */

$sql = "INSERT INTO usuarios(usuario,password)
        VALUES(?,?)";

$stmt = $con->prepare($sql);

$stmt->execute([$usuario, $hash]);

http_response_code(201);

echo json_encode([
    "mensaje" => "Usuario registrado correctamente"
]);