<?php
// Repositorios: encapsulan el acceso a datos (consultas a BD).
require_once __DIR__ . '/../repositories/bodegaRepository.php';
require_once __DIR__ . '/../repositories/sucursalRepository.php';
require_once __DIR__ . '/../repositories/monedaRepository.php';
require_once __DIR__ . '/../repositories/productoRepository.php';
// Validador: contiene toda la lógica de validación de negocio del producto
require_once __DIR__ . '/../validators/productoValidator.php';
// Helpers de respuesta HTTP (JSON estandarizado)
require_once __DIR__ . '/../helpers/response.php';

/**
 * Retorna la lista completa de bodegas. Endpoint de solo lectura.
 */
function listarBodegas(PDO $conn): void {
    jsonResponse(obtenerBodegas($conn));
}

/**
 * Retorna las sucursales asociadas a una bodega específica.
 * Si no se envía bodega_id, devuelve un arreglo vacío.
 */
function listarSucursales(PDO $conn): void {
    $id = $_GET['bodega_id'] ?? null;
    if (!$id) {
        jsonResponse([]);
    }
    jsonResponse(obtenerSucursalesPorBodega($conn, (int)$id));
}

/**
 * Retorna todas las monedas disponibles
 * Usado para poblar el selector de moneda en el frontend
 */
function listarMonedas(PDO $conn): void
{
    echo json_encode(
        obtenerMonedas($conn)
    );
    exit;
}

/**
 * Verifica si un código de producto ya existe en la base de datos
 * Utilizado por el frontend para validación previa
 */
function verificarCodigo(PDO $conn, string $codigo): void
{
    echo json_encode([
        'exists' => existeProductoPorCodigo($conn, $codigo)
    ]);
    exit;
}

/**
 * Valida y guarda un nuevo producto
 * - Ejecuta todas las validaciones de negocio
 * - Inserta el producto solo si las validaciones son exitosas
 */
function guardarProducto(PDO $conn): void {
    // Valida datos y normaliza el payload.
    $producto = validarProducto($conn, $_POST);
    // Valida datos y normaliza el payload.
    $ok = insertarProducto($conn, $producto);
    // Respuesta estándar para el frontend.
    jsonResponse([
        'success' => $ok,
        'message' => $ok
            ? 'Producto guardado correctamente'
            : 'No se pudo guardar el producto'
    ]);
}
