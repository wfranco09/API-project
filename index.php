}<?php

header("Content-Type: application/json");

require_once "config/database.php";
require_once "vendor/autoload.php";
require_once "src/AuthService.php";

use Winstonfranco\ApiProject\AuthService;

$metodo = $_SERVER["REQUEST_METHOD"];

// Obtener encabezados
$headers = getallheaders();

// Verificar si existe Authorization
if (!isset($headers["Authorization"])) {

    http_response_code(401);

    echo json_encode([
        "mensaje" => "Token requerido"
    ]);

    exit;
}

// Quitar "Bearer "
$token = trim(str_replace("Bearer", "", $headers["Authorization"]));

$auth = new AuthService();

// Validar JWT
if (!$auth->validarToken($token)) {

    http_response_code(401);

    echo json_encode([
        "mensaje" => "Token inválido"
    ]);

    exit;
}

switch ($metodo) {

    case "GET":
        require "api/products.php";
        obtenerProductos();
        break;

    case "POST":
        require "api/products.php";
        crearProducto();
        break;

    case "PUT":
        require "api/products.php";
        actualizarProducto();
        break;

    case "DELETE":
        require "api/products.php";
        eliminarProducto();
        break;

    default:
        http_response_code(405);

        echo json_encode([
            "mensaje" => "Método no permitido"
        ]);
}