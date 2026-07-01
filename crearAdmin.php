<?php

require_once "config/database.php";

$db = new Database();

$con = $db->conectar();

$usuario = "admin";

$password = password_hash("12345", PASSWORD_BCRYPT);

$sql = "INSERT INTO usuarios(usuario,password)
VALUES(?,?)";

$stmt = $con->prepare($sql);

$stmt->execute([

    $usuario,
    $password

]);

echo "Administrador creado";