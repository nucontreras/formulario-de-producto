// ===============================
// Función genérica para consumir APIs que devuelven JSON
// ===============================
// Centraliza el uso de fetch, validando:
// - Códigos HTTP exitosos
// - Que la respuesta sea JSON válido
// Cualquier error se propaga para ser manejado por el caller.
async function fetchJSON(url, options = {}) {
    const response = await fetch(url, options);
    // Valida errores HTTP (4xx / 5xx).
    if (!response.ok) {
        throw new Error(`Error HTTP ${response.status}`);
    }
    // Intenta parsear la respuesta como JSON.
    try {
        return await response.json();
    } catch {
        // Intenta parsear la respuesta como JSON.
        throw new Error("Respuesta inválida del servidor");
    }
}

// ===============================
// Obtener listado de monedas
// ===============================
// Devuelve un arreglo de monedas disponibles.
async function getMonedas() {
    return fetchJSON('backend/api.php?action=monedas');
}

// ===============================
// Obtener listado de bodegas
// ===============================
// Devuelve un arreglo de bodegas desde el backend
async function getBodegas() {
    return fetchJSON('backend/api.php?action=bodegas');
}

// ===============================
// Obtener sucursales de una bodega específica
// ===============================
// Requiere el ID de la bodega seleccionada.
async function getSucursales(bodegaId) {
    // Validación defensiva para evitar llamadas inválidas.
    if (!bodegaId) {
        throw new Error("ID de bodega inválido");
    }

    return fetchJSON(
        `backend/api.php?action=sucursales&bodega_id=${bodegaId}`
    );
}

// ===============================
// Enviar formulario de producto al backend
// ===============================
// Recibe un FormData ya validado desde el frontend.
// Devuelve la respuesta del backend indicando éxito o error.
async function enviarFormularioAPI(formData) {
    return fetchJSON('backend/api.php?action=guardar', {
        method: 'POST',
        body: formData
    });
}
