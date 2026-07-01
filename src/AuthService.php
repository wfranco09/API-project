<?php

namespace Winstonfranco\ApiProject;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

require_once __DIR__ . '/../config/config.php';

class AuthService
{
    public function generarToken($usuario)
    {
        $payload = [
            "iss" => "API-PROJECT",
            "iat" => time(),
            "exp" => time() + 3600,
            "usuario" => $usuario
        ];

        return JWT::encode($payload, JWT_SECRET_KEY, 'HS256');
    }

    public function validarToken($token)
    {
        try {

            return JWT::decode(
                $token,
                new Key(JWT_SECRET_KEY, 'HS256')
            );

        } catch (\Exception $e) {

            return false;

        }
    }
}