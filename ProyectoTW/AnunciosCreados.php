<?php
// Incluir conexión (esto lo usarán tus compañeros para traer datos reales)
require_once 'temples/conexion.php';

try {
    // Consultar los anuncios desde la base de datos
    $stmt = $conn->query("SELECT idAnuncio as id, titulo, descripcion, estado, ubicacion, pagoReferencia, modalidad, tipoAnuncio FROM anuncio ORDER BY fechaPublicacion DESC");
    $mis_anuncios = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $mis_anuncios = [];
    error_log("Error al consultar anuncios: " . $e->getMessage());
}

try {
    // Consultar las postulaciones desde la base de datos
    $stmt = $conn->query("SELECT p.estado, p.fecha, a.titulo as puesto FROM postulacion p 
        INNER JOIN anuncio a ON p.idAnuncio = a.idAnuncio");
    $mis_postulaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $mis_postulaciones = [];
    error_log("Error al consultar postulaciones: " . $e->getMessage());
}
?>

<!DOCTYPE html> 
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chamba Ya </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assents/css/estilos_Anuncios.css">
</head>
<body>

<!-- Header de la aplicación -->
    <header class="cabecera">
        <div class="logo"><i class="fas fa-bolt"></i> Chamba Ya</div>
        <nav class="navegacion-superior">
            <a href="#">Inicio</a>
            <a href="#">Explorar</a>
            <a href="#">Mensajes</a>
            <a href="#">Ayuda</a>
        </nav>
        <div class="cabecera-derecha">
            <div class="barra-busqueda">
                <i class="fas fa-search"></i>
                <input type="text" id="busqueda-global" placeholder="Buscar chamba..." oninput="filtrarAnuncios()">
            </div>
            <div class="perfil-usuario">
                <div class="avatar-usuario">JD</div>
                <span>Juan Doe</span>
            </div>
        </div>
    </header>
<!-- Fin de header -->

    <div class="contenedor-principal">
        <aside class="barra-lateral">
            <div class="seccion-lateral">
                <h4>Ajustes</h4>
                <div class="item-lateral" onclick="cambiarSeccion('datos', event)"><i class="fas fa-user-circle"></i> Mis Datos</div>
                <div class="item-lateral" onclick="cambiarSeccion('postulaciones', event)"><i class="fas fa-paper-plane"></i> Mis Postulaciones</div>
                <div class="item-lateral activo" onclick="cambiarSeccion('anuncios', event)"><i class="fas fa-bullhorn"></i> Anuncios Creados</div>
                <div class="item-lateral" onclick="cambiarSeccion('guardados', event)"><i class="fas fa-bookmark"></i> Anuncios Guardados</div>
                <div class="item-lateral" onclick="cambiarSeccion('historial', event)"><i class="fas fa-history"></i> Historial</div>
            </div>
            <div class="seccion-lateral">
                <h4>Seguridad</h4>
                <div class="item-lateral" onclick="cambiarSeccion('seguridad', event)"><i class="fas fa-shield-alt"></i> Seguridad</div>
                <div class="item-lateral" onclick="cambiarSeccion('preferencias', event)"><i class="fas fa-cog"></i> Preferencias</div>
            </div>
        </aside>




        <main class="contenido">
            <!-- SECCIÓN: ANUNCIOS CREADOS -->
            <section id="seccion-anuncios" class="vista-seccion activo">
                <button class="boton-crear" onclick="prepararCreacion()"><i class="fas fa-plus"></i> Crear Nuevo Anuncio</button>
                <div class="encabezado-seccion">
                    <h2>Anuncios Activos</h2>
                </div>
                <div id="lista-anuncios">
                    <?php if (empty($mis_anuncios)): ?>
                        <p>No tienes anuncios creados todavía.</p>
                    <?php else: ?>
                        <?php foreach ($mis_anuncios as $anuncio): ?>
                            <div class="tarjeta-horizontal">
                                <div class="imagen-tarjeta"><i class="fas fa-image fa-2x"></i></div>
                                <div class="cuerpo-tarjeta">
                                    <h3><?php echo htmlspecialchars($anuncio['titulo']); ?></h3>
                                    <p><?php echo htmlspecialchars($anuncio['descripcion']); ?></p>
                                    <span class="etiqueta-estado estado-<?php echo $anuncio['estado']; ?>">
                                        <?php echo ucfirst($anuncio['estado']); ?>
                                    </span>
                                </div>
                                <div class="acciones-tarjeta">
                                    <?php
                                        // Preparamos el objeto del anuncio para pasarlo a JS de forma segura
                                        $obj_anuncio = [
                                            'id' => $anuncio['id'],
                                            'titulo' => $anuncio['titulo'],
                                            'descripcion' => $anuncio['descripcion'],
                                            'estado' => $anuncio['estado'],
                                            'ubicacion' => $anuncio['ubicacion'],
                                            'pago' => $anuncio['pagoReferencia'],
                                            'modalidad' => $anuncio['modalidad'],
                                            'tipo' => $anuncio['tipoAnuncio']
                                        ];
                                        $json_anuncio = htmlspecialchars(json_encode($obj_anuncio), ENT_QUOTES, 'UTF-8');
                                    ?>
                                    <button class="boton-accion" title="Editar" onclick='abrirEdicion(<?php echo $json_anuncio; ?>)'>
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form action="temples/EliminacionAnuncios.php" method="POST" class="form-eliminar">
                                        <input type="hidden" name="id" value="<?php echo $anuncio['id']; ?>">
                                        <button class="boton-accion" type="submit" onclick="return confirm('¿Estás seguro de que quieres eliminar este anuncio?');">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div> 
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section> 


            <!-- SECCIÓN: DATOS (Necesaria para que el JS no de error) -->
            <section id="seccion-datos" class="vista-seccion">
                <div class="encabezado-seccion"><h2>Mis Datos</h2></div>
                <p>Aquí irá el formulario de perfil.</p>
            </section>

            <!-- SECCIÓN: GUARDADOS -->
            <section id="seccion-guardados" class="vista-seccion">
                <div class="encabezado-seccion"><h2>Anuncios Guardados</h2></div>
                <p>No tienes anuncios guardados.</p>
            </section>


            <!-- SECCIÓN: MIS POSTULACIONES -->
            <section id="seccion-postulaciones" class="vista-seccion">
                <div class="encabezado-seccion"><h2>Mis Postulaciones</h2></div>
                    <?php if (empty($mis_postulaciones)): ?>
                            <p>No tienes postulaciones activas.</p>
                    <?php else: ?>
                        <?php foreach ($mis_postulaciones as $postulacion): ?>
                            <div class="tarjeta-horizontal">
                                <div class="imagen-tarjeta"><i class="fas fa-briefcase"></i></div>
                                <div class="cuerpo-tarjeta">
                                    <h3><?php echo htmlspecialchars($postulacion['puesto']); ?></h3>
                                    <p>Postulado el <?php echo date('d M Y', strtotime($postulacion['fecha'])); ?></p>
                                    <span class="etiqueta-estado estado-<?php echo $postulacion['estado']; ?>">
                                        <?php echo ucfirst($postulacion['estado']); ?>
                                    </span>
                                </div>
                                <div class="acciones-tarjeta">
                                    <button class="boton-accion" onclick="alert('Abriendo chat...')"><i class="fas fa-comment"></i> Chat</button>
                                </div>
                            </div>
                        <?php endforeach; ?>   
                        <?php endif; ?>                   
            </section>
        </main>
    </div>


    <!-- MODAL: CREAR ANUNCIO -->
    <div id="modal-crear" class="superposicion-modal">
        <div class="contenido-modal">
            <span class="cerrar-modal" onclick="cerrarModal('modal-crear')">&times;</span>
            <h3>Publicar Nueva Chamba</h3>
            <form id="formulario-anuncio" action="temples/guardar_anuncio.php" method="POST">
                <input type="hidden" name="id" id="form-id-anuncio">
                <div class="grupo-formulario">
                    <label>Título del Anuncio</label>
                    <input type="text" name="titulo" id="titulo-chamba" placeholder="Ej: Ayudante de cocina" required>
                </div>
                <div class="grupo-formulario">
                    <label>Descripción detallada</label>
                    <textarea name="descripcion" id="desc-chamba" rows="3" maxlength="200" oninput="actualizarContador(this)"></textarea>
                    <small id="contador-chars" class="contador-derecha">0/200</small>
                </div>
                <div class="fila-formulario">
                    <div class="grupo-formulario">
                        <label>Ubicación</label>
                        <input type="text" name="ubicacion" id="ubicacion-chamba" placeholder="Ciudad o Distrito">
                    </div>
                    <div class="grupo-formulario">
                        <label>Pago Referencial (S/.)</label>
                        <input type="number" name="pago" id="pago-chamba" placeholder="0.00">
                    </div>
                </div>
                <div class="fila-formulario">
                    <div class="grupo-formulario">
                        <label>Modalidad</label>
                        <select name="modalidad" id="modalidad-chamba">
                            <option value="Presencial">Presencial</option>
                            <option value="Remoto">Remoto</option>
                            <option value="Híbrido">Híbrido</option>
                        </select>
                    </div>
                    <div class="grupo-formulario">
                        <label>Tipo de Anuncio</label>
                        <select name="tipo" id="tipo-chamba">
                            <option value="Trabajo">Busco Empleado (Trabajo)</option>
                            <option value="Servicio">Ofrezco mis servicios</option>
                        </select>
                    </div>
                </div>
                <div class="grupo-formulario">
                    <label>Estado</label>
                    <select name="estado" id="estado-chamba">
                        <option value="activo">Activo</option>
                        <option value="oculto">Oculto</option>
                    </select>
                </div>
                <div class="grupo-formulario">
                    <label>Categorías</label>
                    <div class="selector-etiquetas">
                        <span class="opcion-etiqueta" onclick="agregarEtiqueta('Limpieza')">Limpieza</span>
                        <span class="opcion-etiqueta" onclick="agregarEtiqueta('Construcción')">Construcción</span>
                        <span class="opcion-etiqueta" onclick="agregarEtiqueta('Mudanza')">Mudanza</span>
                    </div>
                    <div id="contenedor-etiquetas" class="selector-etiquetas"></div>
                </div>
                <button type="submit" class="boton-crear boton-ancho-total">Publicar Ahora</button>
            </form>
        </div>
    </div>

    <div id="contenedor-notificaciones"></div>
    <script src="assents/js/script_Anuncios.js"></script>
</body>
</html>
