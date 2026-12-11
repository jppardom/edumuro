<?php
// 1. Sesión y acceso a la asignación o al muro.
$requiereAsignacion = true;
$aceptaMuro = true;
$requiereMuro = true;
require __DIR__ . '/edumuro-contexto.php';

$titulo = 'Evaluación';

// 2. Consultas y preparación de datos de esta pantalla.
if (!$error) {
    try {
        $criterios = filas($pdo_conn, 'SELECT id, nombre, descripcion, puntaje_maximo, posicion
            FROM edumuro.criterios WHERE muro_id = ? ORDER BY posicion, id', [$muroId]);
        $calificaciones = filas($pdo_conn, "SELECT v.id AS evaluacion_id, v.estudiante_id,
                CONCAT_WS(' ', s.apellido_1, s.apellido_2, s.nombre_1, s.nombre_2) AS estudiante,
                v.retroalimentacion, v.evaluado_en AS fecha, c.id AS criterio_id,
                c.nombre AS criterio, d.puntaje, c.puntaje_maximo
            FROM edumuro.evaluaciones_integrales v JOIN estudiante s ON s.id_estudiante = v.estudiante_id
            LEFT JOIN edumuro.evaluacion_integral_detalles d ON d.evaluacion_id = v.id
            LEFT JOIN edumuro.criterios c ON c.id = d.criterio_id AND c.muro_id = v.muro_id
            WHERE v.muro_id = ? AND v.docente_id = ? AND (d.criterio_id IS NULL OR c.id IS NOT NULL)
            ORDER BY estudiante, v.id, c.posicion, c.id", [$muroId, $docente]);

        $estudiantes = filas($pdo_conn, "SELECT s.id_estudiante,
                CONCAT_WS(' ', s.apellido_1, s.apellido_2, s.nombre_1, s.nombre_2) AS estudiante,
                (SELECT COUNT(*) FROM edumuro.publicaciones p
                 WHERE p.muro_id = ? AND p.autor_estudiante_id = s.id_estudiante) AS publicaciones,
                (SELECT SUM(d.puntaje) FROM edumuro.evaluacion_integral_detalles d
                 JOIN edumuro.criterios c ON c.id = d.criterio_id AND c.muro_id = v.muro_id
                 WHERE d.evaluacion_id = v.id) AS puntaje_integral
            FROM estudiante s
            LEFT JOIN edumuro.evaluaciones_integrales v
                ON v.estudiante_id = s.id_estudiante AND v.muro_id = ? AND v.docente_id = ?
            WHERE EXISTS (
                SELECT 1 FROM detalle_matricula dm
                JOIN matricula m ON m.id_matricula = dm.id_matricula AND m.id_estudiante = dm.id_estudiante
                    AND m.id_periodoac = dm.id_periodoac AND m.id_especialidad = dm.id_especialidad
                WHERE dm.id_estudiante = s.id_estudiante AND dm.id_asignatura = ? AND dm.id_periodoac = ?
                    AND dm.id_especialidad = ? AND dm.id_periodo = ? AND dm.paralelo = ? AND m.retirado = 'NO'
            ) ORDER BY estudiante, s.id_estudiante", [$muroId, $muroId, $docente, $asignacion['id_asignatura'],
                $asignacion['id_periodoac'], $asignacion['id_especialidad'], $asignacion['id_periodo'], $asignacion['paralelo']]);
    } catch (PDOException $ex) {
        $error = errorBase($ex);
    }
}

// 3. Implementa aquí el guardado de la evaluación integral y sus puntajes.
require __DIR__ . '/edumuro-inicio.php';
?>

<!-- Vista de esta pantalla -->
<?php if (!$error): ?>
    <?php
    $idSeleccionado = filter_var($_GET['estudiante_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $estudianteElegido = $idSeleccionado ? (array_column($estudiantes, null, 'id_estudiante')[$idSeleccionado] ?? null) : null;
    $evaluacionesAgrupadas = [];
    foreach ($calificaciones as $calificacion) {
        $evaluacionesAgrupadas[$calificacion['evaluacion_id']][] = $calificacion;
    }
    $detalleElegido = [];
    if ($estudianteElegido) {
        foreach ($evaluacionesAgrupadas as $detalle) {
            if ((int) $detalle[0]['estudiante_id'] === (int) $idSeleccionado) {
                $detalleElegido = $detalle;
            }
        }
    }
    $puntajes = array_column($detalleElegido, 'puntaje', 'criterio_id');
    ?>
    <div class="academico-cabecera">
        <div><h2 class="h4 mb-1">Evaluación integral</h2>
            <p class="text-muted mb-0">Califica por criterio y revisa las valoraciones registradas.</p></div>
    </div>
    <div class="academico-evaluacion">
        <section class="academico-panel">
            <h3 class="h5">Calificar estudiante</h3>
            <form action="evaluacion.php" method="get" class="mb-3">
                <input type="hidden" name="asignacion_id" value="<?= h($asignacionId) ?>">
                <input type="hidden" name="muro_id" value="<?= h($muroId) ?>">
                <label for="evaluacion-estudiante">Estudiante</label>
                <div class="input-group">
                    <select id="evaluacion-estudiante" name="estudiante_id" class="custom-select" required>
                        <option value="">Seleccionar</option>
                        <?php foreach ($estudiantes as $estudiante): ?>
                            <option value="<?= h($estudiante['id_estudiante']) ?>" <?= (string) $estudiante['id_estudiante'] === (string) ($estudianteElegido['id_estudiante'] ?? '') ? 'selected' : '' ?>>
                                <?= h($estudiante['estudiante']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="input-group-append"><button class="btn btn-outline-primary">Ver</button></div>
                </div>
            </form>
            <?php if (!$estudiantes): ?><p class="text-muted">La asignación no tiene estudiantes matriculados.</p>
            <?php elseif (!$estudianteElegido): ?><p class="text-muted mb-0">Selecciona un estudiante para revisar los criterios.</p>
            <?php elseif (!$criterios): ?><p>Añade criterios en <a href="<?= ruta('rubrica.php', $contexto) ?>">Rúbrica</a>.</p>
            <?php else: ?>
                <div data-calificacion-demo>
                    <?php foreach ($criterios as $criterio): ?>
                        <div class="calificacion-criterio">
                            <label class="mb-0" for="nota-<?= h($criterio['id']) ?>">
                                <strong><?= h($criterio['nombre']) ?></strong>
                                <?php if ($criterio['descripcion']): ?><small class="d-block text-muted"><?= h($criterio['descripcion']) ?></small><?php endif; ?>
                                <small>Máximo <?= h($criterio['puntaje_maximo']) ?> pts</small>
                            </label>
                            <input id="nota-<?= h($criterio['id']) ?>" class="form-control" type="number" min="0"
                                   max="<?= h($criterio['puntaje_maximo']) ?>" step=".01" value="<?= h($puntajes[$criterio['id']] ?? '') ?>">
                        </div>
                    <?php endforeach; ?>
                    <p class="mt-3">Total de la demostración: <strong><output data-total-calificacion><?= h(number_format(array_sum($puntajes), 2)) ?></output></strong>
                        / <?= h(number_format(array_sum(array_column($criterios, 'puntaje_maximo')), 2)) ?> pts</p>
                </div>
                <label for="retroalimentacion">Retroalimentación</label>
                <textarea class="form-control mb-3" id="retroalimentacion" rows="3"><?= h($detalleElegido[0]['retroalimentacion'] ?? '') ?></textarea>
                <button type="button" class="btn btn-primary-custom flex-grow-0" disabled>Guardar evaluación</button>
                <p class="text-muted small mt-2 mb-0">Demostración · los cambios no se guardan.</p>
            <?php endif; ?>
        </section>
        <section class="academico-panel">
            <h3 class="h5">Evaluaciones registradas</h3>
            <?php if (!$evaluacionesAgrupadas): ?><p class="text-muted mb-0">Todavía no hay evaluaciones integrales.</p><?php endif; ?>
            <?php foreach ($evaluacionesAgrupadas as $detalle): $registro = $detalle[0]; ?>
                <details class="evaluacion-registrada" <?= $idSeleccionado && (int) $registro['estudiante_id'] === (int) $idSeleccionado ? 'open' : '' ?>>
                    <summary><strong><?= h($registro['estudiante']) ?></strong>
                        <span class="academico-puntaje"><?= h(number_format(array_sum(array_column($detalle, 'puntaje')), 2)) ?> pts</span>
                    </summary>
                    <p class="text-muted small mb-2"><?= h($registro['fecha']) ?></p>
                    <?php if ($registro['retroalimentacion']): ?><p class="texto"><?= h($registro['retroalimentacion']) ?></p><?php endif; ?>
                    <ul class="list-unstyled mb-0">
                        <?php foreach ($detalle as $nota): ?>
                            <?php if ($nota['criterio_id']): ?><li><?= h($nota['criterio']) ?> · <?= h($nota['puntaje']) ?> / <?= h($nota['puntaje_maximo']) ?> pts</li><?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </details>
            <?php endforeach; ?>
        </section>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/edumuro-fin.php'; ?>

<script>
document.querySelectorAll('[data-calificacion-demo]').forEach((panel) => {
    const campos = [...panel.querySelectorAll('input[type="number"]')];
    const salida = panel.querySelector('[data-total-calificacion]');
    panel.addEventListener('input', () => {
        if (campos.some((campo) => !campo.validity.valid)) {
            salida.textContent = 'Revisa los puntajes';
            return;
        }
        salida.textContent = campos.reduce((total, campo) => total + (campo.valueAsNumber || 0), 0).toFixed(2);
    });
});
</script>
</body>
</html>
