<?php

/**
 * Obtiene todas las sucursales asociadas a una bodega específica.
 *
 * Se utiliza principalmente para poblar listados dependientes
 * (por ejemplo, selects dinámicos en el frontend) en función
 * de la bodega seleccionada.
 *
 * @param PDO $conn Conexión activa a la base de datos
 * @param int $bodegaId ID de la bodega
 * @return array Lista de sucursales asociadas a la bodega
 */
function obtenerSucursalesPorBodega(PDO $conn, int $bodegaId): array {
    $stmt = $conn->prepare(
        "SELECT * FROM sucursal WHERE bodega_id = ?"
    );
    $stmt->execute([$bodegaId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Verifica si una sucursal pertenece a una bodega específica.
 *
 * Función de apoyo para validaciones de integridad referencial
 * a nivel de aplicación, evitando combinaciones inválidas de
 * bodega–sucursal antes de persistir datos.
 *
 * @param PDO $conn Conexión activa a la base de datos
 * @param int $sucursalId ID de la sucursal
 * @param int $bodegaId ID de la bodega
 * @return bool True si la sucursal pertenece a la bodega, false en caso contrario
 */
function sucursalPerteneceABodega(
    PDO $conn,
    int $sucursalId,
    int $bodegaId
): bool {
    $stmt = $conn->prepare(
        "SELECT 1 
         FROM sucursal 
         WHERE id = ? AND bodega_id = ?"
    );

    $stmt->execute([$sucursalId, $bodegaId]);

    return (bool) $stmt->fetch();
}