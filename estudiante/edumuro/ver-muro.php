<?php
// 1. Sesión y acceso a la asignación o al muro.
$requiereAsignacion = true;
$aceptaMuro = true;
$requiereMuro = true;
require __DIR__ . '/edumuro-contexto.php';

$titulo = 'Tablero';
$publicacion = $columnaId = null;

// 2. Consultas y preparación de datos de esta pantalla.
if (!$error) {
    try {
        $columnas = filas($pdo_conn, 'SELECT id, titulo, posicion FROM edumuro.columnas WHERE muro_id = ? ORDER BY posicion, id', [$muroId]);

        $publicaciones = filas($pdo_conn, "SELECT p.id, p.autor_estudiante_id, p.columna_id, p.titulo, p.contenido, p.estado, p.creado_en, p.video_url, p.enlace_url,
                       CONCAT_WS(' ', d.nombre, d.apellidos) AS docente,
                       CONCAT_WS(' ', e.nombre_1, e.nombre_2, e.apellido_1, e.apellido_2) AS estudiante
                FROM edumuro.publicaciones p
                LEFT JOIN docente d ON d.id_docente = p.autor_docente_id
                LEFT JOIN estudiante e ON e.id_estudiante = p.autor_estudiante_id
                WHERE p.muro_id = ? AND p.estado = 'publicada' ORDER BY p.creado_en DESC, p.id DESC", [$muroId]);

        $adjuntos = filas($pdo_conn, 'SELECT ad.publicacion_id, ad.nombre_original, ad.tipo_mime, ad.tamano_bytes
           FROM edumuro.adjuntos ad JOIN edumuro.publicaciones p ON p.id = ad.publicacion_id
           WHERE p.muro_id = ? AND p.estado = ? ORDER BY ad.id', [$muroId, 'publicada']);

        $comentariosPorPublicacion = [];
        foreach (filas($pdo_conn, 'SELECT c.publicacion_id, c.contenido, c.creado_en
            FROM edumuro.comentarios c JOIN edumuro.publicaciones p ON p.id = c.publicacion_id
            WHERE p.muro_id = ? AND p.estado = ? ORDER BY c.creado_en, c.id', [$muroId, 'publicada']) as $comentario) {
            $comentariosPorPublicacion[$comentario['publicacion_id']][] = $comentario;
        }

        $reaccionesPorPublicacion = [];
        foreach (filas($pdo_conn, 'SELECT r.publicacion_id, r.tipo, COUNT(*) AS total
            FROM edumuro.reacciones r JOIN edumuro.publicaciones p ON p.id = r.publicacion_id
            WHERE p.muro_id = ? AND p.estado = ? GROUP BY r.publicacion_id, r.tipo', [$muroId, 'publicada']) as $reaccion) {
            $reaccionesPorPublicacion[$reaccion['publicacion_id']][] = $reaccion;
        }
    } catch (PDOException $ex) {
        $error = errorBase($ex);
    }
}

// 3. Implementa aquí las acciones del tablero, de las tarjetas y de sus comentarios y reacciones.
require __DIR__ . '/edumuro-inicio.php';
?>

<!-- Vista de esta pantalla -->
<?php if (!$error): ?>
    <?php
    $porColumnas = $muro['disposicion'] === 'columnas';
    if ($porColumnas) {
        $grupos = array_column($columnas, 'titulo', 'id');
        if (!$grupos || array_diff(array_column($publicaciones, 'columna_id'), array_keys($grupos))) {
            $grupos[''] = 'Sin columna';
        }
    } else {
        $grupos = ['' => 'Publicaciones del tablero'];
    } ?>
    <p class="texto"><?= h($muro['instrucciones']) ?></p>
    <?php if (!$muro['puede_participar']): ?><p class="alert alert-light border"><i class="fas fa-lock mr-1"></i> Participación cerrada.</p><?php endif; ?>
    <div class="row">
        <?php $indiceColumna = 0; foreach ($grupos as $idColumna => $nombre): ?>
            <section class="<?= ($porColumnas ? 'col-lg-4' : 'col-12') . ' mb-3' ?>">
                <div class="tablero-columna columna-tono-<?= $indiceColumna++ % 3 ?>">
                <h2 class="h4"><?= h($nombre) ?></h2>
                <?php
                $grupo = array_filter($publicaciones, static function ($fila) use ($idColumna, $porColumnas, $grupos) {
                    $id = $fila['columna_id'] ?? '';
                    return !$porColumnas || (array_key_exists($id, $grupos) ? $id : '') === $idColumna;
                });
                $enlacePublicar = $idColumna === '' ? $contexto : $contexto + ['columna_id' => $idColumna];
                ?>
                <?php if ($muro['puede_participar']): ?>
                    <a class="tablero-publicar" href="<?= ruta('publicacion-formulario.php', $enlacePublicar) ?>"
                       data-toggle="modal" data-target="#modal-publicacion" data-columna="<?= h($idColumna) ?>" aria-haspopup="dialog">
                        <span aria-hidden="true">+</span> Publicar aquí
                        <span class="sr-only">en <?= h($nombre) ?></span>
                    </a>
                <?php endif; ?>
                <?php if (!$grupo): ?><p class="text-muted small">Sin publicaciones.</p><?php endif; ?>
                <div class="row">
                <?php foreach ($grupo as $fila): ?>
                    <div class="<?= $porColumnas ? 'col-12' : 'col-md-6 col-lg-4' ?> mb-3">
                        <article id="publicacion-<?= h($fila['id']) ?>" class="card card-body h-100 tablero-publicacion">
                            <p class="tablero-autor mb-2">
                                <?php $autor = trim($fila['docente']) ?: trim($fila['estudiante']); ?>
                                <?php if ($autor !== ''): ?><strong><?= h($autor) ?></strong> · <?php endif; ?>
                                <time><?= h($fila['creado_en']) ?></time>
                            </p>
                            <h3 class="h6"><?= h($fila['titulo']) ?></h3>
                            <p class="texto"><?= h($fila['contenido']) ?></p>
                            <?php foreach (['video_url' => 'Video', 'enlace_url' => 'Enlace'] as $campo => $etiqueta): ?>
                                <?php if ($fila[$campo]): ?><p class="small"><?= h($etiqueta) ?> · <?= h($fila[$campo]) ?></p><?php endif; ?>
                            <?php endforeach; ?>
                            <?php foreach ($adjuntos as $adjunto): ?>
                                <?php if ($adjunto['publicacion_id'] === $fila['id']): ?>
                                    <p class="small">Adjunto · <?= h($adjunto['nombre_original']) ?> · <?= h($adjunto['tamano_bytes']) ?> bytes</p>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            <!-- Comentarios y reacciones de cada publicación -->
                            <?php
                            $comentariosTarjeta = $comentariosPorPublicacion[$fila['id']] ?? [];
                            $reaccionesTarjeta = array_column($reaccionesPorPublicacion[$fila['id']] ?? [], 'total', 'tipo');
                            $iconosReaccion = ['me_gusta' => ['far fa-heart', 'Me gusta'], 'apoyo' => ['far fa-thumbs-up', 'Apoyo']];
                            ?>
                            <div class="publicacion-interacciones mb-3" aria-label="Interacciones de la publicación">
                                <?php foreach ($iconosReaccion as $tipo => [$icono, $nombreReaccion]): ?>
                                    <span class="contador-reaccion reaccion-<?= h($tipo) ?>" title="<?= h($nombreReaccion) ?>">
                                        <i class="<?= h($icono) ?>" aria-hidden="true"></i>
                                        <span class="sr-only"><?= h($nombreReaccion) ?>: </span><?= h($reaccionesTarjeta[$tipo] ?? 0) ?>
                                    </span>
                                <?php endforeach; ?>
                                <?php foreach (array_diff_key($reaccionesTarjeta, $iconosReaccion) as $tipo => $total): ?>
                                    <span class="contador-reaccion" title="<?= h($tipo) ?>"><i class="far fa-smile" aria-hidden="true"></i>
                                        <span class="sr-only"><?= h($tipo) ?>: </span><?= h($total) ?>
                                    </span>
                                <?php endforeach; ?>
                                <?php if ($muro['puede_participar'] && $muro['permite_reacciones']): ?>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Demostración">Reaccionar</button>
                                <?php endif; ?>
                                <details class="comentarios-tarjeta">
                                    <summary><i class="far fa-comment" aria-hidden="true"></i> <span class="sr-only">Comentarios: </span><?= count($comentariosTarjeta) ?></summary>
                                    <?php if (!$comentariosTarjeta): ?>
                                        <p class="small text-muted mb-0">Sin comentarios.</p>
                                    <?php else: ?>
                                        <ul class="list-unstyled mb-0">
                                            <?php foreach ($comentariosTarjeta as $comentario): ?>
                                                <li class="border-bottom py-2">
                                                    <p class="texto mb-1"><?= h($comentario['contenido']) ?></p>
                                                    <time class="small text-muted"><?= h($comentario['creado_en']) ?></time>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                    <?php if ($muro['puede_participar'] && $muro['permite_comentarios']): ?>
                                        <form class="comentario-demo mt-3" data-comentario-demo>
                                            <label for="comentario-<?= h($fila['id']) ?>" class="small font-weight-bold">Escribe un comentario</label>
                                            <textarea id="comentario-<?= h($fila['id']) ?>" class="form-control mb-2" maxlength="1000" rows="2" required></textarea>
                                            <button type="button" class="btn btn-sm btn-outline-primary" data-previsualizar>Previsualizar comentario</button>
                                            <p class="small text-muted mt-2 mb-0">Demostración · los comentarios de prueba no se guardan.</p>
                                            <p class="comentario-previo texto mt-2 mb-0" role="status" hidden></p>
                                        </form>
                                    <?php endif; ?>
                                </details>
                            </div>
                            <?php if ($muro['puede_participar'] && (int) $fila['autor_estudiante_id'] === $estudianteId): ?>
                            <div class="acciones-registro mt-auto">
                                <a class="btn btn-sm btn-light-custom" href="<?= ruta('publicacion-formulario.php', $contexto + ['publicacion_id' => $fila['id']]) ?>">
                                    <i class="fas fa-pen" aria-hidden="true"></i> Editar
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal" data-target="#modal-eliminar"
                                        data-tipo="publicación" data-nombre="<?= h($fila['titulo']) ?>">
                                    <i class="far fa-trash-alt" aria-hidden="true"></i> Eliminar
                                </button>
                            </div>
                            <?php endif; ?>
                        </article>
                    </div>
                <?php endforeach; ?>
                </div>
                </div>
            </section>
        <?php endforeach; ?>
    </div>

    <?php if ($muro['puede_participar']): ?>
    <div class="modal fade" id="modal-eliminar" tabindex="-1" aria-labelledby="titulo-modal-eliminar" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="titulo-modal-eliminar">Eliminar</h2>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <p>Elemento seleccionado: <strong id="nombre-modal-eliminar"></strong></p>
                    <p class="text-muted mb-0">Confirmación demostrativa. El registro se conservará.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-custom" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" disabled>Confirmar eliminación</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-publicacion" tabindex="-1" aria-labelledby="titulo-editor" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <?php $editorEnModal = true; ?>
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
            </div>
        </div>
    </div>
    <?php endif; ?>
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

const modalPublicacion = document.getElementById('modal-publicacion');
if (modalPublicacion && window.jQuery && window.jQuery.fn.modal) {
    window.jQuery(modalPublicacion)
        .on('show.bs.modal', (evento) => {
            modalPublicacion.querySelector('#columna').value = evento.relatedTarget?.dataset.columna ?? '';
        })
        .on('shown.bs.modal', () => {
            modalPublicacion.querySelector('#asunto').focus();
        });
}

document.querySelectorAll('[data-comentario-demo]').forEach((editor) => {
    editor.addEventListener('submit', (evento) => evento.preventDefault());
    const entrada = editor.querySelector('textarea');
    const vistaPrevia = editor.querySelector('.comentario-previo');
    editor.querySelector('[data-previsualizar]').addEventListener('click', () => {
        if (!entrada.value.trim()) {
            entrada.focus();
            return;
        }
        vistaPrevia.textContent = entrada.value.trim();
        vistaPrevia.hidden = false;
    });
});

const modalEliminar = document.getElementById('modal-eliminar');
if (modalEliminar && window.jQuery && window.jQuery.fn.modal) {
    window.jQuery(modalEliminar).on('show.bs.modal', (evento) => {
        const datos = evento.relatedTarget?.dataset;
        modalEliminar.querySelector('#titulo-modal-eliminar').textContent = 'Eliminar ' + (datos?.tipo ?? 'registro');
        modalEliminar.querySelector('#nombre-modal-eliminar').textContent = datos?.nombre ?? '';
    });
}
</script>
</body>
</html>
