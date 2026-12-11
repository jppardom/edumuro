<?php
// 1. Sesión y acceso a la asignación o al muro.
$requiereAsignacion = true;
$aceptaMuro = true;
$requiereMuro = true;
require __DIR__ . '/edumuro-contexto.php';

$titulo = 'Rúbrica';

// 2. Consultas y preparación de datos de esta pantalla.
if (!$error) {
    try {
        $criterios = filas($pdo_conn, 'SELECT id, nombre, descripcion, puntaje_maximo, posicion
            FROM edumuro.criterios WHERE muro_id = ? ORDER BY posicion, id', [$muroId]);
    } catch (PDOException $ex) {
        $error = errorBase($ex);
    }
}

// 3. Implementa aquí la creación, edición y eliminación de criterios.
require __DIR__ . '/edumuro-inicio.php';
?>

<!-- Vista de esta pantalla -->
<?php if (!$error): ?>
    <div class="academico-cabecera">
        <div>
            <h2 class="h4 mb-1">Criterios de evaluación</h2>
            <p class="text-muted mb-0"><?= count($criterios) ?> criterios · <?= h(number_format(array_sum(array_column($criterios, 'puntaje_maximo')), 2)) ?> puntos máximos</p>
        </div>
        <button type="button" class="btn btn-primary-custom flex-grow-0" data-toggle="modal" data-target="#modal-criterio">
            <i class="fas fa-plus mr-1" aria-hidden="true"></i> Añadir criterio
        </button>
    </div>
    <?php if (!$criterios): ?><p class="alert alert-light border">Todavía no hay criterios en esta rúbrica.</p><?php endif; ?>
    <div class="academico-grid">
        <?php foreach ($criterios as $criterio): ?>
            <article class="academico-panel">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-muted small">Posición <?= h($criterio['posicion']) ?></span>
                    <span class="academico-puntaje"><?= h($criterio['puntaje_maximo']) ?> pts</span>
                </div>
                <h3 class="h5"><?= h($criterio['nombre']) ?></h3>
                <?php if ($criterio['descripcion']): ?><p class="texto"><?= h($criterio['descripcion']) ?></p><?php endif; ?>
                <div class="acciones-registro">
                    <button type="button" class="btn btn-sm btn-light-custom" data-toggle="modal" data-target="#modal-criterio"
                            data-nombre="<?= h($criterio['nombre']) ?>" data-descripcion="<?= h($criterio['descripcion']) ?>"
                            data-puntaje="<?= h($criterio['puntaje_maximo']) ?>" data-posicion="<?= h($criterio['posicion']) ?>">
                        <i class="fas fa-pen" aria-hidden="true"></i> Editar
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal" data-target="#modal-eliminar"
                            data-tipo="criterio" data-nombre="<?= h($criterio['nombre']) ?>">
                        <i class="far fa-trash-alt" aria-hidden="true"></i> Eliminar
                    </button>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <div class="modal fade" id="modal-criterio" tabindex="-1" aria-labelledby="titulo-modal-criterio" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="titulo-modal-criterio">Añadir criterio</h2>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <label for="criterio-nombre">Nombre del criterio</label>
                    <input id="criterio-nombre" class="form-control mb-3" maxlength="180">
                    <label for="criterio-descripcion">Descripción</label>
                    <textarea id="criterio-descripcion" class="form-control mb-3" rows="2"></textarea>
                    <div class="form-row">
                        <div class="col"><label for="criterio-puntaje">Puntaje máximo</label>
                            <input id="criterio-puntaje" class="form-control" type="number" min="0" max="9999.99" step=".01"></div>
                        <div class="col"><label for="criterio-posicion">Posición</label>
                            <input id="criterio-posicion" class="form-control" type="number" min="0" step="1"></div>
                    </div>
                    <p class="text-muted small mt-3 mb-0">Demostración · los cambios no se guardan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-custom" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary-custom flex-grow-0" disabled>Guardar criterio</button>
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
const modalCriterio = document.getElementById('modal-criterio');
if (modalCriterio && window.jQuery && window.jQuery.fn.modal) {
    window.jQuery(modalCriterio)
        .on('show.bs.modal', (evento) => {
            const datos = evento.relatedTarget?.dataset;
            modalCriterio.querySelector('#titulo-modal-criterio').textContent =
                datos?.nombre === undefined ? 'Añadir criterio' : 'Editar criterio';
            ['nombre', 'descripcion', 'puntaje', 'posicion'].forEach((campo) => {
                modalCriterio.querySelector('#criterio-' + campo).value = datos?.[campo] ?? '';
            });
        })
        .on('shown.bs.modal', () => modalCriterio.querySelector('#criterio-nombre').focus());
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
