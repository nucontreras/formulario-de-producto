// ===============================
// Carga inicial de datos al cargar la página
// ===============================
document.addEventListener("DOMContentLoaded", async () => {
    try {
        // Obtener bodegas desde el backend
        const bodegas = await getBodegas();
        // Inicializar select de bodegas
        bodega.innerHTML = '<option value=""></option>';
        bodegas.forEach(b =>
            bodega.innerHTML += `<option value="${b.id}">${b.nombre}</option>`
        );

        // Obtener monedas desde el backend.
        const monedas = await getMonedas();
        // Inicializar select de monedas.
        moneda.innerHTML = '<option value=""></option>';
        monedas.forEach(m =>
            moneda.innerHTML += `<option value="${m.id}">${m.nombre}</option>`
        );
    } catch (error) {
        // Error general al cargar datos base necesarios para el formulario.
        alert("Error al cargar datos iniciales.");
        console.error(error);
    }
});

// ===============================
// Carga dinámica de sucursales según bodega seleccionada
// ===============================
bodega.onchange = async () => {
    // Si no hay bodega seleccionada, no se realiza ninguna acción.
    if (!bodega.value) return;

    try {
        // Obtener sucursales asociadas a la bodega seleccionada.
        const sucursales = await getSucursales(bodega.value);
        // Inicializar select de sucursales.
        sucursal.innerHTML = '<option value=""></option>';
        sucursales.forEach(s =>
            sucursal.innerHTML += `<option value="${s.id}">${s.nombre}</option>`
        );
    } catch (error) {
        // Manejo de error en la carga de sucursales.
        alert("Error al cargar las sucursales.");
        console.error(error);

        // Limpia el select para evitar estados inconsistentes.
        sucursal.innerHTML = '<option value=""></option>';
    }
};


// ===============================
// Construcción del FormData para el envío al backend
// ===============================
function construirFormData() {
    // Obtener materiales seleccionados.
    const materiales = [...document.querySelectorAll('input[name="materiales[]"]:checked')];
    // Construir objeto FormData con los valores del formulario.
    const formData = new FormData();
    formData.append("codigo", codigo.value);
    formData.append("nombre", nombre.value);
    formData.append("bodega", bodega.value);
    formData.append("sucursal", sucursal.value);
    formData.append("moneda", moneda.value);
    formData.append("precio", precio.value);
    // Agregar cada material seleccionado
    materiales.forEach(m => formData.append("materiales[]", m.value));
    formData.append("descripcion", descripcion.value);

    return formData;
}

function limpiarFormulario() {
    // Limpiar campos de texto
    document.getElementById('codigo').value = '';
    document.getElementById('nombre').value = '';
    document.getElementById('precio').value = '';
    document.getElementById('descripcion').value = '';

    // Resetear selects
    document.getElementById('bodega').value = '';
    document.getElementById('moneda').value = '';

    // Limpiar y resetear sucursal (select dependiente)
    const sucursal = document.getElementById('sucursal');
    sucursal.innerHTML = '<option value=""></option>';

    // Desmarcar todos los checkboxes de materiales
    document
        .querySelectorAll('input[name="materiales[]"]')
        .forEach(cb => cb.checked = false);

    // Enfocar el primer campo para ingreso rápido
    document.getElementById('codigo').focus();
}

// ===============================
// Flujo principal de guardado del producto
// ===============================
async function guardarProducto(){
    // Validaciones del frontend (ordenadas y cortando el flujo si falla alguna).
    if (!(await validarCodigo())) return;
    if (!validarNombre()) return;
    if (!validarBodega()) return;
    if (!validarSucursal()) return;
    if (!validarMoneda()) return;
    if (!validarPrecio()) return;
    if (!validarMaterial()) return;
    if (!validarDescripcion()) return;

    // Construir datos a enviar.
    const formData = construirFormData();
    // Manejo de respuesta del backend
    const res = await enviarFormularioAPI(formData);

    // Manejo de respuesta del backend.
    if (res.success) {
        // Limpiando las entradas del formulario.
        limpiarFormulario();
        // Mostrando un mensaje de éxito.
        alert("Producto guardado correctamente");
    } else {
        alert(res.message || "Error al guardar el producto.");
    }
}
