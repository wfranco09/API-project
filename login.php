<?php

header("Content-Type: application/json");

require_once "vendor/autoload.php";
require_once "config/database.php";
require_once "config/helpers.php";

use Winstonfranco\ApiProject\AuthService;

$db = new Database();

$con = $db->conectar();

$datos = json_decode(file_get_contents("php://input"), true);

if (!is_array($datos)) {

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

$sql = "SELECT * FROM usuarios WHERE usuario=?";

$stmt = $con->prepare($sql);

$stmt->execute([$usuario]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {

    http_response_code(401);

    echo json_encode([
        "mensaje" => "Usuario incorrecto"
    ]);

    exit;
}

if (!password_verify($password, $user["password"])) {

    http_response_code(401);

    echo json_encode([
        "mensaje" => "Contraseña incorrecta"
    ]);

    exit;
}

$auth = new AuthService();

$token = $auth->generarToken($usuario);

echo json_encode([

    "token"=>$token

]);