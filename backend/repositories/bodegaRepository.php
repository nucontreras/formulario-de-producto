<?php

/**
 * Obtiene todas las bodegas registradas en la base de datos.
 *
 * @param PDO $conn Conexión activa a la base de datos
 * @return array Lista de bodegas como arreglos asociativos
 */
function obtenerBodegas(PDO $conn): array {
    return $conn
        ->query("SELECT * FROM bodega")
        ->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Verifica si una bodega existe según su ID.
 *
 * Se utiliza principalmente para validaciones de integridad
 * antes de asociar una bodega a otro registro (por ejemplo, un producto).
 *
 * @param PDO $conn Conexión activa a la base de datos
 * @param int $bodegaId ID de la bodega a validar
 * @return bool True si la bodega existe, false en caso contrario
 */
function existeBodega(PDO $conn, int $bodegaId): bool
{
    $stmt = $conn->prepare(
        "SELECT 1 FROM bodega WHERE id = ?"
    );

    $stmt->execute([$bodegaId]);

    return (bool) $stmt->fetch();
}