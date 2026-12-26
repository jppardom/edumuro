<?php
// 1. Sesión y acceso a la asignación o al muro.
$requiereAsignacion = true;
$aceptaMuro = true;
$requiereMuro = true;
require __DIR__ . '/edumuro-contexto.php';

$titulo = 'Nueva publicación';
$editorPublicacion = true;

// 2. Consultas y preparación de datos de esta pantalla.
if (!$error && !$muro['puede_participar']) {
    http_response_code(403);
    $error = 'La participación está cerrada.';
}
if (!$error) {
    try {
        $columnas = filas($pdo_conn, 'SELECT id, titulo, posicion FROM edumuro.columnas WHERE muro_id = ? ORDER BY posicion, id', [$muroId]);
        $publicacionId = parametro('publicacion_id');
        $columnaId = parametro('columna_id');
        $publicacion = null;
        if ($columnaId !== null && !array_key_exists($columnaId, array_column($columnas, 'titulo', 'id'))) {
            http_response_code(404);
            $error = 'La columna no pertenece a este muro.';
        }
        if (!$error && $publicacionId !== null) {
            $publicacion = filas($pdo_conn, 'SELECT titulo, contenido, columna_id, video_url, enlace_url
                FROM edumuro.publicaciones WHERE id = ? AND muro_id = ? AND autor_estudiante_id = ?', [$publicacionId, $muroId, $estudianteId])[0] ?? null;
            if (!$publicacion) {
                http_response_code(404);
                $error = 'La publicación no pertenece a este muro.';
            }
        }
        $titulo = $publicacion ? 'Editar publicación' : 'Nueva publicación';
    } catch (PDOException $ex) {
        $error = errorBase($ex);
    }
}

// 3. Implementa aquí el guardado de la publicación y de sus adjuntos. Revisa también el modal del tablero.
require __DIR__ . '/edumuro-inicio.php';
?>

<!-- Vista de esta pantalla -->
<?php if (!$error): ?>
    <?php
    $editorEnModal = $editorEnModal ?? false;
    $columnaElegida = $publicacion ? $publicacion['columna_id'] : $columnaId;
    ?>
    <section class="editor-publicacion mx-auto<?= $editorEnModal ? ' modal-body' : '' ?>" aria-labelledby="titulo-editor">
        <div class="editor-cabecera">
            <?php if ($editorEnModal): ?>
                <button type="button" class="editor-cerrar btn btn-link" data-dismiss="modal" aria-label="Cerrar publicación">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>
            <?php else: ?>
                <a class="editor-cerrar" aria-label="Volver al muro" href="<?= ruta('ver-muro.php', $contexto) ?>">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </a>
            <?php endif; ?>
            <h1 class="h5 mb-0" id="titulo-editor"><?= $publicacion ? 'Editar publicación' : 'Nueva publicación' ?></h1>
            <button type="button" class="btn editor-publicar ml-auto" disabled>Publicar</button>
        </div>
        <p class="small text-muted">Demostración · los cambios no se guardan.</p>
        <label for="columna">Columna</label>
        <select class="custom-select mb-3" id="columna">
            <option value="">Sin columna</option>
            <?php foreach ($columnas as $columna): ?>
                <option value="<?= h($columna['id']) ?>" <?= (string) $columna['id'] === (string) $columnaElegida ? 'selected' : '' ?>><?= h($columna['titulo']) ?></option>
            <?php endforeach; ?>
        </select>
        <label for="asunto" class="sr-only">Asunto</label>
        <input class="form-control editor-asunto mb-3" id="asunto" placeholder="Asunto" maxlength="150" value="<?= h($publicacion['titulo'] ?? '') ?>">

        <div class="editor-recursos mb-3">
            <div class="editor-opciones">
            <?php foreach ([
                'imagen' => ['fas fa-image', 'Imagen'],
                'archivo' => ['fas fa-file-upload', 'Archivo / PDF'],
                'video' => ['fas fa-play-circle', 'Video'],
                'enlace' => ['fas fa-link', 'Enlace'],
            ] as $tipo => [$icono, $etiqueta]): ?>
                <button type="button" class="editor-opcion" aria-controls="recurso-<?= h($tipo) ?>" aria-expanded="false">
                    <i class="<?= h($icono) ?>" aria-hidden="true"></i>
                    <?= h($etiqueta) ?>
                </button>
            <?php endforeach; ?>
            </div>
            <p class="editor-ayuda mb-0">Añade una imagen, documento, video o enlace web.</p>
            <div id="recurso-imagen" class="editor-recurso" hidden>
                <label for="imagen">Selecciona una imagen</label>
                <input type="file" id="imagen" accept="image/*" class="form-control-file">
            </div>
            <div id="recurso-archivo" class="editor-recurso" hidden>
                <label for="archivo">Selecciona un archivo</label>
                <input type="file" id="archivo" class="form-control-file">
            </div>
            <div id="recurso-video" class="editor-recurso" hidden>
                <label for="video">URL del video</label>
                <input type="url" id="video" class="form-control" value="<?= h($publicacion['video_url'] ?? '') ?>">
            </div>
            <div id="recurso-enlace" class="editor-recurso" hidden>
                <label for="enlace">URL del enlace</label>
                <input type="url" id="enlace" class="form-control" value="<?= h($publicacion['enlace_url'] ?? '') ?>">
            </div>
        </div>
        <label for="contenido-publicacion" class="sr-only">Contenido</label>
        <textarea class="form-control editor-contenido" id="contenido-publicacion" rows="6" placeholder="Escribe algo fantástico..."><?= h($publicacion['contenido'] ?? '') ?></textarea>
        <p class="text-muted small mt-2 mb-0">Adjunto opcional · límite previsto de 5 MB.</p>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/edumuro-fin.php'; ?>

<script>
const controlesRecursos = document.querySelectorAll('.editor-opcion');
controlesRecursos.forEach((control) => {
    control.addEventListener('click', () => {
        const abrir = control.getAttribute('aria-expanded') === 'false';
        controlesRecursos.forEach((opcion) => {
            const mostrar = opcion === control && abrir;
            const recurso = document.getElementById(opcion.getAttribute('aria-controls'));
            opcion.setAttribute('aria-expanded', String(mostrar));
            recurso.hidden = !mostrar;
            if (mostrar) recurso.querySelector('input').focus();
        });
    });
});
</script>
</body>
</html>
