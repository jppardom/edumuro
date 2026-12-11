<?php
// 1. Sesión y acceso a la asignación o al muro.
$requiereAsignacion = true;
$aceptaMuro = false;
$requiereMuro = false;
require __DIR__ . '/edumuro-contexto.php';

$titulo = $asignacion ? 'Muros de ' . $asignacion['nombre_asig'] : 'Muros de la asignación';
$subtituloAsignacion = $asignacion['especialidad'] ?? null;
$mostrarCrearMuro = true;

// 2. Consultas y preparación de datos de esta pantalla.
if (!$error) {
    try {
        $muros = murosDocente($pdo_conn, $asignacionId, $docente, (int) $asignacion['id_periodoac']);
    } catch (PDOException $ex) {
        $error = errorBase($ex);
    }
}
// 3. Implementa aquí el procesamiento de la eliminación lógica del muro.
require __DIR__ . '/edumuro-inicio.php';
?>

<!-- Vista de esta pantalla -->
<?php if (!$error): ?>
    <div class="row">
        <?php foreach ($muros as $indice => $fila): $enlace = ['asignacion_id' => $asignacionId, 'muro_id' => $fila['id']]; ?>
            <div class="col-md-6 col-lg-4 mb-3">
                <article class="wall-card">
                    <header class="wall-cover alt-bg-<?= $indice % 4 ?>">
                        <span class="wall-kind"><?= h(ucfirst($fila['disposicion'])) ?></span>
                        <span class="wall-status"><?= h(ucfirst($fila['estado'])) ?></span>
                        <i class="fas fa-chalkboard wall-symbol-bg" aria-hidden="true"></i>
                    </header>
                    <div class="wall-body">
                        <h2 class="wall-title"><?= h($fila['titulo']) ?></h2>
                        <p class="wall-description texto"><?= h($fila['descripcion']) ?></p>
                        <div class="wall-actions muro-tarjeta-acciones">
                            <a class="btn btn-primary-custom" href="<?= ruta('ver-muro.php', $enlace) ?>">Abrir muro <i class="fas fa-arrow-right ml-1" aria-hidden="true"></i></a>
                            <div class="muro-tarjeta-secundarias">
                                <a class="btn btn-light-custom" href="<?= ruta('muro-formulario.php', $enlace) ?>">
                                    <i class="fas fa-pen mr-1" aria-hidden="true"></i> Editar
                                    <span class="sr-only"><?= h($fila['titulo']) ?></span>
                                </a>
                                <button type="button" class="btn btn-outline-danger" data-toggle="modal" data-target="#modal-eliminar-muro"
                                        data-titulo="<?= h($fila['titulo']) ?>">
                                    <i class="far fa-trash-alt mr-1" aria-hidden="true"></i> Eliminar
                                    <span class="sr-only"><?= h($fila['titulo']) ?></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
    <?php if (!$muros): ?><p class="alert alert-light">Esta asignación aún no tiene muros disponibles.</p><?php endif; ?>
<?php endif; ?>

<?php if (!$error && $muros): ?>
    <div class="modal fade" id="modal-eliminar-muro" tabindex="-1" aria-labelledby="eliminar-muro-titulo"
         aria-describedby="eliminar-muro-aviso" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="eliminar-muro-titulo">
                        <i class="far fa-trash-alt text-danger mr-2" aria-hidden="true"></i>Eliminar muro
                    </h2>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="font-weight-bold" id="eliminar-muro-nombre"></p>
                    <p class="text-muted mb-0" id="eliminar-muro-aviso">Confirmación demostrativa. El muro se conservará.</p>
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
<?php if (!$error && $muros): ?>
<script>
    const modalEliminarMuro = document.getElementById('modal-eliminar-muro');
    if (window.jQuery && window.jQuery.fn.modal) {
        window.jQuery(modalEliminarMuro).on('show.bs.modal', (evento) => {
            modalEliminarMuro.querySelector('#eliminar-muro-nombre').textContent =
                evento.relatedTarget?.dataset.titulo ?? '';
        });
    }
</script>
<?php endif; ?>
</body>
</html>
