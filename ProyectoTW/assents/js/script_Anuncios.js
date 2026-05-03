console.log("Script de Chamba Ya cargado.");

// Cambio de secciones (SPA)
function cambiarSeccion(nombreSeccion, e) {
    document.querySelectorAll('.vista-seccion').forEach(s => s.classList.remove('activo'));
    document.querySelectorAll('.item-lateral').forEach(i => i.classList.remove('activo'));
    
    const seccionDestino = document.getElementById('seccion-' + nombreSeccion);
    if(seccionDestino) seccionDestino.classList.add('activo');
    
    if (e && e.currentTarget) {
        e.currentTarget.classList.add('activo');
    }
} 
// Lógica de Modales
function abrirModal(id) { 
    const modal = document.getElementById(id);
    if (modal) modal.classList.add('activo');
}
function cerrarModal(id) { 
    const modal = document.getElementById(id);
    if (modal) modal.classList.remove('activo');
}

// Contador de Caracteres
function actualizarContador(el) {
    document.getElementById('contador-chars').textContent = `${el.value.length}/200`;
}

// Notificaciones (Toasts)
function mostrarNotificacion(mensaje) {
    const contenedor = document.getElementById('contenedor-notificaciones');
    const toast = document.createElement('div');
    toast.className = 'notificacion';
    toast.innerHTML = `<i class="fas fa-check-circle" style="color:var(--exito)"></i> ${mensaje}`;
    contenedor.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

// Sistema de Etiquetas
const etiquetasActivas = new Set();
function agregarEtiqueta(nombre) {
    if(etiquetasActivas.has(nombre)) return;
    etiquetasActivas.add(nombre);
    renderizarEtiquetas();
}

function eliminarEtiqueta(nombre) {
    etiquetasActivas.delete(nombre);
    renderizarEtiquetas();
}

function renderizarEtiquetas() {
    const div = document.getElementById('contenedor-etiquetas');
    div.innerHTML = '';
    etiquetasActivas.forEach(et => {
        div.innerHTML += `<span class="etiqueta-seleccionada">${et} <i class="fas fa-times" onclick="eliminarEtiqueta('${et}')" style="cursor:pointer"></i></span>`;
    });
}

// Preparar el modal para crear un anuncio nuevo
function prepararCreacion() {
    const modal = document.getElementById('modal-crear');
    if (!modal) return console.error("No se encontró el modal-crear");

    // Restaurar textos y destino del formulario
    const form = document.getElementById('formulario-anuncio');
    if (form) {
        form.reset();
        form.action = "temples/guardar_anuncio.php";
        const h3 = modal.querySelector('h3');
        if (h3) h3.textContent = "Publicar Nueva Chamba";
        const btn = modal.querySelector('button[type="submit"]');
        if (btn) btn.textContent = "Publicar Ahora";
    }

    const idInput = document.getElementById('form-id-anuncio');
    if (idInput) idInput.value = "";
    if (document.getElementById('ubicacion-chamba')) document.getElementById('ubicacion-chamba').value = "";
    if (document.getElementById('pago-chamba')) document.getElementById('pago-chamba').value = "";
    if (document.getElementById('modalidad-chamba')) document.getElementById('modalidad-chamba').value = "Presencial";
    if (document.getElementById('tipo-chamba')) document.getElementById('tipo-chamba').value = "Trabajo";
    
    etiquetasActivas.clear();
    renderizarEtiquetas();
    
    const descInput = document.getElementById('desc-chamba');
    if (descInput) actualizarContador(descInput);

    abrirModal('modal-crear');
}

// Función para abrir el modal con los datos cargados para editar
function abrirEdicion(anuncio) {
    const modal = document.getElementById('modal-crear');
    if (!modal) return console.error("No se encontró el modal-crear");

    const form = document.getElementById('formulario-anuncio');
    if (form) {
        form.action = "temples/editar_anuncio.php";
        const h3 = modal.querySelector('h3');
        if (h3) h3.textContent = "Editar Anuncio";
        const btn = modal.querySelector('button[type="submit"]');
        if (btn) btn.textContent = "Guardar Cambios";
    }

    // Rellenar campos
    if (document.getElementById('form-id-anuncio')) document.getElementById('form-id-anuncio').value = anuncio.id;
    if (document.getElementById('titulo-chamba')) document.getElementById('titulo-chamba').value = anuncio.titulo;
    if (document.getElementById('desc-chamba')) document.getElementById('desc-chamba').value = anuncio.descripcion;
    
    if (document.getElementById('ubicacion-chamba')) document.getElementById('ubicacion-chamba').value = anuncio.ubicacion;
    if (document.getElementById('pago-chamba')) document.getElementById('pago-chamba').value = anuncio.pago;
    if (document.getElementById('modalidad-chamba')) document.getElementById('modalidad-chamba').value = anuncio.modalidad;
    if (document.getElementById('tipo-chamba')) document.getElementById('tipo-chamba').value = anuncio.tipo;
    if (document.getElementById('estado-chamba')) document.getElementById('estado-chamba').value = anuncio.estado;

    const descInput = document.getElementById('desc-chamba');
    if (descInput) actualizarContador(descInput);
    abrirModal('modal-crear');
}

// Función de búsqueda para filtrar anuncios en tiempo real
function filtrarAnuncios() {
    const filtro = document.getElementById('busqueda-global').value.toLowerCase();
    const anuncios = document.querySelectorAll('.tarjeta-horizontal');
    
    anuncios.forEach(anuncio => {
        const texto = anuncio.querySelector('h3').textContent.toLowerCase();
        anuncio.style.display = texto.includes(filtro) ? 'flex' : 'none';
    });
}

function confirmarEliminar(nombre, boton) {
    if(confirm(`¿Estás seguro de eliminar el anuncio de ${nombre}?`)) {
        boton.closest('.tarjeta-horizontal').remove();
        mostrarNotificacion("Anuncio eliminado correctamente");
    }
}  