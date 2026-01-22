<?php

// Inicializa la conexión a la base de datos.
require 'db.php';
// Controlador que contiene las acciones relacionadas a productos.
require 'controllers/productoController.php';

// Acción solicitada vía query string (?action=...)
$action = $_GET['action'] ?? '';

// Enruta la petición según la acción solicitada.
// Cada caso delega la lógica al controlador correspondiente.
match ($action) {
    // Devuelve el listado de bodegas.
    'bodegas'   => listarBodegas($conn),
    // Devuelve las sucursales asociadas a una bodega.
    'sucursales'=> listarSucursales($conn),
    // Devuelve el listado de monedas disponibles.
    'monedas'   => listarMonedas($conn),
    // Valida y guarda un nuevo producto.
    'guardar'   => guardarProducto($conn),
    default     => jsonResponse(['error' => 'Acción no válida'])
};
