<?php
// 1. Sesión y acceso a la asignación o al muro.
$requiereAsignacion = true;
$aceptaMuro = true;
$requiereMuro = true;
require __DIR__ . '/edumuro-contexto.php';

$titulo = 'Resultados';

// 2. Consultas y preparación de datos de esta pantalla.
if (!$error) {
    try {
        $estudiantes = filas($pdo_conn, "SELECT s.id_estudiante, s.imagen,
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
require __DIR__ . '/edumuro-inicio.php';
?>

<!-- Vista de esta pantalla -->
<?php if (!$error): ?>
    <?php
    $calificados = count(array_filter($estudiantes, static function ($estudiante) {
        return $estudiante['puntaje_integral'] !== null;
    }));
    $resumen = [
        ['Estudiantes', count($estudiantes), 'fa-user-graduate', 'estudiantes'],
        ['Calificados', $calificados, 'fa-check-circle', 'calificados'],
        ['Pendientes de calificar', count($estudiantes) - $calificados, 'fa-hourglass-half', 'pendientes'],
    ];
    ?>
    <div class="academico-cabecera">
        <h2 class="h4 mb-0">Resultados del muro</h2>
    </div>
    <div class="academico-grid mb-3">
        <?php foreach ($resumen as [$nombre, $total, $icono, $tono]): ?>
            <div class="academico-panel resultado-cifra resultado-<?= h($tono) ?>">
                <span class="resultado-icono"><i class="fas <?= h($icono) ?>" aria-hidden="true"></i></span>
                <span class="resultado-etiqueta"><?= h($nombre) ?></span>
                <strong><?= h($total) ?></strong>
            </div>
        <?php endforeach; ?>
    </div>
    <section class="academico-panel">
        <h3 class="h5">Seguimiento por estudiante</h3>
        <?php if (!$estudiantes): ?><p class="text-muted mb-0">La asignación no tiene estudiantes matriculados.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table resultados-tabla mb-0">
                    <thead><tr><th scope="col">Estudiante</th><th scope="col">Publicaciones</th><th scope="col">Puntaje integral</th><th scope="col">Evaluación</th></tr></thead>
                    <tbody>
                    <?php foreach ($estudiantes as $estudiante):
                        $rutaFoto = str_replace('\\', '/', trim((string) $estudiante['imagen']));
                        $foto = null;
                        if (preg_match('~\Aassets/fotos_perfil/([^/]+\.(?:jpe?g|png|webp|gif|avif))\z~i', $rutaFoto, $archivo)
                            && is_file(__DIR__ . '/../../assets/fotos_perfil/' . $archivo[1])) {
                            $foto = '../../assets/fotos_perfil/' . rawurlencode($archivo[1]);
                        }
                    ?>
                        <tr>
                            <th scope="row">
                                <div class="resultado-persona">
                                    <?php if ($foto): ?>
                                        <img class="resultado-persona-foto" src="<?= h($foto) ?>" alt="" width="40" height="40" loading="lazy" decoding="async">
                                    <?php else: ?>
                                        <i class="fas fa-user resultado-persona-icono" aria-hidden="true"></i>
                                    <?php endif; ?>
                                    <div><?= h($estudiante['estudiante']) ?>
                                        <small class="d-block text-muted">ID <?= h($estudiante['id_estudiante']) ?></small>
                                    </div>
                                </div>
                            </th>
                            <td><?= h($estudiante['publicaciones']) ?></td>
                            <td><?php if ($estudiante['puntaje_integral'] === null): ?><span class="academico-puntaje resultado-pendiente"><i class="far fa-clock mr-1" aria-hidden="true"></i>Pendiente</span>
                                <?php else: ?><span class="academico-puntaje"><?= h($estudiante['puntaje_integral']) ?> pts</span><?php endif; ?></td>
                            <td><a href="<?= ruta('evaluacion.php', $contexto + ['estudiante_id' => $estudiante['id_estudiante']]) ?>">Ver evaluación</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/edumuro-fin.php'; ?>
</body>
</html>
