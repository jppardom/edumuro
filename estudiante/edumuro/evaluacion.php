<?php
$requiereAsignacion = true;
$aceptaMuro = true;
$requiereMuro = true;
require __DIR__ . '/edumuro-contexto.php';

$titulo = 'Mi evaluación';
if (!$error) {
    try {
        $criterios = filas($pdo_conn, 'SELECT id, nombre, descripcion, puntaje_maximo
            FROM edumuro.criterios WHERE muro_id = ? ORDER BY posicion, id', [$muroId]);
        $evaluacion = filas($pdo_conn, 'SELECT id, retroalimentacion, evaluado_en
            FROM edumuro.evaluaciones_integrales WHERE muro_id = ? AND estudiante_id = ? AND docente_id = ?
            ORDER BY evaluado_en DESC, id DESC LIMIT 1',
            [$muroId, $estudianteId, $asignacion['id_docente']])[0] ?? null;
        $puntajes = [];
        if ($evaluacion) {
            $puntajes = array_column(filas($pdo_conn, 'SELECT d.criterio_id, d.puntaje
                FROM edumuro.evaluacion_integral_detalles d JOIN edumuro.criterios c ON c.id = d.criterio_id
                WHERE d.evaluacion_id = ? AND c.muro_id = ?', [$evaluacion['id'], $muroId]), 'puntaje', 'criterio_id');
        }
    } catch (PDOException $ex) {
        $error = errorBase($ex);
    }
}
require __DIR__ . '/edumuro-inicio.php';
?>
<?php if (!$error): ?>
    <div class="academico-cabecera"><h2 class="h4 mb-0">Mi evaluación</h2></div>
    <div class="academico-grid mb-3">
        <div class="academico-panel resultado-cifra resultado-estudiantes"><span class="resultado-icono"><i class="fas fa-list-alt"></i></span><span>Criterios</span><strong><?= count($criterios) ?></strong></div>
        <div class="academico-panel resultado-cifra resultado-calificados"><span class="resultado-icono"><i class="fas fa-star"></i></span><span>Puntaje obtenido</span><strong><?= $puntajes ? h(number_format(array_sum($puntajes), 2)) : '—' ?> / <?= h(number_format(array_sum(array_column($criterios, 'puntaje_maximo')), 2)) ?></strong></div>
    </div>
    <div class="academico-evaluacion">
        <section class="academico-panel">
            <h3 class="h5">Rúbrica y puntajes</h3>
            <?php if (!$criterios): ?><p class="text-muted">Todavía no hay criterios.</p><?php endif; ?>
            <?php foreach ($criterios as $criterio): ?>
                <div class="calificacion-criterio">
                    <div><strong><?= h($criterio['nombre']) ?></strong>
                        <?php if ($criterio['descripcion']): ?><p class="small text-muted mb-1"><?= h($criterio['descripcion']) ?></p><?php endif; ?>
                        <small>Máximo <?= h($criterio['puntaje_maximo']) ?> pts</small>
                    </div>
                    <span class="academico-puntaje"><?= isset($puntajes[$criterio['id']]) ? h($puntajes[$criterio['id']]) . ' pts' : 'Pendiente' ?></span>
                </div>
            <?php endforeach; ?>
        </section>
        <section class="academico-panel">
            <h3 class="h5"><i class="far fa-comment mr-1" aria-hidden="true"></i> Retroalimentación del docente</h3>
            <?php if ($evaluacion): ?>
                <time class="small text-muted"><?= h($evaluacion['evaluado_en']) ?></time>
                <p class="texto mt-3"><?= h($evaluacion['retroalimentacion'] ?: 'Sin retroalimentación registrada.') ?></p>
            <?php else: ?><p class="text-muted">Tu evaluación está pendiente.</p><?php endif; ?>
        </section>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/edumuro-fin.php'; ?>
</body>
</html>
