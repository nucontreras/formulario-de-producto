<?php

/**
 * Verifica si ya existe un producto con el código indicado.
 *
 * Se utiliza como validación previa a la creación de un producto
 * para evitar duplicidad de códigos, tanto desde el backend
 * como en validaciones asincrónicas desde el frontend.
 *
 * @param PDO $conn Conexión activa a la base de datos
 * @param string $codigo Código único del producto
 * @return bool True si el producto existe, false en caso contrario
 */
function existeProductoPorCodigo(PDO $conn, string $codigo): bool
{
    $stmt = $conn->prepare(
        "SELECT 1 FROM producto WHERE codigo = ?"
    );

    $stmt->execute([$codigo]);

    return (bool) $stmt->fetch();
}

/**
 * Inserta un nuevo producto en la base de datos.
 *
 * Recibe un arreglo previamente validado por la capa de validación,
 * por lo que asume que los IDs relacionados (bodega, sucursal, moneda)
 * y los campos obligatorios ya fueron verificados.
 *
 * @param PDO $conn Conexión activa a la base de datos
 * @param array $producto Datos del producto validados
 * @return bool True si la inserción fue exitosa, false en caso contrario
 */
function insertarProducto(PDO $conn, array $producto): bool
{
    $stmt = $conn->prepare("
        INSERT INTO producto
            (codigo, nombre, bodega_id, sucursal_id, moneda_id, precio, materiales, descripcion)
        VALUES
            (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    return $stmt->execute([
        $producto['codigo'],
        $producto['nombre'],
        $producto['bodega'],
        $producto['sucursal'],
        $producto['moneda'],
        $producto['precio'],
        $producto['materiales'],
        $producto['descripcion']
    ]);
}
