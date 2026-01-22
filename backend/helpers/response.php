<?php

// Envía una respuesta JSON y detiene la ejecución.
function jsonResponse(array $data): void {
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Envía una respuesta JSON y detiene la ejecución.
function errorResponse(string $message): void {
    jsonResponse([
        'success' => false,
        'message' => $message
    ]);
}
