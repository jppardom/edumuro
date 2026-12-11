<?php
// 1. Sesión y acceso a la asignación o al muro.
$requiereAsignacion = true;
$aceptaMuro = true;
$requiereMuro = true;
require __DIR__ . '/edumuro-contexto.php';

$titulo = 'Columnas';

// 2. Consultas y preparación de datos de esta pantalla.
if (!$error) {
    try {
        $columnas = filas($pdo_conn, 'SELECT id, titulo, posicion FROM edumuro.columnas WHERE muro_id = ? ORDER BY posicion, id', [$muroId]);

        $conteoPorColumna = array_column(filas($pdo_conn, 'SELECT columna_id, COUNT(*) AS total
            FROM edumuro.publicaciones WHERE muro_id = ? AND columna_id IS NOT NULL GROUP BY columna_id', [$muroId]), 'total', 'columna_id');
    } catch (PDOException $ex) {
        $error = errorBase($ex);
    }
}

// 3. Implementa aquí la creación, edición y eliminación de columnas.
require __DIR__ . '/edumuro-inicio.php';
?>

<!-- Vista de esta pantalla -->
<?php if (!$error): ?>
    <?php $siguientePosicion = $columnas ? (int) max(array_column($columnas, 'posicion')) + 1 : 0; ?>
    <section aria-labelledby="titulo-columnas">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 columna-cabecera">
            <div>
                <h2 class="h5 mb-1" id="titulo-columnas">Columnas del muro</h2>
                <p class="text-muted mb-0">Define las secciones y el orden en que aparecen en el tablero.</p>
            </div>
            <button type="button" class="btn btn-primary-custom flex-grow-0" data-toggle="modal"
                    data-target="#modal-columna" data-posicion="<?= h($siguientePosicion) ?>">
                <i class="fas fa-plus mr-1" aria-hidden="true"></i> Crear columna
            </button>
        </div>
        <?php if (!$columnas): ?>
            <p class="alert alert-light border">Este muro todavía no tiene columnas.</p>
        <?php else: ?>
            <div class="columnas-compactas">
            <?php foreach ($columnas as $indice => $columna): ?>
                <article class="columna-compacta">
                    <div class="tablero-columna columna-tono-<?= $indice % 3 ?>">
                        <p class="small text-muted mb-2">Posición <?= h($columna['posicion']) ?></p>
                        <h3 class="h6 font-weight-bold"><?= h($columna['titulo']) ?></h3>
                        <?php $total = (int) ($conteoPorColumna[$columna['id']] ?? 0); ?>
                        <p class="small mb-3"><?= h($total) ?> <?= $total === 1 ? 'publicación' : 'publicaciones' ?></p>
                        <div class="acciones-registro">
                        <button type="button" class="btn btn-sm btn-light-custom" data-toggle="modal" data-target="#modal-columna"
                                data-titulo="<?= h($columna['titulo']) ?>" data-posicion="<?= h($columna['posicion']) ?>">
                            <i class="fas fa-pen mr-1" aria-hidden="true"></i> Editar columna
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal" data-target="#modal-eliminar"
                                data-tipo="columna" data-nombre="<?= h($columna['titulo']) ?>">
                            <i class="far fa-trash-alt" aria-hidden="true"></i> Eliminar
                        </button>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <div class="modal fade" id="modal-columna" tabindex="-1" aria-labelledby="titulo-modal-columna" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="titulo-modal-columna">Crear columna</h2>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <label for="nombre-columna">Nombre de la columna</label>
                    <input id="nombre-columna" class="form-control mb-3" maxlength="120" placeholder="Ej. Investigación">
                    <label for="posicion-columna">Posición</label>
                    <input id="posicion-columna" class="form-control" type="number" min="0" max="4294967295" step="1">
                    <small class="form-text text-muted">Las posiciones más bajas aparecen primero.</small>
                    <p class="small text-muted mt-3 mb-0">Formulario demostrativo. Los cambios no se guardan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-custom" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary-custom flex-grow-0" disabled>Guardar columna</button>
                </div>
            </div>
        </div>
    </div>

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
<?php endif; ?>

<?php require __DIR__ . '/edumuro-fin.php'; ?>

<script>
const modalColumna = document.getElementById('modal-columna');
if (modalColumna && window.jQuery && window.jQuery.fn.modal) {
    const nombre = modalColumna.querySelector('#nombre-columna');
    window.jQuery(modalColumna)
        .on('show.bs.modal', (evento) => {
            const datos = evento.relatedTarget?.dataset;
            modalColumna.querySelector('#titulo-modal-columna').textContent =
                datos?.titulo === undefined ? 'Crear columna' : 'Editar columna';
            nombre.value = datos?.titulo ?? '';
            modalColumna.querySelector('#posicion-columna').value = datos?.posicion ?? '0';
        })
        .on('shown.bs.modal', () => nombre.focus());
}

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
