<?php
// ================================
// Conexión a la base de datos PostgreSQL usando PDO
// ================================

// Crear una nueva conexión PDO
$conn = new PDO(
    "pgsql:host=db;dbname=productos", // DSN (Data Source Name):
                                      // - pgsql: indica que es PostgreSQL
                                      // - host=db: nombre del host o contenedor donde está PostgreSQL
                                      // - dbname=productos: nombre de la base de datos a conectar

    "postgres",                        // Usuario de la base de datos
    "postgres",                        // Contraseña del usuario

    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        // Configuración de atributos de PDO:
        // - ATTR_ERRMODE: indica cómo manejar los errores
        // - ERRMODE_EXCEPTION: lanzar una excepción en caso de error (mejor para depuración y control)
    ]
);

// $conn ahora se puede usar para ejecutar consultas y transacciones sobre la base de datos