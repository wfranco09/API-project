<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/helpers.php";

function crearProducto()
{

    $db = new Database();
    $conexion = $db->conectar();

    $datos = json_decode(file_get_contents("php://input"), true);

    if (!is_array($datos)) {
        http_response_code(400);
        echo json_encode(["mensaje" => "JSON inválido"]);
        return;
    }

    $codigo = limpiarTexto($datos["codigo"] ?? "");
    $producto = limpiarTexto($datos["producto"] ?? "");
    $precio = validarDecimal($datos["precio"] ?? "");
    $cantidad = validarEntero($datos["cantidad"] ?? "");

    if ($codigo === "" || $producto === "") {
        http_response_code(400);
        echo json_encode(["mensaje" => "Debe enviar código y nombre del producto"]);
        return;
    }

    if ($precio === false || $precio < 0) {
        http_response_code(400);
        echo json_encode(["mensaje" => "El precio debe ser un número válido"]);
        return;
    }

    if ($cantidad === false || $cantidad < 0) {
        http_response_code(400);
        echo json_encode(["mensaje" => "La cantidad debe ser un número entero válido"]);
        return;
    }

    $sql = "INSERT INTO productos(codigo,producto,precio,cantidad)
            VALUES(?,?,?,?)";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([

        $codigo,
        $producto,
        $precio,
        $cantidad

    ]);

    http_response_code(201);

    echo json_encode([

        "mensaje" => "Producto agregado correctamente"

    ]);

}

function obtenerProductos()
{

    $db = new Database();

    $conexion = $db->conectar();

    $sql = "SELECT * FROM productos";

    $stmt = $conexion->query($sql);

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

}

function actualizarProducto()
{

    $db = new Database();

    $conexion = $db->conectar();

    $datos = json_decode(file_get_contents("php://input"), true);

    if (!is_array($datos)) {
        http_response_code(400);
        echo json_encode(["mensaje" => "JSON inválido"]);
        return;
    }

    $id = validarEntero($datos["id"] ?? "");
    $codigo = limpiarTexto($datos["codigo"] ?? "");
    $producto = limpiarTexto($datos["producto"] ?? "");
    $precio = validarDecimal($datos["precio"] ?? "");
    $cantidad = validarEntero($datos["cantidad"] ?? "");

    if ($id === false || $id <= 0) {
        http_response_code(400);
        echo json_encode(["mensaje" => "El id del producto es inválido"]);
        return;
    }

    if ($codigo === "" || $producto === "") {
        http_response_code(400);
        echo json_encode(["mensaje" => "Debe enviar código y nombre del producto"]);
        return;
    }

    if ($precio === false || $precio < 0) {
        http_response_code(400);
        echo json_encode(["mensaje" => "El precio debe ser un número válido"]);
        return;
    }

    if ($cantidad === false || $cantidad < 0) {
        http_response_code(400);
        echo json_encode(["mensaje" => "La cantidad debe ser un número entero válido"]);
        return;
    }

    $sql = "UPDATE productos
          SET codigo=?,
              producto=?,
              precio=?,
              cantidad=?
          WHERE id=?";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([

        $codigo,
        $producto,
        $precio,
        $cantidad,
        $id

    ]);

    if ($stmt->rowCount() > 0) {

    echo json_encode([
        "mensaje" => "Producto actualizado correctamente"
    ]);

} else {

    http_response_code(404);

    echo json_encode([
        "mensaje" => "Producto no encontrado"
    ]);

}

}

function eliminarProducto()
{

    $db = new Database();

    $conexion = $db->conectar();

    $datos = json_decode(file_get_contents("php://input"), true);

    if (!is_array($datos)) {
        http_response_code(400);
        echo json_encode(["mensaje" => "JSON inválido"]);
        return;
    }

    $id = validarEntero($datos["id"] ?? "");

    if ($id === false || $id <= 0) {
        http_response_code(400);
        echo json_encode(["mensaje" => "El id del producto es inválido"]);
        return;
    }

    $sql = "DELETE FROM productos WHERE id=?";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([

        $id

    ]);

   if ($stmt->rowCount() > 0) {

    echo json_encode([
        "mensaje" => "Producto eliminado correctamente"
    ]);

} else {

    http_response_code(404);

    echo json_encode([
        "mensaje" => "Producto no encontrado"
    ]);

}
}