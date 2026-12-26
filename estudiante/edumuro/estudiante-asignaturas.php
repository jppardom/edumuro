<?php
// 1. Sesión y acceso a la asignación o al muro.
$requiereAsignacion = false;
$aceptaMuro = false;
$requiereMuro = false;
require __DIR__ . '/edumuro-contexto.php';

$titulo = 'Mis asignaturas';
function getIconoEspecialidad($nombreEspecialidad) {
    $esp = strtolower(trim($nombreEspecialidad));

    if (strpos($esp, 'software app') !== false || strpos($esp, 'movil') !== false) return 'fa-mobile-alt';
    if (strpos($esp, 'software') !== false || strpos($esp, 'sistemas') !== false) return 'fa-code';
    if (strpos($esp, 'contabil') !== false || strpos($esp, 'tributari') !== false) return 'fa-file-invoice-dollar';
    if (strpos($esp, 'admin') !== false) return 'fa-briefcase';
    if (strpos($esp, 'mecan') !== false || strpos($esp, 'automotriz') !== false) return 'fa-car';
    if (strpos($esp, 'electric') !== false) return 'fa-bolt';
    if (strpos($esp, 'enfermer') !== false || strpos($esp, 'salud') !== false) return 'fa-heartbeat';
    if (strpos($esp, 'educaci') !== false || strpos($esp, 'basica') !== false) return 'fa-chalkboard-teacher';
    if (strpos($esp, 'pastoral') !== false || strpos($esp, 'religio') !== false) return 'fa-church';

    return 'fa-graduation-cap';
}

// 2. Consultas y preparación de datos de esta pantalla.
if (!$error) {
    try {
        $asignaciones = asignacionesEstudiante($pdo_conn, $estudianteId);
    } catch (PDOException $ex) {
        $error = errorBase($ex);
    }
}
require __DIR__ . '/edumuro-inicio.php';
?>

<!-- Vista de esta pantalla -->
<?php if (!$error): ?>
    <p class="text-muted">Asignaturas del periodo académico activo</p>
    <div class="row mt-4">
        <?php foreach ($asignaciones as $indice => $fila):
            $icono = getIconoEspecialidad($fila['especialidad']);
        ?>
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                <article class="wall-card">
                    <header class="wall-cover alt-bg-<?= $indice % 4 ?>">
                        <span class="wall-kind"><i class="fas fa-layer-group mr-1" aria-hidden="true"></i> <?= h($fila['nombre_periodo']) ?></span>
                        <span class="wall-status">Paralelo <?= h($fila['paralelo']) ?></span>
                        <i class="fas <?= h($icono) ?> wall-symbol-bg" aria-hidden="true"></i>
                    </header>
                    <div class="wall-body">
                        <h2 class="wall-title"><?= h($fila['nombre_asig']) ?></h2>
                        <p class="wall-description"><i class="fas <?= h($icono) ?> mr-1" aria-hidden="true"></i><?= h($fila['especialidad']) ?></p>
                        
                        <div class="wall-meta">
                            <span class="wall-avatar"><i class="fas fa-user-graduate"></i></span>
                            <div>
                                <small class="text-muted d-block">DOCENTE</small>
                                <strong><?= h($fila['docente_nombre']) ?></strong>
                            </div>
                        </div>
                        
                        <div class="wall-meta">
                            <span class="wall-avatar"><i class="fas fa-calendar-alt" aria-hidden="true"></i></span>
                            <div>
                                <small class="text-muted d-block">Periodo académico</small>
                                <strong><?= h($fila['nombre_periac']) ?></strong>
                            </div>
                        </div>
                        <div class="wall-actions">
                            <a class="btn btn-primary-custom" href="<?= ruta('muro.php', ['asignacion_id' => $fila['asignacion_id']]) ?>">
                                Ver muros <i class="fas fa-arrow-right ml-1" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
    <?php if (!$asignaciones): ?><p class="alert alert-light">No hay asignaturas activas para esta cuenta.</p><?php endif; ?>
<?php endif; ?>

<?php require __DIR__ . '/edumuro-fin.php'; ?>
</body>
</html>
