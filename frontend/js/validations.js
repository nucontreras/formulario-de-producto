
// ===============================
// Validación del código del producto
// ===============================
// Valida formato, longitud y unicidad del código consultando al backend.
async function validarCodigo() {
    const codigo = document.getElementById("codigo").value.trim();
    // Expresiones regulares para las reglas del código
    const regexAlfanumerico = /^[A-Za-z\d]+$/;  // Solo letras y números.
    const regexLetra = /[A-Za-z]/;  // Debe contener al menos una letra.
    const regexNumero = /\d/;  // Debe contener al menos un número.
    // Validación de campo obligatorio.
    if (!codigo) {
        alert("El código del producto no puede estar en blanco.");
        return false;
    }
    // Validación de caracteres permitidos.
    if (!regexAlfanumerico.test(codigo)) {
        alert("El código del producto debe contener solo letras y números");
        return false;
    }
    // Validación de composición mínima (letras y números).
    if (!regexLetra.test(codigo) || !regexNumero.test(codigo)) {
        alert("El código del producto debe contener letras y números");
        return false;
    }
    // Validación de longitud.
    if (codigo.length < 5 || codigo.length > 15) {
        alert("El código del producto debe tener entre 5 y 15 caracteres.");
        return false;
    }
    // Validación de unicidad consultando al backend.
    try {
        const response = await fetch(`backend/api.php?action=check_codigo&codigo=${codigo}`);
        const res = await response.json();

        if (res.exists) {
            alert("El código del producto ya está registrado.");
            return false;
        }
    } catch (error) {
        // Error de comunicación con el backend.
        alert("Error al validar el código del producto.");
        return false;
    }

    return true;
}

// ===============================
// Validación del nombre del producto
// ===============================
function validarNombre(){
    const nombre = document.getElementById("nombre").value.trim();
    // Validación de campo obligatorio.
    if (!nombre){
        alert("El nombre del producto no puede estar en blanco.");
        return false;
    }
    // Validación de longitud.
    if (nombre.length < 2 || nombre.length > 50){
        alert("El nombre del producto debe tener entre 2 y 50 caracteres.");
        return false;
    }

    return true;
}

// ===============================
// Validación de bodega seleccionada
// ===============================
function validarBodega(){
    const bodega = document.getElementById("bodega").value;
    // Verifica que exista una bodega seleccionada.
    if (!bodega){
        alert("Debe seleccionar una bodega.");
        return false;
    }

    return true;
}

// ===============================
// Validación de sucursal seleccionada
// ===============================
function validarSucursal(){
    const sucursal = document.getElementById("sucursal").value;
    // Verifica que exista una sucursal asociada a la bodega.
    if (!sucursal){
        alert("Debe seleccionar una sucursal para la bodega seleccionada.");
        return false;
    }

    return true;
}

// ===============================
// Validación de moneda
// ===============================
function validarMoneda() {
    const moneda = document.getElementById("moneda").value;

    // Verifica que se haya seleccionado una moneda válida.
    if (!moneda) {
        alert("Debe seleccionar una moneda para el producto.");
        return false;
    }

    return true;
}

// ===============================
// Validación del precio del producto
// ===============================
function validarPrecio() {
    const precio = document.getElementById("precio").value.trim();
    // Regex para número positivo con hasta dos decimales.
    const regexPrecio = /^(?:0|[1-9]\d*)(?:\.\d{1,2})?$/;
    // Validación de campo obligatorio
    if (!precio) {
        alert("El precio del producto no puede estar en blanco.");
        return false;
    }
    // Validación de formato numérico.
    if (!regexPrecio.test(precio)) {
        alert("El precio del producto debe ser un número positivo con hasta dos decimales.");
        return false;
    }

    return true;
}

// ===============================
// Validación de materiales seleccionados
// ===============================
function validarMaterial() {
    const materiales = [...document.querySelectorAll('input[name="materiales[]"]:checked')];

    // Mínimo dos materiales.
    if (materiales.length < 2) {
        alert("Debe seleccionar al menos dos materiales para el producto.");
        return false;
    }

    return true;
}

// ===============================
// Validación de la descripción del producto
// ===============================
function validarDescripcion() {
    const descripcion = document.getElementById("descripcion").value.trim();

    // Validación de campo obligatorio.
    if (!descripcion) {
        alert("La descripción del producto no puede estar en blanco.");
        return false;
    }
    // Validación de longitud.
    if (descripcion.length < 10 || descripcion.length > 1000) {
        alert("La descripción del producto debe tener entre 10 y 1000 caracteres.");
        return false;
    }

    return true;
}