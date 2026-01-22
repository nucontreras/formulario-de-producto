<?php

/**
 * Obtiene todas las monedas registradas en la base de datos.
 *
 * Se utiliza para poblar el selector de monedas en el frontend
 * y para exponer el listado completo vía la API.
 *
 * @param PDO $conn Conexión activa a la base de datos
 * @return array Lista de monedas como arreglos asociativos
 */
function obtenerMonedas(PDO $conn): array
{
    $stmt = $conn->query(
        "SELECT * FROM moneda"
    );

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Verifica si una moneda existe según su ID.
 *
 * Se utiliza en validaciones de backend para asegurar que
 * el ID de moneda recibido desde el frontend es válido
 * antes de persistir información en la base de datos.
 *
 * @param PDO $conn Conexión activa a la base de datos
 * @param int $monedaId ID de la moneda a validar
 * @return bool True si la moneda existe, false en caso contrario
 */
function existeMoneda(PDO $conn, int $monedaId): bool
{
    $stmt = $conn->prepare(
        "SELECT 1 FROM moneda WHERE id = ?"
    );

    $stmt->execute([$monedaId]);

    return (bool) $stmt->fetch();
}