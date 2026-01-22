<?php
// Funciones de respuesta estándar en formato JSON (éxito / error).
require_once __DIR__ . '/../helpers/response.php';
// Repositorios usados para validar existencia de entidades en BD
require_once __DIR__ . '/../repositories/bodegaRepository.php';
require_once __DIR__ . '/../repositories/monedaRepository.php';
require_once __DIR__ . '/../repositories/sucursalRepository.php';

/**
 * Valida el código del producto.
 *
 * Reglas:
 * - No puede estar vacío
 * - Solo caracteres alfanuméricos
 * - Debe contener al menos una letra y un número
 * - Largo entre 5 y 15 caracteres
 * - No debe existir previamente en la base de datos
 */
function validarCodigo(PDO $conn, string $codigo): void {
    if ($codigo === '') {
        errorResponse("El código del producto no puede estar en blanco.");
    }

    if (!preg_match('/^[A-Za-z0-9]+$/', $codigo)) {
        errorResponse("El código del producto debe contener solo letras y números.");
    }

    if (!preg_match('/[A-Za-z]/', $codigo) || !preg_match('/\d/', $codigo)) {
        errorResponse("El código del producto debe contener letras y números.");
    }

    if (strlen($codigo) < 5 || strlen($codigo) > 15) {
        errorResponse("El código del producto debe tener entre 5 y 15 caracteres.");
    }

    // Verifica unicidad del código en la base de datos.
    $stmt = $conn->prepare(
        "SELECT 1 FROM producto WHERE codigo = ?"
    );
    $stmt->execute([$codigo]);

    if ($stmt->fetch()) {
        errorResponse("El código del producto ya está registrado.");
    }
}

/**
 * Valida el nombre del producto.
 */
function validarNombre(string $nombre): void {
    if ($nombre === '') {
        errorResponse("El nombre del producto no puede estar en blanco.");
    }

    if (strlen($nombre) < 2 || strlen($nombre) > 50) {
        errorResponse("El nombre del producto debe tener entre 2 y 50 caracteres.");
    }
}

/**
 * Valida el precio del producto.
 *
 * Formato esperado:
 * - Número positivo
 * - Hasta dos decimales
 */
function validarPrecio(string $precio): void {
    if ($precio === '') {
        errorResponse("El precio del producto no puede estar en blanco.");
    }

    if (!preg_match('/^\d+(\.\d{1,2})?$/', $precio)) {
        errorResponse("El precio del producto debe ser un número positivo con hasta dos decimales.");
    }
}

/**
 * Valida el precio del producto.
 *
 * Formato esperado:
 * - Número positivo
 * - Hasta dos decimales
 */
function validarMateriales(array $materiales): string {
    if (count($materiales) < 2) {
        errorResponse("Debe seleccionar al menos dos materiales para el producto.");
    }

    // Lista de materiales permitidos.
    $materialesPermitidos = ['Plástico', 'Metal', 'Madera', 'Vidrio', 'Textil'];

    // Validar que todos los materiales estén en la lista permitida
    foreach ($materiales as $material) {
        if (!in_array($material, $materialesPermitidos, true)) {
            errorResponse("Material no válido: {$material}");
        }
    }

    return implode(', ', $materiales);
}

/**
 * Valida la descripción del producto.
 */
function validarDescripcion(string $descripcion): void {
    if ($descripcion === '') {
        errorResponse("La descripción del producto no puede estar en blanco.");
    }

    if (strlen($descripcion) < 10 || strlen($descripcion) > 1000) {
        errorResponse("La descripción del producto debe tener entre 10 y 1000 caracteres.");
    }
}

/**
 * Valida que la bodega exista y haya sido seleccionada.
 */
function validarBodega(PDO $conn, $bodegaId): void
{
    if ($bodegaId === '' || $bodegaId === null) {
        errorResponse("Debe seleccionar una bodega.");
    }

    if (!existeBodega($conn, (int) $bodegaId)) {
        errorResponse("La bodega seleccionada no es válida.");
    }
}

/**
 * Valida que la sucursal exista y pertenezca a la bodega seleccionada.
 */
function validarSucursal(PDO $conn, $sucursalId, $bodegaId): void
{
    if ($sucursalId === '' || $sucursalId === null) {
        errorResponse(
            "Debe seleccionar una sucursal para la bodega seleccionada."
        );
    }

    if (!sucursalPerteneceABodega(
        $conn,
        (int) $sucursalId,
        (int) $bodegaId
    )) {
        errorResponse(
            "La sucursal seleccionada no pertenece a la bodega."
        );
    }
}

/**
 * Valida que la moneda exista y haya sido seleccionada.
 */
function validarMoneda(PDO $conn, $monedaId): void
{
    if ($monedaId === '' || $monedaId === null) {
        errorResponse("Debe seleccionar una moneda para el producto.");
    }

    if (!existeMoneda($conn, (int) $monedaId)) {
        errorResponse("La moneda seleccionada no es válida.");
    }
}

/**
 * Valida integralmente los datos del producto.
 *
 * - Centraliza todas las validaciones de negocio
 * - Normaliza valores antes de persistir
 * - Retorna un arreglo limpio y consistente para el repositorio
 */
function validarProducto(PDO $conn, array $data): array {
    $codigo = trim($data['codigo'] ?? '');
    $nombre = trim($data['nombre'] ?? '');
    $precio = trim($data['precio'] ?? '');
    $descripcion = trim($data['descripcion'] ?? '');

    validarCodigo($conn, $codigo);
    validarNombre($nombre);
    validarBodega($conn, $data['bodega'] ?? '');
    validarSucursal(
        $conn,
        $data['sucursal'] ?? '',
        $data['bodega']
    );
    validarMoneda($conn, $data['moneda'] ?? '');
    validarPrecio($precio);

    $materialesTexto = validarMateriales($data['materiales'] ?? []);
    validarDescripcion($descripcion);

    return [
        'codigo' => $codigo,
        'nombre' => $nombre,
        'bodega' => $data['bodega'],
        'sucursal' => $data['sucursal'],
        'moneda' => $data['moneda'],
        'precio' => $precio,
        'materiales' => $materialesTexto,
        'descripcion' => $descripcion
    ];
}