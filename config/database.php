<?php

class Database
{
    private $host = "localhost";
    private $db = "api_rest";
    private $user = "root";
    private $pass = "";

    public function conectar()
    {
        try {

            $conexion = new PDO(
                "mysql:host={$this->host};port=3307;dbname={$this->db};charset=utf8",
                $this->user,
                $this->pass
            );

            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $conexion;

        } catch (PDOException $e) {

            die("Error: " . $e->getMessage());

        }
    }
}